<?php

use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

function bookingData(): array
{
    return [
        'trip_id' => \App\Models\Trip::firstOrCreate(['slug' => 'test-trip'], ['title' => 'Test Safari', 'category' => 'safaris', 'description' => 'A safari trip used by the integration tests.', 'duration_nights' => 5])->id,
        'fname' => 'Test', 'lname' => 'Traveler', 'countryOfResidence' => 'Morocco',
        'phoneNumber' => '1234567890', 'email' => 'traveler@example.test',
        'dateReservation' => now()->addMonth()->toDateString(),
        'numberNight' => 5, 'numberOfAdults' => 2, 'numberOfChilds' => 0,
    ];
}

it('renders public pages', function (string $url) {
    $this->get($url)->assertOk();
})->with(['/', '/aboutUs', '/services', '/services/safaris', '/services/trekking', '/services/beach', '/contactUs', '/reviews', '/login', '/register']);

it('registers with POST and hashes the password', function () {
    $this->post('/register/user', [
        'nameUser' => 'Test Traveler', 'emailUser' => 'test@example.test',
        'passUser' => 'test-password', 'passUser_confirmation' => 'test-password',
    ])->assertRedirect('/login');
    $user = User::where('email', 'test@example.test')->firstOrFail();
    expect(Hash::check('test-password', $user->password))->toBeTrue();
    expect($user->isAdmin)->toBe(0);
    $this->get('/register/user')->assertStatus(405);
});

it('logs in and logs out', function () {
    $user = User::factory()->create(['password' => Hash::make('test-password')]);
    $this->post('/login', ['emailUser' => $user->email, 'passUser' => 'test-password'])->assertRedirect('/');
    $this->assertAuthenticatedAs($user);
    $this->post('/logout')->assertRedirect('/login');
    $this->assertGuest();
});

it('redirects guests away from protected routes', function (string $url) {
    $this->get($url)->assertRedirect('/login');
})->with(['/reservation', '/reservation/1', '/reservation/1/edit', '/user/profile', '/admin/dashboard', '/admin/account']);

it('renders the current users profile', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get('/user/profile')->assertOk()->assertSee($user->email);
});

it('creates and updates a booking without an optional referral', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->post('/reservation/store', bookingData())->assertSessionHasNoErrors()->assertRedirect();
    $booking = Reservation::firstOrFail();
    expect($booking->user_id)->toBe($user->id);
    $this->get('/reservation/'.$booking->id)->assertOk()->assertSee('Test')->assertDontSee('Delete Reservation');
    $this->get('/reservation/'.$booking->id.'/edit')->assertOk();
    $this->put('/reservation/'.$booking->id.'/update', [...bookingData(), 'numberNight' => 7, 'user_id' => 999])
        ->assertSessionHasNoErrors()->assertRedirect();
    expect($booking->fresh()->numberNight)->toBe(7);
    expect($booking->fresh()->user_id)->toBe($user->id);
    $this->put('/reservation/'.$booking->id.'/update', [...bookingData(), 'numberNight' => -1])
        ->assertSessionHasErrors('numberNight');
    expect($booking->fresh()->numberNight)->toBe(7);
});

it('blocks access to other travelers bookings', function () {
    $owner = User::factory()->create();
    $booking = Reservation::create([...bookingData(), 'user_id' => $owner->id]);
    $this->actingAs(User::factory()->create());
    $this->get('/reservation/'.$booking->id)->assertNotFound();
    $this->get('/reservation/'.$booking->id.'/edit')->assertNotFound();
    $this->put('/reservation/'.$booking->id.'/update', bookingData())->assertNotFound();
    $this->delete('/reservation/'.$booking->id.'/delete')->assertRedirect('/');
    $this->assertDatabaseHas('reservations', ['id' => $booking->id]);
});

it('handles missing bookings and guest deletion', function () {
    $this->delete('/reservation/999/delete')->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->get('/reservation/999')->assertNotFound();
});

it('renders admin pages and allows admins to manage bookings and accounts', function () {
    $admin = User::factory()->create(['isAdmin' => 1]);
    $this->actingAs($admin);
    foreach (['/admin/dashboard', '/admin/users', '/admin/trips', '/admin/account', '/admin/account/add'] as $url) {
        $this->get($url)->assertOk();
    }
    $this->put('/admin/account', ['name' => 'Updated Admin', 'email' => $admin->email, 'password' => ''])
        ->assertSessionHasNoErrors()->assertRedirect('/admin/account');
    expect($admin->fresh()->name)->toBe('Updated Admin');
    $this->post('/admin/account/add', [
        'name' => 'New Admin', 'email' => 'admin@example.test',
        'password' => 'test-password', 'password_confirmation' => 'test-password',
    ])->assertSessionHasNoErrors()->assertRedirect('/admin/users');
    expect(User::where('email', 'admin@example.test')->firstOrFail()->isAdmin)->toBe(1);
    $owner = User::factory()->create();
    $booking = Reservation::create([...bookingData(), 'user_id' => $owner->id]);
    $this->get('/reservation/'.$booking->id)->assertOk()->assertSee('Delete Reservation');
    $this->delete('/reservation/'.$booking->id.'/delete')->assertRedirect('/reservation');
    $this->assertDatabaseMissing('reservations', ['id' => $booking->id]);
});

it('denies admin changes from ordinary users', function () {
    $this->actingAs(User::factory()->create());
    $this->get('/admin/users')->assertRedirect('/');
    $this->post('/admin/account/add', [])->assertRedirect('/');
    $this->put('/admin/account', [])->assertRedirect('/');
});
