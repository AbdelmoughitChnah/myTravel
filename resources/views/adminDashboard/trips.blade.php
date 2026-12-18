@extends('layout.admin')
@section('content')
<h1>Trips</h1><a class="btn btn-primary my-3" href="{{ route('admin.trips.create') }}">Add trip</a>
<div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Category</th><th>Nights</th><th>Availability</th><th>Actions</th></tr></thead><tbody>
@forelse($trips as $trip)
<tr><td>{{ $trip->title }}</td><td>{{ \App\Models\Trip::CATEGORIES[$trip->category] }}</td><td>{{ $trip->duration_nights }}</td><td>{{ $trip->trashed() ? 'Archived' : ($trip->is_active ? 'Active' : 'Hidden') }}</td><td>
@if($trip->trashed())
<form method="POST" action="{{ route('admin.trips.restore', $trip) }}">@csrf<button class="btn btn-sm btn-outline-primary">Restore</button></form>
@else
<a class="btn btn-sm btn-outline-primary" href="{{ route('admin.trips.edit', $trip) }}">Edit</a><form class="d-inline" action="{{ route('admin.trips.destroy', $trip) }}" method="POST" onsubmit="return confirm('Archive this trip? Existing reservations will be kept.')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Archive</button></form>
@endif
</td></tr>
@empty<tr><td colspan="5">No trips yet.</td></tr>@endforelse
</tbody></table></div>{{ $trips->links() }}
@endsection
