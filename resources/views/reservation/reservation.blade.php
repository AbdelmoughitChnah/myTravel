@extends('layout.public')
@section('title', 'Request a reservation | MyTravel')
@section('content')
<h1>Request a reservation</h1>
<p class="my-3">Choose your trip and travel dates. Our team will confirm availability and provide a quote.</p>
@if($trips->isEmpty())
<p>No trips are available for reservation right now. <a href="{{ route('contactUsUser') }}">Contact us</a> to discuss your plans.</p>
@else
<form action="{{ route('storereservationUser') }}" method="POST">@csrf
@include('reservation.fields', ['reservation' => null])
<button class="btn btn-primary mt-4" type="submit">Submit Reservation</button>
</form>
@endif
@endsection
