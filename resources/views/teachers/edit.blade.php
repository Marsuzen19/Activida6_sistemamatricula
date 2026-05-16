@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="mb-3">
            <a href="{{ route('web.teachers.index') }}" class="text-decoration-none fw-semibold text-secondary">
                ← Volver a la lista
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h3 class="text-primary fw-bold mb-4">Editar Profesor: {{ $teacher->nombre }}</h3>

                <form action="{{ route('web.teachers.update', $teacher->id_profesor) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Nombres</label>
                            <input type="text" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $teacher->nombre) }}" required>
                            @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold text-secondary">Apellidos</label>
                            <input type="text" name="apellidos" class="form-control @error('apellidos') is-invalid @enderror" value="{{ old('apellidos', $teacher->apellidos) }}" required>
                            @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-secondary">Especialidad / Área (Opcional)</label>
                            <input type="text" name="especialidad" class="form-control @error('especialidad') is-invalid @enderror" value="{{ old('especialidad', $teacher->especialidad) }}">
                            @error('especialidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('web.teachers.index') }}" class="btn btn-light fw-semibold">Cancelar</a>
                        <button type="submit" class="btn btn-warning px-4 text-white fw-semibold">Actualizar Datos</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection