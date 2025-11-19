# 🏗️ ARQUITECTURA - GESTIÓN DE PRODUCTOS

## 🔄 FLUJO GENERAL

```
┌─────────────────┐
│   Navegador     │
│   (Usuario)     │
└────────┬────────┘
         │
         ├─── GET /admin/productos ──────┐
         │                                │
         ├─── POST /admin/productos ──────┤
         │                                │
         ├─── PUT /admin/productos/{id}───┤
         │                                │
         └─── DELETE /admin/productos/{id}─┘
                                          │
                    ┌─────────────────────┘
                    │
                    ▼
         ┌──────────────────────┐
         │   Laravel Router     │
         │   (routes/web.php)   │
         └──────────┬───────────┘
                    │
                    ▼
         ┌──────────────────────────────┐
         │  ProductoController          │
         ├──────────────────────────────┤
         │ - index()                    │
         │ - show($id)                  │
         │ - store()                    │
         │ - update($id)                │
         │ - destroy($id)               │
         │ - storeCategoria()           │
         │ - destroyCategoria()         │
         └──────────┬───────────────────┘
                    │
         ┌──────────┴──────────┐
         │                     │
         ▼                     ▼
    ┌─────────────┐      ┌──────────────┐
    │  Producto   │      │  Categoria   │
    │  (Modelo)   │      │  (Modelo)    │
    └──────┬──────┘      └──────┬───────┘
           │                    │
           └────────┬───────────┘
                    │
                    ▼
         ┌──────────────────────┐
         │   MySQL Database     │
         │   (Railway)          │
         ├──────────────────────┤
         │ - productos          │
         │ - categorias         │
         └──────────────────────┘
```

---

## 📁 ESTRUCTURA DE COMPONENTES

```
FRONTEND (Navegador)
│
├─ productos.blade.php (528 líneas)
│  ├─ HTML (Tarjetas de productos)
│  ├─ Modales (Crear/Editar)
│  ├─ Búsqueda
│  └─ JavaScript (Fetch API)
│
└─ Tailwind CSS + Font Awesome


BACKEND (Laravel)
│
├─ routes/web.php
│  ├─ GET  /admin/productos
│  ├─ GET  /admin/productos/{id}
│  ├─ POST /admin/productos
│  ├─ PUT  /admin/productos/{id}
│  └─ DELETE /admin/productos/{id}
│
├─ Controllers/ProductoController.php
│  ├─ index()          → Listar
│  ├─ show()           → Obtener uno
│  ├─ store()          → Crear
│  ├─ update()         → Actualizar
│  ├─ destroy()        → Eliminar
│  └─ checkAdmin()     → Validar permisos
│
├─ Models/Producto.php
│  ├─ Relación con Categoria
│  ├─ Fillable (campos)
│  └─ Casts (tipos)
│
└─ Models/Categoria.php
   ├─ Relación con Producto
   ├─ Fillable
   └─ Casts


ALMACENAMIENTO
│
├─ storage/app/public/productos/
│  └─ Imágenes subidas
│
├─ public/storage/
│  └─ Link simbólico
│
└─ config/filesystems.php
   └─ Configuración


BASE DE DATOS
│
├─ productos
│  ├─ id_producto (PK)
│  ├─ nombre
│  ├─ descripcion
│  ├─ precio
│  ├─ stock
│  ├─ imagen (URL)
│  ├─ id_categoria (FK)
│  ├─ id_estado
│  └─ fecha_creacion
│
├─ categorias
│  ├─ id_categoria (PK)
│  ├─ nombre
│  ├─ descripcion
│  └─ fecha_creacion
│
└─ usuarios
   ├─ id_usuario
   ├─ correo
   ├─ pin_hash
   ├─ id_role (debe ser 3)
   └─ id_estado
```

---

## 🔐 FLUJO DE AUTENTICACIÓN

```
┌─────────────┐
│   Login     │
└──────┬──────┘
       │
       ▼
┌──────────────────────┐
│  AuthController      │
│  handleLogin()       │
└──────┬───────────────┘
       │
       ├─ Obtener usuario por email
       │
       ├─ Verificar PIN con Hash
       │
       └─ Establecer sesión
          ├─ usuario_id
          ├─ usuario_rol
          └─ usuario_correo
       │
       ▼
┌──────────────────────┐
│  ProductoController  │
│  checkAdmin()        │
│  (verifica rol = 3)  │
└──────────────────────┘
```

---

## 📸 FLUJO DE CARGA DE IMÁGENES

```
┌──────────────────┐
│  Usuario sube    │
│  imagen (2MB)    │
└────────┬─────────┘
         │
         ▼
┌──────────────────────────────────┐
│  FormData                        │
│  ├─ nombre                       │
│  ├─ descripcion                  │
│  ├─ precio                       │
│  ├─ stock                        │
│  ├─ id_categoria                 │
│  └─ imagen (File)                │
└────────┬─────────────────────────┘
         │ Fetch API
         ▼
┌────────────────────────────────────────┐
│  ProductoController::store()           │
│  ├─ Validar (tipos, tamaño)            │
│  ├─ Generar nombre único               │
│  ├─ Guardar en storage/app/public/     │
│  └─ Guardar URL en BD                  │
└────────┬─────────────────────────────────┘
         │
         ├─ storage/app/public/productos/
         │  └─ timestamp_nombre.ext
         │
         └─ BD productos.imagen
            └─ productos/timestamp_nombre.ext
            
         │
         ▼
┌──────────────────────────┐
│  public/storage/         │
│  (link simbólico)        │
│  ├─ /storage/productos/  │
│  └─ timestamp_nombre.ext │
└──────────────────────────┘
         │
         ▼
┌──────────────────────────────┐
│  Navegador                   │
│  <img src="/storage/...">    │
└──────────────────────────────┘
```

---

## 🔄 CICLO CRUD DE PRODUCTOS

### CREATE (Crear)
```
1. Usuario hace clic "Nuevo Producto"
   └─> abrirModalProducto()
   
2. Usuario completa formulario
   └─> Valida en frontend
   
3. Usuario hace clic "Guardar"
   └─> guardarProducto()
   
4. FormData con imagen
   └─> POST /admin/productos
   
5. ProductoController::store()
   ├─ Validar datos
   ├─ Procesar imagen
   ├─ Crear registro
   └─ JSON response
   
6. Frontend recibe respuesta
   └─> cargarProductos() (refresh)
   
7. Usuario ve nuevo producto en tarjeta
```

### READ (Leer)
```
1. Página carga
   └─> cargarProductos()
   
2. Fetch /admin/productos
   └─> ProductoController::index()
   
3. BD retorna productos con categorías
   
4. Frontend renderiza tarjetas
   └─> mostrarProductos()
   
5. Usuario ve grid de productos
```

### UPDATE (Actualizar)
```
1. Usuario hace clic "Editar"
   └─> editarProducto(id)
   
2. Fetch /admin/productos/{id}
   └─> ProductoController::show()
   
3. Frontend llena modal con datos actuales
   
4. Usuario modifica campos (incluyendo imagen)
   
5. Usuario hace clic "Guardar"
   └─> guardarProducto()
   
6. Fetch PUT /admin/productos/{id}
   ├─ Elimina imagen anterior
   ├─ Sube nueva imagen
   └─ Actualiza BD
   
7. Frontend refresh: cargarProductos()
```

### DELETE (Eliminar)
```
1. Usuario hace clic "Eliminar"
   └─> eliminarProducto(id)
   
2. Confirmación: ¿Está seguro?
   
3. Fetch DELETE /admin/productos/{id}
   ├─ Elimina imagen de storage
   ├─ Elimina registro de BD
   └─ JSON response
   
4. Frontend: cargarProductos()
   
5. Tarjeta desaparece
```

---

## 📊 MODELO DE DATOS

### Productos
```sql
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    stock INT,
    imagen VARCHAR(255),
    id_categoria INT FOREIGN KEY,
    id_estado INT DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Categorías
```sql
CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) UNIQUE NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 🔗 RELACIONES

```
┌─────────────┐
│  Usuario    │
│  (id_role=3)│  (Admin)
└──────┬──────┘
       │
       └──> Accede a:
            ├─ ProductoController
            ├─ Crear productos
            ├─ Editar productos
            └─ Eliminar productos

┌─────────────┐         ┌──────────────┐
│ Producto    │ 1..N    │ Categoría    │
│  1..N      ├─────────>│  1           │
│            │          │              │
└─────────────┘         └──────────────┘

Producto N ---< 1 Categoría
```

---

## 🎨 COMPONENTES FRONTEND

```
productos.blade.php
├─ KPI Cards (3)
│  ├─ Total productos
│  ├─ Stock bajo
│  └─ Ventas mes
│
├─ Main Grid (3 cols)
│  ├─ Search bar
│  ├─ Botón "Nuevo"
│  └─ Producto Cards (Grid)
│     ├─ Imagen
│     ├─ Nombre + Desc
│     ├─ Precio + Stock
│     └─ Botones (Editar, Eliminar)
│
├─ Sidebar (1 col)
│  ├─ Categorías List
│  └─ Botón "+"
│
├─ Modal Producto
│  ├─ Form fields (nombre, precio, etc)
│  ├─ File input (imagen)
│  ├─ Image preview
│  └─ Botones (Cancelar, Guardar)
│
├─ Modal Categoría
│  ├─ Input nombre
│  └─ Botones (Cancelar, Crear)
│
└─ Toast Container
   └─ Notificaciones dinámicas
```

---

## 🔒 VALIDACIONES

### Frontend
```javascript
- Campos requeridos
- Tipo de archivo (imagen)
- Tamaño de archivo (<2MB)
- Número min/max
- Valores en rango
```

### Backend
```php
- Autenticación (rol = 3)
- Campos requeridos
- Tipos correctos
- Unicidad (categoría nombre)
- Integridad referencial
```

---

## 🌐 ENDPOINTS RESUMEN

| # | Método | Ruta | Función |
|---|--------|------|---------|
| 1 | GET | `/admin/productos` | Listar todos |
| 2 | GET | `/admin/productos/{id}` | Obtener uno |
| 3 | POST | `/admin/productos` | Crear |
| 4 | PUT | `/admin/productos/{id}` | Actualizar |
| 5 | DELETE | `/admin/productos/{id}` | Eliminar |
| 6 | POST | `/admin/categorias` | Crear cat |
| 7 | DELETE | `/admin/categorias/{id}` | Eliminar cat |

---

## 📦 ARCHIVOS RELACIONADOS

```
rutas
 └─ web.php ............................ 7 rutas

controladores
 └─ ProductoController.php ............. 222 líneas

modelos
 ├─ Producto.php ....................... Relaciones
 └─ Categoria.php ...................... Relaciones

vistas
 └─ admin/productos.blade.php .......... 528 líneas

migraciones
 ├─ create_productos_table.php
 └─ create_categorias_table.php

seeders
 └─ ProductosSeeder.php ................ 5+5 datos

almacenamiento
 └─ storage/app/public/productos/ ...... Imágenes

utilidades
 ├─ test_productos.php
 ├─ check_db.php
 └─ SCRIPT_RESET_PRODUCTOS.sql
```

---

**Warmi 360 - Arquitectura de Gestión de Productos**
**Visualización de Sistema - 19 de Noviembre de 2025**
