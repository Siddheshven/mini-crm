@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Assignments</h2>
    <a href="{{ route('assignments.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg"></i> New Assignment
    </a>
</div>

<form method="GET" class="mb-3">
    <div class="input-group" style="max-width:400px;">
        <input type="text" name="search" class="form-control" placeholder="Search by project name..." value="{{ request('search') }}">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
        @if(request('search'))
            <a href="{{ route('assignments.index') }}" class="btn btn-outline-danger">Clear</a>
        @endif
    </div>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Project</th><th>Assigned Employees</th><th>Remark</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    @if($project->users->isNotEmpty())
                    <tr>
                        <td><strong>{{ $project->title }}</strong></td>
                        <td>
                            @foreach($project->users as $user)
                                <span class="badge bg-primary me-1">{{ $user->name }}</span>
                            @endforeach
                        </td>
                        <td>{{ $project->users->first()?->pivot->remark ?? '—' }}</td>
                        <td>
                            <a href="{{ route('assignments.edit', $project) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            <form method="POST" action="{{ route('assignments.destroy', $project) }}" class="d-inline"
                                  onsubmit="return confirm('Remove all assignments for this project?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                    @endif
                @empty
                <tr><td colspan="4" class="text-center text-muted py-4">No assignments found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $projects->withQueryString()->links() }}</div>
@endsection
