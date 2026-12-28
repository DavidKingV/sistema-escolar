# Sistema de Control Escolar — ESMEFIS

Aplicación web en PHP con arquitectura MVC propia: alumnos, profesores, grupos, carreras, materias, calificaciones, pagos, admisiones y horas prácticas.

## Requisitos

- PHP 8.2 o superior con `mysqli`, `curl`, `mbstring`, `gd`, `fileinfo` y `zlib`
- MariaDB 10.2 o superior. MySQL 8 no es compatible: hay consultas que usan `groups` sin comillas, una palabra reservada
- Apache con `mod_rewrite` y `AllowOverride All`
- Composer 2

## Instalación local

1. Instala las dependencias, que quedan en `backend/vendor/`:

   ```bash
   composer install
   ```

2. Copia `.env.example` como `.env` y completa los valores.

3. Crea la base de datos indicada en `DB_NAME`, o actualízala si ya existe:

   ```bash
   php initDb.php
   ```

4. Si la base es nueva, crea el primer administrador. Genera el hash de su contraseña:

   ```bash
   php -r "echo password_hash('TU_CONTRASEÑA', PASSWORD_DEFAULT);"
   ```

   Inserta el usuario con ese hash:

   ```sql
   INSERT INTO data_users (nombre, email, telefono) VALUES ('Nombre', 'correo@ejemplo.com', '5500000000');
   INSERT INTO login_users (data_user, user, password, hashed_password, type, estado)
   VALUES (LAST_INSERT_ID(), 'admin', '', 'HASH_GENERADO', 'ADMIN', 1);
   ```

   Vuelve a ejecutar `php initDb.php` para asignarle el rol de administrador.

5. Para registrar horas prácticas en Google Calendar, coloca la credencial de la cuenta de servicio en `backend/src/Models/calendario-alumnos.json`. No se sube a git.

6. Abre la URL que pusiste en `BASE_URL`.

## Estructura

```
public/               Páginas, JS y CSS. index.php recibe las rutas de la API
backend/
  routes/             web.php y api.php (rutas), permissions.php (permisos por ruta)
  src/
    Core/             Router, Request, Response, middleware, validación y acceso a BD
    Controllers/      Validan la petición y arman la respuesta
    Models/           Consultas a la base de datos y servicios externos
    Views/            Menú, modales y plantillas de correo
  cronJobs/           Tareas programadas
  tests/              Pruebas de línea de comandos
initDb.php, initDb.sql   Crean o actualizan la base de datos
```

### Agregar una ruta

1. Declárala en `backend/routes/web.php` o `api.php` con `AuthMiddleware`.
2. Agrega sus permisos en `backend/routes/permissions.php`. Si falta, solo entran los administradores.
3. Ejecuta las pruebas.

## Pruebas

No usan la base de datos:

```bash
php backend/tests/permissions.php
php backend/tests/router.php
```

## Producción

- Apunta la raíz web a `public/`. Si no es posible, el `.htaccess` de la raíz debe redirigir todo a `public/`. Ese archivo no se versiona porque cPanel lo modifica.
- Instala las dependencias con `composer install --no-dev --optimize-autoloader`.
- Linux distingue mayúsculas y minúsculas en los nombres de archivo; respétalas en rutas e imports.

### Recordatorios de pago

Programa este comando **una vez al día**. Cada ejecución envía correos reales a los alumnos cuyo pago vence en 3 días o en 1 día:

```
0 9 * * * php /ruta/al/proyecto/backend/cronJobs/payment_reminder.php
```
