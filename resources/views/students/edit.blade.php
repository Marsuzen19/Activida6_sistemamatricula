@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="mb-3">
            <a href="{{ route('web.students.index') }}" class="text-decoration-none fw-semibold text-secondary">← Volver a la lista</a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h3 class="text-primary fw-bold mb-4">Editar Alumno: {{ $student->nombre }}</h3>

                <form action="{{ route('web.students.update', $student->id_alumno) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Nombres</label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $student->nombre) }}" required>
                            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Apellidos</label>
                            <input type="text" name="apellidos" class="form-control @error('apellidos') is-invalid @enderror" value="{{ old('apellidos', $student->apellidos) }}" required>
                            @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">DNI</label>
                            <input type="text" name="dni" class="form-control @error('dni') is-invalid @enderror" value="{{ old('dni', $student->dni) }}" maxlength="8" required>
                            @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control @error('fecha_nacimiento') is-invalid @enderror" value="{{ old('fecha_nacimiento', $student->fecha_nacimiento) }}" required>
                            @error('fecha_nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $student->email) }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Teléfono</label>
                            <input type="text" name="telefono" class="form-control @error('telefono') is-invalid @enderror" value="{{ old('telefono', $student->telefono) }}">
                            @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-secondary">Dirección Residencia</label>
                            <input type="text" name="direccion" class="form-control @error('direccion') is-invalid @enderror" value="{{ old('direccion', $student->direccion) }}">
                            @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Estado de Matrícula</label>
                            <select name="estado_matricula" class="form-select @error('estado_matricula') is-invalid @enderror">
                                <option value="activo" {{ old('estado_matricula', $student->estado_matricula) == 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ old('estado_matricula', $student->estado_matricula) == 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                                <option value="egresado" {{ old('estado_matricula', $student->estado_matricula) == 'egresado' ? 'selected' : '' }}>Egresado</option>
                            </select>
                            @error('estado_matricula') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('web.students.index') }}" class="btn btn-light fw-semibold">Cancelar</a>
                        <button type="submit" class="btn btn-warning px-4 text-white fw-semibold">Actualizar Datos</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection