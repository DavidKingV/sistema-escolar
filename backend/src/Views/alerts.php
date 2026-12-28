<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alert</title>
    <!-- Incluye la biblioteca SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <script type="text/javascript">
        Swal.fire({
            icon: "error",
            title: "Acceso denegado",
            text: "Tu cuenta no tiene permisos para acceder a este recurso.",
            backdrop: "rgba(37,54,166,10)",
            confirmButtonText: "Cerrar sesión",
            allowOutsideClick: false,
            allowEscapeKey: false
        }).then(function(result) {
            if (result.isConfirmed) {
                window.location.replace(<?= json_encode($_ENV['BASE_URL'] . '/login.php?admin=false', JSON_HEX_TAG) ?>);
            }
        });
    </script>
</body>
</html>
