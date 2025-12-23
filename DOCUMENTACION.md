# 📱 Sistema Web en Laravel + MySQL - Documentación Completa

## 🎯 Descripción General

Sistema web integral desarrollado en Laravel 12 con MySQL, implementando un diseño UX/UI con Bootstrap 5. El proyecto se organiza en **3 módulos funcionales** dentro de una única aplicación Laravel:

1. **MÓDULO 1: Productos** - CRUD completo para gestionar productos
2. **MÓDULO 2: Categorías** - Gestión de categorías con relación 1:N a productos
3. **MÓDULO 3: Panel Administrativo** - Autenticación y dashboard con UX/UI

---

## 📁 Estructura del Proyecto

```
proyecto/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php              # Control de autenticación
│   │   │   ├── Productos/
│   │   │   │   └── ProductController.php       # CRUD de productos
│   │   │   ├── Categorias/
│   │   │   │   └── CategoryController.php      # CRUD de categorías
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php     # Dashboard administrativo
│   │   │       └── UserController.php          # Gestión de usuarios
│   │   └── Middleware/
│   │       └── Authenticate.php                # Middleware de autenticación
│   └── Models/
│       ├── User.php                            # Modelo de usuario
│       ├── Product.php                         # Modelo de producto
│       └── Category.php                        # Modelo de categoría
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2025_12_22_000001_create_categories_table.php
│   │   └── 2025_12_22_000002_create_products_table.php
│   └── seeders/
│       └── DatabaseSeeder.php                  # Datos de ejemplo
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                   # Layout principal
│       ├── auth/
│       │   ├── login.blade.php                 # Formulario de login
│       │   └── register.blade.php              # Formulario de registro
│       ├── productos/
│       │   ├── index.blade.php                 # Listado de productos
│       │   ├── create.blade.php                # Crear producto
│       │   ├── edit.blade.php                  # Editar producto
│       │   └── show.blade.php                  # Detalle de producto
│       ├── categorias/
│       │   ├── index.blade.php                 # Listado de categorías
│       │   ├── create.blade.php                # Crear categoría
│       │   ├── edit.blade.php                  # Editar categoría
│       │   └── show.blade.php                  # Detalle de categoría
│       ├── admin/
│       │   ├── dashboard.blade.php             # Dashboard principal
│       │   └── usuarios/
│       │       ├── index.blade.php             # Listado de usuarios
│       │       └── show.blade.php              # Detalle de usuario
│       └── welcome.blade.php                   # Página de inicio
└── routes/
    └── web.php                                 # Rutas de la aplicación
```

---

## ⚙️ Instalación y Configuración

### Requisitos Previos
- PHP 8.2 o superior
- Composer
- MySQL 5.7 o superior
- Node.js (opcional, para compilar assets)

### Pasos de Instalación

1. **Clonar o preparar el proyecto:**
```bash
cd Desarrollo_web
```

2. **Instalar dependencias:**
```bash
composer install
```

3. **Crear archivo .env:**
```bash
cp .env.example .env
```

4. **Configurar base de datos en .env:**
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desarrollo_web
DB_USERNAME=root
DB_PASSWORD=
```

5. **Generar clave de aplicación:**
```bash
php artisan key:generate
```

6. **Ejecutar migraciones:**
```bash
php artisan migrate
```

7. **Ejecutar seeders (datos de ejemplo):**
```bash
php artisan db:seed
```

8. **Iniciar servidor local:**
```bash
php artisan serve
```

La aplicación estará disponible en `http://localhost:8000`

---

## 🔐 Autenticación

### Credenciales de Prueba
```
Email: admin@example.com
Contraseña: password
```

### Características de Autenticación
- Registro de nuevos usuarios
- Login seguro con hash bcrypt
- Middleware de autenticación en rutas protegidas
- Protección CSRF en todos los formularios
- Sesiones persistentes

---

## 📦 MÓDULO 1: Gestión de Productos

### Funcionalidades
- ✅ CRUD Completo (Crear, Leer, Actualizar, Eliminar)
- ✅ Tabla responsiva con paginación
- ✅ Asignación de categorías
- ✅ Gestión de precios y stock
- ✅ Estados (Activo/Inactivo)
- ✅ Validaciones en formularios
- ✅ Indicadores visuales de stock

### Campos del Producto
- **nombre** (string): Nombre del producto
- **precio** (decimal): Precio en formato decimal
- **stock** (integer): Cantidad disponible
- **estado** (enum): Activo o Inactivo
- **category_id** (foreign key): Referencia a categoría

### Rutas Disponibles
```
GET    /productos              # Listar productos
GET    /productos/create       # Mostrar formulario crear
POST   /productos              # Guardar nuevo producto
GET    /productos/{id}         # Ver detalles
GET    /productos/{id}/edit    # Mostrar formulario editar
PUT    /productos/{id}         # Actualizar producto
DELETE /productos/{id}         # Eliminar producto
```

### Validaciones
- Nombre: requerido, máximo 255 caracteres
- Precio: requerido, numérico, mínimo 0.01
- Stock: requerido, número entero
- Categoría: requerida, debe existir en BD
- Estado: requerido, valores válidos

---

## 🏷️ MÓDULO 2: Gestión de Categorías

### Funcionalidades
- ✅ CRUD Completo
- ✅ Relación 1:N con productos
- ✅ Contador de productos por categoría
- ✅ Validación de eliminación (previene eliminar con productos)
- ✅ Descripción editable
- ✅ Listado de productos asociados

### Campos de Categoría
- **nombre** (string): Nombre único de la categoría
- **descripcion** (text): Descripción opcional

### Relaciones
- Una categoría tiene muchos productos (`hasMany`)
- Un producto pertenece a una categoría (`belongsTo`)

### Rutas Disponibles
```
GET    /categorias             # Listar categorías
GET    /categorias/create      # Mostrar formulario crear
POST   /categorias             # Guardar nueva categoría
GET    /categorias/{id}        # Ver detalles
GET    /categorias/{id}/edit   # Mostrar formulario editar
PUT    /categorias/{id}        # Actualizar categoría
DELETE /categorias/{id}        # Eliminar categoría
```

### Validaciones
- Nombre: requerido, único, máximo 255 caracteres
- Descripción: opcional, texto válido
- No se puede eliminar si tiene productos

---

## 👥 MÓDULO 3: Panel Administrativo

### Subcomponentes

#### 3.1 Autenticación
- Registro de nuevos usuarios
- Login con validación
- Logout seguro
- Recuperación de contraseña (preparado)

#### 3.2 Dashboard
Muestra estadísticas en tiempo real:
- Total de productos
- Total de categorías
- Total de usuarios registrados
- Cantidad de productos con bajo stock
- Tabla de usuarios recientes
- Indicadores visuales con gradientes

#### 3.3 Gestión de Usuarios
- Listado completo de usuarios
- Vista de detalles de usuario
- Eliminación de usuarios (con protección auto-eliminación)
- Información de registro y última actualización

### Diseño UX/UI
- **Sidebar Navegable**: Menú principal con gradiente morado
- **Cards Informativas**: Estadísticas con gradientes coloridos
- **Tabla Responsiva**: Se adapta a todos los dispositivos
- **Alertas de Sesión**: Mensajes de éxito y error
- **Iconos Bootstrap**: Interfaz moderna y profesional

### Rutas Admin
```
GET    /dashboard              # Dashboard principal
GET    /usuarios               # Listar usuarios
GET    /usuarios/{id}          # Ver detalles usuario
DELETE /usuarios/{id}          # Eliminar usuario
```

---

## 🎨 Diseño y UX/UI

### Tecnologías Frontend
- **Bootstrap 5.3**: Framework CSS responsivo
- **Bootstrap Icons**: Iconografía profesional
- **CSS Personalizado**: Gradientes y animaciones

### Características de Diseño
- ✅ Interfaz responsiva (mobile-first)
- ✅ Sidebar con navegación principal
- ✅ Navbar con información de usuario
- ✅ Tablas con hover effects
- ✅ Formularios validados
- ✅ Badges y alerts informativos
- ✅ Gradientes modernos
- ✅ Espaciado y tipografía profesional

### Colores Principales
- Primario: #667eea (Morado azulado)
- Secundario: #764ba2 (Morado oscuro)
- Éxito: #28a745 (Verde)
- Peligro: #dc3545 (Rojo)
- Advertencia: #ffc107 (Amarillo)

---

## 🔍 Modelos y Relaciones

### User (Usuario)
```php
class User extends Model {
    - id: int (PK)
    - name: string
    - email: string (unique)
    - password: string (hashed)
    - created_at: timestamp
    - updated_at: timestamp
}
```

### Category (Categoría)
```php
class Category extends Model {
    - id: int (PK)
    - nombre: string (unique)
    - descripcion: text (nullable)
    - created_at: timestamp
    - updated_at: timestamp
    
    // Relaciones
    - products() -> hasMany(Product)
}
```

### Product (Producto)
```php
class Product extends Model {
    - id: int (PK)
    - nombre: string
    - precio: decimal(10,2)
    - stock: integer
    - estado: enum('activo', 'inactivo')
    - category_id: int (FK)
    - created_at: timestamp
    - updated_at: timestamp
    
    // Relaciones
    - category() -> belongsTo(Category)
}
```

---

## 🛡️ Seguridad

### Implementado
- ✅ Protección CSRF en formularios
- ✅ Contraseñas hasheadas con Bcrypt
- ✅ Validación de entrada en todos los formularios
- ✅ Middleware de autenticación
- ✅ Sesiones seguras
- ✅ Regeneración de token en login/logout
- ✅ Sanitización de datos

### Recomendaciones
- Usar HTTPS en producción
- Configurar rate limiting
- Implementar 2FA (autenticación de dos factores)
- Realizar auditorías de seguridad regulares

---

## 📊 Características Implementadas

### ✅ MÓDULO 1 - Productos
- [x] Migración con todos los campos requeridos
- [x] Modelo Product con relaciones
- [x] ProductController con todos los métodos CRUD
- [x] Vistas Blade responsivas
- [x] Validaciones de entrada
- [x] Formularios con Bootstrap
- [x] Tabla de listado con paginación
- [x] Indicadores visuales de estado

### ✅ MÓDULO 2 - Categorías
- [x] Migración de categorías
- [x] Modelo Category con hasMany
- [x] Modelo Product con belongsTo
- [x] CategoryController CRUD
- [x] Vistas Blade para categorías
- [x] Select en formulario de productos
- [x] Validación de integridad referencial
- [x] Listado de productos por categoría

### ✅ MÓDULO 3 - Panel Admin
- [x] AuthController para login/register
- [x] Middleware de autenticación
- [x] DashboardController con estadísticas
- [x] UserController para gestión
- [x] Sidebar de navegación
- [x] Dashboard con cards informativos
- [x] Tabla de usuarios
- [x] Diseño UX/UI profesional

---

## 🚀 Próximas Mejoras Sugeridas

1. Agregar fotografías a productos
2. Implementar búsqueda y filtros avanzados
3. Generar reportes en PDF
4. Agregar sistema de comentarios/reviews
5. Implementar carrito de compras
6. Agregar notificaciones por email
7. Sistema de permisos y roles
8. Auditoría de cambios
9. Backup automático de BD
10. API REST para integración

---

## 📝 Comandos Útiles

```bash
# Crear migración
php artisan make:migration create_tabla

# Crear modelo
php artisan make:model Nombre

# Crear controlador
php artisan make:controller Nombres/NombreController

# Ejecutar migraciones
php artisan migrate

# Revertir última migración
php artisan migrate:rollback

# Ejecutar seeders
php artisan db:seed

# Resetear BD
php artisan migrate:refresh --seed

# Caché de configuración
php artisan config:cache

# Ver todas las rutas
php artisan route:list
```

---

## 📞 Soporte

Para reportar bugs o sugerir mejoras, contacta al equipo de desarrollo.

**Desarrollo Web - Sistema de Gestión 2025**
