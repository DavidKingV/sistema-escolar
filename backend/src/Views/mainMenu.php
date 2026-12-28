<?php
require_once(__DIR__ . '/../../vendor/autoload.php');

use Vendor\Schoolarsystem\auth;
use Vendor\Schoolarsystem\DBConnection;
use Vendor\Schoolarsystem\userData;
use Vendor\Schoolarsystem\MicrosoftActions;
use Vendor\Schoolarsystem\loadEnv;
use Vendor\Schoolarsystem\PermissionHelper;

loadEnv::cargar();
$VerifySession = auth::check();

if (!$VerifySession['success']) {
    header('Location: ' . $_ENV['BASE_URL'] . '/login.php?sesion=no-started');
    exit();
}

$dbConnection = new DBConnection();
$connection = $dbConnection->getConnection();

$userId = $VerifySession['userId'] ?? null;
$accessToken = $VerifySession['accessToken'] ?? null;
$authSource = $VerifySession['authSource'] ?? null;
$userRole = $VerifySession['role'] ?? null;
$roleName = $VerifySession['roleName'] ?? null;
$isAdmin = $VerifySession['isAdmin'] ?? false;
$userPerms = $VerifySession['permissions'] ?? [];

// Normalizar valores por defecto
if ($isAdmin && !$userRole) {
    $userRole = 'admin';
}

if (!$roleName && $isAdmin) {
    $roleName = 'Administrador';
}

if (!$authSource) {
    $authSource = $accessToken ? 'microsoft' : 'local';
}

// Valores por defecto
$userName = 'Usuario';
$userPhoto = $_ENV['DEFAULT_PROFILE_PHOTO'];

// Validar permisos básicos antes de continuar
if (!$isAdmin && empty($userRole)) {
    http_response_code(403);
    include __DIR__ . '/alerts.php';
    exit();
}

// Flujo según tipo de sesión
if ($authSource === 'microsoft' && $accessToken) {
    // Caso: Microsoft login
    $userName = MicrosoftActions::getUserName($accessToken);
    $userPhoto = MicrosoftActions::getProfilePhoto($accessToken) ?? $_ENV['DEFAULT_PROFILE_PHOTO'];

} elseif ($authSource === 'local' && $userId) {
    // Caso: Usuario local
    $userDataInstance = new userData($connection);
    $GetCurrentUserData = $userDataInstance->GetCurrentUserData($userId);

    if ($GetCurrentUserData['success']) {
        $userName = $GetCurrentUserData['userName'];
        $userEmail = $GetCurrentUserData['email'];
        $userPhone = $GetCurrentUserData['phone'];
        $userPhoto = $_ENV['DEFAULT_PROFILE_PHOTO'];
    } else {
        $userPhoto = $_ENV['NO_PHOTO'];
        //echo 'Error al obtener los datos del usuario';
    }

} elseif ($accessToken) {
    // Fallback para usuarios de Microsoft sin fuente definida
    $userName = MicrosoftActions::getUserName($accessToken);
    $userPhoto = MicrosoftActions::getProfilePhoto($accessToken) ?? $_ENV['DEFAULT_PROFILE_PHOTO'];

} elseif ($userId) {
    $userDataInstance = new userData($connection);
    $GetCurrentUserData = $userDataInstance->GetCurrentUserData($userId);

    if ($GetCurrentUserData['success']) {
        $userName = $GetCurrentUserData['userName'];
        $userEmail = $GetCurrentUserData['email'];
        $userPhone = $GetCurrentUserData['phone'];
        $userPhoto = $_ENV['DEFAULT_PROFILE_PHOTO'];
    } else {
        $userPhoto = $_ENV['NO_PHOTO'];
        //echo 'Error al obtener los datos del usuario';
    }

} else {
    // Caso: No tiene permisos
    http_response_code(403);
    include __DIR__ . '/alerts.php';
    exit();
}

$e = static fn ($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

// Secciones del menú: [etiqueta, icono, ruta | subenlaces]. Subenlace: [etiqueta, ruta, permiso requerido].
$menuSections = [
    '' => [
        ['Inicio', 'house', 'dashboard.php'],
    ],
    'Escolar' => [
        ['Admisiones', 'file-earmark-text', [['Solicitudes', 'admissions/solicitudes.php']]],
        ['Alumnos', 'people', [
            ['Lista de alumnos', 'alumnos.php'],
            ['Agregar alumno', 'alumnos/altas.php'],
            ['Usuarios', 'alumnos/usuarios.php', 'manage_students_users'],
        ]],
        ['Grupos', 'collection', [
            ['Lista de grupos', 'grupos.php'],
            ['Agregar grupo', 'grupos/altas.php', 'manage_groups'],
            ['Duplicados', 'grupos/duplicados.php'],
        ]],
        ['Horas prácticas', 'calendar-check', [
            ['Calendario', 'practicas/calendario.php'],
            ['Historial', 'practicas/historial.php'],
        ]],
    ],
    'Administración' => [
        ['Pagos', 'cash-coin', [
            ['Registrar pago', 'pagos/nuevo-pago.php', 'add_payments'],
            ['Lista de pagos', 'pagos/pagos.php'],
        ]],
        ['Profesores', 'person-workspace', [
            ['Lista de profesores', 'profesores.php', 'manage_teachers'],
            ['Agregar profesor', 'profesores/altas.php', 'manage_teachers'],
            ['Usuarios', 'profesores/usuarios.php', 'manage_teachers'],
        ]],
        ['Carreras', 'mortarboard', [
            ['Lista de carreras', 'carreras.php', 'manage_carrers'],
            ['Agregar carrera', 'carreras/altas.php', 'manage_carrers'],
        ]],
        ['Materias', 'book', [
            ['Lista de materias', 'materias.php', 'manage_subjects'],
            ['Agregar materia', 'materias/altas.php', 'manage_subjects'],
        ]],
    ],
];

// Pantallas que se abren desde una lista y no tienen entrada propia en el menú.
$childPages = [
    'alumnos/calificaciones.php' => ['alumnos.php', 'Calificaciones'],
    'grupos/detalles.php' => ['grupos.php', 'Detalles del grupo'],
    'grupos/horarios.php' => ['grupos.php', 'Horarios'],
];

$publicDir = str_replace('\\', '/', (string) realpath(__DIR__ . '/../../../public'));
$currentPage = ltrim(substr(str_replace('\\', '/', (string) realpath($_SERVER['SCRIPT_FILENAME'])), strlen($publicDir)), '/');
$activePage = $childPages[$currentPage][0] ?? $currentPage;
$menuUrl = static fn (string $path): string => $e($_ENV['BASE_URL'] . '/' . $path);
$breadcrumb = [];

// La página lo imprime dentro de <body> con la variable $mainMenu.
ob_start();
?>
<nav id="sidebar" aria-label="Menú principal" data-role="<?= $e($userRole) ?>" data-role-name="<?= $e($roleName) ?>"
    data-auth-source="<?= $e($authSource) ?>" data-is-admin="<?= $isAdmin ? 'true' : 'false' ?>"
    data-permissions="<?= $e(json_encode($userPerms, JSON_UNESCAPED_UNICODE) ?: '[]') ?>">
    <div class="sidebar-header">
        <img src="<?= $menuUrl('assets/img/escudo-recortado.png') ?>" alt="">
        <div><strong>ESMEFIS</strong><small>Control escolar</small></div>
    </div>
    <ul class="nav flex-column">
        <?php foreach ($menuSections as $sectionLabel => $items): ?>
            <?php ob_start(); ?>
            <?php foreach ($items as [$label, $icon, $target]): ?>
                <?php if (is_string($target)): ?>
                    <?php $isActive = $target === $activePage; ?>
                    <?php if ($isActive) { $breadcrumb = [[$label, null]]; } ?>
                    <li><a class="sidebar-link<?= $isActive ? ' active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?>
                            href="<?= $menuUrl($target) ?>" title="<?= $label ?>"><i class="bi bi-<?= $icon ?>"></i><span class="sidebar-link-text"><?= $label ?></span></a></li>
                    <?php continue; ?>
                <?php endif; ?>
                <?php
                $links = array_filter($target, static fn (array $link): bool => !isset($link[2]) || PermissionHelper::canAccess([$link[2]], $userPerms, $isAdmin));
                if (!$links) {
                    continue;
                }
                $isOpen = in_array($activePage, array_column($links, 1), true);
                $submenuId = 'menu-' . $icon;
                ?>
                <li>
                    <a class="sidebar-link dropdown-toggle<?= $isOpen ? ' current' : '' ?>" data-bs-toggle="collapse" href="#<?= $submenuId ?>"
                        role="button" aria-expanded="<?= $isOpen ? 'true' : 'false' ?>" aria-controls="<?= $submenuId ?>" title="<?= $label ?>"><i class="bi bi-<?= $icon ?>"></i><span class="sidebar-link-text"><?= $label ?></span></a>
                    <ul id="<?= $submenuId ?>" class="submenu collapse<?= $isOpen ? ' show' : '' ?>">
                        <?php foreach ($links as $link): ?>
                            <?php $isActive = $link[1] === $activePage; ?>
                            <?php if ($isActive) { $breadcrumb = [[$label, null], [$link[0], $link[1]]]; } ?>
                            <li><a class="sidebar-link<?= $isActive ? ' active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?> href="<?= $menuUrl($link[1]) ?>"><?= $link[0] ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            <?php endforeach; ?>
            <?php $sectionHtml = trim((string) ob_get_clean()); ?>
            <?php if ($sectionLabel !== '' && $sectionHtml !== ''): ?>
                <li class="nav-label"><?= $sectionLabel ?></li>
            <?php endif; ?>
            <?= $sectionHtml ?>
        <?php endforeach; ?>
    </ul>
    <div class="sidebar-user">
        <img src="<?= $e(trim((string) $userPhoto)) ?>" alt="">
        <div class="who"><span><?= $e($userName) ?></span><small><?= $e($roleName) ?></small></div>
        <a href="#" class="toggle-btn" id="endSession" title="Cerrar sesión" aria-label="Cerrar sesión"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>
<header id="header">
    <button type="button" class="toggle-btn" id="sidebarCollapse" aria-label="Mostrar u ocultar el menú" aria-controls="sidebar"><i class="bi bi-layout-sidebar"></i></button>
    <?php if (isset($childPages[$currentPage])) { $breadcrumb[] = [$childPages[$currentPage][1], null]; } ?>
    <nav aria-label="Ruta">
        <ol class="breadcrumb">
            <?php foreach ($breadcrumb as $i => [$label, $path]): ?>
                <?php $isLast = $i === array_key_last($breadcrumb); ?>
                <li class="breadcrumb-item<?= $isLast ? ' active' : '' ?>" <?= $isLast ? 'aria-current="page"' : '' ?>><?= $path && !$isLast ? '<a href="' . $menuUrl($path) . '">' . $label . '</a>' : $label ?></li>
            <?php endforeach; ?>
        </ol>
    </nav>
</header>
<div class="sidebar-backdrop"></div>
<?php
$mainMenu = ob_get_clean();
