<?php
require_once(__DIR__ . '/../backend/vendor/autoload.php');

use Vendor\Schoolarsystem\auth;
use Vendor\Schoolarsystem\Controllers\LoginController;
use Vendor\Schoolarsystem\loadEnv;

loadEnv::cargar();
$baseUrl = $_ENV['BASE_URL'] ?? '.';

if (isset($_GET['admin']) && $_GET['admin'] === 'false') {
    $loginControl = new LoginController();
    $loginControl->logout();
    header("Location: $baseUrl/index.php?session=closed");
    exit();
}

session_start();

$VerifySession = auth::check();

$userId = $VerifySession['userId'] ?? NULL;

if ($VerifySession['success'] && $userId != NULL) {
    header("Location: $baseUrl/dashboard.php?session=restored");
    exit();
}

$pageTitle = 'Iniciar sesión';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . '/../backend/src/Views/head.php'; ?>
</head>
<body>
<div class="login">
    <main>
        <div class="login-form">
            <img class="login-crest-sm" src="assets/img/escudo-recortado.png" alt="Escudo de ESMEFIS">
            <h1>Iniciar sesión</h1>
            <p>Control escolar de ESMEFIS Centro Universitario</p>

            <form id="loginForm">
                <div class="mb-3">
                    <label class="form-label" for="user">Usuario</label>
                    <input type="text" class="form-control" id="user" name="user" autocomplete="username" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="password">Contraseña</label>
                    <div class="password">
                        <input type="password" class="form-control" id="password" name="password" autocomplete="current-password" required>
                        <button type="button" class="toggle-btn" id="showPassword" aria-label="Mostrar contraseña" aria-pressed="false"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Entrar</button>
            </form>

            <div class="or">o</div>
            <a href="#" class="btn btn-secondary" id="openInNewWindow">
                <svg width="16" height="16" viewBox="0 0 16 16" aria-hidden="true"><path fill="#f25022" d="M0 0h7.5v7.5H0z"/><path fill="#7fba00" d="M8.5 0H16v7.5H8.5z"/><path fill="#00a4ef" d="M0 8.5h7.5V16H0z"/><path fill="#ffb900" d="M8.5 8.5H16V16H8.5z"/></svg>
                Continuar con Microsoft
            </a>
            <p class="login-help">¿Olvidaste tu contraseña? Comunícate con el administrador para restablecerla.</p>
        </div>
    </main>
    <aside>
        <img src="assets/img/escudo-recortado.png" alt="Escudo de la Escuela Mexicana de Fisiatría">
        <p>ESMEFIS Centro Universitario<span>Alumnos, grupos, pagos y horas prácticas en un solo lugar.</span></p>
    </aside>
</div>

<?php include __DIR__ . '/../backend/src/Views/scripts.php'; ?>
<script src="js/login/index.js"></script>
</body>
</html>
