@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Projects</h2>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Project
    </a>
</div>

{{-- Search --}}
<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:400px;">
        <input type="text" name="search" class="form-control" placeholder="Search projects..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
        @if(request('search'))
            <a href="{{ route('projects.index') }}" class="btn btn-outline-danger">Clear</a>
        @endif
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Image</th><th>Title</th><th>Start</th><th>End</th><th>Timeline</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                <tr>
                    <td>
                        @if($project->image)
                            <img src="{{ Storage::url($project->image) }}" width="50" height="50" class="rounded object-fit-cover">
                        @else
                            <span class="badge bg-secondary">No image</span>
                        @endif
                    </td>
                    <td>{{ $project->title }}</td>
                    <td>{{ $project->start_date->format('d M Y') }}</td>
                    <td>{{ $project->end_date->format('d M Y') }}</td>
                    <td><span class="badge bg-info text-dark">{{ $project->timeline }} days</span></td>
                    <td>
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-info">View</a>
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form method="POST" action="{{ route('projects.destroy', $project) }}" class="d-inline"
                              onsubmit="return confirm('Delete this project?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No projects found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $projects->withQueryString()->links() }}</div>
@endsection
