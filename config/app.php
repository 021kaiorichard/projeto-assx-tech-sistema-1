<?php

declare(strict_types=1);

use LibraryManager\Core\Env;

/**
 * Configuracoes gerais da aplicacao.
 */
return [
    'name' => Env::get('APP_NAME', 'LibraryManager'),
    'env' => Env::get('APP_ENV', 'production'),
    'debug' => Env::getBool('APP_DEBUG', false),
    'url' => rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/'),
    'timezone' => Env::get('APP_TIMEZONE', 'America/Sao_Paulo'),

    'session' => [
        'name' => Env::get('SESSION_NAME', 'librarymanager_session'),
        'lifetime' => Env::getInt('SESSION_LIFETIME', 7200),
        'same_site' => 'Lax',
    ],
];
