@extends('layout.admin')
@section('content')
<h1>{{ $trip->exists ? 'Edit trip' : 'Add trip' }}</h1>
<form method="POST" action="{{ $trip->exists ? route('admin.trips.update', $trip) : route('admin.trips.store') }}">@csrf @if($trip->exists) @method('PUT') @endif
<label for="title">Title</label><input class="form-control" id="title" name="title" value="{{ old('title', $trip->title) }}" maxlength="255" required>
<label for="category">Category</label><select class="form-control" id="category" name="category" required>@foreach(\App\Models\Trip::CATEGORIES as $key => $label)<option value="{{ $key }}" @selected(old('category', $trip->category) === $key)>{{ $label }}</option>@endforeach</select>
<label for="description">Description</label><textarea class="form-control" id="description" name="description" rows="7" minlength="20" maxlength="10000" required>{{ old('description', $trip->description) }}</textarea>
<label for="duration_nights">Duration in nights</label><input class="form-control" type="number" id="duration_nights" name="duration_nights" value="{{ old('duration_nights', $trip->duration_nights) }}" min="1" max="60" required>
<label for="is_active">Availability</label><select class="form-control" id="is_active" name="is_active"><option value="1" @selected((int) old('is_active', $trip->is_active) === 1)>Active</option><option value="0" @selected((int) old('is_active', $trip->is_active) === 0)>Hidden</option></select>
<button class="btn btn-primary mt-3">Save trip</button> <a href="{{ route('tripsAdmin') }}">Cancel</a>
</form>
@endsection
