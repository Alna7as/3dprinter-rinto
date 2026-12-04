<?php

define('PRINTOVA_START', microtime(true));
define('BASE_PATH', dirname(__DIR__));

// Autoloader (Composer or Native Fallback)
if (file_exists(BASE_PATH . '/vendor/autoload.php')) {
    require BASE_PATH . '/vendor/autoload.php';
} else {
    spl_autoload_register(function ($class) {
        $prefix = 'App\\';
        $baseDir = BASE_PATH . '/app/';

        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }

        $relativeClass = substr($class, $len);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    });

    require BASE_PATH . '/app/Helpers/functions.php';
}

// Bootstrap Application
$app = new \App\Core\Application(BASE_PATH);

// Run Database Migration/Seeder automatically if database doesn't exist
try {
    \Database\Seeders\DatabaseSeeder::run();
} catch (\Throwable $e) {
    // Seeder may already be run
}

// Load Routes
require BASE_PATH . '/routes/web.php';

// Dispatch Request
$app->run();
