@extends('layout.public')
@section('title', $trip->title.' | MyTravel')
@section('content')
<a href="{{ route('servicesUser') }}">← All trips</a>
<h1 class="my-3">{{ $trip->title }}</h1>
<p>{{ \App\Models\Trip::CATEGORIES[$trip->category] }} · {{ $trip->duration_nights }} nights</p>
<p class="my-4 review-body">{{ $trip->description }}</p>
<p class="mb-4">Reservations are requests. Our team will confirm availability, itinerary and price before your trip is confirmed.</p>
<a class="btn btn-primary" href="{{ route('reservationUser', ['trip' => $trip->id]) }}">Request this trip</a>
<a class="btn btn-outline-primary" href="{{ route('contactUsUser') }}">Ask a question</a>
@endsection
