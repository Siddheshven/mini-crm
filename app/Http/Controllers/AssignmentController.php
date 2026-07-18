<?php

namespace App\Http\Controllers;

use App\Mail\AssignmentMail;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        // Load projects with their assigned employees
        $query = Project::with('users');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $projects = $query->latest()->paginate(10);

        return view('assignments.index', compact('projects'));
    }

    public function create()
    {
        $projects   = Project::all();
        $employees  = User::where('role', 'employee')->get();

        return view('assignments.create', compact('projects', 'employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'project_id'   => 'required|exists:projects,id',
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'exists:users,id',
            'remark'       => 'nullable|string',
        ]);

        $project = Project::findOrFail($data['project_id']);

        // Sync keeps existing, attach adds without removing others
        foreach ($data['employee_ids'] as $employeeId) {
            // Avoid duplicate assignments
            if (!$project->users()->where('user_id', $employeeId)->exists()) {
                $project->users()->attach($employeeId, ['remark' => $data['remark'] ?? null]);

                // Send email notification
                $employee = User::find($employeeId);
                try {
                    Mail::to($employee->email)->send(
                        new AssignmentMail($project, $employee, 'password')
                    );
                } catch (\Exception $e) {
                    // Mail failure should not block the assignment
                }
            }
        }

        return redirect()->route('assignments.index')->with('success', 'Project assigned successfully!');
    }

    public function edit(Project $project)
    {
        $employees        = User::where('role', 'employee')->get();
        $assignedIds      = $project->users->pluck('id')->toArray();
        $currentRemark    = $project->users->first()?->pivot->remark;

        return view('assignments.edit', compact('project', 'employees', 'assignedIds', 'currentRemark'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'employee_ids'   => 'required|array|min:1',
            'employee_ids.*' => 'exists:users,id',
            'remark'         => 'nullable|string',
        ]);

        // Build sync data with remark for each employee
        $syncData = [];
        foreach ($data['employee_ids'] as $employeeId) {
            $syncData[$employeeId] = ['remark' => $data['remark'] ?? null];
        }

        $project->users()->sync($syncData);

        return redirect()->route('assignments.index')->with('success', 'Assignment updated!');
    }

    public function destroy(Project $project)
    {
        $project->users()->detach();

        return redirect()->route('assignments.index')->with('success', 'All assignments removed for this project.');
    }
}
