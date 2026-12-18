@extends('layout.public')
@section('title', 'Contact us | MyTravel')
@section('content')
<h1>Contact our team</h1>
<p class="my-3">Questions about an itinerary or an existing reservation? Send us a message and include your reservation number if you have one.</p>
<form action="{{ route('contact.store') }}" method="POST" style="max-width:760px">
@csrf
<label for="name">Your name</label><input class="form-control" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" maxlength="255" required>
<label for="email">Your email</label><input class="form-control" id="email" name="email" type="email" value="{{ old('email', auth()->user()?->email) }}" maxlength="255" required>
<label for="subject">Subject</label><input class="form-control" id="subject" name="subject" value="{{ old('subject') }}" maxlength="255" required>
<label for="website">Website (optional)</label><input class="form-control" id="website" name="website" type="url" value="{{ old('website') }}" maxlength="255" placeholder="https://">
<label for="message">Message</label><textarea class="form-control" id="message" name="message" minlength="10" maxlength="10000" required>{{ old('message') }}</textarea>
<button class="btn btn-primary mt-4" type="submit">Send message</button>
</form>
@endsection
