@extends('layout.admin')
@section('content')
<h1>Edit user</h1>
<form method="POST" action="{{ route('admin.users.update', $user) }}">@csrf @method('PUT')
<label for="name">Name</label><input class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="255" required>
<label for="email">Email</label><input class="form-control" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" maxlength="255" required>
<label for="isAdmin">Role</label><select class="form-control" id="isAdmin" name="isAdmin"><option value="0" @selected((int) old('isAdmin', $user->isAdmin) === 0)>Traveler</option><option value="1" @selected((int) old('isAdmin', $user->isAdmin) === 1)>Administrator</option></select>
<button class="btn btn-primary mt-3">Save user</button> <a href="{{ route('usersAdmin') }}">Cancel</a>
</form>
@endsection
