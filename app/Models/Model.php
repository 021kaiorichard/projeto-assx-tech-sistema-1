<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use LibraryManager\Core\Database;
use LibraryManager\Core\DatabaseException;
use PDO;

/**
 * Classe base dos models.
 *
 * Estrutura inicial da Fase 1: fornece a conexao PDO e a identificacao
 * da tabela. As consultas especificas serao adicionadas nas proximas
 * fases, sempre com prepared statements.
 */
abstract class Model
{
    protected string $table = '';

    protected string $primaryKey = 'id';

    protected static function db(): PDO
    {
        return Database::connection();
    }

    public function table(): string
    {
        return $this->table;
    }

    public function primaryKey(): string
    {
        return $this->primaryKey;
    }
}
