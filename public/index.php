<?php

/**
 * Front controller do LibraryManager.
 *
 * Todas as requisicoes nao estaticas passam por aqui.
 */

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/vendor/autoload.php';

use LibraryManager\Core\App;

App::run();
