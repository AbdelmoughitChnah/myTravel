<?php

use App\Models\ContactMessage;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

function featureTrip(array $attributes = []): Trip
{
    return Trip::create([...['title' => 'Serengeti Safari', 'slug' => 'safari-'.uniqid(), 'category' => 'safaris', 'description' => 'A guided wildlife safari through the Serengeti plains.', 'duration_nights' => 5, 'is_active' => true], ...$attributes]);
}

it('searches and filters real trips and hides unavailable trips', function () {
    $safari = featureTrip();
    $beach = featureTrip(['title' => 'Zanzibar Escape', 'category' => 'beach']);
    $hidden = featureTrip(['title' => 'Hidden Adventure', 'is_active' => false]);
    $this->get('/services')->assertOk()->assertSee($safari->title)->assertSee($beach->title)->assertDontSee($hidden->title);
    $this->get('/services/beach')->assertOk()->assertSee($beach->title)->assertDontSee($safari->title);
    $this->get('/services/safaris')->assertOk()->assertSee($safari->title)->assertDontSee($beach->title);
    $this->get('/search?q=Zanzibar')->assertOk()->assertSee($beach->title)->assertDontSee($safari->title);
    $this->get('/search?q=zanzibar')->assertOk()->assertSee($beach->title)->assertDontSee($safari->title);
    $this->get('/search?q=notfound')->assertOk()->assertSee('No trips match your search.');
    $this->get('/trips/'.$safari->slug)->assertOk()->assertSee('Request this trip');
    $this->get('/trips/'.$hidden->slug)->assertNotFound();
    $safari->delete();
    $this->get('/trips/'.$safari->slug)->assertNotFound();
    $this->get('/search?category=invalid')->assertRedirect()->assertSessionHasErrors('category');
});

it('seeds starter trips idempotently without creating default user credentials', function () {
    $this->seed();
    $this->seed();
    expect(Trip::count())->toBe(3);
    expect(User::count())->toBe(0);
});

it('allows repeat reservations and rejects hidden trips and invalid booking values', function () {
    $user = User::factory()->create();
    $trip = featureTrip();
    $data = [...bookingData(), 'trip_id' => $trip->id, 'phoneNumber' => '+212 600-000-001'];
    $this->actingAs($user)->post('/reservation/store', $data)->assertSessionHasNoErrors();
    $this->post('/reservation/store', $data)->assertSessionHasNoErrors();
    expect(Reservation::count())->toBe(2);
    $this->post('/reservation/store', [...$data, 'numberNight' => 61])->assertSessionHasErrors('numberNight');
    $this->post('/reservation/store', [...$data, 'phoneNumber' => '-------'])->assertSessionHasErrors('phoneNumber');
    $this->post('/reservation/store', [...$data, 'dateReservation' => now()->subDay()->toDateString()])->assertSessionHasErrors('dateReservation');
    $trip->update(['is_active' => false]);
    $this->post('/reservation/store', $data)->assertSessionHasErrors('trip_id');
    $this->get('/reservation?trip='.$trip->id)->assertNotFound();
});

it('preserves historical bookings when a trip is archived', function () {
    $trip = featureTrip();
    $user = User::factory()->create();
    $booking = Reservation::create([...bookingData(), 'trip_id' => $trip->id, 'user_id' => $user->id]);
    $trip->delete();
    $this->actingAs($user)->get('/reservation/'.$booking->id)->assertOk()->assertSee($trip->title);
    $this->get('/reservation/'.$booking->id.'/edit')->assertOk()->assertSee($trip->title);
    $this->put('/reservation/'.$booking->id.'/update', [...bookingData(), 'trip_id' => $trip->id])->assertSessionHasNoErrors();
});

it('supports confirmation and owner cancellation without reopening cancelled bookings', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->create(['isAdmin' => 1]);
    $booking = Reservation::create([...bookingData(), 'user_id' => $owner->id]);
    $this->actingAs($admin)->put('/admin/reservations/'.$booking->id.'/status', ['status' => 'confirmed'])->assertSessionHasNoErrors();
    expect($booking->fresh()->status)->toBe('confirmed');
    $this->get('/admin/reservations?status=confirmed')->assertOk()->assertSee($booking->fname);
    $this->actingAs(User::factory()->create())->post('/reservation/'.$booking->id.'/cancel')->assertNotFound();
    $this->actingAs($owner)->post('/reservation/'.$booking->id.'/cancel')->assertRedirect('/reservation/'.$booking->id);
    expect($booking->fresh()->status)->toBe('cancelled');
    $this->get('/reservation/'.$booking->id.'/edit')->assertForbidden();
    $this->put('/reservation/'.$booking->id.'/update', bookingData())->assertForbidden();
    $this->actingAs($admin)->put('/admin/reservations/'.$booking->id.'/status', ['status' => 'confirmed'])->assertSessionHasErrors('status');
});

it('requires a new confirmation after editing a confirmed booking', function () {
    $owner = User::factory()->create();
    $data = bookingData();
    $booking = Reservation::create([...$data, 'user_id' => $owner->id, 'status' => 'confirmed']);
    $this->actingAs($owner)->put('/reservation/'.$booking->id.'/update', [...$data, 'numberNight' => 8, 'status' => 'confirmed'])->assertSessionHasNoErrors();
    expect($booking->fresh()->status)->toBe('pending');
});

it('publishes edits and deletes a users own review', function () {
    $user = User::factory()->create();
    $this->post('/reviews/add', ['rating' => 5, 'body' => 'A wonderful safari experience.'])->assertRedirect('/login');
    $this->actingAs($user)->post('/reviews/add', ['rating' => 5, 'body' => 'A wonderful safari experience.'])->assertRedirect('/reviews');
    $review = Review::firstOrFail();
    $this->get('/reviews')->assertOk()->assertSee('A wonderful safari experience.');
    $this->get('/')->assertOk()->assertSee('A wonderful safari experience.');
    $this->post('/reviews/add', ['rating' => 5, 'body' => 'Another wonderful review.'])->assertStatus(409);
    $this->put('/reviews/modify', ['rating' => 4, 'body' => 'Updated: a great safari experience.'])->assertRedirect('/reviews');
    expect($review->fresh()->rating)->toBe(4);
    $this->delete('/reviews/'.$review->id)->assertRedirect();
    $this->assertDatabaseMissing('reviews', ['id' => $review->id]);
});

it('enforces review ownership validates input and escapes stored review HTML', function () {
    $owner = User::factory()->create();
    $this->actingAs($owner)->post('/reviews/add', ['rating' => 6, 'body' => 'Short'])->assertSessionHasErrors(['rating', 'body']);
    $review = Review::create(['user_id' => $owner->id, 'rating' => 5, 'body' => '<script>alert("xss")</script> Great trip.']);
    $this->get('/reviews')->assertOk()->assertDontSee('<script>alert("xss")</script>', false)->assertSee('&lt;script&gt;', false);
    $this->actingAs(User::factory()->create())->delete('/reviews/'.$review->id)->assertForbidden();
    $this->put('/reviews/modify', ['rating' => 1, 'body' => 'Trying to edit another review.', 'user_id' => $owner->id])->assertNotFound();
    $this->actingAs(User::factory()->create(['isAdmin' => 1]))->get('/admin/reviews')->assertOk();
    $this->delete('/reviews/'.$review->id)->assertRedirect();
});

it('stores contact submissions locally and exposes them only to administrators', function () {
    $data = ['name' => 'Traveler', 'email' => 'contact@example.test', 'subject' => 'Safari question', 'message' => 'Can you help plan our safari?'];
    $this->post('/contactUs', $data)->assertRedirect('/contactUs')->assertSessionHas('success');
    $message = ContactMessage::firstOrFail();
    $this->assertDatabaseHas('contact_messages', $data);
    $this->get('/admin/messages')->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->get('/admin/messages/'.$message->id)->assertRedirect('/');
    $this->actingAs(User::factory()->create(['isAdmin' => 1]))->get('/admin/messages')->assertOk()->assertSee('Safari question');
    $this->get('/admin/messages')->assertSee($data['message'])->assertSee('Read message')->assertSee(route('admin.messages.show', $message));
    $this->get('/admin/dashboard')->assertOk()->assertSee('Recent messages')->assertSee($data['subject'])->assertSee($data['message'])->assertSee(route('admin.messages.show', $message));
    $this->get('/admin/messages/'.$message->id)->assertOk()->assertSee($data['message']);
    $this->put('/admin/messages/'.$message->id, ['resolved' => 1])->assertSessionHasNoErrors();
    expect($message->fresh()->resolved_at)->not->toBeNull();
    $this->put('/admin/messages/'.$message->id, ['resolved' => 0])->assertSessionHasNoErrors();
    expect($message->fresh()->resolved_at)->toBeNull();
    $this->post('/contactUs', [...$data, 'email' => 'bad', 'website' => 'javascript:alert(1)'])->assertSessionHasErrors(['email', 'website']);
});

it('manages trip creation updates visibility and archival', function () {
    $this->actingAs(User::factory()->create(['isAdmin' => 1]));
    $this->get('/admin/trips/create')->assertOk()->assertSee('Add trip');
    $data = ['title' => 'New mountain adventure', 'category' => 'trekking', 'description' => 'A carefully planned guided mountain adventure.', 'duration_nights' => 6, 'is_active' => 1];
    $this->post('/admin/trips', $data)->assertSessionHasNoErrors()->assertRedirect('/admin/trips');
    $trip = Trip::firstOrFail();
    $this->get('/admin/trips/'.$trip->id.'/edit')->assertOk()->assertSee($trip->title);
    $this->put('/admin/trips/'.$trip->id, [...$data, 'title' => 'Updated adventure', 'is_active' => 0])->assertSessionHasNoErrors();
    $this->get('/trips/'.$trip->slug)->assertNotFound();
    $this->put('/admin/trips/'.$trip->id, [...$data, 'category' => 'invalid'])->assertSessionHasErrors('category');
    $this->delete('/admin/trips/'.$trip->id)->assertRedirect('/admin/trips');
    $this->assertSoftDeleted('trips', ['id' => $trip->id]);
    $this->post('/admin/trips/'.$trip->id.'/restore')->assertRedirect('/admin/trips');
    expect($trip->fresh()->deleted_at)->toBeNull();
    expect($trip->fresh()->is_active)->toBeFalse();
});

it('updates user roles prevents self lockout and deletes associated data', function () {
    $admin = User::factory()->create(['isAdmin' => 1]);
    $user = User::factory()->create();
    $booking = Reservation::create([...bookingData(), 'user_id' => $user->id]);
    Review::create(['user_id' => $user->id, 'rating' => 4, 'body' => 'A memorable trip with the team.']);
    $this->actingAs($admin)->get('/admin/users/'.$user->id.'/edit')->assertOk();
    $this->put('/admin/users/'.$user->id, ['name' => 'New name', 'email' => $user->email, 'isAdmin' => 1])->assertSessionHasNoErrors();
    expect($user->fresh()->isAdmin)->toBe(1);
    $this->put('/admin/users/'.$admin->id, ['name' => $admin->name, 'email' => $admin->email, 'isAdmin' => 0])->assertSessionHasErrors('isAdmin');
    $this->delete('/admin/users/'.$admin->id)->assertSessionHasErrors('user');
    $this->delete('/admin/users/'.$user->id)->assertRedirect('/admin/users');
    $this->assertDatabaseMissing('users', ['id' => $user->id]);
    $this->assertDatabaseMissing('reservations', ['id' => $booking->id]);
    $this->assertDatabaseMissing('reviews', ['user_id' => $user->id]);
});

it('blocks ordinary users from every administrative action', function () {
    $trip = featureTrip();
    $user = User::factory()->create();
    $booking = Reservation::create([...bookingData(), 'user_id' => $user->id]);
    $message = ContactMessage::create(['name' => 'Traveler', 'email' => 'visitor@example.test', 'subject' => 'A question', 'message' => 'Help us choose a trip.']);
    $this->actingAs($user);
    foreach (['/admin/trips/create', '/admin/trips/'.$trip->id.'/edit', '/admin/reservations', '/admin/users/'.$user->id.'/edit', '/admin/messages', '/admin/reviews'] as $url) {
        $this->get($url)->assertRedirect('/');
    }
    $this->post('/admin/trips', [])->assertRedirect('/');
    $this->put('/admin/trips/'.$trip->id, [])->assertRedirect('/');
    $this->delete('/admin/trips/'.$trip->id)->assertRedirect('/');
    $this->put('/admin/users/'.$user->id, [])->assertRedirect('/');
    $this->delete('/admin/users/'.$user->id)->assertRedirect('/');
    $this->put('/admin/reservations/'.$booking->id.'/status', [])->assertRedirect('/');
    $this->put('/admin/messages/'.$message->id, [])->assertRedirect('/');
});

it('edits a profile and requires the current password for sensitive changes', function () {
    $user = User::factory()->create(['password' => Hash::make('original-password')]);
    $this->actingAs($user)->put('/user/profile', ['name' => 'Updated name', 'email' => $user->email, 'isAdmin' => 1])->assertSessionHasNoErrors();
    expect($user->fresh()->name)->toBe('Updated name');
    expect($user->fresh()->isAdmin)->toBe(0);
    $this->put('/user/profile', ['name' => $user->name, 'email' => 'new@example.test'])->assertSessionHasErrors('current_password');
    $this->put('/user/profile', ['name' => $user->name, 'email' => 'new@example.test', 'password' => 'replacement-password', 'password_confirmation' => 'replacement-password', 'current_password' => 'original-password'])->assertSessionHasNoErrors();
    expect($user->fresh()->email)->toBe('new@example.test');
    expect(Hash::check('replacement-password', $user->fresh()->password))->toBeTrue();
});

it('sends a reset notification and accepts its one use token', function () {
    Notification::fake();
    $user = User::factory()->create();
    $this->get('/forgot-password')->assertOk();
    $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('success');
    Notification::assertSentTo($user, ResetPassword::class);
    $token = null;
    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use (&$token) {
        $token = $notification->token;

        return true;
    });
    $this->get('/reset-password/'.$token.'?email='.urlencode($user->email))->assertOk();
    $data = ['token' => $token, 'email' => $user->email, 'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password'];
    $this->post('/reset-password', $data)->assertRedirect('/login');
    expect(Hash::check('new-secure-password', $user->fresh()->password))->toBeTrue();
    $this->post('/reset-password', $data)->assertSessionHasErrors('email');
});

it('rejects invalid reset tokens and conceals unknown reset emails', function () {
    Notification::fake();
    $user = User::factory()->create();
    $this->post('/reset-password', ['token' => 'invalid', 'email' => $user->email, 'password' => 'new-secure-password', 'password_confirmation' => 'new-secure-password'])->assertSessionHasErrors('email');
    $this->post('/forgot-password', ['email' => 'unknown@example.test'])->assertSessionHas('success');
    Notification::assertNothingSent();
});

it('returns to the originally requested page after login', function () {
    $user = User::factory()->create(['password' => Hash::make('test-password')]);
    $this->get('/reservation?trip=1')->assertRedirect('/login');
    $this->post('/login', ['emailUser' => $user->email, 'passUser' => 'test-password'])->assertRedirect('/reservation?trip=1');
});

it('rejects state changes without a CSRF token', function () {
    $this->app->detectEnvironment(fn () => 'local');
    $this->post('/register/user', [])->assertStatus(419);
    $this->post('/contactUs', [])->assertStatus(419);
});

it('creates the first administrator through the interactive CLI', function () {
    $this->artisan('admin:create', ['email' => 'owner@example.test', '--name' => 'Site Owner'])
        ->expectsQuestion('Password', 'a-strong-local-password')
        ->expectsQuestion('Confirm password', 'a-strong-local-password')
        ->expectsOutput('Administrator created. Log in through /login.')
        ->assertExitCode(0);
    $admin = User::where('email', 'owner@example.test')->firstOrFail();
    expect($admin->isAdmin)->toBe(1);
    expect(Hash::check('a-strong-local-password', $admin->password))->toBeTrue();
});

it('does not flash custom password fields after registration validation fails', function () {
    $this->from('/register')->post('/register/user', [
        'nameUser' => '', 'emailUser' => 'bad', 'passUser' => 'secret-input', 'passUser_confirmation' => 'mismatched-input',
    ])->assertRedirect('/register')->assertSessionHasErrors(['nameUser', 'emailUser', 'passUser'])
        ->assertSessionMissing('_old_input.passUser')->assertSessionMissing('_old_input.passUser_confirmation');
});

it('invalidates older database sessions when the profile password changes', function () {
    config(['session.driver' => 'database']);
    $user = User::factory()->create(['password' => Hash::make('original-password')]);
    \Illuminate\Support\Facades\DB::table('sessions')->insert([
        'id' => 'other-browser-session', 'user_id' => $user->id,
        'payload' => base64_encode(serialize([])), 'last_activity' => time(),
    ]);
    $this->actingAs($user)->put('/user/profile', [
        'name' => $user->name, 'email' => $user->email, 'password' => 'replacement-password',
        'password_confirmation' => 'replacement-password', 'current_password' => 'original-password',
    ])->assertSessionHasNoErrors();
    $this->assertDatabaseMissing('sessions', ['id' => 'other-browser-session']);
});

it('rejects expired reset tokens', function () {
    $user = User::factory()->create();
    $token = Password::createToken($user);
    \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $user->email)->update(['created_at' => now()->subHours(2)]);
    $this->post('/reset-password', [
        'token' => $token, 'email' => $user->email, 'password' => 'replacement-password', 'password_confirmation' => 'replacement-password',
    ])->assertSessionHasErrors('email');
    expect(Hash::check('replacement-password', $user->fresh()->password))->toBeFalse();
});

it('requires the current password to change an administrators email or password', function () {
    $admin = User::factory()->create(['isAdmin' => 1, 'password' => Hash::make('original-password')]);
    $this->actingAs($admin)->put('/admin/account', ['name' => $admin->name, 'email' => 'different@example.test'])
        ->assertSessionHasErrors('current_password');
    $this->put('/admin/account', [
        'name' => $admin->name, 'email' => $admin->email, 'password' => 'replacement-password', 'password_confirmation' => 'replacement-password',
    ])->assertSessionHasErrors('current_password');
    $this->put('/admin/account', [
        'name' => $admin->name, 'email' => 'different@example.test', 'password' => 'replacement-password',
        'password_confirmation' => 'replacement-password', 'current_password' => 'original-password',
    ])->assertSessionHasNoErrors();
    expect($admin->fresh()->email)->toBe('different@example.test');
});

it('paginates the catalog reviews profile reservations and admin lists', function () {
    $user = User::factory()->create(['isAdmin' => 1]);
    for ($i = 1; $i <= 16; $i++) {
        featureTrip(['title' => sprintf('Trip %02d', $i)]);
        $reviewer = User::factory()->create();
        Review::create(['user_id' => $reviewer->id, 'rating' => 5, 'body' => 'Review number '.$i.' of our trip.']);
        Reservation::create([...bookingData(), 'user_id' => $user->id]);
    }
    $this->get('/services?page=2')->assertOk()->assertSee('Trip 10');
    $this->get('/reviews?page=2')->assertOk()->assertSee('Review number 1 of our trip.');
    $this->actingAs($user)->get('/user/profile?page=2')->assertOk();
    $this->get('/admin/users?page=2')->assertOk();
    $this->get('/admin/trips?page=2')->assertOk();
    $this->get('/admin/reservations?page=2')->assertOk();
});
