<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Project;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Project $project)
    {
        $user = auth()->user();

        // Check if user is assigned to this project (or is an admin)
        if (!$user->isAdmin() && !$project->users->contains($user->id)) {
            abort(403, 'You are not assigned to this project.');
        }

        $messages = $project->messages()->with('user')->oldest()->get();

        return view('chat.index', compact('project', 'messages'));
    }

    public function store(Request $request, Project $project)
    {
        $user = auth()->user();

        // Same access check as index
        if (!$user->isAdmin() && !$project->users->contains($user->id)) {
            abort(403, 'You are not assigned to this project.');
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'project_id' => $project->id,
            'user_id'    => $user->id,
            'message'    => $request->message,
        ]);

        return redirect()->route('chat.index', $project)->with('success', 'Message sent!');
    }
}
