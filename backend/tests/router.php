<?php

// php backend/tests/router.php  (no usa la base de datos)

if (PHP_SAPI !== 'cli') {
    exit;
}

require __DIR__ . '/../vendor/autoload.php';

use Vendor\Schoolarsystem\Core\Router;

class RouterTestController
{
    public function show(int $id, ?string $note = null): array
    {
        return ['id' => $id, 'note' => $note];
    }
}

$errors = 0;
$router = new Router();
$router->get('/t', [RouterTestController::class, 'show']);

foreach ([
    [[], 422],
    [['id' => ''], 422],
    [['id' => 'abc'], 422],
    [['id' => ['1']], 422],
    [['id' => '7'], 200],
    [['id' => '7', 'note' => 'x'], 200],
] as [$query, $expected]) {
    $_GET = $query;
    http_response_code(200);
    ob_start();
    $router->dispatch('GET', '/t');
    $body = json_decode(ob_get_clean(), true);
    $status = http_response_code();

    if ($status !== $expected || !is_array($body)) {
        $errors++;
        fwrite(STDERR, json_encode($query) . ": se esperaba $expected y llegó $status\n");
    }
}

echo $errors ? "$errors fallos\n" : "OK: router\n";
exit($errors ? 1 : 0);
