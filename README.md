# VOCHITO – Envíos y Ventas

## Descripción del proyecto

**VOCHITO** es una aplicación web desarrollada con Laravel 12 que adapta el sistema original de Vochito a una estructura basada en el patrón Modelo-Vista-Controlador (MVC).

El sistema está enfocado en la gestión de productos y pedidos de tiendas locales, además de contar con módulos para el seguimiento y administración de las operaciones.

El proyecto forma parte de una práctica académica orientada al desarrollo web, el uso de rutas, vistas Blade, controladores, peticiones HTTP y operaciones CRUD.

## Objetivo

Desarrollar una aplicación web con Laravel que permita administrar productos y pedidos, conservar las interfaces del proyecto original y aplicar operaciones CRUD mediante una estructura organizada.

## Tecnologías utilizadas

- PHP 8.2 o superior.
- Laravel 12.
- Blade.
- PostgreSQL.
- HTML5 y CSS3.
- JavaScript.
- Bootstrap 5.3.
- Font Awesome 6.5.
- Git y GitHub.
- Visual Studio Code.

## Funcionalidades

### Productos

- Registrar productos.
- Consultar el listado de productos.
- Editar información de los productos.
- Eliminar productos.
- Buscar productos por nombre.
- Consultar el catálogo de productos activos.
- Evitar nombres de productos duplicados.
- Impedir eliminar productos que tengan pedidos relacionados.
- Registrar cada alta, edición y eliminación de productos y mostrarla en "Cambios en productos", al final de `/historial`.

### Pedidos

- Registrar pedidos.
- Consultar pedidos registrados.
- Editar información de los pedidos.
- Cancelar pedidos.
- Filtrar por cliente, estatus y fechas de entrega.
- Actualizar el estatus de los pedidos.
- Validar cantidades y fechas de entrega.

### Usuarios y autenticación

- Inicio de sesión.
- Registro de usuarios.
- Cierre de sesión.
- Administración de usuarios.
- Edición y eliminación de cuentas.
- Control de permisos de administrador.
- Validación de credenciales.

### Otros módulos

- Búsquedas e historial.
- Incidencias.
- Notificaciones.
- Evidencias de entrega.
- Cancelaciones y modificaciones.
- Reportes de desempeño.
- Tiempo de respuesta.
- Contacto y ayuda.
- Requerimientos no funcionales.

## Estructura del proyecto

```text
Vochito_Lara_app_2026/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   └── Requests/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── public/
│   ├── css/
│   ├── js/
│   └── img/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── partials/
│       └── vochito/
├── routes/
│   └── web.php
├── .env.example
├── composer.json
└── README.md
```

## Operaciones CRUD

Los módulos que administran registros utilizan las operaciones correspondientes:

| Método HTTP | Operación | Descripción                                                        |
| ----------- | --------- | ------------------------------------------------------------------ |
| GET         | Read      | Consultar registros.                                               |
| POST        | Create    | Registrar nuevos registros.                                        |
| PUT         | Update    | Modificar registros existentes.                                    |
| DELETE      | Delete    | Eliminar registros.                                                |
| PATCH       | Update    | Actualizar parcialmente un registro, como el estatus de un pedido. |

No todos los módulos requieren las cuatro operaciones; por ejemplo, las búsquedas y los reportes se enfocan principalmente en consultas.

## Base de datos

La aplicación utiliza modelos y migraciones para organizar la información.

Entre las tablas utilizadas se encuentran:

| Tabla       | Información                                                 |
| ----------- | ----------------------------------------------------------- |
| productos   | Nombre, descripción, precio, stock y estado.                |
| pedidos     | Cliente, producto relacionado, cantidad, entrega y estatus. |
| solicitudes | Solicitudes de cancelación y modificación.                  |
| users       | Información de usuarios y permisos.                         |
| producto_cambios | Cambios hechos a los productos: nombre, acción (creado, editado o eliminado) y detalle. Sin llave foránea, para conservar el registro al eliminar el producto. |

La relación entre productos y pedidos se establece mediante la llave foránea `producto_id`. Las solicitudes se relacionan con los pedidos mediante `pedido_id`.

## Instalación y ejecución

### 1. Clonar el repositorio

```bash
git clone https://github.com/naomivimid-lang/Vochito_Lara_app_2026.git
```

### 2. Entrar a la carpeta

```bash
cd Vochito_Lara_app_2026
```

### 3. Instalar dependencias

```bash
composer install
```

### 4. Configurar el archivo de entorno

En PowerShell:

```powershell
Copy-Item .env.example .env
```

### 5. Generar la clave de Laravel

```bash
php artisan key:generate
```

### 6. Configurar PostgreSQL

Crear una base de datos y configurar las credenciales correspondientes en el archivo `.env`.

Ejemplo:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=laravel
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_contraseña
```

### 7. Ejecutar las migraciones y los datos de prueba

```bash
php artisan migrate --seed
```

### 8. Iniciar el servidor

```bash
php artisan serve
```

Abrir en el navegador:

```text
http://127.0.0.1:8000
```

---

# Participaciones de los integrantes

## MI PARTE

**Nombre:** Rodrigo Carpio Campos.

### Actividades desarrolladas

Durante el desarrollo del proyecto VOCHITO – Envíos y Ventas, participé en la implementación y configuración de las siguientes funcionalidades:

- **Módulo de autenticación:** implementación del inicio y cierre de sesión de usuarios.
- **Registro de usuarios:** creación de la funcionalidad para registrar nuevas cuentas.
- **CRUD de usuarios:** implementación de las operaciones para consultar, editar y eliminar usuarios.
- **Control de acceso:** configuración de permisos para restringir el acceso al administrador.
- **Controladores:** desarrollo y modificación de `AuthController` y `UserController`.
- **Rutas:** configuración de rutas para el registro, inicio de sesión y administración de usuarios.
- **Vistas Blade:** trabajo en las interfaces de inicio de sesión, registro y administración de usuarios.
- **Validaciones:** implementación de validaciones para nombres, correos electrónicos y contraseñas.

### Objetivo de mi participación

Contribuir al desarrollo de la aplicación mediante la implementación de funcionalidades de autenticación y administración de usuarios, aplicando el patrón MVC de Laravel, las operaciones CRUD y el uso de Git para el control de versiones.

### Capturas de pantalla de MIAS

#### Página principal

![Página principal](public/img/HG1.png)

![Página principal](public/img/HHG2.png)

---

## Módulo de Cancelaciones, Modificaciones y Reportes

**Nombre:** Lorenzana Hernández Aarón Dahir.

### Actividades desarrolladas

- **Cancelaciones y modificaciones (`/cancelacion`, `/modificacion`):** registro, consulta, filtrado por estado, aprobación, rechazo y eliminación de solicitudes mediante `SolicitudController`, usando un formulario reutilizable (`partials/form_solicitud.blade.php`) integrado al layout principal (`layouts/app.blade.php`).
- **Validaciones y regla de negocio:** validación en el servidor con `StoreSolicitudRequest` y `UpdateSolicitudRequest`; bloqueo de solicitudes cuando el pedido ya está en estatus _En tránsito_ y cambio automático del pedido a _Cancelado_ al aprobar una cancelación.
- **Reporte de desempeño (`/reporte-desempeno`):** cálculo de pedidos entregados a tiempo, retrasados y cancelados por rango de fechas mediante `ReporteController` y `GenerarReporteRequest`.
- **Base de datos y rutas:** migración `solicitudes` con relación `belongsTo` / `hasMany` hacia `Pedido` (`pedido_id`), rutas RESTful con `Route::resource()` y datos de prueba en `SolicitudSeeder`.

---

## Mi participación: Integración del apartado Tiempo de respuesta

**Nombre:** Geazul Guadalupe Ortiz Salguero.

### Actividades desarrolladas

Durante el desarrollo del proyecto VOCHITO – Envíos y Ventas, participé en la integración del acceso al apartado de Tiempo de respuesta dentro de la interfaz principal del sistema.

Las actividades realizadas fueron:

- **Integración del botón:** incorporación de la opción Tiempo de respuesta en el menú desplegable de Pedidos.
- **Navegación de la interfaz:** organización del acceso para que los usuarios puedan localizar y abrir el apartado desde la pantalla principal.
- **Vinculación de rutas:** conexión de la opción del menú con la ruta `vochito.tiempo_respuesta`.
- **Integración de la vista Blade:** vinculación del acceso con la vista `tiempo_respuesta.blade.php`.
- **Organización de la interfaz:** mejora de la navegación del sistema mediante la incorporación de una opción dentro del menú de Pedidos.

### Objetivo de mi participación

Facilitar el acceso al apartado de Tiempo de respuesta mediante su integración en el menú desplegable de Pedidos, mejorando la organización y navegación de la interfaz del sistema.

### Aportación al proyecto

Mi contribución se enfocó en la navegación de la aplicación web y la integración de una nueva opción en la interfaz principal, utilizando las rutas de Laravel y las vistas Blade para conectar los elementos visuales con las secciones correspondientes del sistema.

![Menú de pedidos](public/img/menu.jpeg)

![Tiempo de respuesta](public/img/Tiemporespuesta.jpeg)

---

## Aportaciones de Guerrero López Miguel Ángel

### Issue #3 (Miguel): Pedidos y productos (CRUD principal)

**Interfaces trabajadas:**

- `pedidos/` (`index`, `create`, `edit` y `_form`), que reemplaza a `pedidos.blade.php`
- `productos/` (`index`, `create`, `edit` y `_form`), que reemplaza a `productos.blade.php`
- `catalogo.blade.php`

**Actividades realizadas:**

- Registro de pedidos con el producto elegido de una lista de productos activos. Todo pedido inicia con el estatus "Orden recibida".
- Consulta de los pedidos registrados con número de orden (`PO-0001`) y filtros por cliente, estatus y rango de fechas de entrega.
- Modificación de pedidos con el formulario precargado, incluida la fecha de entrega y el estatus.
- Cancelación (eliminación) de pedidos con confirmación antes de borrar.
- Registro y consulta de productos, con búsqueda por nombre.
- Modificación y eliminación de productos. Regla de negocio: no se puede eliminar un producto que tiene pedidos; se muestra un mensaje controlado en lugar de un error.
- Actualización rápida del estatus del pedido desde la tabla, con un color por cada estatus.
- Validación de cantidades (de 1 a 1000), fechas (la entrega debe ser futura al registrar) y datos obligatorios. Los errores aparecen bajo cada campo y se conservan los datos escritos.
- Catálogo en tarjetas con los productos activos leídos de PostgreSQL.

**Controladores:** `PedidoController.php` y `ProductoController.php`.

### Issue #15 (Miguel2): Base de datos, validaciones y paginación

- **Migraciones:** tablas `productos` (`2026_11_17_001831_create_productos_table.php`) y `pedidos` (`2026_11_17_001838_create_pedidos_table.php`). El nombre del producto es único, el precio es decimal y el stock no puede ser negativo.
- **Modelos y relaciones:** un `Producto` tiene muchos `Pedidos` (`hasMany`) y cada `Pedido` pertenece a un `Producto` (`belongsTo` por `producto_id`). La llave foránea usa `restrictOnDelete()` para no dejar pedidos sin producto.
- **Validaciones de formularios** con Form Requests y mensajes en español:
  `StoreProductoRequest`, `UpdateProductoRequest`, `StorePedidoRequest`, `UpdatePedidoRequest` y `ActualizarEstatusRequest`.
- **Paginación** de 10 registros con estilo Bootstrap 5 en productos y pedidos, que conserva la búsqueda y los filtros al cambiar de página.
- **Rutas RESTful** con `Route::resource()` para `productos` y `pedidos`, y una ruta `PATCH` para el estatus.
- **Layout y formularios reutilizables:**
  - `layouts/app.blade.php` (menú, encabezado y pie comunes) y `partials/flash.blade.php` (mensajes de éxito y error).
  - `productos/_form.blade.php` y `pedidos/_form.blade.php` (el mismo formulario para crear y editar).
- **Seeder** con datos de prueba (`ProductoSeeder.php`, que crea los 10 productos del catálogo con un pedido cada uno, integrado en `DatabaseSeeder.php`).
- **Configuración:** `.env.example` para PostgreSQL sin contraseña y corrección del modo oscuro (`public/css/tema.css`).

### Integración de ramas del equipo

Se resolvieron los conflictos para poder integrar en `main` las ramas de varios integrantes:

- **PR #20 (`Vochito_Laravel_MAGL`):** CRUD de productos y pedidos, junto con incidencias, notificaciones y evidencias.
- **PR #18 (`ActuRodrigo`):** se completaron el inicio de sesión, el registro, el cierre de sesión, la columna `is_admin`, el middleware `admin` y la administración de usuarios.
- **PR #21 (`feature/consultas/Geazul`):** el módulo de consultas (búsquedas, historial y tiempo de respuesta) se adaptó a la tabla `pedidos`, sin migraciones duplicadas.
- **Actualización de `Vochito_Laravel_MAGL` con el `main` más reciente:** se resolvieron los conflictos en `README.md`, `layouts/app.blade.php`, `historial.blade.php` y `routes/web.php`. Se conservaron las rutas protegidas con inicio de sesión, el menú con solicitudes y reportes, y el historial de pedidos reales con filtro y paginación del equipo. Encima se agregó la sección "Cambios en productos".

### Historial de cambios en productos

**Problema:** al crear, editar o eliminar un producto no quedaba ningún registro de qué había cambiado ni cuándo.

**Qué se hizo:**

- **Tabla nueva `producto_cambios`** (`2026_12_05_000000_create_producto_cambios_table.php`) con el nombre del producto, la acción (creado, editado o eliminado) y el detalle. No tiene llave foránea para que el registro se conserve aunque el producto se elimine.
- **Modelo `ProductoCambio`** y registro automático desde el modelo `Producto` (eventos `created`, `updated` y `deleted`). Así se registra cualquier cambio, venga de donde venga.
  - Al crear, se guardan el precio y el stock.
  - Al editar, solo se guardan los campos que cambiaron, con su valor anterior y el nuevo (por ejemplo `precio: 10.00 → 12.00 · activo: Sí → No`). Si se guarda el formulario sin cambiar nada, no se registra.
  - Al eliminar, se guarda el nombre del producto.
- **Sección "Cambios en productos"** al final de `/historial`, debajo del historial de pedidos. `ConsultaController@historial` envía a la vista los últimos 50 cambios, del más reciente al más antiguo. Cada acción tiene su color: verde para Creado, naranja para Editado y rojo para Eliminado. Usa la misma tarjeta y tabla que el resto del sitio, así que el modo oscuro (`tema.css`) la cubre sin CSS nuevo.
- **Prueba automática** `tests/Feature/ProductoCambiosTest.php`: con un usuario que inició sesión, crea, edita y elimina un producto y comprueba que los tres cambios aparezcan en el historial. Usa `DatabaseTransactions` para deshacer sus datos, porque las pruebas corren sobre la base real de PostgreSQL.

### Mejoras adicionales tras la revisión de código

- **Hora de México en el historial:** la app guarda las fechas en UTC, así que un cambio hecho a las 13:00 aparecía a las 19:00. Ahora la fecha se convierte a `America/Mexico_City` solo al mostrarla, sin mover las fechas ya guardadas de los pedidos.
- **Historial con el layout compartido:** `historial.blade.php` copiaba a mano el menú, el pie de página y los enlaces a CSS y JS. Ahora usa `layouts/app.blade.php` (con el menú de sesión del equipo) y conserva el filtro por estatus y la paginación de pedidos. En el layout se agregó que "Pedidos" e "Historial" se marquen como activos en el menú al estar en esa página.
- **Detalles largos recortados:** como una descripción puede tener hasta 1000 caracteres, el detalle se recorta a 200 en la tabla. El texto completo se ve al pasar el mouse.
- **Datos de ejemplo sin ruido:** `ProductoSeeder` usa `WithoutModelEvents`, así que `php artisan migrate:fresh --seed` ya no llena el historial con 10 productos "Creado".
- **Documentación:** se agregaron al README la tabla `producto_cambios` y la nueva función en la lista de Productos. Después de bajar cambios hay que correr `php artisan migrate`: sin la tabla `producto_cambios`, crear, editar o eliminar un producto da error.
