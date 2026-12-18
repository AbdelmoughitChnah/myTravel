@extends('layout.admin')
@section('content')
<a href="{{ route('admin.messages') }}">← Inbox</a><h1 class="mt-3">{{ $message->subject }}</h1>
<p>From {{ $message->name }} &lt;<a href="mailto:{{ $message->email }}">{{ $message->email }}</a>&gt;</p>
<p>{{ $message->created_at->format('M j, Y H:i') }} UTC · {{ $message->resolved_at ? 'Resolved' : 'Open' }}</p>
@if($message->website)<p>Website: {{ $message->website }}</p>@endif
<section class="my-4" aria-labelledby="message-heading">
<h2 class="h5" id="message-heading">Message</h2>
<div class="card card-body" style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $message->message }}</div>
</section>
<a class="btn btn-primary mb-3" href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}">Reply by email</a>
<form action="{{ route('admin.messages.update', $message) }}" method="POST">@csrf @method('PUT')<input type="hidden" name="resolved" value="{{ $message->resolved_at ? 0 : 1 }}"><button class="btn btn-outline-primary">{{ $message->resolved_at ? 'Reopen message' : 'Mark resolved' }}</button></form>
@endsection
