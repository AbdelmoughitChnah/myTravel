@extends('layout.public')
@section('title', 'Reset password | MyTravel')
@section('content')
<div style="max-width:540px;margin:auto"><h1>Forgot your password?</h1><p class="my-3">Enter your account email to request a reset link.</p>
<form action="{{ route('password.email') }}" method="POST">@csrf
<label for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email') }}" required>
<button class="btn btn-primary mt-4" type="submit">Send reset link</button>
</form><p class="mt-3"><a href="{{ route('login') }}">Back to login</a></p></div>
@endsection
