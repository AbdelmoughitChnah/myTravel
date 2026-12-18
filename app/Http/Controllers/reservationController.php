<?php

namespace App\Http\Controllers;

use App\Models\reservation;
use App\Models\Trip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class reservationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['trip' => 'nullable|integer']);
        $selectedTrip = $request->filled('trip') ? Trip::where('is_active', true)->findOrFail($request->input('trip')) : null;

        return view('reservation.reservation', [
            'trips' => Trip::where('is_active', true)->orderBy('title')->get(),
            'selectedTrip' => $selectedTrip,
        ]);
    }

    private function validatedReservation(Request $request, ?reservation $reservation = null): array
    {
        return $request->validate([
            'trip_id' => ['required', 'integer', Rule::exists('trips', 'id')->where(function ($query) use ($reservation) {
                $query->where(function ($query) use ($reservation) {
                    $query->where('is_active', true)->whereNull('deleted_at');
                    if ($reservation?->trip_id) {
                        $query->orWhere('id', $reservation->trip_id);
                    }
                });
            })],
            'fname' => 'required|string|min:3|max:255',
            'lname' => 'required|string|min:3|max:255',
            'countryOfResidence' => 'required|string|min:3|max:255',
            'phoneNumber' => ['required', 'string', 'max:25', 'regex:/^(?=(?:\D*\d){7,15}\D*$)\+?[0-9 ()-]+$/'],
            'email' => ['required', 'email', 'max:255'],
            'dateReservation' => 'required|date|after:today',
            'numberNight' => 'required|integer|between:1,60',
            'numberOfAdults' => 'required|integer|between:1,30',
            'numberOfChilds' => 'required|integer|between:0,30',
            'howdiduknowaboutus' => 'nullable|string|max:255',
        ]);
    }

    private function accessibleReservation($id): reservation
    {
        $query = reservation::query();
        if (Auth::user()->isAdmin !== 1) {
            $query->where('user_id', Auth::id());
        }

        return $query->findOrFail($id);
    }

    public function reservationStore(Request $request)
    {
        $reservation = reservation::create([
            ...$this->validatedReservation($request),
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('ShowreservationUser', $reservation->id)
            ->with('success', 'Your reservation has been added successfully.');
    }

    public function reservationShow($id)
    {
        return view('reservation.reservationShow', ['reservation' => $this->accessibleReservation($id)]);
    }

    public function editreservation($id)
    {
        $reservation = $this->accessibleReservation($id);
        abort_if($reservation->status === 'cancelled', 403, 'Cancelled reservations cannot be edited.');

        return view('reservation.reservationupdate', [
            'reservation' => $reservation,
            'trips' => Trip::withTrashed()->where(function ($query) use ($reservation) {
                $query->where('is_active', true)->whereNull('deleted_at')->orWhere('id', $reservation->trip_id);
            })->orderBy('title')->get(),
        ]);
    }

    public function updatereservation(Request $request, $id)
    {
        $reservation = $this->accessibleReservation($id);
        abort_if($reservation->status === 'cancelled', 403, 'Cancelled reservations cannot be edited.');
        $reservation->update([...$this->validatedReservation($request, $reservation), 'status' => 'pending']);

        return redirect()->route('ShowreservationUser', $reservation->id)
            ->with('success', 'Reservation updated successfully');
    }

    public function destroyreservation($id)
    {
        reservation::findOrFail($id)->delete();

        return redirect()->route('reservationUser')->with('success', 'Reservation deleted successfully');
    }

    public function cancel($id)
    {
        $reservation = $this->accessibleReservation($id);
        $reservation->update(['status' => 'cancelled']);

        return redirect()->route('ShowreservationUser', $reservation->id)->with('success', 'Reservation cancelled.');
    }
}
