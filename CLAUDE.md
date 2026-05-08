# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

GuadalupeGO Admin Dashboard — a PHP admin panel for managing a tourism/city-guide app. The dashboard communicates with a separate backend API (`gpe_go_api`) via cURL. No PHP or JS frameworks are used; everything is vanilla.

## Running the Project

- **Requires XAMPP** (Apache + PHP 8+) on macOS
- **URL:** `http://localhost/gpe-go-dash/`
- **Backend API dependency:** `http://localhost/gpe_go_api/inputs.php` must be running (separate repo)
- **Database:** Remote MySQL `gpe_go_db`, managed entirely by `gpe_go_api`
- No build step, no package manager, no bundler — edit PHP/JS/CSS files and reload

## Architecture

### Request Flow

```
Browser JS (fetch) → inputs/*.php (PHP proxy) → cURL → gpe_go_api/inputs.php → MySQL
```

The `inputs/` directory contains proxy endpoints that forward requests to the backend API with session tokens. Frontend JS never calls the backend API directly.

### Key Layers

| Layer | Location | Purpose |
|-------|----------|---------|
| Pages | `*.php` (root) | Full pages with HTML, each includes header/sidebar/footer |
| Layout | `includes/` | Shared layout: `header.php` (auth check + HTML head), `sidebar.php`, `footer.php`, `config.php` |
| Functions | `funciones/` | PHP utilities split by concern: `api`, `auth`, `util`, `validacion` |
| API Proxies | `inputs/` | cURL-based proxy endpoints, one per resource type |
| Frontend JS | `assets/js/` | `api.js` (fetch wrapper with 401 redirect), `app.js` (UI: toast, modals, sidebar, pagination) |
| Styles | `assets/css/styles.css` | Single CSS file with custom properties for theming |

### Authentication

Two-factor auth: email → 6-digit code → JWT token stored in `$_SESSION['token']`. Every protected page calls `verificarSesion()` and `verificarRol()` in `header.php`. Allowed roles: `admin`, `moderador`.

### API Proxy Convention

Each `inputs/inputs-{resource}.php` file accepts an `action` query parameter and forwards to the backend. Pattern:
```
inputs/inputs-eventos.php?action=listar
inputs/inputs-eventos.php?action=crear  (POST)
```
Use `apiCallConSesion()` to automatically attach the session JWT token.

### Frontend Patterns

- CRUD operations use modals for create/edit forms
- Tables with tab-based filtering (todos/pendientes/aprobados/rechazados)
- `mostrarToast(message, type)` for notifications
- `apiCall(url, method, data)` in `assets/js/api.js` for all fetch requests
- DOM manipulation is vanilla JS — no templating library

## Conventions

- **Language:** All user-facing text, variable names, function names, and comments are in **Spanish**
- **CSS theming:** Use CSS custom properties defined in `:root` of `styles.css` (e.g., `--primary: #F97316`)
- **New pages** follow the pattern: include `header.php`, `sidebar.php`, page content in `<div class="main-content">`, then `footer.php`
- **New API proxies** go in `inputs/inputs-{resource}.php` following the existing action-switch pattern
- **New utility functions** go in the appropriate `funciones/funciones-*.php` file
