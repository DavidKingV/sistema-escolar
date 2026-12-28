<?php
/**
 * Crea o actualiza la base de datos del entorno con initDb.sql.
 *
 *   php initDb.php            usa DB_NAME del .env
 *   php initDb.php otra_base  usa otra base en el mismo servidor
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

require __DIR__ . '/backend/vendor/autoload.php';

Vendor\Schoolarsystem\loadEnv::cargar();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$name = $argv[1] ?? $_ENV['DB_NAME'];

try {
    $db = new mysqli($_ENV['DB_HOST'], $_ENV['DB_USER'], $_ENV['DB_PASSWORD']);
    $db->set_charset('utf8mb4');

    try {
        $db->select_db($name);
        echo "Actualizando la base existente '$name'...\n";
    } catch (mysqli_sql_exception $e) {
        if ($e->getCode() !== 1049) { // 1049: la base no existe
            throw $e;
        }

        $quoted = '`' . str_replace('`', '``', $name) . '`';
        $db->query("CREATE DATABASE $quoted CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
        $db->select_db($name);
        echo "Base '$name' creada.\n";
    }

    $db->multi_query(file_get_contents(__DIR__ . '/initDb.sql'));

    while ($db->more_results()) {
        $db->next_result();
    }

    $users = (int) $db->query('SELECT COUNT(*) FROM login_users')->fetch_row()[0];
    echo "Listo.\n" . ($users === 0 ? "Aviso: no hay usuarios en login_users; crea uno para poder entrar.\n" : '');
} catch (Throwable $e) {
    fwrite(STDERR, "Error: {$e->getMessage()}\nPuedes corregir la causa y volver a ejecutar el comando.\n");
    exit(1);
}
