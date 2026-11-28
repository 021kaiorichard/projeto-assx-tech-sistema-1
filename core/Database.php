<?php

declare(strict_types=1);

namespace LibraryManager\Core;

use PDO;
use PDOException;
use RuntimeException;

/**
 * Conexao unica com o banco de dados (PDO + PostgreSQL/Supabase).
 *
 * Todas as consultas da aplicacao devem passar por aqui e utilizar
 * consultas preparadas (prepared statements).
 */
final class Database
{
    private static ?PDO $connection = null;

    private function __construct()
    {
    }

    /**
     * Conexao com o banco de dados definido em .env (DB_*).
     */
    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $config = Config::get('database', []);
        $database = (string) ($config['database'] ?? '');

        if ($database === '') {
            throw new DatabaseException('Nome do banco de dados nao configurado (DB_DATABASE).');
        }

        $dsn = sprintf(
            'pgsql:host=%s;port=%d;dbname=%s;sslmode=%s',
            (string) ($config['host'] ?? '127.0.0.1'),
            (int) ($config['port'] ?? 5432),
            $database,
            (string) ($config['sslmode'] ?? 'require')
        );

        self::$connection = self::create($config, $dsn);

        return self::$connection;
    }

    public static function disconnect(): void
    {
        self::$connection = null;
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function create(array $config, string $dsn): PDO
    {
        try {
            return new PDO(
                $dsn,
                (string) ($config['username'] ?? 'postgres'),
                (string) ($config['password'] ?? ''),
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $exception) {
            error_log('Falha na conexao com o banco de dados: ' . $exception->getMessage());

            throw new DatabaseException(
                'Nao foi possivel conectar ao banco de dados. Verifique as credenciais em .env.',
                0,
                $exception
            );
        }
    }
}
