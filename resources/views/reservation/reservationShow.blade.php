@extends('layout.public')
@section('title', 'Reservation #'.$reservation->id.' | MyTravel')
@section('content')
<h1>Reservation Details</h1><p class="my-3">Reservation #{{ $reservation->id }} · <strong>{{ ucfirst($reservation->status) }}</strong></p>
<div class="table-responsive"><table class="table table-bordered"><tbody>
<tr><th>Trip</th><td>{{ $reservation->trip?->title ?? 'Custom trip' }}</td></tr>
@foreach(['fname' => 'First name', 'lname' => 'Last name', 'countryOfResidence' => 'Country of residence', 'phoneNumber' => 'Phone number', 'email' => 'Email', 'dateReservation' => 'Arrival date', 'numberNight' => 'Nights', 'numberOfAdults' => 'Adults', 'numberOfChilds' => 'Children', 'howdiduknowaboutus' => 'How you heard about us'] as $field => $label)
<tr><th>{{ $label }}</th><td>{{ $reservation->$field ?? '—' }}</td></tr>
@endforeach
</tbody></table></div>
@if($reservation->status === 'pending')<p class="mb-3">Your request is pending. Our team will contact you to confirm availability and your quote.</p>@endif
<div class="action-row">
@if($reservation->status !== 'cancelled')
<a class="btn btn-primary" href="{{ route('editreservationUser', $reservation->id) }}">Update Reservation</a>
<form method="POST" action="{{ route('reservation.cancel', $reservation->id) }}" onsubmit="return confirm('Cancel this reservation?')">@csrf<button class="btn btn-outline-danger">Cancel reservation</button></form>
@endif
@if(auth()->user()->isAdmin === 1)
<form action="{{ route('deletereservationUser', $reservation->id) }}" method="POST" onsubmit="return confirm('Permanently delete this reservation?')">@csrf @method('DELETE')<button class="btn btn-danger">Delete Reservation</button></form>
<a href="{{ route('admin.reservations') }}">All reservations</a>
@else
<a href="{{ route('userprofile') }}">My reservations</a>
@endif
</div>
@if(auth()->user()->isAdmin === 1 && $reservation->status !== 'cancelled')
<form method="POST" action="{{ route('admin.reservations.status', $reservation) }}" class="mt-4">@csrf @method('PUT')
<label for="status">Reservation status</label><select class="form-control" id="status" name="status"><option value="confirmed">Confirmed</option><option value="cancelled">Cancelled</option></select><button class="btn btn-primary mt-3">Save status</button>
</form>
@endif
@endsection
