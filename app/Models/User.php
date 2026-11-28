<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Usuarios do sistema (autenticacao).
 */
final class User extends Model
{
    protected string $table = 'users';

    /**
     * Lista usuarios com o perfil (nome do role).
     *
     * @return list<array<string, mixed>>
     */
    public function all(?string $search = null): array
    {
        $sql = 'SELECT u.id, u.name, u.email, u.is_active, u.last_login_at,
                       u.created_at, r.name AS role_name, r.id AS role_id
                FROM users u
                JOIN roles r ON r.id = u.role_id';

        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE u.name ILIKE ? OR u.email ILIKE ?';
            $like = '%' . $search . '%';
            $params = [$like, $like];
        }

        $sql .= ' ORDER BY u.name';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare(
            'SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ?'
        );
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    public function findByEmail(string $email): ?array
    {
        $statement = self::db()->prepare(
            'SELECT u.*, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.email = ?'
        );
        $statement->execute([$email]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function emailTaken(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email = ?';
        $params = [$email];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * @param array{name: string, email: string, password: string, role_id: int, is_active: bool} $data
     */
    public function create(array $data): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO users (role_id, name, email, password, is_active)
             VALUES (?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $data['role_id'],
            $data['name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['is_active'],
        ]);

        return (int) self::db()->lastInsertId();
    }

    /**
     * @param array{name: string, email: string, role_id: int, is_active: bool, password?: string} $data
     */
    public function update(int $id, array $data): void
    {
        if (!empty($data['password'])) {
            $statement = self::db()->prepare(
                'UPDATE users SET role_id = ?, name = ?, email = ?, password = ?, is_active = ? WHERE id = ?'
            );

            $statement->execute([
                $data['role_id'],
                $data['name'],
                $data['email'],
                password_hash((string) $data['password'], PASSWORD_DEFAULT),
                $data['is_active'],
                $id,
            ]);

            return;
        }

        $statement = self::db()->prepare(
            'UPDATE users SET role_id = ?, name = ?, email = ?, is_active = ? WHERE id = ?'
        );

        $statement->execute([
            $data['role_id'],
            $data['name'],
            $data['email'],
            $data['is_active'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM users WHERE id = ?');
        $statement->execute([$id]);
    }

    public function markLogin(int $id): void
    {
        $statement = self::db()->prepare(
            'UPDATE users SET last_login_at = now() WHERE id = ?'
        );
        $statement->execute([$id]);
    }

    public function countAdmins(): int
    {
        $statement = self::db()->query(
            "SELECT COUNT(*) FROM users u JOIN roles r ON r.id = u.role_id
             WHERE r.name = 'admin' AND u.is_active = TRUE"
        );

        return (int) $statement->fetchColumn();
    }
}
