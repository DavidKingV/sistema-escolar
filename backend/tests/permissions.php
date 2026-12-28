<?php

// php backend/tests/permissions.php  (no usa la base de datos)

if (PHP_SAPI !== 'cli') {
    exit;
}

require __DIR__ . '/../vendor/autoload.php';

use Vendor\Schoolarsystem\Core\Middleware\AuthMiddleware;
use Vendor\Schoolarsystem\Core\Router;

$errors = [];
$check = function (bool $ok, string $message) use (&$errors) {
    if (!$ok) {
        $errors[] = $message;
    }
};

$router = new Router();
require __DIR__ . '/../routes/web.php';
require __DIR__ . '/../routes/api.php';

$public = ['/', '/login', '/logout', '/auth/microsoft/login', '/auth/microsoft/callback', '/backend/login/callback', '/backend/login/callback.php'];
$map = require __DIR__ . '/../routes/permissions.php';
$known = array_merge(...array_values(require __DIR__ . '/../src/PermissionMap.php'));
$protected = [];

foreach ((new ReflectionProperty($router, 'routes'))->getValue($router) as $routes) {
    foreach ($routes as $uri => $route) {
        if (in_array(AuthMiddleware::class, $route['middleware'], true)) {
            $protected[] = $uri;
        } else {
            $check(in_array($uri, $public, true), "Ruta sin AuthMiddleware: $uri");
        }
    }
}

foreach ($protected as $uri) {
    $check(isset($map[$uri]), "Ruta sin permisos declarados: $uri");
}

$admin = ['isAdmin' => true, 'permissions' => []];
$total = ['isAdmin' => false, 'permissions' => ['total_access']];
$view = ['isAdmin' => false, 'permissions' => ['view']];
$noRole = ['isAdmin' => false, 'permissions' => []];

foreach ($map as $uri => $required) {
    $check(in_array($uri, $protected, true), "Permiso para una ruta que no existe: $uri");
    $check(!array_diff($required, $known), "Permiso desconocido en: $uri");
    $check($required !== [] || $uri === '/auth/microsoft/reauth', "Ruta abierta a cualquier sesión: $uri");
    $check(AuthMiddleware::allows($uri, $admin), "El administrador no entra a: $uri");
    $check(AuthMiddleware::allows($uri, $total), "total_access no entra a: $uri");
    $check($required === [] || !AuthMiddleware::allows($uri, $noRole), "Sin rol entra a: $uri");

    if (preg_match('~/(add|update|delete|cancel|set|save|send|assign|desactivate|reactivate|remove|resolve|confirm)[A-Z]~', $uri)
        || str_starts_with($uri, '/payment/')) {
        $check(!AuthMiddleware::allows($uri, $view), "view puede modificar o ver pagos en: $uri");
    }
}

$check(AuthMiddleware::allows('/student/getAllStudents', $view), 'view debe ver la lista de alumnos');
$check(AuthMiddleware::allows('/api/getStudentsHours', $view), 'view debe ver las horas prácticas');
$check(AuthMiddleware::allows('/student/updateStudent', ['isAdmin' => false, 'permissions' => ['edit']]), 'edit debe poder editar alumnos');
$check(!AuthMiddleware::allows('/ruta/nueva', $total), 'Una ruta sin declarar debe quedar cerrada');

echo $errors ? implode("\n", $errors) . "\n" : 'OK: ' . count($protected) . " rutas protegidas\n";
exit($errors ? 1 : 0);
