# 🚀 Guía de Inicio Rápido

## 1️⃣ Configuración de la Base de Datos

Crea una base de datos MySQL con el nombre `desarrollo_web`:

```sql
CREATE DATABASE desarrollo_web;
```

## 2️⃣ Configurar archivo .env

Edita el archivo `.env` y configura la conexión a la base de datos:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=desarrollo_web
DB_USERNAME=root
DB_PASSWORD=
```

## 3️⃣ Ejecutar Migraciones

```bash
php artisan migrate
```

## 4️⃣ Poblar Base de Datos (Opcional)

Para cargar datos de ejemplo:

```bash
php artisan db:seed
```

## 5️⃣ Iniciar Servidor

```bash
php artisan serve
```

Accede a: **http://localhost:8000**

---

## 🔑 Credenciales de Prueba

Si ejecutaste el seeder, usa:

- **Email:** admin@example.com
- **Contraseña:** password

O crea tu propia cuenta registrándote.

---

## 📋 Acceso a Módulos

Una vez autenticado:

- 📊 **Dashboard:** http://localhost:8000/dashboard
- 📦 **Productos:** http://localhost:8000/productos
- 🏷️ **Categorías:** http://localhost:8000/categorias
- 👥 **Usuarios:** http://localhost:8000/usuarios

---

## ✨ Características Principales

✅ CRUD completo de productos con categorías
✅ Gestión de categorías con relaciones
✅ Panel administrativo con dashboard
✅ Sistema de autenticación seguro
✅ Interfaz responsiva con Bootstrap 5
✅ Validaciones en tiempo real
✅ Diseño UX/UI profesional

---

**¡Listo para comenzar! 🎉**
