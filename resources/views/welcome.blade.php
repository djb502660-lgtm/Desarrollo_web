<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión - Inicio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .hero-content {
            color: white;
            text-align: center;
        }
        .hero-content h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        .btn-group-custom {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-lg-custom {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="hero-content">
            <div class="mb-5">
                <i class="bi bi-speedometer2" style="font-size: 5rem;"></i>
            </div>
            <h1>Sistema de Gestión</h1>
            <p>Administra productos, categorías y usuarios de forma segura y eficiente</p>
            
            <div class="btn-group-custom">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-light btn-lg-custom">
                        <i class="bi bi-speedometer2"></i> Ir al Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg-custom">
                        <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg-custom">
                        <i class="bi bi-person-plus"></i> Registrarse
                    </a>
                @endauth
            </div>

            @auth
                <div class="mt-5">
                    <p style="opacity: 0.8;">Bienvenido, <strong>{{ Auth::user()->name }}</strong></p>
                </div>
            @endauth
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
