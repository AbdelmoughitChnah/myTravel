@extends('layout.public')
@section('title', 'Choose a new password | MyTravel')
@section('content')
<div style="max-width:540px;margin:auto"><h1>Choose a new password</h1>
<form action="{{ route('password.update') }}" method="POST">@csrf
<input type="hidden" name="token" value="{{ $token }}">
<label for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email', $email) }}" required>
<label for="password">New password</label><input class="form-control" type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
<label for="password_confirmation">Confirm new password</label><input class="form-control" type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
<button class="btn btn-primary mt-4" type="submit">Reset password</button>
</form></div>
@endsection
