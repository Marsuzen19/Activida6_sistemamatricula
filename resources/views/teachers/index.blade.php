@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold m-0" style="color: #2b4c7e !important;">Tabla de Profesores</h2>
            <a href="{{ route('web.teachers.create') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                Agregar Profesor
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-secondary fw-semibold">
                            <tr>
                                <th class="ps-4">ID</th>
                                <th>Nombre Completo</th>
                                <th>Especialidad</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($teachers as $teacher)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $teacher->id_profesor }}</td>
                                    <td class="fw-semibold text-dark">{{ $teacher->nombre }} {{ $teacher->apellidos }}</td>
                                    <td>
                                        @if($teacher->especialidad)
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                                                {{ $teacher->especialidad }}
                                            </span>
                                        @else
                                            <span class="text-muted italic">No asignada</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('web.teachers.edit', $teacher->id_profesor) }}" class="btn btn-warning btn-sm text-white px-3 fw-semibold shadow-sm">
                                                Editar
                                            </a>
                                            
                                            <form action="{{ route('web.teachers.destroy', $teacher->id_profesor) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar a este profesor?')">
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
                                    <td colspan="4" class="text-center py-4 text-muted">No hay profesores registrados actualmente.</td>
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