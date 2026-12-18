@extends('layout.admin')
@section('content')
<h1>Contact inbox</h1>
<p class="text-muted">Open a message to read the full text, reply, or update its status.</p>
<div class="table-responsive"><table class="table"><thead><tr><th>From</th><th>Message</th><th>Received (UTC)</th><th>Status</th><th>Action</th></tr></thead><tbody>
@forelse($messages as $message)
<tr>
    <td>{{ $message->name }}<small class="d-block text-muted">{{ $message->email }}</small></td>
    <td style="min-width:220px;max-width:460px;overflow-wrap:anywhere"><a href="{{ route('admin.messages.show', $message) }}">{{ $message->subject }}</a><p class="mb-0 mt-1 text-muted">{{ \Illuminate\Support\Str::limit($message->message, 140) }}</p></td>
    <td>{{ $message->created_at->format('M j, Y H:i') }}</td>
    <td>{{ $message->resolved_at ? 'Resolved' : 'Open' }}</td>
    <td><a class="btn btn-sm btn-primary text-nowrap" href="{{ route('admin.messages.show', $message) }}" aria-label="Read message: {{ $message->subject }}">Read message</a></td>
</tr>
@empty<tr><td colspan="5">No messages yet.</td></tr>@endforelse
</tbody></table></div>{{ $messages->links() }}
@endsection
