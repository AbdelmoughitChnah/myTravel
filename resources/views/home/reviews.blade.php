@extends('layout.public')
@section('title', 'Traveler reviews | MyTravel')
@section('content')
<h1>Traveler reviews</h1>
@auth
<section class="card my-4"><div class="card-body">
<h2 class="h4">{{ $myReview ? 'Edit your review' : 'Share your experience' }}</h2>
<form method="POST" action="{{ $myReview ? route('reviews.update') : route('addreviewsUser') }}">
@csrf
@if($myReview) @method('PUT') @endif
<label for="rating">Rating</label><select class="form-control" id="rating" name="rating" required><option value="">Choose a rating</option>@for($i=5;$i>=1;$i--)<option value="{{ $i }}" @selected((int) old('rating', $myReview?->rating) === $i)>{{ $i }} / 5</option>@endfor</select>
<label for="body">Your review</label><textarea class="form-control" id="body" name="body" minlength="10" maxlength="2000" required>{{ old('body', $myReview?->body) }}</textarea>
<button class="btn btn-primary mt-3" type="submit">{{ $myReview ? 'Update review' : 'Publish review' }}</button>
</form>
@if($myReview)<form class="mt-3" method="POST" action="{{ route('reviews.destroy', $myReview) }}" onsubmit="return confirm('Delete your review?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete my review</button></form>@endif
</div></section>
@else
<p class="my-3"><a href="{{ route('login') }}">Log in</a> to share your experience.</p>
@endauth
@forelse($reviews as $review)
<article class="card my-3"><div class="card-body"><h2 class="h5">{{ $review->user->name }}</h2><p class="my-2">{{ $review->rating }} / 5 · {{ $review->created_at->format('M j, Y') }}</p><p class="review-body">{{ $review->body }}</p></div></article>
@empty
<p class="my-4">No reviews yet. Be the first to share your experience.</p>
@endforelse
{{ $reviews->links() }}
@endsection
