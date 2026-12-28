<?php

namespace Vendor\Schoolarsystem\Core\Middleware;

use Vendor\Schoolarsystem\auth;
use Vendor\Schoolarsystem\Core\Middleware;
use Vendor\Schoolarsystem\Core\Request;
use Vendor\Schoolarsystem\Core\Response;
use Vendor\Schoolarsystem\PermissionHelper;

class AuthMiddleware implements Middleware
{
    public function handle(Request $request): ?Response
    {
        $verify = auth::check();

        if (!$verify['success']) {

            return Response::json([
                "success" => false,
                "message" => "No se ha iniciado sesión o la sesión ha expirado."
            ], 401);

        }

        if (!self::allows($request->uri(), $verify)) {

            return Response::json([
                "success" => false,
                "message" => "No cuenta con permisos para realizar esta acción."
            ], 403);

        }

        return null;
    }

    public static function allows(string $uri, array $user): bool
    {
        $isAdmin = $user['isAdmin'] ?? false;
        $required = (require __DIR__ . '/../../../routes/permissions.php')[$uri] ?? null;

        // Ruta sin declarar: solo administradores.
        if ($required === null) {
            return $isAdmin;
        }

        return $required === []
            || PermissionHelper::canAccess($required, $user['permissions'] ?? [], $isAdmin);
    }
}