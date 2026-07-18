@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Edit Assignment: {{ $project->title }}</h2>
    <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary">Back</a>
</div>

<div class="card shadow-sm border-0 p-4" style="max-width:600px;">
    <form method="POST" action="{{ route('assignments.update', $project) }}">
        @csrf @method('PUT')

        <div class="mb-3">
            <label class="form-label">Select Employees * <small class="text-muted">(hold Ctrl to select multiple)</small></label>
            <select name="employee_ids[]" class="form-select @error('employee_ids') is-invalid @enderror" multiple size="6" required>
                @foreach($employees as $employee)
                    <option value="{{ $employee->id }}" {{ in_array($employee->id, $assignedIds) ? 'selected' : '' }}>
                        {{ $employee->name }} ({{ $employee->employee_id }})
                    </option>
                @endforeach
            </select>
            @error('employee_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Remark</label>
            <textarea name="remark" class="form-control" rows="2">{{ old('remark', $currentRemark) }}</textarea>
        </div>

        <button type="submit" class="btn btn-warning">Update Assignment</button>
    </form>
</div>
@endsection
