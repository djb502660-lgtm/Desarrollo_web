<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Gestión')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 5px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            padding-left: 25px;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .content {
            padding: 30px;
        }
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }
        .table {
            background: white;
        }
        .badge-status-activo {
            background-color: #28a745;
        }
        .badge-status-inactivo {
            background-color: #dc3545;
        }
        .alert {
            border-radius: 8px;
            border: none;
        }
    </style>
    @yield('styles')
</head>
<body>
    @if(Auth::check())
        <div class="d-flex">
            <!-- Sidebar -->
            <div class="sidebar" style="width: 250px;">
                <div class="p-3 mb-3">
                    <h5 class="text-white mb-0"><i class="bi bi-speedometer2"></i> Sistema</h5>
                </div>
                <nav class="nav flex-column">
                    <a href="{{ url('/dashboard') }}" class="nav-link @if(request()->is('dashboard*')) active @endif">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a href="{{ route('productos.index') }}" class="nav-link @if(request()->is('productos*')) active @endif">
                        <i class="bi bi-box"></i> Productos
                    </a>
                    <a href="{{ route('categorias.index') }}" class="nav-link @if(request()->is('categorias*')) active @endif">
                        <i class="bi bi-tags"></i> Categorías
                    </a>
                    <a href="{{ route('usuarios.index') }}" class="nav-link @if(request()->is('usuarios*')) active @endif">
                        <i class="bi bi-people"></i> Usuarios
                    </a>
                    <hr class="bg-white opacity-25 my-3">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link w-100 text-start">
                            <i class="bi bi-box-arrow-right"></i> Cerrar Sesión
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div style="flex: 1;">
                <!-- Navbar -->
                <nav class="navbar navbar-light bg-white">
                    <div class="container-fluid">
                        <span class="navbar-text ms-3">
                            Bienvenido, <strong>{{ Auth::user()->name }}</strong>
                        </span>
                    </div>
                </nav>

                <!-- Page Content -->
                <div class="content">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error:</strong> Verifica los campos del formulario.
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        </div>
    @else
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}">Sistema de Gestión</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <div class="ms-auto">
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Iniciar Sesión</a>
                        @endif
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <div class="container mt-5">
            @yield('content')
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
