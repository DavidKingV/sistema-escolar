<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consultar recibo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <main class="container py-5" style="max-width: 440px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-3">
                    <img src="assets/img/escudo.png" alt="ESMEFIS Centro Universitario" width="80">
                </div>
                <h1 class="h4 text-center">Consultar recibo</h1>
                <p>Escribe la contraseña de acceso que viene en el correo de tu recibo.</p>

                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">La contraseña no es correcta.</div>
                <?php endif; ?>

                <form method="post" action="my-receipt.php?id=<?php echo (int) $receiptId; ?>">
                    <label class="form-label" for="password">Contraseña</label>
                    <input class="form-control mb-3" type="password" id="password" name="password"
                        autocomplete="off" required autofocus>
                    <button class="btn btn-primary w-100" type="submit">Ver recibo</button>
                </form>

                <p class="small text-secondary mt-3 mb-0">
                    El PDF te pedirá la misma contraseña al abrirse. Si tu correo no la incluye,
                    solicita a la escuela que te reenvíe el recibo.
                </p>
            </div>
        </div>
    </main>
</body>

</html>
