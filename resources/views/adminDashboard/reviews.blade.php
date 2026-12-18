@extends('layout.admin')
@section('content')
<h1>Review moderation</h1>
@forelse($reviews as $review)<article class="card card-body my-3"><h2 class="h5">{{ $review->user->name }} · {{ $review->rating }} / 5</h2><p style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $review->body }}</p><form method="POST" action="{{ route('reviews.destroy', $review) }}" onsubmit="return confirm('Delete this review?')">@csrf @method('DELETE')<button class="btn btn-outline-danger">Delete review</button></form></article>@empty<p>No reviews yet.</p>@endforelse
{{ $reviews->links() }}
@endsection
