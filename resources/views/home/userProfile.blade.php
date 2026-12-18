@extends('layout.public')
@section('title', 'My account | MyTravel')
@section('content')
<h1>My account</h1>
<form action="{{ route('profile.update') }}" method="POST" class="mb-5" style="max-width:760px">
@csrf @method('PUT')
<label for="name">Name</label><input id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" maxlength="255" required>
<label for="email">Email</label><input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" maxlength="255" required>
<label for="password">New password (optional)</label><input id="password" name="password" type="password" class="form-control" autocomplete="new-password" minlength="8">
<label for="password_confirmation">Confirm new password</label><input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
<label for="current_password">Current password (required to change email or password)</label><input id="current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
<button type="submit" class="btn btn-primary mt-3">Save profile</button>
</form>
<div class="action-row mb-3"><h2>My reservations</h2><a class="btn btn-primary" href="{{ route('reservationUser') }}">New reservation</a></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Reservation</th><th>Trip</th><th>Date</th><th>Status</th><th>Details</th></tr></thead><tbody>
@forelse($reservations as $reservation)
<tr><td>#{{ $reservation->id }}</td><td>{{ $reservation->trip?->title ?? 'Custom trip' }}</td><td>{{ $reservation->dateReservation }}</td><td>{{ ucfirst($reservation->status) }}</td><td><a href="{{ route('ShowreservationUser', $reservation->id) }}">View reservation #{{ $reservation->id }}</a></td></tr>
@empty
<tr><td colspan="5">No reservations yet.</td></tr>
@endforelse
</tbody></table></div>
{{ $reservations->links() }}
@endsection
