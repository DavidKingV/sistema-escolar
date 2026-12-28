<?php

require __DIR__ . '/../backend/vendor/autoload.php';

use Vendor\Schoolarsystem\Core\Router;

// Crear el router
$router = new Router();

// Registrar rutas
require __DIR__ . '/../backend/routes/web.php';
require __DIR__ . '/../backend/routes/api.php';

// Apache entrega SCRIPT_NAME con espacios y REQUEST_URI con %20.
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');

if ($base !== '' && ($uri === $base || str_starts_with($uri, $base . '/'))) {
    $uri = substr($uri, strlen($base));
}

if ($uri === '' || $uri === '/index.php') {
    $uri = '/';
}

// Despachar solicitud
$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);
