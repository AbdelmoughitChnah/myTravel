@extends('layout.admin')
@section('content')
<h1>Reservations</h1>
<form method="GET" class="my-3"><label for="status">Filter by status</label><select class="form-control" id="status" name="status"><option value="">All statuses</option>@foreach(['pending','confirmed','cancelled'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>@endforeach</select><button class="btn btn-primary mt-2">Filter</button></form>
<div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Trip</th><th>Date</th><th>Status</th><th>Details</th></tr></thead><tbody>
@forelse($reservations as $reservation)
<tr><td>{{ $reservation->fname }} {{ $reservation->lname }}</td><td>{{ $reservation->trip?->title ?? 'Custom trip' }}</td><td>{{ $reservation->dateReservation }}</td><td>{{ ucfirst($reservation->status) }}</td><td><a href="{{ route('ShowreservationUser', $reservation->id) }}">View reservation</a></td></tr>
@empty<tr><td colspan="5">No reservations found.</td></tr>@endforelse
</tbody></table></div>{{ $reservations->links() }}
@endsection
