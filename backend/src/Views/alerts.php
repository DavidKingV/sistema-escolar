<?php $pageTitle = 'Acceso denegado'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . '/head.php'; ?>
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: "error",
        title: "Acceso denegado",
        text: "Tu cuenta no tiene permisos para acceder a este recurso.",
        confirmButtonText: "Cerrar sesión",
        allowOutsideClick: false,
        allowEscapeKey: false
    }).then(function (result) {
        if (result.isConfirmed) {
            window.location.replace(<?= json_encode($_ENV['BASE_URL'] . '/login.php?admin=false', JSON_HEX_TAG) ?>);
        }
    });
</script>
</body>
</html>
