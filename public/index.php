<?php
declare(strict_types=1);

require __DIR__ . '/../src/bootstrap.php';

use Controllers\BookingController;
use FastRoute\RouteCollector;
use Services\BookingService;
use function FastRoute\simpleDispatcher;

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): void {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);

    exit;
}

$dispatcher = simpleDispatcher(require __DIR__ . '/../src/Routes.php');

$httpMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = parse_url($uri, PHP_URL_PATH) ?: '/';

$routeInfo = $dispatcher->dispatch($httpMethod, $path);

switch ($routeInfo[0]) {
    case FastRoute\Dispatcher::NOT_FOUND:
        respond(404, ['error' => 'Not found']);

    case FastRoute\Dispatcher::METHOD_NOT_ALLOWED:
        respond(405, ['error' => 'Method not allowed']);

    case FastRoute\Dispatcher::FOUND:
        [$class, $method] = $routeInfo[1];

        $raw = file_get_contents('php://input');
        $payload = json_decode($raw ?: '', true);
        if (!is_array($payload)) {
            respond(400, ['error' => 'Invalid JSON']);
        }

        $controller = match ($class) {
            'BookingController' => new BookingController(new BookingService()),
            default => null,
        };

        if (!$controller || !method_exists($controller, $method)) {
            respond(500, ['error' => 'Handler not configured']);
        }

        $result = $controller->$method($payload);

        respond($result['status'], $result['body']);
}
