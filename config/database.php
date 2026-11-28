<?php

declare(strict_types=1);

use LibraryManager\Core\Env;

/**
 * Configuracoes de conexao com o PostgreSQL (Supabase) via PDO.
 */
return [
    'host' => Env::get('DB_HOST', '127.0.0.1'),
    'port' => Env::getInt('DB_PORT', 5432),
    'database' => Env::get('DB_DATABASE', 'postgres'),
    'username' => Env::get('DB_USERNAME', 'postgres'),
    'password' => Env::get('DB_PASSWORD', ''),
    'sslmode' => Env::get('DB_SSLMODE', 'require'),
];
