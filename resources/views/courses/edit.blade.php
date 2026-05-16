@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <div class="mb-3">
            <a href="{{ route('web.courses.index') }}" class="text-decoration-none fw-semibold text-secondary">
                ← Volver a la lista
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4">
                <h3 class="text-primary fw-bold mb-4">Editar Curso: {{ $course->nombre_curso }}</h3>

                <form action="{{ route('web.courses.update', $course->id_curso) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-secondary">Nombre del Curso</label>
                            <input type="text" name="nombre_curso" class="form-control @error('nombre_curso') is-invalid @enderror" value="{{ old('nombre_curso', $course->nombre_curso) }}" required>
                            @error('nombre_curso') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary">Cantidad de Créditos</label>
                            <input type="number" name="creditos" class="form-control @error('creditos') is-invalid @enderror" value="{{ old('creditos', $course->creditos) }}" min="1" required>
                            @error('creditos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-secondary">Descripción del Curso</label>
                            <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="4">{{ old('descripcion', $course->descripcion) }}</textarea>
                            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('web.courses.index') }}" class="btn btn-light fw-semibold">Cancelar</a>
                        <button type="submit" class="btn btn-warning px-4 text-white fw-semibold">Actualizar Curso</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection