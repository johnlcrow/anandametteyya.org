<?php

declare(strict_types=1);

// Let PHP's built-in dev server serve real files (CSS, images) directly.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

require dirname(__DIR__) . '/src/bootstrap.php';

use App\Controllers\PageController;
use App\Router;

$router = new Router();
$pages  = new PageController();

// Routes. Specific paths first; the catch-all slug route goes last.
$router->get('/',        [$pages, 'home']);
$router->get('/about',   [$pages, 'about']);
$router->get('/{slug}',  [$pages, 'show']);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
