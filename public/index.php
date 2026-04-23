<?php
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../src/config/model.php';

$uri = $_SERVER['REQUEST_URI'];

$uri = strtok($uri, '?');
$uri = rtrim($uri, '/');
$uri = $uri ?: '/';

$method = $_SERVER['REQUEST_METHOD'];
$pdo = dbconnect();

if ($uri === '' || $uri === '/') {
    header("Location: /agents/liste");
    exit;
} //agent
if ($uri === '/agents/liste' && $method === 'GET') {
    require_once __DIR__ . '/../src/controller/AgentController.php';
    (new AgentController($pdo, $modelIA))->liste();
} elseif ($uri === '/agents/nouveau' && $method === 'GET') {
    require_once __DIR__ . '/../src/controller/AgentController.php';
    (new AgentController($pdo, $modelIA))->nouveau();
} elseif ($uri === '/agents/create' && $method === 'POST') {
    require_once __DIR__ . '/../src/controller/AgentController.php';
    (new AgentController($pdo, $modelIA))->creer();
} elseif (preg_match('#^/agents/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $_GET['id'] = $matches[1];
    require_once __DIR__ . '/../src/controller/AgentController.php';
    (new AgentController($pdo, $modelIA))->detail();
}
//run
elseif ($uri === '/runs/liste' && $method === 'GET') {
    require_once __DIR__ . '/../src/controller/RunController.php';
    (new RunController($pdo))->liste();
} elseif ((preg_match('#^/runs/nouveau/(\d+)$#', $uri, $matches) || $uri === '/runs/nouveau') && $method === 'GET') {
    $_GET['id'] = $matches[1] ?? null;
    require_once __DIR__ . '/../src/controller/RunController.php';
    (new RunController($pdo))->nouveau();
} elseif ($uri === '/runs/create' && $method === 'POST') {
    require_once __DIR__ . '/../src/controller/RunController.php';
    (new RunController($pdo))->creer();
} elseif (preg_match('#^/runs/(\d+)$#', $uri, $matches) && $method === 'GET') {
    $_GET['id'] = $matches[1];
    require_once __DIR__ . '/../src/controller/RunController.php';
    (new RunController($pdo))->detail();
} elseif ($uri === '/cookies/compact' && $method === 'GET') {
    $uri = $_SERVER['HTTP_REFERER'] ?? '/agents/liste';
    require_once __DIR__ . '/../src/controller/CookieController.php';
    (new CookieController())->compact($uri);
} elseif ($uri === '/cookies/conformtable' && $method === 'GET') {
    $uri = $_SERVER['HTTP_REFERER'] ?? '/agents/liste';
    require_once __DIR__ . '/../src/controller/CookieController.php';
    (new CookieController())->conformtable($uri);
} else {
    http_response_code(404);
    require __DIR__ . '/../src/view/erreur404.php';
}
