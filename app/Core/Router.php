<?php

namespace App\Core;

class Router
{
    private static array $routes = [];
    private static array $groupStack = [];

    public static function get(string $uri, array|callable $action, array $middleware = []): void
    {
        self::addRoute('GET', $uri, $action, $middleware);
    }

    public static function post(string $uri, array|callable $action, array $middleware = []): void
    {
        self::addRoute('POST', $uri, $action, $middleware);
    }

    public static function put(string $uri, array|callable $action, array $middleware = []): void
    {
        self::addRoute('PUT', $uri, $action, $middleware);
    }

    public static function delete(string $uri, array|callable $action, array $middleware = []): void
    {
        self::addRoute('DELETE', $uri, $action, $middleware);
    }

    public static function group(array $attributes, callable $callback): void
    {
        self::$groupStack[] = $attributes;
        $callback();
        array_pop(self::$groupStack);
    }

    private static function addRoute(string $method, string $uri, array|callable $action, array $middleware = []): void
    {
        $prefix = '';
        $groupMiddleware = [];

        foreach (self::$groupStack as $group) {
            if (isset($group['prefix'])) {
                $prefix .= '/' . trim($group['prefix'], '/');
            }
            if (isset($group['middleware'])) {
                $groupMiddleware = array_merge($groupMiddleware, (array)$group['middleware']);
            }
        }

        $fullUri = rtrim($prefix . '/' . trim($uri, '/'), '/');
        if (empty($fullUri)) {
            $fullUri = '/';
        }

        $combinedMiddleware = array_merge($groupMiddleware, $middleware);

        self::$routes[] = [
            'method' => $method,
            'uri' => $fullUri,
            'action' => $action,
            'middleware' => $combinedMiddleware,
        ];
    }

    public static function dispatch(Request $request): void
    {
        $requestMethod = $request->method();
        $requestPath = $request->path();

        foreach (self::$routes as $route) {
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $pattern = self::compilePattern($route['uri']);
            if (preg_match($pattern, $requestPath, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }
                $request->setParams($params);

                // Execute Middleware Pipeline
                foreach ($route['middleware'] as $mw) {
                    $middlewareInstance = self::resolveMiddleware($mw);
                    if ($middlewareInstance !== null) {
                        $response = $middlewareInstance->handle($request);
                        if ($response !== null) {
                            return;
                        }
                    }
                }

                // Execute Action
                $action = $route['action'];
                if (is_callable($action)) {
                    echo call_user_func($action, $request);
                    return;
                }

                if (is_array($action) && count($action) === 2) {
                    [$controllerClass, $method] = $action;
                    if (class_exists($controllerClass)) {
                        $controller = new $controllerClass();
                        if (method_exists($controller, $method)) {
                            $result = $controller->$method($request);
                            if (is_string($result)) {
                                echo $result;
                            }
                            return;
                        }
                        throw new \Exception("Method {$method} not found in {$controllerClass}");
                    }
                    throw new \Exception("Controller {$controllerClass} not found");
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        try {
            echo View::render('public.404', ['title' => 'الصفحة غير موجودة | 404']);
        } catch (\Exception $e) {
            echo '<div style="font-family:sans-serif; text-align:center; padding:50px;"><h1>404 - الصفحة غير موجودة</h1><p><a href="/">العودة للرئيسية</a></p></div>';
        }
    }

    private static function compilePattern(string $uri): string
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $uri);
        return '#^' . $pattern . '$#';
    }

    private static function resolveMiddleware(string|object $middleware): ?object
    {
        if (is_object($middleware)) {
            return $middleware;
        }

        // Aliases or Full Classes
        $aliases = [
            'auth' => \App\Middleware\AuthMiddleware::class,
            'guest' => \App\Middleware\GuestMiddleware::class,
            'csrf' => \App\Middleware\CsrfMiddleware::class,
            'role:SUPER_ADMIN' => [\App\Middleware\RoleMiddleware::class, 'SUPER_ADMIN'],
            'role:ADMIN' => [\App\Middleware\RoleMiddleware::class, 'ADMIN'],
            'role:CUSTOMER' => [\App\Middleware\RoleMiddleware::class, 'CUSTOMER'],
        ];

        if (str_starts_with($middleware, 'role:')) {
            $role = substr($middleware, 5);
            return new \App\Middleware\RoleMiddleware($role);
        }

        $targetClass = $aliases[$middleware] ?? $middleware;
        if (class_exists($targetClass)) {
            return new $targetClass();
        }

        return null;
    }
}
