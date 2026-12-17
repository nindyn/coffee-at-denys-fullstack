<?php
declare(strict_types=1);

// Єдина точка входу API. Маршрути:
//   GET /api/health
//   GET /api/products              ?category=Кава &search=лат &sort=cheap|expensive
//   GET /api/products/{id}
//   GET /api/categories

require_once dirname(__DIR__) . '/src/ProductRepository.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

function respond(int $status, mixed $payload): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$path   = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/', '/');

if ($method === 'OPTIONS') {
    respond(204, null);
}
if ($method !== 'GET') {
    header('Allow: GET, OPTIONS');
    respond(405, ['error' => 'Method not allowed']);
}

try {
    $repo = new ProductRepository();

    if ($path === '/api/health') {
        respond(200, ['status' => 'ok']);
    }

    if ($path === '/api/products') {
        respond(200, $repo->all(
            $_GET['category'] ?? null,
            $_GET['search'] ?? null,
            $_GET['sort'] ?? null
        ));
    }

    if (preg_match('#^/api/products/(\d+)$#', $path, $m)) {
        $product = $repo->find((int) $m[1]);
        $product !== null
            ? respond(200, $product)
            : respond(404, ['error' => 'Product not found']);
    }

    if ($path === '/api/categories') {
        respond(200, $repo->categories());
    }

    respond(404, ['error' => 'Not found']);
} catch (Throwable $e) {
    error_log($e->getMessage());
    respond(500, ['error' => 'Internal server error']);
}
