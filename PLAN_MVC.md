# Plan de Migración a Arquitectura MVC

Sistema de Control Escolar — guía por etapas para el equipo de desarrollo.

> **Objetivo:** llevar el proyecto de su estado actual (mezcla de MVC parcial + código legacy) a una arquitectura MVC coherente, **sin reescribir todo de golpe** y **sin romper producción**. Cada etapa deja el sistema funcionando.

---

## 1. Diagnóstico del estado actual

Lo que ya está bien (base sobre la que construir):

- ✅ Existe `backend/src/` con **PSR-4** (`Vendor\Schoolarsystem\`) y separación `Controllers/` + `Models/`.
- ✅ Los Models usan **prepared statements** (`bind_param`) — protección contra SQL injection en su mayoría.
- ✅ Manejo de errores con `try/catch` y respuestas JSON consistentes (`success`/`message`).
- ✅ Composer con dependencias serias (JWT, Twig, mPDF, PHPMailer, Google/Microsoft API).

Áreas de oportunidad (lo que hay que corregir):

| # | Problema | Dónde se ve |
|---|----------|-------------|
| 1 | **No hay front controller ni router.** Cada archivo en `public/*.php` es un entry point propio, y el routing de la API está duplicado en `public/api.php` **y** en 8 archivos `backend/**/routes.php`. | `public/api.php`, `backend/students/routes.php`, etc. |
| 2 | **`switch(action)` gigante** como router. Cada acción nueva es otro `case`. Difícil de mantener y sin validación central. | `public/api.php` (~150 líneas), cada `routes.php` |
| 3 | **Controllers son pass-through vacíos.** `StudentsController` solo reenvía al Model sin lógica. No hay capa de negocio real. | `backend/src/Controllers/StudentsController.php` |
| 4 | **Models mezclan responsabilidades.** `StudentsModel` importa JWT, MicrosoftActions, PermissionHelper y lee `$_POST`/`$_ENV` directamente. Un Model no debería tocar la request HTTP ni la sesión. | `StudentsModel.php` (líneas 5-11, uso de `$_POST` en controller línea 28) |
| 5 | **Vistas mezcladas con lógica y HTML duro.** `public/alumnos.php` incluye el `mainMenu.php` (que hace auth + query a BD) y luego HTML crudo con CDNs. No hay motor de plantillas aunque Twig ya está instalado. | `public/alumnos.php`, `backend/views/mainMenu.php` |
| 6 | **Sin `.htaccess` / document root mal apuntado.** Todo `public/` es navegable directo; `backend/` queda accesible según config de Apache. Riesgo de exponer código. | raíz del proyecto |
| 7 | **Config duplicada.** `loadEnv::cargar()` se llama en cada archivo (DBConnection, auth, mainMenu, cada routes.php). Sin bootstrap único. | disperso |
| 8 | **Carpetas legacy paralelas.** `backend/{students,teachers,subjects,...}/` con `index.php` y `routes.php` conviven con `backend/src/`. Dos formas de hacer lo mismo. | `backend/students/`, etc. |
| 9 | **`composer.lock` en `.gitignore`.** Rompe builds reproducibles; debe versionarse. | `.gitignore` |

**Diagnóstico en una frase:** hay dos arquitecturas conviviendo (el `src/` MVC nuevo y el legacy `routes.php`/`public/*.php`), sin un punto de entrada único ni router. El plan consiste en **converger todo hacia el `src/` y meter un front controller**.

---

## 2. Arquitectura objetivo

```
sistema-escolar/
├── public/                     ← ÚNICO document root de Apache
│   ├── index.php               ← ÚNICO front controller (bootstrap + router)
│   ├── .htaccess               ← todo pasa por index.php
│   └── assets/ js/ css/        ← estáticos
├── backend/
│   └── src/
│       ├── Core/               ← NUEVO: Router, Request, Response, Bootstrap
│       ├── Controllers/        ← reciben Request, devuelven Response (con lógica)
│       ├── Models/             ← SOLO acceso a datos (sin $_POST, sin sesión)
│       ├── Services/           ← NUEVO: lógica de negocio (Microsoft, JWT, pagos)
│       ├── Middleware/         ← NUEVO: auth, permisos
│       ├── Views/              ← plantillas Twig (.twig)
│       └── Config/             ← bootstrap único de env + DI simple
├── routes/
│   └── web.php  api.php        ← definición central de rutas
└── composer.json
```

Flujo de una request: `Apache → public/index.php → Router → Middleware (auth) → Controller → Service → Model → BD`, y de vuelta `Model → Controller → View/JSON`.

---

## 3. Reglas de convergencia (aplican a todas las etapas)

- **Nada se reescribe si funciona.** Se *mueve* y se *adapta*, no se recrea.
- **Cada etapa deja el sistema desplegable.** Nunca se hace merge de una rama que rompe producción.
- **Un PR por etapa** (o por sub-módulo dentro de la etapa), revisado antes de merge.
- **El código nuevo respeta:** Controllers con lógica, Models solo datos, `$_POST`/`$_SESSION` solo en Core/Middleware.
- **Se prueba manualmente cada módulo migrado** (alta/edición/listado) antes de cerrar el PR.

---

## 4. Etapas

### Etapa 0 — Preparación (0.5 día)
**Meta:** dejar el repo listo sin cambiar comportamiento.

- [ ] Quitar `composer.lock` del `.gitignore` y **versionarlo**.
- [ ] Confirmar que `.env` sigue ignorado (✅ ya lo está). Crear `.env.example` con las claves sin valores.
- [ ] Documentar en el README cómo levantar el proyecto local (XAMPP, document root en `public/`).
- [ ] Crear rama `mvc-refactor` a partir de `MVCMigration`.

**Criterio de aceptación:** `composer install` reproducible; nada cambió en runtime.

---

### Etapa 1 — Front controller + Router (2-3 días)
**Meta:** un solo punto de entrada. Es el cambio de mayor impacto y habilita todo lo demás.

- [ ] Crear `public/.htaccess`:
  ```apache
  RewriteEngine On
  RewriteCond %{REQUEST_FILENAME} !-f
  RewriteCond %{REQUEST_FILENAME} !-d
  RewriteRule ^ index.php [QSA,L]
  ```
- [ ] Crear `backend/src/Core/Router.php` — un router mínimo: mapea `método + path` → `[Controller, método]`. **No instalar librería**; ~80 líneas bastan (ver nota abajo).
- [ ] Crear `backend/src/Core/Bootstrap.php` — carga env **una sola vez**, `session_start()`, instancia `DBConnection`.
- [ ] Crear `routes/api.php` y `routes/web.php` con las rutas declaradas de forma central.
- [ ] Reescribir `public/index.php` como front controller: `Bootstrap → Router->dispatch()`.
- [ ] **Migrar `public/api.php` primero**: convertir cada `case` del switch en una ruta. Dejar el archivo viejo como fallback temporal.

> **Nota (ponytail):** No agregar `symfony/routing` ni un framework. El proyecto tiene ~10 módulos; un router de un archivo cubre el caso. Se sube de escalón solo si el ruteo se vuelve realmente complejo (params anidados, grupos, etc.).

**Criterio de aceptación:** todas las llamadas de la API funcionan pasando por `index.php`. Los 8 `routes.php` legacy siguen existiendo pero ya no son la vía principal.

---

### Etapa 2 — Consolidar routing legacy (2 días)
**Meta:** eliminar la duplicación de routing.

- [ ] Mover todas las acciones de cada `backend/**/routes.php` a `routes/api.php`.
- [ ] Verificar en el frontend (`public/js/**`) que las URLs de `fetch` apunten al nuevo endpoint. Actualizar las que apunten a `routes.php` directos.
- [ ] Borrar los `backend/**/routes.php` una vez migrados y probados.
- [ ] Borrar `public/api.php` (ya cubierto por el router).

**Criterio de aceptación:** existe **un solo** lugar donde se declaran rutas. Cero `routes.php` sueltos.

---

### Etapa 3 — Middleware de auth y permisos (2 días)
**Meta:** sacar la lógica de sesión/permisos de vistas y models.

- [ ] Crear `backend/src/Middleware/AuthMiddleware.php` con lo que hoy hace `mainMenu.php` (auth::check + redirect).
- [ ] Crear `backend/src/Middleware/PermissionMiddleware.php` usando el `PermissionHelper`/`PermissionMap` existentes.
- [ ] El router aplica middleware antes del controller (ej. rutas marcadas `auth`, `permission:students.edit`).
- [ ] Quitar de los Models toda lectura de `$_SESSION`/`$_POST`. Esos datos llegan como argumentos desde el Controller.

**Criterio de aceptación:** ningún Model importa `auth` ni lee `$_POST`/`$_SESSION`. La protección de rutas está centralizada.

---

### Etapa 4 — Capa de Services (3-4 días, incremental por módulo)
**Meta:** darle contenido a la capa de negocio y adelgazar los Models.

- [ ] Crear `backend/src/Services/` y mover ahí lógica que hoy está mezclada en Models:
  - `MicrosoftService` (todo lo de `MicrosoftActions` que usan varios models)
  - `AuthService` (JWT decode/encode)
  - `PaymentService`, `EmailService`, etc. según `Facturapi`/`Emails`/`GoogleCalendar` models.
- [ ] Los Controllers orquestan: llaman Service(s) + Model(s), no solo reenvían.
- [ ] Hacer esto **un módulo a la vez** (empezar por `students`, luego `payments`, etc.).

**Criterio de aceptación:** los Models solo tienen CRUD/queries. La lógica (Microsoft, JWT, cálculos) vive en Services.

---

### Etapa 5 — Vistas con Twig (3-4 días, incremental por página)
**Meta:** separar presentación de PHP/lógica. Twig **ya está instalado**.

- [ ] Configurar Twig en el Bootstrap (loader apuntando a `backend/src/Views/`).
- [ ] Crear un layout base `.twig` (el `<head>`, CDNs, `mainMenu` como partial).
- [ ] Migrar `public/*.php` a controladores que rendericen plantillas Twig, **una página a la vez** (`alumnos` → `carreras` → ...).
- [ ] El Controller pasa datos a la vista; la vista solo pinta.

**Criterio de aceptación:** las páginas ya no mezclan `include` de lógica con HTML crudo. Se sirven desde controllers vía Twig.

---

### Etapa 6 — Limpieza final (1 día)
**Meta:** borrar lo muerto y cerrar.

- [ ] Eliminar carpetas legacy `backend/{students,teachers,subjects,carreers,groups,...}/` ya migradas.
- [ ] Confirmar document root de Apache = `public/` (nada de `backend/` accesible por URL).
- [ ] Revisar que `initDb.sql` y config estén documentados.
- [ ] Pasada final de seguridad: todos los queries con prepared statements, escape de salida en Twig (automático).

**Criterio de aceptación:** un solo árbol MVC en `src/`, sin código legacy paralelo.

---

## 5. Orden y dependencias

```
Etapa 0 → Etapa 1 → Etapa 2 → Etapa 3 → Etapa 4 ─┐
                                        Etapa 5 ─┴→ Etapa 6
```

Las etapas 1-3 son **secuenciales** (cada una necesita la anterior). Las etapas 4 y 5 pueden avanzar **en paralelo** por personas distintas, módulo por módulo. La etapa 6 cierra.

**Estimación total:** ~15-20 días de trabajo efectivo, distribuibles. Ninguna etapa deja el sistema roto.

---

## 6. Riesgos y mitigación

| Riesgo | Mitigación |
|--------|-----------|
| Romper URLs que el frontend ya usa | Buscar en `public/js/**` cada `fetch`/`ajax` antes de cambiar un endpoint. Mantener endpoints viejos como fallback hasta confirmar. |
| Cambio de document root rompe rutas de assets | Probar en staging antes de tocar Apache en producción. |
| Migración grande de golpe | Regla de oro: **un módulo por PR**, siempre desplegable. |
| Perder lógica escondida en un `routes.php` | No borrar hasta que la ruta equivalente esté probada manualmente. |

---

## 7. Dudas / decisiones abiertas para el equipo

1. **¿Router propio o librería?** El plan asume router propio (~80 líneas) por el tamaño del proyecto. Si prevén crecer mucho, evaluar `symfony/routing`. → *recomendación: propio.*
2. **¿Full framework (Laravel/Slim) en vez de refactor?** Sería reescritura total, semanas de trabajo y riesgo alto. El plan **evita** esto y aprovecha lo ya construido. Solo considerarlo si el equipo ya domina el framework y hay presupuesto para reescribir.
3. **¿Frontend?** Este plan es 100% backend/estructura. El JS en `public/js/` se toca solo para ajustar URLs. Una modernización de frontend sería un plan aparte.
```
