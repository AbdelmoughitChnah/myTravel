@extends('layout.public')
@section('title', 'Explore trips | MyTravel')
@section('content')
<h1>{{ $category ? \App\Models\Trip::CATEGORIES[$category] : 'Explore our trips' }}</h1>
<p class="my-3">Choose an adventure, request your dates, and our team will confirm availability and your quote.</p>
<form method="GET" action="{{ route('search') }}" class="row align-items-end mb-4">
    <div class="col-md-6"><label for="q">Search trips</label><input class="form-control" id="q" name="q" value="{{ $search }}" maxlength="100" placeholder="Try Zanzibar or Kilimanjaro"></div>
    <div class="col-md-4"><label for="category">Category</label><select class="form-control" id="category" name="category"><option value="">All trips</option>@foreach(\App\Models\Trip::CATEGORIES as $key => $label)<option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>@endforeach</select></div>
    <div class="col-md-2 mt-3"><button class="btn btn-primary" type="submit">Search</button></div>
</form>
<div class="row">
@forelse($trips as $trip)
    <div class="col-md-6 col-lg-4 mb-4">
        <article class="card h-100">
            <img loading="lazy" decoding="async" src="/assets/images/{{ ['safaris' => 'b1.jpg', 'trekking' => 'climbing-kilimanjaro.jpg', 'beach' => 'bg3.jpg'][$trip->category] }}" class="card-img-top" style="height:210px;object-fit:cover" alt="{{ \App\Models\Trip::CATEGORIES[$trip->category] }} destination">
            <div class="card-body"><p>{{ \App\Models\Trip::CATEGORIES[$trip->category] }} · {{ $trip->duration_nights }} nights</p><h2 class="card-title my-2">{{ $trip->title }}</h2><p>{{ \Illuminate\Support\Str::limit($trip->description, 150) }}</p><a class="btn btn-primary mt-3" href="{{ route('trip.show', $trip->slug) }}">View trip</a></div>
        </article>
    </div>
@empty
    <div class="col-12 py-4"><p>No trips match your search.</p><a href="{{ route('servicesUser') }}">Browse all trips</a></div>
@endforelse
</div>
{{ $trips->links() }}
@endsection
