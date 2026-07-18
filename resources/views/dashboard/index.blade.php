@extends('layouts.app')

@section('content')
<h2 class="mb-4">Dashboard</h2>

<div class="row g-4">
    {{-- Card: Add Project --}}
    <div class="col-md-4">
        <a href="{{ route('projects.create') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg,#667eea,#764ba2);">
                <div class="card-body text-center py-4">
                    <i class="bi bi-folder-plus" style="font-size:2.5rem;"></i>
                    <h5 class="mt-3">Add Project</h5>
                    <p class="mb-0 opacity-75">Create a new project</p>
                </div>
            </div>
        </a>
    </div>

    {{-- Card: Add Employee --}}
    <div class="col-md-4">
        <a href="{{ route('employees.create') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg,#11998e,#38ef7d);">
                <div class="card-body text-center py-4">
                    <i class="bi bi-person-plus-fill" style="font-size:2.5rem;"></i>
                    <h5 class="mt-3">Add Employee</h5>
                    <p class="mb-0 opacity-75">Register a new employee</p>
                </div>
            </div>
        </a>
    </div>

    {{-- Card: Assign Project --}}
    <div class="col-md-4">
        <a href="{{ route('assignments.create') }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100 text-white" style="background: linear-gradient(135deg,#f7971e,#ffd200);">
                <div class="card-body text-center py-4">
                    <i class="bi bi-clipboard2-plus-fill" style="font-size:2.5rem;"></i>
                    <h5 class="mt-3">Assign Project</h5>
                    <p class="mb-0 opacity-75">Assign employees to projects</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
