<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\Task;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $projectsCount = Auth::check() ? Project::where('user_id', Auth::id())->count() : 0;
    $completedTasks = Auth::check() ? Task::where('user_id', Auth::id())->where('status', 'completed')->count() : 0;
    $pendingTasks = Auth::check() ? Task::where('user_id', Auth::id())->where('status', '!=', 'completed')->count() : 0;
    $recentProjects = Auth::check() ? Project::where('user_id', Auth::id())->latest()->take(5)->get() : collect();
    $upcomingTasks = Auth::check() ? Task::where('user_id', Auth::id())->where('status', '!=', 'completed')->orderBy('due_date')->take(5)->get() : collect();
    
    return view('dashboard', compact('projectsCount', 'completedTasks', 'pendingTasks', 'recentProjects', 'upcomingTasks'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rutas de Proyectos
    Route::resource('projects', ProjectController::class);
    
    // Rutas de Tareas
    Route::resource('tasks', TaskController::class);
    Route::put('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.updateStatus');
});

require __DIR__.'/auth.php';