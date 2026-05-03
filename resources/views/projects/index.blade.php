@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-folder me-2"></i> Mis Proyectos</h2>
    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Nuevo Proyecto
    </a>
</div>

<div class="row">
    @forelse($projects as $project)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow">
            <div class="card-body">
                <h5 class="card-title">{{ $project->name }}</h5>
                <p class="card-text text-muted">{{ Str::limit($project->description ?? 'Sin descripción', 100) }}</p>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="badge bg-{{ $project->status == 'completed' ? 'success' : ($project->status == 'in_progress' ? 'info' : 'secondary') }} px-3 py-2">
                        {{ $project->status }}
                    </span>
                    <div>
                        <a href="{{ route('projects.show', $project) }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este proyecto?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle fa-2x mb-2 d-block"></i>
            No tienes proyectos aún.
            <a href="{{ route('projects.create') }}" class="d-block mt-2">Crea tu primer proyecto</a>
        </div>
    </div>
    @endforelse
</div>
@endsection