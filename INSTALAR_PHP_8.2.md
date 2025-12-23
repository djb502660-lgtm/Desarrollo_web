# 🔧 INSTALACIÓN DE PHP 8.2+ EN LARAGON

## Problema Actual
```
PHP Fatal error: Composer detected issues in your platform: 
Your Composer dependencies require a PHP version ">= 8.2.0". 
You are running 8.0.30.
```

**Solución**: Actualizar PHP a versión 8.2 o superior.

---

## Opción 1: Usando Laragon UI (Recomendado) 🖱️

### Paso 1: Abre Laragon
- Haz clic en el icono de Laragon en la bandeja del sistema
- O busca "Laragon" en el menú Inicio

### Paso 2: Accede al Administrador de Versiones
```
Menú → PHP → Version Manager
```

O directamente:
```
Menú → All → Version Manager (PHP)
```

### Paso 3: Descarga PHP 8.2+
1. En la ventana que se abre, verás una lista de versiones disponibles
2. Busca y selecciona **PHP 8.2** o **PHP 8.3** (cualquiera ≥ 8.2)
3. Haz clic en el botón de descarga (↓) junto a la versión
4. Espera a que se descargue (puede tomar unos minutos)

### Paso 4: Activa la Nueva Versión
1. Una vez descargada, verás un checkbox ☐ 
2. Marca el checkbox para **PHP 8.2** (o la versión que descargaste)
3. Laragon automáticamente hará switch
4. Si te pide reiniciar el servicio, acepta

### Paso 5: Verifica la Instalación
Abre PowerShell/CMD y ejecuta:
```bash
php -v
```

Deberías ver algo como:
```
PHP 8.2.0 (cli) (built: Dec 2, 2023, 22:31:32) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.2.0, Copyright (c) Zend Technologies
```

---

## Opción 2: Descargar Manualmente

### Paso 1: Descarga PHP 8.2
1. Ve a: **https://windows.php.net/downloads/releases/**
2. Busca la versión más reciente de PHP 8.2 o 8.3
3. Descarga: `php-8.2.x-Win32-vs16-x64.zip` (o similar)

### Paso 2: Localiza la carpeta PHP en Laragon
```
C:\laragon\bin\php
```

### Paso 3: Extrae el archivo descargado
1. Descomprime el ZIP descargado
2. Copia el contenido a `C:\laragon\bin\php\php-8.2.x\`

### Paso 4: Cambia en Laragon
```
Menú → PHP → Selecciona PHP 8.2
```

---

## Opción 3: Desde PowerShell (Avanzado) 🚀

### Paso 1: Abre PowerShell como Administrador
```powershell
# Haz clic derecho en PowerShell → Ejecutar como administrador
```

### Paso 2: Navega a la carpeta de Laragon
```powershell
cd C:\laragon\bin\php
ls  # Lista las versiones instaladas
```

### Paso 3: (Opcional) Descarga PHP 8.2
```powershell
# Si no está descargado aún
$url = "https://windows.php.net/downloads/releases/php-8.2.0-Win32-vs16-x64.zip"
$output = "php-8.2.0.zip"
Invoke-WebRequest -Uri $url -OutFile $output
Expand-Archive -Path $output -DestinationPath "php-8.2.0"
```

### Paso 4: Cambia la versión en Laragon
```
Menú → PHP → PHP 8.2
```

---

## Verificación Después de Actualizar ✅

### Paso 1: Abre PowerShell/CMD

### Paso 2: Navega a tu proyecto
```powershell
cd C:\laragon\www\Desarrollo_web
```

### Paso 3: Verifica PHP
```bash
php -v
```

Debería mostrar PHP 8.2+ 

### Paso 4: Ejecuta las migraciones
```bash
php artisan migrate --seed
```

Si ves algo como:
```
  Migration table created successfully.
  Running migrations: 2025_01_22_000000_create_users_table
  Migration: 2025_01_22_000000_create_users_table
  ✓ Migrated:  2025_01_22_000000_create_users_table
  ...
  Seeding: DatabaseSeeder
  ✓ Seeded:  DatabaseSeeder
```

**¡Felicidades! ✅ Las migraciones se ejecutaron correctamente**

---

## Solución de Problemas 🐛

### Problema: "PHP command not found"
**Solución**: Reinicia PowerShell/CMD después de cambiar la versión en Laragon

### Problema: "Still requires PHP 8.0.30"
**Solución**: 
1. Cierra Laragon completamente
2. Abre Laragon nuevamente
3. Espera a que cargue (mira la bandeja del sistema)
4. Intenta de nuevo

### Problema: Descarga incompleta
**Solución**:
1. Ve a `Menú → PHP → Version Manager`
2. Busca la versión que descargaste
3. Haz clic en el botón X rojo para desinstalar
4. Descarga de nuevo

### Problema: "Permission denied"
**Solución**: Abre PowerShell como Administrador
1. Busca PowerShell
2. Haz clic derecho → "Ejecutar como administrador"
3. Intenta de nuevo

---

## Después de Actualizar PHP 🎯

Una vez que PHP 8.2+ esté activo:

### 1. Ejecuta las migraciones
```bash
cd C:\laragon\www\Desarrollo_web
php artisan migrate --seed
```

### 2. Verifica que se crearon las tablas
```bash
php artisan tinker
>>> DB::table('users')->count();
# Debería mostrar: 1
>>> DB::table('categories')->count();
# Debería mostrar: 4
>>> DB::table('products')->count();
# Debería mostrar: 9
```

### 3. Inicia el servidor
```bash
php artisan serve
```

### 4. Accede a la aplicación
```
http://127.0.0.1:8000
```

**Login:**
- Email: `test@example.com`
- Contraseña: `password`

---

## Verificación Final ✨

Después de completar todo, deberías poder:

✅ Ver la lista de categorías
✅ Hacer clic en "Editar" sin errores
✅ Editar una categoría
✅ Ver los productos de una categoría
✅ Crear, editar y eliminar productos
✅ Ver y eliminar usuarios
✅ Todo debe funcionar sin errores

---

## Notas Importantes 📝

- **Laragon maneja automáticamente Apache y MySQL**, solo necesitas cambiar PHP
- **No necesitas reiniciar Windows**, solo Laragon
- **Las bases de datos se crearán automáticamente** con `php artisan migrate`
- **Los datos de prueba se insertarán automáticamente** con `--seed`
- **Puedes volver a PHP 8.0 después** si necesitas (pero las migraciones requieren 8.2+)

---

## Para Expertos: Cambiar PHP desde Línea de Comandos

Si prefieres usar completamente PowerShell:

```powershell
# Ver versión actual
php -v

# Listar versiones instaladas
ls C:\laragon\bin\php

# Cambiar en el archivo de configuración de Laragon (avanzado)
# C:\laragon\laragon.ini
# Busca: PHP=php
# Cambia a: PHP=php-8.2.0 (o tu versión)
```

---

## Contacto / Ayuda 📞

Si tienes problemas después de estos pasos:
1. Verifica que PHP 8.2+ está activo: `php -v`
2. Revisa los logs: `storage/logs/laravel.log`
3. Asegúrate que la carpeta `database/database.sqlite` existe
4. Intenta ejecutar migraciones de nuevo

---

**Status**: 🟢 Listo para actualizar
**Tiempo estimado**: 15-30 minutos
**Dificultad**: ⭐ Fácil (siguiendo estos pasos)
