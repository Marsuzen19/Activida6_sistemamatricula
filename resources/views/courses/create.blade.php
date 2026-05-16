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
                <h3 class="text-primary fw-bold mb-4">Registrar Nuevo Curso</h3>
                @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

                <form action="{{ route('web.courses.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold text-secondary">Nombre del Curso</label>
                            <input type="text" name="nombre_curso" class="form-control @error('nombre_curso') is-invalid @enderror" value="{{ old('nombre_curso') }}" required placeholder="Ej: Programación Orientada a Objetos">
                            @error('nombre_curso') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary">Cantidad de Créditos</label>
                            <input type="number" name="creditos" class="form-control @error('creditos') is-invalid @enderror" value="{{ old('creditos') }}" min="1" required placeholder="Ej: 4">
                            @error('creditos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold text-secondary">Descripción del Curso</label>
                            <textarea name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="4" placeholder="Escribe un breve resumen de las capacidades o temas que abarca el curso...">{{ old('descripcion') }}</textarea>
                            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('web.courses.index') }}" class="btn btn-light fw-semibold">Cancelar</a>
                        <button type="submit" class="btn btn-primary px-4 fw-semibold">Guardar Curso</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection