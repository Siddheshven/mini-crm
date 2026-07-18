@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>{{ $employee->name }}</h2>
    <div>
        <a href="{{ route('employees.edit', $employee) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('employees.index') }}" class="btn btn-outline-secondary ms-2">Back</a>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card shadow-sm border-0 p-4">
            <h5 class="mb-3">Employee Details</h5>
            <p><strong>Employee ID:</strong> <span class="badge bg-secondary">{{ $employee->employee_id }}</span></p>
            <p><strong>Email:</strong> {{ $employee->email }}</p>
            <p><strong>Mobile:</strong> {{ $employee->mobile ?? '—' }}</p>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card shadow-sm border-0 p-4">
            <h5 class="mb-3">Assigned Projects</h5>
            @forelse($employee->projects as $project)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <strong>{{ $project->title }}</strong>
                        <p class="mb-0 small text-muted">{{ $project->start_date->format('d M Y') }} → {{ $project->end_date->format('d M Y') }}</p>
                    </div>
                    <span class="badge bg-info text-dark">{{ $project->timeline }} days</span>
                </div>
            @empty
                <p class="text-muted">No projects assigned yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
