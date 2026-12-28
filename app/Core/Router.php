<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Small regex router with {param} placeholders and middleware hooks.
 */
final class Router
{
    /** @var array<string, array<int, array{pattern:string, params:array<int,string>, handler:mixed, middleware:array<int,string>, name:?string}>> */
    private array $routes = [];
    /** @var array<string, string> */
    private array $named = [];
    private mixed $fallback = null;
    private string $groupPrefix = '';
    /** @var array<int, string> */
    private array $groupMiddleware = [];

    public function get(string $uri, mixed $handler): self    { return $this->add('GET', $uri, $handler); }
    public function post(string $uri, mixed $handler): self   { return $this->add('POST', $uri, $handler); }
    public function put(string $uri, mixed $handler): self    { return $this->add('PUT', $uri, $handler); }
    public function delete(string $uri, mixed $handler): self { return $this->add('DELETE', $uri, $handler); }

    public function any(string $uri, mixed $handler): self
    {
        foreach (['GET', 'POST'] as $method) {
            $this->add($method, $uri, $handler);
        }
        return $this;
    }

    /** Group routes behind a URI prefix and shared middleware. */
    public function group(string $prefix, array $middleware, callable $routes): void
    {
        $previousPrefix     = $this->groupPrefix;
        $previousMiddleware = $this->groupMiddleware;

        $this->groupPrefix     = rtrim($previousPrefix . '/' . trim($prefix, '/'), '/');
        $this->groupMiddleware = array_merge($previousMiddleware, $middleware);

        $routes($this);

        $this->groupPrefix     = $previousPrefix;
        $this->groupMiddleware = $previousMiddleware;
    }

    public function name(string $name): self
    {
        $method = array_key_last($this->routes) ?? 'GET';
        $index  = array_key_last($this->routes[$method]);
        if ($index !== null) {
            $this->routes[$method][$index]['name'] = $name;
            $this->named[$name] = $this->routes[$method][$index]['uri'];
        }
        return $this;
    }

    public function fallback(mixed $handler): void
    {
        $this->fallback = $handler;
    }

    private function add(string $method, string $uri, mixed $handler): self
    {
        $uri = '/' . trim($this->groupPrefix . '/' . trim($uri, '/'), '/');
        if ($uri === '//') {
            $uri = '/';
        }

        $params  = [];
        $pattern = preg_replace_callback(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)(?::([^}]+))?\}#',
            static function (array $m) use (&$params): string {
                $params[] = $m[1];
                return '(' . ($m[2] ?? '[^/]+') . ')';
            },
            $uri
        ) ?? $uri;

        $this->routes[$method][] = [
            'uri'        => $uri,
            'pattern'    => '#^' . $pattern . '$#u',
            'params'     => $params,
            'handler'    => $handler,
            'middleware' => $this->groupMiddleware,
            'name'       => null,
        ];

        return $this;
    }

    /** Match and run. */
    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper((string) $_POST['_method']);
        }
        $path = '/' . trim($path, '/');
        if ($path === '/') {
            $path = '/';
        }

        foreach ($this->routes[$method] ?? [] as $route) {
            if (!preg_match($route['pattern'], $path, $matches)) {
                continue;
            }
            array_shift($matches);
            $args = [];
            foreach ($route['params'] as $i => $name) {
                $args[$name] = rawurldecode($matches[$i] ?? '');
            }

            foreach ($route['middleware'] as $middleware) {
                Middleware::run($middleware);
            }

            $this->call($route['handler'], $args);
            return;
        }

        // A GET route exists under another verb → 405, otherwise 404.
        http_response_code(404);
        if ($this->fallback !== null) {
            $this->call($this->fallback, []);
        } else {
            echo 'Not found';
        }
    }

    private function call(mixed $handler, array $args): void
    {
        if (is_callable($handler)) {
            $handler($args);
            return;
        }

        if (is_string($handler) && str_contains($handler, '@')) {
            [$class, $action] = explode('@', $handler, 2);
            $class = str_starts_with($class, 'App\\') ? $class : 'App\\Controllers\\' . $class;
            if (!class_exists($class)) {
                throw new \RuntimeException("Controller {$class} not found.");
            }
            $controller = new $class();
            if (!method_exists($controller, $action)) {
                throw new \RuntimeException("Action {$class}@{$action} not found.");
            }
            $controller->{$action}($args);
            return;
        }

        throw new \RuntimeException('Unroutable handler.');
    }
}
