# ⚡ Referencia Rápida - Comandos y Rutas

## 🚀 Instalación Rápida (5 pasos)

```bash
# 1. Configurar base de datos
php artisan key:generate

# 2. Crear base de datos MySQL
# CREATE DATABASE desarrollo_web;

# 3. Ejecutar migraciones
php artisan migrate

# 4. Poblar datos (OPCIONAL)
php artisan db:seed

# 5. Iniciar servidor
php artisan serve
```

**Acceso:** http://localhost:8000

---

## 🔑 Credenciales de Prueba

```
Email: admin@example.com
Contraseña: password
```

---

## 📍 Rutas Principales

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/` | Página de inicio |
| GET | `/login` | Formulario de login |
| POST | `/login` | Procesar login |
| GET | `/register` | Formulario de registro |
| POST | `/register` | Procesar registro |
| POST | `/logout` | Cerrar sesión |
| GET | `/dashboard` | Dashboard administrativo |

---

## 📦 Módulo: Productos

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/productos` | Listar todos los productos |
| GET | `/productos/create` | Mostrar formulario crear |
| POST | `/productos` | Guardar nuevo producto |
| GET | `/productos/{id}` | Ver detalles del producto |
| GET | `/productos/{id}/edit` | Mostrar formulario editar |
| PUT | `/productos/{id}` | Actualizar producto |
| DELETE | `/productos/{id}` | Eliminar producto |

### Campos
- `nombre` (string) - Nombre del producto
- `precio` (decimal) - Precio
- `stock` (integer) - Cantidad disponible
- `estado` (enum) - activo o inactivo
- `category_id` (FK) - Categoría

---

## 🏷️ Módulo: Categorías

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/categorias` | Listar todas las categorías |
| GET | `/categorias/create` | Mostrar formulario crear |
| POST | `/categorias` | Guardar nueva categoría |
| GET | `/categorias/{id}` | Ver detalles y productos |
| GET | `/categorias/{id}/edit` | Mostrar formulario editar |
| PUT | `/categorias/{id}` | Actualizar categoría |
| DELETE | `/categorias/{id}` | Eliminar categoría |

### Campos
- `nombre` (string, unique) - Nombre único
- `descripcion` (text) - Descripción

---

## 👥 Módulo: Usuarios

| Método | Ruta | Descripción |
|--------|------|-------------|
| GET | `/usuarios` | Listar todos los usuarios |
| GET | `/usuarios/{id}` | Ver detalles del usuario |
| DELETE | `/usuarios/{id}` | Eliminar usuario |

---

## 🛠️ Comandos Útiles

```bash
# Crear migración
php artisan make:migration nombre_migracion

# Crear modelo
php artisan make:model Nombre

# Crear controlador
php artisan make:controller NombreController

# Ejecutar migraciones
php artisan migrate

# Revertir última migración
php artisan migrate:rollback

# Resetear base de datos completamente
php artisan migrate:refresh

# Resetear y sembrar datos
php artisan migrate:refresh --seed

# Ver todas las rutas
php artisan route:list

# Acceder a consola de Laravel
php artisan tinker

# Caché de configuración
php artisan config:cache
```

---

## 🎨 Colores y Estilos (Bootstrap)

| Color | Uso |
|-------|-----|
| #667eea → #764ba2 | Gradiente principal (Morado) |
| #28a745 | Éxito (Verde) |
| #dc3545 | Error (Rojo) |
| #ffc107 | Advertencia (Amarillo) |
| #17a2b8 | Info (Celeste) |

---

## 📝 Validaciones Comunes

### Producto
```php
'nombre' => 'required|string|max:255',
'precio' => 'required|numeric|min:0.01',
'stock' => 'required|integer|min:0',
'estado' => 'required|in:activo,inactivo',
'category_id' => 'required|exists:categories,id',
```

### Categoría
```php
'nombre' => 'required|string|max:255|unique:categories',
'descripcion' => 'nullable|string',
```

### Usuario
```php
'name' => 'required|string|max:255',
'email' => 'required|email|unique:users',
'password' => 'required|min:6|confirmed',
```

---

## 💾 Modelos y Relaciones

### Product Model
```php
class Product extends Model {
    public function category() {
        return $this->belongsTo(Category::class);
    }
}
```

### Category Model
```php
class Category extends Model {
    public function products() {
        return $this->hasMany(Product::class);
    }
}
```

---

## 🔐 Protección de Rutas

```php
// En web.php
Route::middleware('auth')->group(function () {
    // Rutas protegidas aquí
    // Solo usuarios autenticados pueden acceder
});

Route::middleware('guest')->group(function () {
    // Rutas públicas (login, register)
    // Solo usuarios NO autenticados pueden acceder
});
```

---

## 🎯 Middlewares Disponibles

| Middleware | Uso |
|-----------|-----|
| `auth` | Requiere estar autenticado |
| `guest` | Requiere estar SIN autenticar |
| `verified` | Requiere email verificado |
| `throttle:60,1` | Rate limiting |

---

## 📊 Usar en Vistas

```blade
{{-- Información de usuario --}}
{{ Auth::user()->name }}
{{ Auth::user()->email }}

{{-- Verificar autenticación --}}
@auth
    Estás autenticado
@endauth

@guest
    No estás autenticado
@endguest

{{-- Mostrar errores --}}
@error('campo')
    {{ $message }}
@enderror

{{-- Validación de campo --}}
@if($errors->has('email'))
    <span>{{ $errors->first('email') }}</span>
@endif
```

---

## 🚨 Errores Comunes

| Error | Solución |
|-------|----------|
| `Base table or view not found` | Ejecutar `php artisan migrate` |
| `Target class not found` | Verificar namespace en controlador |
| `SQLSTATE[HY000] [1045]` | Credenciales BD incorrectas en .env |
| `No query results` | Verificar que el registro existe en BD |
| `419 CSRF token mismatch` | Agregar `@csrf` en formularios |

---

## 📱 Viewport Responsivos

El proyecto usa Bootstrap 5 que soporta:
- **Mobile:** < 576px
- **Tablet:** 576px - 768px
- **Laptop:** 768px - 992px
- **Desktop:** > 992px

---

## 🔍 Búsqueda Rápida en Código

| Buscar | Archivo |
|--------|---------|
| Autenticación | `AuthController.php` |
| CRUD Productos | `ProductController.php` |
| CRUD Categorías | `CategoryController.php` |
| Dashboard | `DashboardController.php` |
| Relaciones | `Product.php`, `Category.php` |
| Rutas | `routes/web.php` |
| Layout | `layouts/app.blade.php` |

---

## 💡 Ejemplos de Uso

### Obtener todos los productos con su categoría
```php
$products = Product::with('category')->get();
```

### Obtener categoría con sus productos
```php
$category = Category::with('products')->find(1);
```

### Contar productos por categoría
```php
$categories = Category::withCount('products')->get();
```

### Crear un producto
```php
Product::create([
    'nombre' => 'Laptop',
    'precio' => 899.99,
    'stock' => 10,
    'estado' => 'activo',
    'category_id' => 1,
]);
```

### Usuario autenticado actual
```php
$user = Auth::user();
// o
$user = auth()->user();
```

---

## 🎓 Documentación Completa

Para información más detallada, ver:
- **DOCUMENTACION.md** - Guía técnica completa
- **ESTRUCTURA_COMPLETA.md** - Estructura de carpetas
- **CHECKLIST.md** - Lista de componentes

---

## ⚙️ Configuración Importante

Archivo: `.env`

```
APP_NAME="Sistema de Gestión"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desarrollo_web
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=log
```

---

**¡Listo para comenzar! 🚀**

Última actualización: Diciembre 22, 2025
