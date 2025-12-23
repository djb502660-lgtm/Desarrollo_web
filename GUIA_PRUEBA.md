# 🎯 GUÍA DE PRUEBA - PASO A PASO

## Antes de Comenzar

Para que funcionen todas las pruebas, necesitas:
1. ✅ PHP 8.2+ instalado en Laragon
2. ✅ Base de datos `database.sqlite` existente
3. ✅ Migraciones ejecutadas (`php artisan migrate --seed`)

---

## 🚀 Paso 1: Verificar PHP

Abre PowerShell/CMD y ejecuta:

```powershell
php -v
```

**Resultado esperado:**
```
PHP 8.2.0 (cli) (built: Dec 2, 2023, 22:31:32)
Copyright (c) The PHP Group
Zend Engine v4.2.0
```

❌ Si ves `PHP 8.0.30`:
- Instala PHP 8.2+ siguiendo: `INSTALAR_PHP_8.2.md`

---

## 🚀 Paso 2: Ejecutar Migraciones

```powershell
cd C:\laragon\www\Desarrollo_web
php artisan migrate --seed
```

**Resultado esperado:**
```
Migration table created successfully.
Running migrations:
  2025_01_22_000000_create_users_table
  2025_01_22_000001_create_categories_table
  2025_01_22_000002_create_products_table
✓ Migrated: 2025_01_22_000000_create_users_table
✓ Migrated: 2025_01_22_000001_create_categories_table
✓ Migrated: 2025_01_22_000002_create_products_table

Seeding database...
✓ Seeded: DatabaseSeeder
Database seeding completed successfully.
```

---

## 🚀 Paso 3: Inicia el Servidor

```powershell
php artisan serve
```

**Resultado esperado:**
```
Laravel development server started on [http://127.0.0.1:8000]
```

---

## 🌐 Paso 4: Accede al Sistema

Abre tu navegador y ve a:
```
http://127.0.0.1:8000
```

Deberías ver la página de bienvenida.

**Haz clic en "Panel de Control"** (o ve directamente a `/login`)

---

## 🔐 Paso 5: Login

```
Email:    test@example.com
Password: password
```

**Resultado esperado:**
- ✅ Dashboard con estadísticas
- ✅ Menú lateral con opciones
- ✅ 3 productos, 4 categorías, 2 usuarios

---

## ✅ Prueba 1: Editar Categoría

### Instrucciones:
1. En el menú, haz clic en **"Categorías"**
2. Verás la tabla con: Electrónica, Ropa, Libros, Deportes
3. Haz clic en el botón **"✏️"** (editar) en la fila de "Electrónica"

### Resultado Esperado:
✅ **ANTES ERA ERROR** ← Ahora debería abrir el formulario

```
┌────────────────────────────┐
│ ✏️ Editar Categoría         │
├────────────────────────────┤
│ Nombre: [Electrónica____]  │
│ Descripción: [_________]   │
│               [_________]  │
│                            │
│ [Guardar] [Ver] [Cancelar] │
└────────────────────────────┘
```

### Prueba del Cambio:
1. Cambia el nombre a "Electrónica - Actualizado"
2. Haz clic en **"Ver"** (nuevo botón)
3. Deberías ver los detalles de la categoría
4. Vuelve a edición y guarda

---

## ✅ Prueba 2: Ver Categoría con Productos

### Instrucciones:
1. En la tabla de Categorías
2. Haz clic en el botón **"👁️"** (ver) en la fila de "Electrónica"

### Resultado Esperado:
```
┌─────────────────────────────────┐
│ ℹ️ Detalles de la Categoría     │
├─────────────────────────────────┤
│ Nombre: Electrónica             │
│ Descripción: Productos...       │
│ Productos: 3                    │
│                                 │
│ Tabla de Productos:             │
│ ┌──────────┬──────┬──────┬────┐ │
│ │Nombre    │Precio│Stock │Act.│ │
│ │TV 50"    │$499  │5     │[✏️]│ │
│ │Radio     │$19   │12    │[✏️]│ │
│ │Lámpara   │$29   │8     │[✏️]│ │
│ └──────────┴──────┴──────┴────┘ │
│                                 │
│ [✏️ Editar] [🗑️ Eliminar]      │
│ [← Volver]                      │
└─────────────────────────────────┘
```

**Nuevo en esta vista:**
- ✅ Tabla de productos con enlaces
- ✅ Botón "Editar Categoría"
- ✅ Botón "Eliminar Categoría" (si no hay productos)

---

## ✅ Prueba 3: Eliminar Categoría (Protegido)

### Instrucciones:
1. Estás en la vista de detalles de "Electrónica"
2. Mira el botón "🗑️ Eliminar Categoría"

### Resultado Esperado:
```
El botón está DESHABILITADO (gris) con el mensaje:
"No se puede eliminar. Existen productos asignados."
```

**Por qué?** La categoría Electrónica tiene 3 productos, así que no se puede eliminar.

### Prueba Eliminar una Sin Productos:
1. Ve a **Libros** (que no tiene productos)
2. Haz clic en Ver
3. El botón "🗑️ Eliminar" está **HABILITADO** ✅
4. Haz clic en él
5. Confirma la acción

---

## ✅ Prueba 4: Editar Producto

### Instrucciones:
1. Ve a **"Productos"** en el menú
2. Haz clic en **"✏️"** en la fila de cualquier producto

### Resultado Esperado:
```
┌──────────────────────────┐
│ ✏️ Editar Producto        │
├──────────────────────────┤
│ Nombre: [_____________]  │
│ Categoría: [dropdown]    │
│ Precio: [___________]    │
│ Stock: [___________]     │
│ Estado: [dropdown]       │
│                          │
│ [Guardar] [Ver] [Cancel]│
└──────────────────────────┘
```

**Nueva funcionalidad:**
- ✅ Botón "Ver" para visualizar antes de guardar
- ✅ Mensajes de error si hay problemas

---

## ✅ Prueba 5: Eliminar Producto

### Instrucciones:
1. Ve a **"Productos"**
2. Haz clic en el botón **"👁️"** (ver) de un producto

### Resultado Esperado:
```
┌───────────────────────────┐
│ ℹ️ Detalles del Producto  │
├───────────────────────────┤
│ Nombre: TV 50"            │
│ Categoría: Electrónica    │
│ Precio: $499.00           │
│ Stock: 5 unidades         │
│ Estado: Activo            │
│ Creado: 22/12/2025        │
│                           │
│ [✏️ Edit] [🗑️ Del] [←]   │
└───────────────────────────┘
```

3. Haz clic en **"🗑️ Eliminar Producto"**
4. Confirma con el mensaje:
   ```
   ¿Estás seguro de que deseas eliminar este PRODUCTO?
   ```
5. El producto se eliminará ✅

---

## ✅ Prueba 6: Gestionar Usuarios

### Instrucciones:
1. Ve a **"Usuarios"** en el menú
2. Verás una tabla con los usuarios

### Resultado Esperado:
```
Tabla:
┌────┬──────────┬──────────────────┬────────┐
│ ID │ Nombre   │ Email            │ Acciones│
├────┼──────────┼──────────────────┼────────┤
│ 1  │ Admin    │ test@example.com │[👁️] Tú │
│ 2  │ User 2   │ user2@example... │[👁️][🗑️]│
└────┴──────────┴──────────────────┴────────┘
```

**Observa:**
- Tu usuario muestra "Tú" (no puedes eliminarte)
- Otros usuarios tienen botón "🗑️"

---

## ✅ Prueba 7: Ver Usuario sin Poder Eliminarse

### Instrucciones:
1. En la tabla de Usuarios
2. Haz clic en **"👁️"** en tu usuario

### Resultado Esperado:
```
┌──────────────────────────┐
│ ℹ️ Detalles del Usuario  │
├──────────────────────────┤
│ Nombre: Admin            │
│ Email: test@example.com  │
│                          │
│ [🗑️ Eliminar (GRIS)]    │
│ [← Volver]               │
└──────────────────────────┘
```

**El botón de eliminar está DESHABILITADO:**
- Tooltip: "No puedes eliminar tu propia cuenta."

---

## ✅ Prueba 8: Eliminar Otro Usuario

### Instrucciones:
1. Vuelve a la tabla de Usuarios
2. Haz clic en **"👁️"** en "User 2"

### Resultado Esperado:
```
┌──────────────────────────┐
│ ℹ️ Detalles del Usuario  │
├──────────────────────────┤
│ Nombre: User 2           │
│ Email: user2@example... │
│                          │
│ [🗑️ Eliminar Usuario]   │
│ [← Volver]               │
└──────────────────────────┘
```

3. Haz clic en **"🗑️ Eliminar Usuario"**
4. Confirma:
   ```
   ¿Estás seguro de eliminar este usuario? 
   Esta acción no se puede deshacer.
   ```
5. Usuario eliminado ✅

---

## 📋 Checklist de Pruebas

Marca todas las pruebas que completaste:

### Categorías ✅
- [ ] Editar categoría (funciona sin error)
- [ ] Ver detalles con tabla de productos
- [ ] Botón "Ver" en edición
- [ ] Protección: No eliminar si hay productos
- [ ] Eliminar categoría sin productos

### Productos ✅
- [ ] Editar producto
- [ ] Ver detalles del producto
- [ ] Botón "Ver" en edición
- [ ] Eliminar producto (con confirmación clara)

### Usuarios ✅
- [ ] Ver lista de usuarios
- [ ] Ver detalles de usuario
- [ ] Botón deshabilitado para eliminarse a sí mismo
- [ ] Eliminar otro usuario (con confirmación específica)

### Mensajes ✅
- [ ] Errores de validación muestran en alerta
- [ ] Confirmaciones son específicas (producto/categoría/usuario)
- [ ] Mensajes de éxito aparecen

---

## 🎉 ¡Todo Funciona! 

Si pasaste todas las pruebas:

```
┌─────────────────────────────┐
│  ✅ SISTEMA COMPLETAMENTE  │
│  ✅ FUNCIONAL Y SEGURO     │
│  ✅ LISTO PARA USAR        │
└─────────────────────────────┘
```

---

## 🐛 Si Encuentras Problemas

### Error: "Table not found"
- Verifica que ejecutaste: `php artisan migrate --seed`
- Revisa que `database/database.sqlite` existe

### Error: "419 Token Expired"
- Cierra todas las pestañas del navegador
- Abre nueva ventana de incógnito
- Accede nuevamente

### Error: "Columna no existe"
- Ejecuta migraciones nuevamente:
  ```
  php artisan migrate:refresh --seed
  ```

### Error: "PHP version issue"
- Verifica: `php -v`
- Actualiza a PHP 8.2+ (ver: `INSTALAR_PHP_8.2.md`)

---

## 📞 Soporte

Si tienes preguntas:
1. Revisa los archivos de documentación:
   - `GUIA_MEJORAS.md`
   - `README_MEJORAS.md`
   - `ANTES_Y_DESPUES.md`

2. Revisa los logs:
   ```
   storage/logs/laravel.log
   ```

3. Abre la consola de desarrollador (F12) en el navegador

---

## 🎓 Lo Que Aprendiste

✅ Cómo funcionan los formularios en Laravel
✅ Cómo proteger operaciones de eliminación
✅ Cómo prevenir auto-eliminación de usuarios
✅ Cómo mostrar errores de validación
✅ Cómo generar URLs con parámetros correctos

---

**¡Felicidades! Has completado todas las pruebas del sistema.** 🎉

Ahora tienes un **sistema CRUD completamente funcional** con:
- ✅ 3 módulos (Categorías, Productos, Usuarios)
- ✅ Validación y manejo de errores
- ✅ Protecciones de seguridad
- ✅ UI/UX mejorada
- ✅ Documentación completa

---

**Próximo paso**: Desarrollar nuevas funcionalidades o deploying en servidor de producción.

