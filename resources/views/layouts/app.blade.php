<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Académico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        }
        .nav-link {
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: #0d6efd !important;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom mb-4 py-3">
        <div class="container justify-content-center">
            <div class="navbar-nav gap-4 fw-semibold">                
                <a class="nav-link text-primary" href="{{ route('students.index') }}"><i class="bi bi-people"></i> Alumnos</a>
                <a class="nav-link text-secondary" href="{{ route('web.teachers.index') }}"><i class="bi bi-person-badge"></i> Profesores</a>
                <a class="nav-link {{ Request::is('courses*') ? 'text-primary fw-bold' : 'text-secondary' }}" href="{{ route('web.courses.index') }}">
    <i class="bi bi-book"></i> Cursos
</a>
    
            </div>
        </div>
    </nav>

    <div class="container">
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <strong>¡Hecho!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>