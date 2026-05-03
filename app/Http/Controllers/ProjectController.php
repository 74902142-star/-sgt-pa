<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('projects.index', compact('projects'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required'
        ]);

        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('projects.index')->with('success', 'Proyecto creado exitosamente');
    }

    public function show(Project $project)
    {
        if($project->user_id !== Auth::id()) {
            abort(403);
        }
        
        $tasks = Task::where('project_id', $project->id)->get();
        return view('projects.show', compact('project', 'tasks'));
    }

    public function edit(Project $project)
    {
        if($project->user_id !== Auth::id()) {
            abort(403);
        }
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if($project->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable',
            'status' => 'required'
        ]);

        $project->update($request->all());
        return redirect()->route('projects.index')->with('success', 'Proyecto actualizado');
    }

    public function destroy(Project $project)
    {
        if($project->user_id !== Auth::id()) {
            abort(403);
        }
        
        $project->delete();
        return redirect()->route('projects.index')->with('success', 'Proyecto eliminado');
    }
}