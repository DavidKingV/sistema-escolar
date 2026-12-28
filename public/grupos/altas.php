<?php
require __DIR__ . '/../../backend/vendor/autoload.php';
include __DIR__ . '/../../backend/src/Views/mainMenu.php';

use Vendor\Schoolarsystem\auth;
use Vendor\Schoolarsystem\PermissionHelper;

$VerifySession = auth::check();

$isAdmin = $VerifySession['isAdmin'] ?? false;
$userPerms = $VerifySession['permissions'] ?? [];

if (!PermissionHelper::canAccess('add_groups', $userPerms, $isAdmin)) {
    header('Location: ../dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/allMain.min.css">
    <!--<link rel="stylesheet" href="../assets/css/alumnos.css">-->
    <link href="https://cdn.datatables.net/v/bs5/dt-2.0.7/datatables.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.rtl.min.css" />
    <title>Agregar Grupo</title>
</head>

<body>

    <div id="content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Agregar Grupo</h2>
                <a href="../grupos.php" class="btn btn-secondary">
                    Volver al listado de grupos
                </a>
            </div>
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card border-primary shadow">
                        <div class="card-header bg-primary text-white">
                            <i class="bi bi-person-badge-fill"></i> Información del grupo
                        </div>
                        <div class="card-body">
                            <form id="addGroups">
                                <div class="row g-2">
                                    <div class="col-md py-3">
                                        <label for="carreerNameGroup" class="form-label">Carrera <span
                                                class="text-danger">*</span></label>
                                        <label id="carreerNameGroup-error" class="error text-bg-danger"
                                            for="carreerNameGroup"
                                            style="font-size: 12px; border-radius: 10px; padding: 0px 5px;"></label>
                                        <select class="form-select" id="carreerNameGroup" name="carreerNameGroup">
                                            <option selected value="0">Selecciona una opción</option>
                                        </select>
                                    </div>
                                    <div class="col-md py-3">
                                        <label for="keyGroup" class="form-label">Clave del grupo <span
                                                class="text-danger">*</span></label>
                                        <label id="keyGroup-error" class="error text-bg-danger" for="keyGroup"
                                            style="font-size: 12px; border-radius: 10px; padding: 0px 5px;"></label>
                                        <input type="text" class="form-control" id="keyGroup" name="keyGroup">
                                    </div>
                                    <div class="col-md py-3">
                                        <label for="nameGroup" class="form-label">Nombre del grupo <span
                                                class="text-danger">*</span></label>
                                        <label id="nameGroup-error" class="error text-bg-danger" for="nameGroup"
                                            style="font-size: 12px; border-radius: 10px; padding: 0px 5px;"></label>
                                        <input type="text" class="form-control" id="nameGroup" name="nameGroup">
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md py-3">
                                        <label for="startDate" class="form-label">Fecha de inicio <span
                                                class="text-danger">*</span></label>
                                        <label id="startDate-error" class="error text-bg-danger" for="startDate"
                                            style="font-size: 12px; border-radius: 10px; padding: 0px 5px;"></label>
                                        <input type="date" class="form-control" id="startDate" name="startDate">
                                    </div>
                                    <div class="col-md py-3">
                                        <label for="endDate" class="form-label">Fecha de término <span
                                                class="text-danger">*</span></label>
                                        <label id="endDate-error" class="error text-bg-danger" for="endDate"
                                            style="font-size: 12px; border-radius: 10px; padding: 0px 5px;"></label>
                                        <input type="date" class="form-control" id="endDate" name="endDate">
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md py-3">
                                        <label for="descriptionGroup" class="form-label">Descripción <span
                                                class="text-danger">*</span></label>
                                        <label id="descriptionGroup-error" class="error text-bg-danger"
                                            for="descriptionGroup"
                                            style="font-size: 12px; border-radius: 10px; padding: 0px 5px;"></label>
                                        <input type="text" class="form-control" id="descriptionGroup"
                                            name="descriptionGroup">
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md py-3">
                                        <button type="submit" class="btn btn-primary">Guardar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>

<script>const BASE_URL = "<?php echo $_ENV['BASE_URL']; ?>";</script>

<!-- Boostrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jquery -->
<script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
    crossorigin="anonymous"></script>
<script src="https://code.jquery.com/ui/1.13.3/jquery-ui.js"
    integrity="sha256-J8ay84czFazJ9wcTuSDLpPmwpMXOm573OUtZHPQqpEU=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.js"></script>

<!-- datables -->
<script src="https://cdn.datatables.net/v/bs5/dt-2.0.7/datatables.min.js"></script>

<!-- select2 -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<!-- globaljs -->
<script src="../js/global/mainMenu.js"></script>

<!-- Custom JS -->
<script type="module" src="../js/groups/index.js"></script>
<script type="module" src="../js/groups/add.js"></script>
<script type="module" src="../js/utils/sessions.js"></script>
