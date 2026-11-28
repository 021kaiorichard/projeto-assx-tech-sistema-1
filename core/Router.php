<?php

declare(strict_types=1);

namespace LibraryManager\Core;

use LibraryManager\Middleware\MiddlewareInterface;

/**
 * Sistema de rotas simples (GET, POST, PUT, PATCH, DELETE) com
 * suporte a parametros de caminho ({id}) e middleware por rota.
 */
final class Router
{
    /** @var list<Route> */
    private array $routes = [];

    public function get(string $path, mixed $handler): Route
    {
        return $this->add('GET', $path, $handler);
    }

    public function post(string $path, mixed $handler): Route
    {
        return $this->add('POST', $path, $handler);
    }

    public function put(string $path, mixed $handler): Route
    {
        return $this->add('PUT', $path, $handler);
    }

    public function patch(string $path, mixed $handler): Route
    {
        return $this->add('PATCH', $path, $handler);
    }

    public function delete(string $path, mixed $handler): Route
    {
        return $this->add('DELETE', $path, $handler);
    }

    private function add(string $method, string $path, mixed $handler): Route
    {
        $route = new Route($method, $path, $handler);

        $this->routes[] = $route;

        return $route;
    }

    /** @return list<Route> */
    public function routes(): array
    {
        return $this->routes;
    }

    public function dispatch(Request $request): void
    {
        $path = $request->path();
        $method = $request->method();

        $matchedRoute = null;
        $params = [];
        /** @var list<string> $allowedMethods */
        $allowedMethods = [];

        foreach ($this->routes as $route) {
            $routeParams = $route->matchPath($path);

            if ($routeParams === null) {
                continue;
            }

            $allowedMethods[] = $route->getMethod();

            $isHead = $method === 'HEAD' && $route->getMethod() === 'GET';

            if ($route->getMethod() === $method || $isHead) {
                $matchedRoute = $route;
                $params = $routeParams;
                break;
            }
        }

        if ($matchedRoute === null) {
            if ($allowedMethods !== []) {
                header('Allow: ' . implode(', ', array_unique($allowedMethods)));
                View::error(405, 'Metodo nao permitido para este recurso.');

                return;
            }

            View::error(404, 'A pagina solicitada nao foi encontrada.');

            return;
        }

        $request->setAttribute('route_params', $params);

        $final = function (Request $currentRequest) use ($matchedRoute, $params): void {
            $this->invoke($matchedRoute->getHandler(), $currentRequest, $params);
        };

        $this->runMiddleware($matchedRoute->getMiddleware(), $request, $final);
    }

    /**
     * Executa a cadeia de middleware da rota (ultima para a primeira).
     *
     * @param list<class-string> $middleware
     * @param callable(Request): void $final
     */
    private function runMiddleware(array $middleware, Request $request, callable $final): void
    {
        $next = $final;

        foreach (array_reverse($middleware) as $class) {
            $inner = $next;

            $next = static function (Request $currentRequest) use ($class, $inner): void {
                if (!is_subclass_of($class, MiddlewareInterface::class)) {
                    throw new \RuntimeException("Middleware invalido: {$class}");
                }

                $instance = new $class();
                $instance->handle($currentRequest, $inner);
            };
        }

        $next($request);
    }

    /**
     * @param array<string, string> $params
     */
    private function invoke(mixed $handler, Request $request, array $params): void
    {
        $arguments = array_values($params);

        if (is_array($handler) && count($handler) === 2 && is_string($handler[0])) {
            [$class, $action] = $handler;

            if (!class_exists($class)) {
                throw new \RuntimeException("Controller nao encontrado: {$class}");
            }

            if (!method_exists($class, $action)) {
                throw new \RuntimeException("Acao nao encontrada: {$class}::{$action}");
            }

            $controller = new $class();
            $controller->{$action}($request, ...$arguments);

            return;
        }

        if (is_callable($handler)) {
            $handler($request, ...$arguments);

            return;
        }

        throw new \RuntimeException('Rota registrada com handler invalido.');
    }
}
