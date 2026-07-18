@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-chat-dots"></i> Chat – {{ $project->title }}</h2>
    <a href="{{ auth()->user()->isAdmin() ? route('projects.show', $project) : route('employee.panel') }}"
       class="btn btn-outline-secondary">Back</a>
</div>

{{-- Messages area --}}
<div class="card shadow-sm border-0 mb-3" style="height:400px; overflow-y:auto;" id="chat-box">
    <div class="card-body p-3">
        @forelse($messages as $msg)
            @php $isMine = $msg->user_id === auth()->id(); @endphp
            <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }} mb-2">
                <div class="p-2 rounded-3 {{ $isMine ? 'bg-primary text-white' : 'bg-light text-dark' }}"
                     style="max-width:70%;">
                    @if(!$isMine)
                        <small class="d-block fw-bold mb-1">{{ $msg->user->name }}</small>
                    @endif
                    <div>{{ $msg->message }}</div>
                    <small class="opacity-75 d-block mt-1" style="font-size:0.75rem;">
                        {{ $msg->created_at->format('d M, H:i') }}
                    </small>
                </div>
            </div>
        @empty
            <p class="text-center text-muted mt-5">No messages yet. Start the conversation!</p>
        @endforelse
    </div>
</div>

{{-- Send Message --}}
<div class="card shadow-sm border-0 p-3">
    <form method="POST" action="{{ route('chat.store', $project) }}" class="d-flex gap-2">
        @csrf
        <input type="text" name="message" class="form-control" placeholder="Type your message..."
               required autocomplete="off" value="{{ old('message') }}">
        <button type="submit" class="btn btn-primary px-4">
            <i class="bi bi-send"></i> Send
        </button>
    </form>
</div>

<script>
    // Auto-scroll chat to bottom on load
    const chatBox = document.getElementById('chat-box');
    chatBox.scrollTop = chatBox.scrollHeight;
</script>
@endsection
