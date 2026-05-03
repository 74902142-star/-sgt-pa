@extends('layouts.app')

@section('content')
<div class="mb-3">
    <a href="{{ route('projects.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i> Volver a Proyectos
    </a>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow">
            <div class="card-header bg-white">
                <h4 class="mb-0">{{ $project->name }}</h4>
            </div>
            <div class="card-body">
                <p><strong>Descripción:</strong></p>
                <p class="text-muted">{{ $project->description ?? 'Sin descripción' }}</p>
                <hr>
                <p><strong>Estado:</strong></p>
                <span class="badge bg-{{ $project->status == 'completed' ? 'success' : ($project->status == 'in_progress' ? 'info' : 'secondary') }} px-3 py-2">
                    {{ $project->status }}
                </span>
                <hr>
                <p><strong>Creado:</strong> {{ $project->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="fas fa-tasks me-2"></i> Tareas del Proyecto</h4>
                <a href="{{ route('tasks.create', ['project_id' => $project->id]) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Agregar Tarea
                </a>
            </div>
            <div class="card-body">
                @forelse($tasks as $task)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <strong>{{ $task->title }}</strong>
                                <br>
                                <small class="text-muted">{{ $task->description ?? 'Sin descripción' }}</small>
                            </div>
                            <div>
                                <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                    {{ $task->priority }}
                                </span>
                                <span class="badge bg-{{ $task->status == 'completed' ? 'success' : 'secondary' }}">
                                    {{ $task->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">No hay tareas en este proyecto</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection