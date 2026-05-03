<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGT-PA - Gestión de Proyectos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .btn-light-custom {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            transition: all 0.3s;
        }
        .btn-light-custom:hover {
            background: white;
            color: #764ba2;
            transform: translateY(-2px);
        }
        .feature-card {
            transition: transform 0.3s;
            border-radius: 15px;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
    </style>
</head>
<body>
    <div class="hero">
        <div class="container">
            <!-- Navbar -->
            <nav class="navbar navbar-expand-lg navbar-dark py-3">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold fs-3" href="/">SGT-PA</a>
                    <div class="ms-auto">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="btn btn-light-custom me-2">
                                    <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-light-custom me-2">
                                    <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-light-custom">
                                        <i class="fas fa-user-plus me-1"></i> Registrarse
                                    </a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </nav>

            <!-- Hero Section -->
            <div class="row align-items-center min-vh-100 py-5">
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="display-4 fw-bold mb-4">
                        Gestión de Proyectos y Tareas
                    </h1>
                    <p class="lead mb-4">
                        Organiza tus proyectos, asigna tareas y mejora la productividad de tu equipo con SGT-PA.
                    </p>
                    <div>
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                            <i class="fas fa-rocket me-2"></i> Comenzar Ahora
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-info-circle me-2"></i> Saber Más
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center d-none d-lg-block">
                    <i class="fas fa-tasks fa-8x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Características Principales</h2>
            <p class="text-muted">Todo lo que necesitas para gestionar tus proyectos</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100 text-center p-4">
                    <i class="fas fa-folder-open fa-3x text-primary mb-3"></i>
                    <h4>Gestión de Proyectos</h4>
                    <p class="text-muted">Crea, edita y organiza todos tus proyectos en un solo lugar.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100 text-center p-4">
                    <i class="fas fa-tasks fa-3x text-success mb-3"></i>
                    <h4>Administración de Tareas</h4>
                    <p class="text-muted">Asigna prioridades, fechas límite y sigue el progreso.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card feature-card shadow-sm h-100 text-center p-4">
                    <i class="fas fa-chart-line fa-3x text-warning mb-3"></i>
                    <h4>Dashboard Interactivo</h4>
                    <p class="text-muted">Visualiza estadísticas y el avance de tus proyectos.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white-50 text-center py-4">
        <div class="container">
            <p class="mb-0">SGT-PA - Sistema de Gestión de Tareas y Proyectos Ágiles</p>
            <small>© 2026 - Todos los derechos reservados</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>