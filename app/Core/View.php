<?php

namespace App\Core;

class View
{
    private static array $sharedData = [];

    public static function share(string $key, mixed $value): void
    {
        self::$sharedData[$key] = $value;
    }

    public static function render(string $viewPath, array $data = [], ?string $layout = 'layouts/public'): string
    {
        $mergedData = array_merge(self::$sharedData, $data);
        extract($mergedData, EXTR_SKIP);

        $viewFile = __DIR__ . '/../../views/' . str_replace('.', '/', $viewPath) . '.php';

        if (!file_exists($viewFile)) {
            throw new \Exception("View not found: {$viewPath} (expected at {$viewFile})");
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            return $content;
        }

        $layoutFile = __DIR__ . '/../../views/' . str_replace('.', '/', $layout) . '.php';
        if (!file_exists($layoutFile)) {
            throw new \Exception("Layout not found: {$layout} (expected at {$layoutFile})");
        }

        ob_start();
        require $layoutFile;
        return ob_get_clean();
    }

    public static function component(string $componentName, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        $file = __DIR__ . '/../../views/components/' . str_replace('.', '/', $componentName) . '.php';
        if (!file_exists($file)) {
            return "<!-- Component not found: {$componentName} -->";
        }
        ob_start();
        require $file;
        return ob_get_clean();
    }
}
