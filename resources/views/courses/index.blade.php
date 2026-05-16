@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold m-0" style="color: #2b4c7e !important;">Tabla de Cursos</h2>
            <a href="{{ route('web.courses.create') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                Agregar Curso
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary fw-semibold">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Nombre del Curso</th>
                                <th>Descripción</th>
                                <th>Créditos</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($courses as $course)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $course->id_curso }}</td>
                                    <td class="fw-semibold text-dark">{{ $course->nombre_curso }}</td>
                                    <td class="text-muted text-truncate" style="max-width: 300px;">
                                        {{ $course->descripcion ?? 'Sin descripción' }}
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1">
                                            {{ $course->creditos }} créditos
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('web.courses.edit', $course->id_curso) }}" class="btn btn-warning btn-sm text-white px-3 fw-semibold shadow-sm">
                                                Editar
                                            </a>
                                            
                                            <form action="{{ route('web.courses.destroy', $course->id_curso) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este curso?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm px-3 fw-semibold shadow-sm">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No hay cursos registrados actualmente.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection