<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->with('project')->orderBy('due_date')->get();
        return view('tasks.index', compact('tasks'));
    }

    public function create(Request $request)
    {
        $project_id = $request->get('project_id');
        $projects = Project::where('user_id', Auth::id())->get();
        return view('tasks.create', compact('projects', 'project_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required',
            'priority' => 'required',
            'project_id' => 'required|exists:projects,id',
            'due_date' => 'nullable|date'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'status' => $request->status,
            'priority' => $request->priority,
            'project_id' => $request->project_id,
            'user_id' => Auth::id(),
            'due_date' => $request->due_date
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tarea creada exitosamente');
    }

    public function edit(Task $task)
    {
        if($task->user_id !== Auth::id()) {
            abort(403);
        }
        
        $projects = Project::where('user_id', Auth::id())->get();
        return view('tasks.edit', compact('task', 'projects'));
    }

    public function update(Request $request, Task $task)
    {
        if($task->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required',
            'priority' => 'required',
            'project_id' => 'required|exists:projects,id',
            'due_date' => 'nullable|date'
        ]);

        $task->update($request->all());
        return redirect()->route('tasks.index')->with('success', 'Tarea actualizada');
    }

    public function destroy(Task $task)
    {
        if($task->user_id !== Auth::id()) {
            abort(403);
        }
        
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada');
    }

    public function updateStatus(Request $request, Task $task)
    {
        if($task->user_id !== Auth::id()) {
            abort(403);
        }
        
        $task->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }
}