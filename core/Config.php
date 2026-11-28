<?php

declare(strict_types=1);

namespace LibraryManager\Core;

/**
 * Acesso centralizado aos arquivos de configuração (config/*.php).
 *
 * Uso: Config::get('database.host'), Config::get('app.debug', false)
 */
final class Config
{
    /** @var array<string, array<string, mixed>> */
    private static array $cache = [];

    private function __construct()
    {
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $file = array_shift($segments);

        if ($file === null || $file === '') {
            return $default;
        }

        $config = self::$cache[$file] ??= self::load($file);
        $value = $config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }

            $value = $value[$segment];
        }

        return $value;
    }

    /**
     * Limpa o cache (util apenas em testes).
     */
    public static function flush(): void
    {
        self::$cache = [];
    }

    /** @return array<string, mixed> */
    private static function load(string $file): array
    {
        if (!preg_match('/^[a-z0-9_]+$/i', $file)) {
            return [];
        }

        $path = BASE_PATH . '/config/' . $file . '.php';

        if (!is_file($path)) {
            return [];
        }

        $data = require $path;

        return is_array($data) ? $data : [];
    }
}
