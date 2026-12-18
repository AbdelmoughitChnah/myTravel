@extends('layout.public')
@section('title', 'Create an account | MyTravel')
@section('content')
<div style="max-width:540px;margin:auto"><h1>Create an account</h1>
<form action="{{ route('registerUser') }}" method="POST">
@csrf
<label for="nameUser">Name</label><input class="form-control" id="nameUser" name="nameUser" value="{{ old('nameUser') }}" maxlength="255" autocomplete="name" required>
<label for="emailUser">Email</label><input class="form-control" type="email" id="emailUser" name="emailUser" value="{{ old('emailUser') }}" maxlength="255" autocomplete="email" required>
<label for="passUser">Password</label><input class="form-control" type="password" id="passUser" name="passUser" minlength="8" autocomplete="new-password" required>
<label for="passUser_confirmation">Confirm password</label><input class="form-control" type="password" id="passUser_confirmation" name="passUser_confirmation" minlength="8" autocomplete="new-password" required>
<button class="btn btn-primary mt-4" type="submit">Register</button>
</form><p class="mt-3">Already registered? <a href="{{ route('login') }}">Log in</a></p></div>
@endsection
