@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-primary fw-bold m-0" style="color: #2b4c7e !important;">Tabla de Alumnos</h2>
            <a href="{{ route('web.students.create') }}" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm">
                Agregar Alumno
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
                                <th>DNI</th>
                                <th>Teléfono</th>
                                <th>Email</th>
                                <th>Estado de Matrícula</th>
                                <th class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">{{ $student->id_alumno }}</td>
                                    <td>{{ $student->nombre }} {{ $student->apellidos }}</td>
                                    <td>{{ $student->dni }}</td>
                                    <td>{{ $student->telefono ?? '---' }}</td>
                                    <td>{{ $student->email }}</td>
                                    <td>
                                        @if($student->estado_matricula === 'activo')
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2 py-1">Activo</span>
                                        @elseif($student->estado_matricula === 'inactivo')
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">Inactivo</span>
                                        @elseif($student->estado_matricula === 'egresado')
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">Egresado</span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1">{{ ucfirst($student->estado_matricula ?? 'Pendiente') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('web.students.edit', $student->id_alumno) }}" class="btn btn-warning btn-sm text-white px-3 fw-semibold shadow-sm">
                                                Editar
                                            </a>
                                            
                                            <form action="{{ route('web.students.destroy', $student->id_alumno) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar a este alumno?')">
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
                                    <td colspan="7" class="text-center py-4 text-muted">No hay alumnos registrados actualmente.</td>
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