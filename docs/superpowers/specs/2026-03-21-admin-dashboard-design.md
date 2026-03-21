# GuadalupeGO - Dashboard Administrativo

## Resumen

Dashboard web para que usuarios con rol `admin` o `moderador` gestionen el contenido de la aplicacion movil GuadalupeGO: aprobar/rechazar lugares, crear/editar eventos, moderar resenas, gestionar reportes, usuarios y contactos de emergencia.

## Stack y decisiones tecnicas

- **Stack:** HTML + CSS + JavaScript + PHP (sitio web tradicional, sin frameworks JS)
- **Servidor:** XAMPP (Apache + PHP)
- **Comunicacion:** PHP hace llamadas cURL a la API REST existente (`gpe_go_api`)
- **Acciones rapidas:** JavaScript fetch a archivos PHP en `inputs/` que actuan como proxy a la API
- **Idioma:** Solo espanol
- **Auth:** Login 2FA via API existente (email + codigo 6 digitos), validando rol admin/moderador

## Branding y colores

Heredados de la app movil GuadalupeGO:

| Token | Valor | Uso |
|-------|-------|-----|
| Primary | `#F97316` | Acento principal, botones, elementos activos |
| Primary alt | `#E96928` | Hover, variante de primary |
| Background | `#F3F4F6` | Fondo general del dashboard |
| Card | `#FFFFFF` | Tarjetas, tablas, modales |
| Sidebar bg | `#FFFFFF` | Fondo del sidebar |
| Sidebar border | `#E5E7EB` | Borde derecho del sidebar |
| Sidebar active bg | `#FFF7ED` | Fondo del item activo en sidebar |
| Sidebar active border | `#FDBA74` | Borde del item activo |
| Text primary | `#1E293B` | Texto principal |
| Text secondary | `#6B7280` | Texto secundario, labels |
| Success | `#22C55E` | Aprobar, estados positivos |
| Danger | `#EF4444` | Rechazar, eliminar, alertas |
| Warning | `#F59E0B` | Pendiente, advertencias |
| Info | `#3B82F6` | Informativo, contadores neutros |

Logo: Tomado del splash screen de la app (`splash-screen1.png` / `icon.png`).

## Layout

Sidebar colapsable a la izquierda:
- **Colapsado:** 56px de ancho, solo iconos
- **Expandido:** ~220px, iconos + texto (se expande con hover o clic en boton toggle)
- **Fondo blanco** con borde gris claro a la derecha
- **Item activo:** fondo calido (`#FFF7ED`) con borde naranja
- **Logo** GuadalupeGO en la parte superior del sidebar

Contenido principal ocupa el resto del ancho con padding interno.

## Estructura de archivos

```
gpe-go-dash/
├── index.php                     # Login (punto de entrada)
├── dashboard.php                 # Vista principal con contadores
├── lugares.php                   # Gestion de lugares
├── eventos.php                   # Gestion de eventos
├── categorias.php                # CRUD categorias
├── resenas.php                   # Moderacion de resenas
├── reportes.php                  # Gestion de reportes
├── usuarios.php                  # Gestion de usuarios
├── fotos.php                     # Gestion de fotos
├── emergencias.php               # Contactos de emergencia
├── inputs/
│   ├── index.php                 # Router/dispatcher de inputs
│   ├── inputs-usuarios.php       # Llamadas API: auth, listar, cambiar rol
│   ├── inputs-lugares.php        # Llamadas API: listar, aprobar, rechazar, etc.
│   ├── inputs-eventos.php        # Llamadas API: crear, editar, eliminar eventos
│   ├── inputs-categorias.php     # Llamadas API: CRUD categorias
│   ├── inputs-resenas.php        # Llamadas API: listar, eliminar resenas
│   ├── inputs-reportes.php       # Llamadas API: listar, revisar reportes
│   ├── inputs-fotos.php          # Llamadas API: subir, eliminar fotos
│   └── inputs-emergencias.php    # Llamadas API: CRUD contactos emergencia
├── funciones/
│   ├── index.php                 # Incluye todas las funciones
│   ├── funciones-api.php         # cURL wrapper, manejo de JWT, headers
│   ├── funciones-auth.php        # Verificar sesion, validar rol, logout
│   ├── funciones-util.php        # Sanitizar, formatear fechas, paginacion
│   └── funciones-validacion.php  # Validar campos, emails, etc.
├── includes/
│   ├── config.php                # URL base API, constantes
│   ├── header.php                # <head>, CSS, meta tags
│   ├── sidebar.php               # Sidebar colapsable
│   ├── footer.php                # Scripts comunes, cierre HTML
│   └── funciones.php             # Referencia: incluye funciones/index.php
├── assets/
│   ├── css/
│   │   └── styles.css            # Estilos globales
│   ├── js/
│   │   ├── app.js                # Sidebar toggle, notificaciones toast
│   │   └── api.js                # Fetch wrapper para AJAX
│   └── img/
│       └── logo.png              # Logo GuadalupeGO
```

## Flujo de autenticacion

1. Usuario accede a `index.php` (login)
2. Ingresa email, JS llama `inputs/inputs-usuarios.php?action=solicitar_codigo`
3. El input llama a la API `?modulo=usuarios&action=solicitar_codigo` via cURL
4. Usuario recibe codigo, lo ingresa
5. JS llama `inputs/inputs-usuarios.php?action=verificar_codigo`
6. El input llama a la API `?modulo=usuarios&action=verificar_codigo`
7. Si el rol es `admin` o `moderador`: guarda JWT y datos del usuario en `$_SESSION`, redirige a `dashboard.php`
8. Si el rol es `publico` o `comercio`: muestra error "No tienes permisos para acceder a este panel"
9. Cada pagina incluye `includes/funciones.php` y ejecuta verificacion de sesion via `funciones-auth.php`

## Flujo de una accion (ejemplo: aprobar lugar)

1. Admin ve tabla de lugares pendientes en `lugares.php`
2. Hace clic en boton "Aprobar" de un lugar
3. JS hace `fetch('inputs/inputs-lugares.php', { method: 'POST', body: { action: 'aprobar', id: 5 } })`
4. `inputs-lugares.php` lee la sesion, obtiene el JWT
5. Usa `funciones-api.php` para llamar `PUT ?modulo=lugares&action=aprobar&id=5` con el JWT como Bearer token
6. La API responde exitosamente
7. El input devuelve JSON al JS
8. JS muestra notificacion toast "Lugar aprobado" y actualiza la fila en la tabla

## Pantallas

### Login (index.php)

- Fondo gris claro (#F3F4F6) con card blanca centrada
- Logo GuadalupeGO arriba de la card
- Paso 1: Campo email + boton "Enviar codigo" (naranja)
- Paso 2: Campo codigo 6 digitos + boton "Verificar"
- Mensajes de error en rojo debajo del formulario
- Validacion de rol post-login

### Dashboard (dashboard.php)

- 4 tarjetas de contadores en fila:
  - Lugares pendientes (naranja #F97316)
  - Reportes pendientes (rojo #EF4444)
  - Eventos activos (azul #3B82F6)
  - Total usuarios (gris oscuro #1E293B)
- Cada contador es link a su seccion
- Tabla "Lugares pendientes" - 5 mas recientes, con botones aprobar/rechazar inline
- Tabla "Reportes recientes" - 5 mas recientes, con boton revisar

### Lugares (lugares.php)

- Tabs: Todos | Pendientes | Aprobados | Rechazados
- Buscador por nombre
- Tabla: Nombre, Categoria, Estado (badge de color), Usuario, Acciones
- Acciones por estado:
  - Pendiente: Aprobar (verde) | Rechazar (rojo) | Ver detalle
  - Aprobado: Editar | Rechazar | Eliminar | Ver detalle
- Modal de detalle: toda la info del lugar + galeria de fotos
- Paginacion

### Eventos (eventos.php)

- Tabs: Todos | Eventos | Noticias
- Boton "Crear evento" arriba a la derecha
- Tabla: Titulo, Tipo (badge), Fecha inicio, Fecha fin, Lugar, Acciones
- Acciones: Editar | Eliminar | Ver detalle
- Modal/formulario crear/editar: titulo, descripcion, fecha_inicio, fecha_fin, tipo (dropdown evento/noticia), id_lugar (dropdown de lugares aprobados)

### Categorias (categorias.php)

- Tabla: Nombre, Descripcion, Acciones
- Boton "Crear categoria"
- Acciones: Editar | Eliminar
- Formulario en modal: nombre, descripcion

### Resenas (resenas.php)

- Filtro por lugar (dropdown)
- Tabla: Lugar, Usuario, Comentario (truncado), Calificacion (estrellas), Acciones
- Accion: Eliminar (con confirmacion)
- Click en fila para ver resena completa + fotos

### Reportes (reportes.php)

- Tabs: Pendientes | Revisados | Descartados
- Tabla: Tipo entidad, Motivo, Reportado por, Estado, Acciones
- Acciones (solo pendientes): Marcar revisado | Descartar
- Click para ver detalle del contenido reportado

### Usuarios (usuarios.php)

- Tabla: Nombre, Email, Rol (badge), Acciones
- Accion: Cambiar rol (dropdown inline con opciones: publico, comercio, moderador, admin)
- Paginacion
- Buscador (futuro, si la API lo soporta)

### Fotos (fotos.php)

- Filtro por tipo: Lugares | Eventos | Resenas
- Grid de thumbnails con boton eliminar (X) en esquina
- Click en foto para ver en tamano completo (modal/lightbox)
- Muestra info: a que lugar/evento/resena pertenece

### Emergencias (emergencias.php)

- Tabla: Nombre, Descripcion, Telefono, Acciones
- Boton "Agregar contacto"
- Acciones: Editar | Eliminar
- Formulario en modal: nombre, descripcion, telefono
- Endpoints de API ya disponibles

## Componentes reutilizables

### sidebar.php
- Lista de links con icono + texto
- Toggle colapsar/expandir
- Indicador de seccion activa
- Badges con contadores de pendientes

### header.php
- Meta tags, CSS (styles.css)
- Inicio de sesion check

### footer.php
- Scripts: app.js, api.js
- Container para notificaciones toast

### Componentes JS (en app.js)
- `showToast(message, type)` - Notificaciones temporales (success, error, warning)
- `confirmAction(message, callback)` - Dialogo de confirmacion
- `toggleSidebar()` - Colapsar/expandir sidebar

### Componentes JS (en api.js)
- `apiCall(url, method, data)` - Wrapper para fetch a los inputs PHP
- Manejo automatico de errores y token expirado (redirige a login)

## Endpoints de API utilizados

| Seccion | Endpoints |
|---------|-----------|
| Auth | `solicitar_codigo`, `verificar_codigo`, `perfil` |
| Lugares | `listar`, `listar_todos`, `listar_pendientes`, `listar_rechazados`, `ver`, `registrar`, `editar`, `aprobar`, `rechazar`, `eliminar` |
| Eventos | `listar`, `ver`, `crear`, `editar`, `eliminar` |
| Categorias | `listar`, `ver`, `crear`, `editar`, `eliminar` |
| Resenas | `listar`, `listar_todas`, `eliminar` |
| Reportes | `listar`, `revisar` |
| Usuarios | `listar`, `cambiar_rol` |
| Fotos lugares | `listar`, `subir`, `eliminar` |
| Fotos eventos | `listar`, `subir`, `eliminar` |
| Fotos resenas | `listar`, `eliminar` |
| Emergencias | `listar`, `ver`, `crear`, `editar`, `eliminar` |

## Notas

- No se necesita soporte multiidioma, solo espanol
- La API usa borrado logico (enabled = 0), no se eliminan registros
- JWT expira en 24 horas; si expira durante la sesion, redirigir a login
- Las fotos se envian como base64 a la API, que las sube a S3
- Todos los endpoints necesarios ya estan disponibles en la API, incluyendo emergencias y los nuevos de lugares/resenas
