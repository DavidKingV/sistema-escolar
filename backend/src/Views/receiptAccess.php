<?php $pageTitle = 'Consultar recibo'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
<?php include __DIR__ . '/head.php'; ?>
</head>
<body>
<div class="login single">
    <main>
        <div class="login-form">
            <img class="login-crest-sm" src="assets/img/escudo-recortado.png" alt="ESMEFIS Centro Universitario">
            <h1>Consultar recibo</h1>
            <p>Escribe la contraseña de acceso que viene en el correo de tu recibo.</p>

            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">La contraseña no es correcta.</div>
            <?php endif; ?>

            <form method="post" action="my-receipt.php?id=<?= (int) $receiptId ?>">
                <div class="mb-4">
                    <label class="form-label" for="password">Contraseña</label>
                    <input class="form-control" type="password" id="password" name="password" autocomplete="off" required autofocus>
                </div>
                <button class="btn btn-primary" type="submit">Ver recibo</button>
            </form>

            <p class="login-help">El PDF te pedirá la misma contraseña al abrirse. Si tu correo no la incluye, solicita a la escuela que te reenvíe el recibo.</p>
        </div>
    </main>
</div>
</body>
</html>
