<?php
header('Content-Type: application/json');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/healthz') {
    http_response_code(500);
    echo json_encode(['status' => 'unhealthy']);
    return;
}

echo json_encode([
    'message' => 'Hello V2',
    'version' => getenv('APP_VERSION') ?: 'dev',
    'pod'     => gethostname(),
]);
