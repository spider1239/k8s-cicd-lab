<?php
header('Content-Type: application/json');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if ($path === '/healthz') {
    echo json_encode(['status' => 'ok']);
    return;
}

echo json_encode([
    'message' => 'Hello from k8s-cicd-lab',
    'version' => getenv('APP_VERSION') ?: 'dev',
    'pod'     => gethostname(),
]);
