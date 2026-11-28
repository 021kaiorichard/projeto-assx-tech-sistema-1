<?php

declare(strict_types=1);

namespace LibraryManager\Core;

/**
 * Rota registrada no roteador.
 */
final class Route
{
    private string $regex;

    /** @var list<string> */
    private array $parameterNames = [];

    /**
     * @param callable|array{0: class-string, 1: string} $handler
     * @param list<class-string> $middleware
     */
    public function __construct(
        private string $method,
        string $path,
        private mixed $handler,
        private array $middleware = [],
        private ?string $name = null,
    ) {
        $this->regex = $this->compile($path);
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function name(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    /** @return list<class-string> */
    public function getMiddleware(): array
    {
        return $this->middleware;
    }

    public function middleware(string ...$classes): self
    {
        $this->middleware = array_merge($this->middleware, $classes);

        return $this;
    }

    public function getHandler(): mixed
    {
        return $this->handler;
    }

    /**
     * Verifica se o caminho (ignorando o metodo) corresponde a rota.
     *
     * @return array<string, string>|null parametros encontrados ou null
     */
    public function matchPath(string $path): ?array
    {
        if (!preg_match($this->regex, $path, $matches)) {
            return null;
        }

        $params = [];

        foreach ($this->parameterNames as $name) {
            if (isset($matches[$name])) {
                $params[$name] = rawurldecode($matches[$name]);
            }
        }

        return $params;
    }

    public function matches(string $method, string $path): ?array
    {
        if ($this->method !== $method && !($method === 'HEAD' && $this->method === 'GET')) {
            return null;
        }

        return $this->matchPath($path);
    }

    private function compile(string $path): string
    {
        $path = '/' . trim($path, '/');

        $regex = preg_replace_callback(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
            function (array $matches): string {
                $this->parameterNames[] = $matches[1];

                return '(?P<' . $matches[1] . '>[^/]+)';
            },
            $path
        );

        return '#^' . ($regex === null ? preg_quote($path, '#') : $regex) . '$#';
    }
}
