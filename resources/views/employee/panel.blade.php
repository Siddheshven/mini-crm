@extends('layouts.app')

@section('content')
<h2 class="mb-4">My Projects</h2>
<p class="text-muted">Welcome back, <strong>{{ auth()->user()->name }}</strong>!</p>

@forelse($projects as $project)
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-2 text-center">
                @if($project->image)
                    <img src="{{ Storage::url($project->image) }}" class="img-fluid rounded" style="max-height:80px;">
                @else
                    <i class="bi bi-folder2-open" style="font-size:3rem; color:#adb5bd;"></i>
                @endif
            </div>
            <div class="col-md-7">
                <h5>{{ $project->title }}</h5>
                <p class="text-muted mb-1">{{ Str::limit($project->description, 120) }}</p>
                <small class="text-muted">
                    <i class="bi bi-calendar-event"></i>
                    {{ $project->start_date->format('d M Y') }} → {{ $project->end_date->format('d M Y') }}
                    &nbsp;|&nbsp;
                    <span class="badge bg-info text-dark">{{ $project->timeline }} days</span>
                </small>
            </div>
            <div class="col-md-3 text-end">
                <a href="{{ route('chat.index', $project) }}" class="btn btn-outline-primary">
                    <i class="bi bi-chat-dots"></i> Project Chat
                </a>
            </div>
        </div>

        {{-- Teammates on same project --}}
        <hr>
        <h6 class="text-muted">Teammates on this project:</h6>
        <div class="d-flex flex-wrap gap-2">
            @foreach($project->users as $teammate)
                @if($teammate->id !== auth()->user()->id)
                    <span class="badge bg-success">{{ $teammate->name }}</span>
                @else
                    <span class="badge bg-secondary">{{ $teammate->name }} (You)</span>
                @endif
            @endforeach
        </div>
    </div>
</div>
@empty
<div class="alert alert-info">You have no projects assigned yet. Please contact your admin.</div>
@endforelse
@endsection
