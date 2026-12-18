@extends('layout.admin')
@section('content')
<h1>Users</h1><a class="btn btn-primary my-3" href="{{ route('accountAdminUsers') }}">Add administrator</a>
<div class="table-responsive"><table class="table"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead><tbody>
@foreach($users as $user)
<tr><td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->isAdmin === 1 ? 'Administrator' : 'Traveler' }}</td><td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.edit', $user) }}">Edit</a>@if($user->id !== auth()->id())<form class="d-inline" method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Permanently delete this user and all their reservations and reviews?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>@endif</td></tr>
@endforeach
</tbody></table></div>{{ $users->links() }}
@endsection
