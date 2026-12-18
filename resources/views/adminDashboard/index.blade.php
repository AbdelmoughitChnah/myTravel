@extends('layout.admin')
@section('content')
<h1>Dashboard</h1>
<div class="row my-4">@foreach($counts as $label => $count)<div class="col-sm-6 col-lg-3 mb-3"><div class="card card-body"><h2 class="h5">{{ $label }}</h2><p class="display-4 mb-0">{{ $count }}</p></div></div>@endforeach</div>
<h2 class="h4">Recent reservations</h2>
<div class="table-responsive"><table class="table"><thead><tr><th>Reservation</th><th>Traveler</th><th>Trip</th><th>Status</th></tr></thead><tbody>
@forelse($recent as $reservation)<tr><td><a href="{{ route('ShowreservationUser', $reservation->id) }}">#{{ $reservation->id }}</a></td><td>{{ $reservation->fname }} {{ $reservation->lname }}</td><td>{{ $reservation->trip?->title ?? 'Custom trip' }}</td><td>{{ ucfirst($reservation->status) }}</td></tr>@empty<tr><td colspan="4">No reservations yet.</td></tr>@endforelse
</tbody></table></div>
<div class="d-flex flex-wrap align-items-center justify-content-between mt-5 mb-3"><h2 class="h4 mb-0">Recent messages</h2><a href="{{ route('admin.messages') }}">View contact inbox</a></div>
@forelse($recentMessages as $message)
<article class="card card-body mb-3">
    <h3 class="h5">{{ $message->subject }}</h3>
    <p class="text-muted">{{ $message->name }} · {{ $message->created_at->format('M j, Y H:i') }} UTC · {{ $message->resolved_at ? 'Resolved' : 'Open' }}</p>
    <p style="overflow-wrap:anywhere">{{ \Illuminate\Support\Str::limit($message->message, 180) }}</p>
    <div><a class="btn btn-primary" href="{{ route('admin.messages.show', $message) }}" aria-label="Read message: {{ $message->subject }}">Read message</a></div>
</article>
@empty
<p>No messages yet.</p>
@endforelse
@endsection
