<?php

namespace App\Core;

class Application
{
    private string $basePath;

    public function __construct(string $basePath)
    {
        $this->basePath = $basePath;
        $this->bootstrap();
    }

    private function bootstrap(): void
    {
        // 1. Load Environment Variables
        Dotenv::load($this->basePath . '/.env');

        // 2. Set Error Reporting based on debug mode
        $debug = filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if ($debug) {
            error_reporting(E_ALL);
            ini_set('display_errors', '1');
        } else {
            error_reporting(0);
            ini_set('display_errors', '0');
        }

        // 3. Timezone
        $config = require $this->basePath . '/config/app.php';
        date_default_timezone_set($config['timezone'] ?? 'Africa/Cairo');

        // 4. Start Session
        Session::start();

        // 5. Share global view data
        View::share('appName', $config['name'] ?? 'Printova');
        View::share('currentUser', auth());
    }

    public function run(): void
    {
        try {
            $request = new Request();
            Router::dispatch($request);
        } catch (\Throwable $e) {
            $this->handleException($e);
        }
    }

    private function handleException(\Throwable $e): void
    {
        $debug = filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN);
        http_response_code(500);

        if ($debug) {
            echo "<div style='font-family: monospace; background: #1e293b; color: #f87171; padding: 30px; margin: 20px; border-radius: 8px; direction: ltr;'>";
            echo "<h2 style='color:#ef4444;'>Application Exception</h2>";
            echo "<p><strong>Message:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
            echo "<p><strong>File:</strong> " . htmlspecialchars($e->getFile()) . ":" . $e->getLine() . "</p>";
            echo "<pre style='background:#0f172a; padding:15px; border-radius:4px; overflow-x:auto; color:#94a3b8;'>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
            echo "</div>";
        } else {
            echo "<div style='font-family: sans-serif; text-align: center; padding: 60px; direction: rtl;'>";
            echo "<h2>حدث خطأ غير متوقع في الخادم</h2>";
            echo "<p>يرجى المحاولة مرة أخرى لاحقاً أو التواصل مع الدعم الفني.</p>";
            echo "</div>";
        }
    }
}
