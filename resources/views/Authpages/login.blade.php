@extends('layout.public')
@section('title', 'Log in | MyTravel')
@section('content')
<div style="max-width:540px;margin:auto"><h1>Log in</h1>
<form action="{{ route('loginUser') }}" method="POST">
@csrf
<label for="emailUser">Email</label><input class="form-control" type="email" id="emailUser" name="emailUser" value="{{ old('emailUser') }}" autocomplete="email" required>
<label for="passUser">Password</label><input class="form-control" type="password" id="passUser" name="passUser" autocomplete="current-password" required>
<button class="btn btn-primary mt-4" type="submit">Login</button>
</form>
<p class="mt-3"><a href="{{ route('password.request') }}">Forgot your password?</a></p><p class="mt-3">New here? <a href="{{ route('register') }}">Create an account</a></p></div>
@endsection
