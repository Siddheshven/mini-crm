@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Assign Project</h2>
    <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow-sm border-0 p-4" style="max-width:600px;">
    <form method="POST" action="{{ route('assignments.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Select Project *</label>
            <select name="project_id" class="form-select @error('project_id') is-invalid @enderror" required>
                <option value="">-- Select Project --</option>
                @foreach($projects as $project)
                    <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>
                        {{ $project->title }}
                    </option>
                @endforeach
            </select>
            @error('project_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Select Employees * <small class="text-muted">(hold Ctrl to select multiple)</small></label>
            <select name="employee_ids[]" class="form-select @error('employee_ids') is-invalid @enderror" multiple size="6" required>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}"
                        {{ is_array(old('employee_ids')) && in_array($employee->id, old('employee_ids')) ? 'selected' : '' }}>
                        {{ $employee->name }} ({{ $employee->employee_id }})
                    </option>
                @endforeach
            </select>
            @error('employee_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Remark</label>
            <textarea name="remark" class="form-control" rows="2" placeholder="Optional note...">{{ old('remark') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Assign</button>
    </form>
</div>
@endsection
