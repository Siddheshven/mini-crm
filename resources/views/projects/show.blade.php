@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $project->title }}</h2>
    <div>
        <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning me-2">Edit</a>
        <a href="{{ route('chat.index', $project) }}" class="btn btn-info me-2">
            <i class="bi bi-chat-dots"></i> Chat
        </a>
        <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4">
            @if($project->image)
                <img src="{{ Storage::url($project->image) }}" class="img-fluid rounded mb-3" style="max-height:300px; object-fit:cover;">
            @endif

            <p class="text-muted">{{ $project->description ?? 'No description.' }}</p>

            <div class="row mt-3">
                <div class="col-sm-4"><strong>Start Date</strong><p>{{ $project->start_date->format('d M Y') }}</p></div>
                <div class="col-sm-4"><strong>End Date</strong><p>{{ $project->end_date->format('d M Y') }}</p></div>
                <div class="col-sm-4"><strong>Timeline</strong><p><span class="badge bg-info text-dark fs-6">{{ $project->timeline }} days</span></p></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 p-4">
            <h5>Assigned Employees</h5>
            @forelse($project->users as $user)
                <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                    <i class="bi bi-person-circle fs-4 text-secondary"></i>
                    <div>
                        <div>{{ $user->name }}</div>
                        <small class="text-muted">{{ $user->email }}</small><br>
                        <small class="text-muted">Remark: {{ $user->pivot->remark ?? '—' }}</small>
                    </div>
                </div>
            @empty
                <p class="text-muted">No employees assigned yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
