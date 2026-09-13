<?php

require dirname(__DIR__) . '/app/Core/Autoload.php';

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$base = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
define('BASE_URL', $base === '/' ? '' : $base);
define('ROOT_PATH', dirname(__DIR__));

(new App\Core\App())->run();
