<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH.'/src/Core/Autoloader.php';
require_once BASE_PATH.'/config/database.php';

use App\Core\Autoloader;
use App\Core\Router;

Autoloader::register();

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$router = new Router();

require_once BASE_PATH.'/config/routes.php';

$router->dispatch();
