<?php

// Este script verifica que todos los componentes del proyecto estén instalados correctamente

echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║        VERIFICADOR DE INSTALACIÓN - SISTEMA DE GESTIÓN        ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$checks = [];

// Verificar archivos
echo "📁 Verificando archivos...\n";
$files = [
    'app/Http/Controllers/AuthController.php' => 'AuthController',
    'app/Http/Controllers/Productos/ProductController.php' => 'ProductController',
    'app/Http/Controllers/Categorias/CategoryController.php' => 'CategoryController',
    'app/Http/Controllers/Admin/DashboardController.php' => 'DashboardController',
    'app/Http/Controllers/Admin/UserController.php' => 'UserController',
    'app/Models/Product.php' => 'Product Model',
    'app/Models/Category.php' => 'Category Model',
    'routes/web.php' => 'Routes File',
    'resources/views/layouts/app.blade.php' => 'Main Layout',
    'resources/views/auth/login.blade.php' => 'Login View',
    'resources/views/auth/register.blade.php' => 'Register View',
    'resources/views/productos/index.blade.php' => 'Products Index',
    'resources/views/categorias/index.blade.php' => 'Categories Index',
    'resources/views/admin/dashboard.blade.php' => 'Dashboard',
];

foreach ($files as $path => $name) {
    if (file_exists(base_path($path))) {
        echo "  ✅ {$name}\n";
        $checks[$name] = true;
    } else {
        echo "  ❌ {$name} - NO ENCONTRADO\n";
        $checks[$name] = false;
    }
}

echo "\n📊 Verificando directorios...\n";
$directories = [
    'app/Http/Controllers/Productos' => 'Productos Controller Dir',
    'app/Http/Controllers/Categorias' => 'Categorias Controller Dir',
    'app/Http/Controllers/Admin' => 'Admin Controller Dir',
    'resources/views/auth' => 'Auth Views Dir',
    'resources/views/productos' => 'Productos Views Dir',
    'resources/views/categorias' => 'Categorias Views Dir',
    'resources/views/admin' => 'Admin Views Dir',
];

foreach ($directories as $path => $name) {
    if (is_dir(base_path($path))) {
        echo "  ✅ {$name}\n";
    } else {
        echo "  ❌ {$name} - NO ENCONTRADO\n";
    }
}

echo "\n📋 Resumen de Verificación:\n";
echo str_repeat("═", 60) . "\n";

$total = count($checks);
$passed = array_sum($checks);
$failed = $total - $passed;

echo "Total de archivos verificados: {$total}\n";
echo "✅ Archivos encontrados: {$passed}\n";
echo "❌ Archivos faltantes: {$failed}\n";

if ($failed === 0) {
    echo "\n🎉 ¡VERIFICACIÓN EXITOSA! Todos los componentes están instalados.\n";
    echo "\n📝 Próximos pasos:\n";
    echo "  1. Configurar .env con credenciales de base de datos\n";
    echo "  2. Ejecutar: php artisan migrate\n";
    echo "  3. Ejecutar: php artisan db:seed\n";
    echo "  4. Ejecutar: php artisan serve\n";
    echo "  5. Acceder a: http://localhost:8000\n";
} else {
    echo "\n⚠️  ADVERTENCIA: Faltan {$failed} archivos. Revisa la instalación.\n";
}

echo "\nVersión: 1.0\n";
echo "Última actualización: " . date('Y-m-d H:i:s') . "\n";
echo str_repeat("═", 60) . "\n";
