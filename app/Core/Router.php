<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Router class.
 *
 * Responsible for matching incoming URLs and HTTP
 * methods to the appropriate application callbacks.
 */
class Router
{
    /**
     * Stores all registered application routes.
     */
    private array $routes = [];

    /**
     * Registers a GET route.
     */
    public function get(string $path, callable $callback): void
    {
        $this->addRoute('GET', $path, $callback);
    }

    /**
     * Registers a POST route.
     */
    public function post(string $path, callable $callback): void
    {
        $this->addRoute('POST', $path, $callback);
    }

    /**
     * Adds a route to the internal route collection.
     */
    private function addRoute(
        string $method,
        string $path,
        callable $callback
    ): void {
        $method = strtoupper($method);
        $path = $this->normalizePath($path);

        // Prevent duplicate route registrations.
        foreach ($this->routes as $route) {
            if (
                $route['method'] === $method &&
                $route['path'] === $path
            ) {
                throw new \LogicException(
                    "Route already registered: {$method} {$path}"
                );
            }
        }

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'callback' => $callback,
        ];
    }

    /**
     * Normalizes URL paths.
     */
    private function normalizePath(string $path): string
    {
        $path = '/' . trim($path, '/');

        return $path === '//' ? '/' : $path;
    }

    /**
     * Matches the current request against registered routes.
     */
    public function dispatch(): void
    {
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';

        // Remove query parameters from the requested URL.
        $requestPath = parse_url($requestUri, PHP_URL_PATH);

        if (!is_string($requestPath)) {
            $requestPath = '/';
        }

        $requestPath = $this->normalizePath($requestPath);

        // Identify the HTTP request method.
        $requestMethod = strtoupper(
            $_SERVER['REQUEST_METHOD'] ?? 'GET'
        );

        $pathExists = false;
        $allowedMethods = [];

        // Check registered routes.
        foreach ($this->routes as $route) {

            if ($route['path'] !== $requestPath) {
                continue;
            }

            $pathExists = true;

            $allowedMethods[] = $route['method'];

            // Check whether the HTTP method matches.
            if ($route['method'] === $requestMethod) {

                call_user_func($route['callback']);

                return;
            }
        }

        // URL exists, but HTTP method is incorrect.
        if ($pathExists) {

            $allowedMethods = array_unique($allowedMethods);

            // HEAD requests can use GET routes without a body.
            if (in_array('GET', $allowedMethods, true)) {
                $allowedMethods[] = 'HEAD';
            }

            $allowedMethods[] = 'OPTIONS';

            http_response_code(405);

            header(
                'Allow: ' . implode(', ', $allowedMethods)
            );

            echo '405 - Method Not Allowed';

            return;
        }

        // No matching URL was found.
        http_response_code(404);

        echo '404 - Page Not Found';
    }
}
