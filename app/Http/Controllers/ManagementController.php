<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\reservation;
use App\Models\Review;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ManagementController extends Controller
{
    public function dashboard()
    {
        return view('adminDashboard.index', [
            'counts' => [
                'Travelers' => User::where('isAdmin', 0)->count(),
                'Active trips' => Trip::where('is_active', true)->count(),
                'Pending reservations' => reservation::where('status', 'pending')->count(),
                'Open messages' => ContactMessage::whereNull('resolved_at')->count(),
            ],
            'recent' => reservation::with('trip')->latest('id')->take(5)->get(),
            'recentMessages' => ContactMessage::latest('id')->take(5)->get(),
        ]);
    }

    public function trips()
    {
        return view('adminDashboard.trips', ['trips' => Trip::withTrashed()->orderBy('title')->paginate(15)]);
    }

    public function tripForm(?Trip $trip = null)
    {
        return view('adminDashboard.tripform', ['trip' => $trip ?? new Trip(['duration_nights' => 5, 'is_active' => true])]);
    }

    public function saveTrip(Request $request, ?Trip $trip = null)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['required', Rule::in(array_keys(Trip::CATEGORIES))],
            'description' => 'required|string|min:20|max:10000',
            'duration_nights' => 'required|integer|between:1,60',
            'is_active' => 'required|boolean',
        ]);
        if ($trip) {
            $trip->update($data);
        } else {
            $data['slug'] = (Str::slug($data['title']) ?: 'trip').'-'.Str::lower(Str::random(8));
            Trip::create($data);
        }

        return redirect()->route('tripsAdmin')->with('success', 'Trip saved.');
    }

    public function archiveTrip(Trip $trip)
    {
        $trip->delete();

        return redirect()->route('tripsAdmin')->with('success', 'Trip archived. Existing reservations have been preserved.');
    }

    public function restoreTrip(Trip $trip)
    {
        $trip->restore();
        $trip->update(['is_active' => false]);

        return redirect()->route('tripsAdmin')->with('success', 'Trip restored as hidden. Edit it to make it available again.');
    }

    public function reservations(Request $request)
    {
        $data = $request->validate(['status' => ['nullable', Rule::in(['pending', 'confirmed', 'cancelled'])]]);
        $query = reservation::with(['trip', 'user'])->latest('id');
        if (! empty($data['status'])) {
            $query->where('status', $data['status']);
        }

        return view('adminDashboard.admintrips', ['reservations' => $query->paginate(15)->withQueryString()]);
    }

    public function status(Request $request, reservation $reservation)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['confirmed', 'cancelled'])]]);
        DB::transaction(function () use ($reservation, $data) {
            $booking = reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();
            if ($booking->status === 'cancelled') {
                throw ValidationException::withMessages(['status' => 'A cancelled reservation cannot be reopened.']);
            }
            $booking->update($data);
        });

        return back()->with('success', 'Reservation status updated.');
    }

    public function users()
    {
        return view('adminDashboard.adminUsers', ['users' => User::orderBy('name')->paginate(15)]);
    }

    public function userForm(User $user)
    {
        return view('adminDashboard.userform', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'isAdmin' => 'required|boolean',
        ]);
        DB::transaction(function () use ($request, $user, $data) {
            $admins = User::where('isAdmin', 1)->lockForUpdate()->get();
            if (! (int) $data['isAdmin'] && ($request->user()->id === $user->id || ($user->isAdmin === 1 && $admins->count() <= 1))) {
                throw ValidationException::withMessages(['isAdmin' => 'You cannot remove your own administrator access or the last administrator.']);
            }
            if ($data['email'] !== $user->email) {
                DB::table('password_reset_tokens')->where('email', $user->email)->delete();
                $user->email_verified_at = null;
            }
            $user->update($data);
        });

        return redirect()->route('usersAdmin')->with('success', 'User updated.');
    }

    public function deleteUser(Request $request, User $user)
    {
        DB::transaction(function () use ($request, $user) {
            $admins = User::where('isAdmin', 1)->lockForUpdate()->get();
            if ($request->user()->id === $user->id || ($user->isAdmin === 1 && $admins->count() <= 1)) {
                throw ValidationException::withMessages(['user' => 'You cannot delete your own account or the last administrator.']);
            }
            $user->delete();
            DB::table('sessions')->where('user_id', $user->id)->delete();
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        });

        return redirect()->route('usersAdmin')->with('success', 'User and associated reservations and reviews deleted.');
    }

    public function messages()
    {
        return view('adminDashboard.messages', ['messages' => ContactMessage::orderByRaw('resolved_at IS NOT NULL')->latest('id')->paginate(15)]);
    }

    public function message(ContactMessage $message)
    {
        return view('adminDashboard.message', compact('message'));
    }

    public function resolveMessage(Request $request, ContactMessage $message)
    {
        $request->validate(['resolved' => 'required|boolean']);
        $message->update(['resolved_at' => $request->boolean('resolved') ? now() : null]);

        return back()->with('success', 'Message status updated.');
    }

    public function reviews()
    {
        return view('adminDashboard.reviews', ['reviews' => Review::with('user')->latest('id')->paginate(15)]);
    }
}
