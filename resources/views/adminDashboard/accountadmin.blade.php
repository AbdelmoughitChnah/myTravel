@extends('layout.admin')
@section('content')
<h1>{{ $creating ? 'Add administrator' : 'My account' }}</h1>
<form method="POST" action="{{ route($creating ? 'addaccountAdminUsers' : 'modifyaccountAdmin') }}">
@csrf
@if(!$creating) @method('PUT') @endif
<div class="form-group"><label for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
<div class="form-group"><label for="email">Email</label><input class="form-control" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
<div class="form-group"><label for="password">{{ $creating ? 'Password' : 'New password (optional)' }}</label><input class="form-control" id="password" type="password" name="password" minlength="8" @required($creating) autocomplete="new-password"></div>
<div class="form-group"><label for="password_confirmation">Confirm password</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"></div>
@if(!$creating)<div class="form-group"><label for="current_password">Current password (required to change email or password)</label><input class="form-control" id="current_password" name="current_password" type="password" autocomplete="current-password"></div>@endif
<button class="btn btn-primary" type="submit">Save account</button>
</form>
@endsection
