@extends('layout.public')
@section('title', 'Update reservation | MyTravel')
@section('content')
<h1>Update reservation #{{ $reservation->id }}</h1>
<form action="{{ route('updatereservationUser', $reservation->id) }}" method="POST">@csrf @method('PUT')
@include('reservation.fields', ['selectedTrip' => null])
<div class="action-row mt-4"><button class="btn btn-primary" type="submit">Submit Reservation</button><a href="{{ route('ShowreservationUser', $reservation->id) }}">Back to details</a></div>
</form>
@endsection
