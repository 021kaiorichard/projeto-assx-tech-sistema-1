<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use LibraryManager\Core\DatabaseException;
use PDO;

/**
 * Perfis de acesso (roles).
 */
final class Role extends Model
{
    protected string $table = 'roles';

    /** @return list<array<string, mixed>> */
    public function all(): array
    {
        $statement = self::db()->query(
            'SELECT r.*,
                    (SELECT COUNT(*) FROM users u WHERE u.role_id = r.id) AS users_count
             FROM roles r
             ORDER BY r.name'
        );

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare('SELECT * FROM roles WHERE id = ?');
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    public function findByName(string $name): ?array
    {
        $statement = self::db()->prepare('SELECT * FROM roles WHERE name = ?');
        $statement->execute([$name]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function nameTaken(string $name, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM roles WHERE name = ?';
        $params = [$name];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    public function countUsers(int $roleId): int
    {
        $statement = self::db()->prepare('SELECT COUNT(*) FROM users WHERE role_id = ?');
        $statement->execute([$roleId]);

        return (int) $statement->fetchColumn();
    }

    /**
     * @param array{name: string, description?: string|null} $data
     */
    public function create(array $data): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO roles (name, description) VALUES (?, ?)'
        );

        $statement->execute([
            $data['name'],
            $data['description'] ?? null,
        ]);

        return (int) self::db()->lastInsertId();
    }

    /**
     * @param array{name: string, description?: string|null} $data
     */
    public function update(int $id, array $data): void
    {
        $statement = self::db()->prepare(
            'UPDATE roles SET name = ?, description = ? WHERE id = ?'
        );

        $statement->execute([
            $data['name'],
            $data['description'] ?? null,
            $id,
        ]);
    }

    /**
     * Remove o perfil; lança DatabaseException se houver usuarios vinculados.
     */
    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM roles WHERE id = ?');
        $statement->execute([$id]);
    }
}
