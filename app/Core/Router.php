<?php

namespace App\Core;

class Router
{
    private array $routes = [];
    private array $namedRoutes = [];
    private string $prefix = '';
    private array $groupMiddleware = [];

    public function get(string $path, array|callable $action, array $middleware = []): self
    {
        return $this->add('GET', $path, $action, $middleware);
    }

    public function post(string $path, array|callable $action, array $middleware = []): self
    {
        return $this->add('POST', $path, $action, $middleware);
    }

    public function any(string $path, array|callable $action, array $middleware = []): self
    {
        $this->add('GET', $path, $action, $middleware);
        $this->add('POST', $path, $action, $middleware);
        return $this;
    }

    public function group(string $prefix, callable $callback, array $middleware = []): void
    {
        $previousPrefix = $this->prefix;
        $previousMiddleware = $this->groupMiddleware;
        $this->prefix .= $prefix;
        $this->groupMiddleware = array_merge($this->groupMiddleware, $middleware);
        $callback($this);
        $this->prefix = $previousPrefix;
        $this->groupMiddleware = $previousMiddleware;
    }

    public function name(string $name): self
    {
        $route = end($this->routes);
        if ($route !== false) {
            $key = key($this->routes);
            $this->routes[$key]['name'] = $name;
            $this->namedRoutes[$name] = $this->routes[$key];
        }
        return $this;
    }

    private function add(string $method, string $path, array|callable $action, array $middleware): self
    {
        $fullPath = rtrim($this->prefix . $path, '/') ?: '/';
        $this->routes[] = [
            'method' => $method,
            'path' => $fullPath,
            'action' => $action,
            'middleware' => array_merge($this->groupMiddleware, $middleware),
        ];
        return $this;
    }

    public function dispatch(string $method, string $uri): mixed
    {
        $uri = parse_url($uri, PHP_URL_PATH) ?: '/';
        // strip base path if present
        $base = '/exim_integrated_club_refined/public';
        if (str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $base = '/exim_integrated_club_refined';
        if (str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) continue;
            $pattern = $this->compilePattern($route['path']);
            if (preg_match($pattern, $uri, $matches)) {
                array_shift($matches);
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);

                // Run middleware
                foreach ($route['middleware'] as $mw) {
                    $mwClass = "App\\Middleware\\{$mw}";
                    if (class_exists($mwClass)) {
                        (new $mwClass())->handle();
                    }
                }

                $action = $route['action'];
                if (is_array($action)) {
                    [$class, $methodName] = $action;
                    $controller = new $class();
                    return $controller->$methodName(...array_values($params));
                }
                return $action(...array_values($params));
            }
        }

        // 404
        http_response_code(404);
        return View::render('errors/404');
    }

    private function compilePattern(string $path): string
    {
        $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }

    public function getNamedRoute(string $name): ?array
    {
        return $this->namedRoutes[$name] ?? null;
    }
}
