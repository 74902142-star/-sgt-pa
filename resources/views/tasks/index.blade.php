@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-tasks me-2"></i> Mis Tareas</h2>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i> Nueva Tarea
    </a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Título</th>
                        <th>Proyecto</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Fecha Límite</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->project->name ?? 'Sin proyecto' }}</td>
                        <td>
                            <span class="badge bg-{{ $task->priority == 'high' ? 'danger' : ($task->priority == 'medium' ? 'warning' : 'info') }}">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </td>
                        <td>
                            <select class="form-select form-select-sm status-select" data-task-id="{{ $task->id }}" style="width: 130px">
                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>⏳ Pendiente</option>
                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>🔄 En curso</option>
                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>✅ Completada</option>
                            </select>
                        </td>
                        <td>{{ $task->due_date ?? 'Sin fecha' }}</td>
                        <td>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta tarea?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            No hay tareas creadas
                            <a href="{{ route('tasks.create') }}" class="d-block mt-2">Crear primera tarea</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('.status-select').change(function() {
        let taskId = $(this).data('task-id');
        let status = $(this).val();
        
        $.ajax({
            url: '/tasks/' + taskId + '/status',
            method: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                status: status
            },
            success: function(response) {
                if(response.success) {
                    location.reload();
                }
            }
        });
    });
});
</script>
@endpush