<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeePanelController extends Controller
{
    public function panel()
    {
        $user = auth()->user();

        // Load only projects assigned to this employee
        $projects = $user->projects()->with('users')->get();

        return view('employee.panel', compact('projects'));
    }
}
