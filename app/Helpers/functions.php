<?php

use App\Core\View;
use App\Core\Response;
use App\Core\Session;
use App\Models\Setting;

if (!function_exists('view')) {
    function view(string $path, array $data = [], ?string $layout = 'layouts/public'): string
    {
        return View::render($path, $data, $layout);
    }
}

if (!function_exists('component')) {
    function component(string $name, array $data = []): string
    {
        return View::component($name, $data);
    }
}

if (!function_exists('json_response')) {
    function json_response(mixed $data, int $status = 200): void
    {
        Response::json($data, $status);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url, int $status = 302): void
    {
        Response::redirect($url, $status);
    }
}

if (!function_exists('back')) {
    function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        Response::redirect($referer);
    }
}

if (!function_exists('auth')) {
    function auth(): ?array
    {
        return Session::get('user');
    }
}

if (!function_exists('auth_check')) {
    function auth_check(): bool
    {
        return Session::has('user') && !empty(Session::get('user')['id']);
    }
}

if (!function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return Session::get('user');
    }
}

if (!function_exists('auth_id')) {
    function auth_id(): ?int
    {
        $user = auth();
        return $user ? (int)$user['id'] : null;
    }
}

if (!function_exists('is_super_admin')) {
    function is_super_admin(): bool
    {
        $user = auth();
        return $user && ($user['role'] ?? '') === 'SUPER_ADMIN';
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        $user = auth();
        return $user && in_array($user['role'] ?? '', ['SUPER_ADMIN', 'ADMIN'], true);
    }
}

if (!function_exists('is_customer')) {
    function is_customer(): bool
    {
        $user = auth();
        return $user && ($user['role'] ?? '') === 'CUSTOMER';
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        return Session::csrfToken();
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        $token = csrf_token();
        return '<input type="hidden" name="_csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
    }
}

if (!function_exists('flash')) {
    function flash(string $key, mixed $value): void
    {
        Session::flash($key, $value);
    }
}

if (!function_exists('get_flash')) {
    function get_flash(string $key, mixed $default = null): mixed
    {
        return Session::getFlash($key, $default);
    }
}

if (!function_exists('has_flash')) {
    function has_flash(string $key): bool
    {
        return Session::hasFlash($key);
    }
}

if (!function_exists('old')) {
    function old(string $key, mixed $default = ''): mixed
    {
        $oldInputs = Session::getFlash('_old_inputs', []);
        return $oldInputs[$key] ?? $default;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        $path = ltrim($path, '/');
        $baseUrl = rtrim($_ENV['APP_URL'] ?? '', '/');
        // If baseUrl is empty, use root-relative path
        return '/assets/' . $path;
    }
}

if (!function_exists('url')) {
    function url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return '/' . $path;
    }
}

if (!function_exists('e')) {
    function e(?string $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('format_price')) {
    function format_price(float|int|string|null $amount): string
    {
        $val = (float)($amount ?? 0);
        return number_format($val, 2) . ' ج.م';
    }
}

if (!function_exists('format_weight')) {
    function format_weight(float|int|string|null $grams): string
    {
        $val = (float)($grams ?? 0);
        if ($val >= 1000) {
            return number_format($val / 1000, 2) . ' كجم';
        }
        return number_format($val, 1) . ' جم';
    }
}

if (!function_exists('format_time_hours')) {
    function format_time_hours(float|int|string|null $hours): string
    {
        $totalHours = (float)($hours ?? 0);
        if ($totalHours <= 0) return 'أقل من ساعة';
        $h = floor($totalHours);
        $m = round(($totalHours - $h) * 60);
        if ($h > 0 && $m > 0) {
            return "{$h} س و {$m} د";
        } elseif ($h > 0) {
            return "{$h} ساعة";
        } else {
            return "{$m} دقيقة";
        }
    }
}

if (!function_exists('get_setting')) {
    function get_setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::getVal($key, $default);
        } catch (\Throwable $e) {
            return $default;
        }
    }
}
