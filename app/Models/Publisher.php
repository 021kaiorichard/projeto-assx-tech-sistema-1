<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Editoras das obras.
 */
final class Publisher extends Model
{
    protected string $table = 'publishers';

    /**
     * @return list<array<string, mixed>>
     */
    public function all(?string $search = null): array
    {
        $sql = 'SELECT p.id, p.name, p.website, p.created_at,
                       (SELECT COUNT(*) FROM books b WHERE b.publisher_id = p.id) AS books_count
                FROM publishers p';

        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE p.name ILIKE ?';
            $params = ['%' . $search . '%'];
        }

        $sql .= ' ORDER BY p.name';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare('SELECT * FROM publishers WHERE id = ?');
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function create(string $name, ?string $website): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO publishers (name, website) VALUES (?, ?)'
        );
        $statement->execute([$name, $website]);

        return (int) self::db()->lastInsertId();
    }

    public function update(int $id, string $name, ?string $website): void
    {
        $statement = self::db()->prepare(
            'UPDATE publishers SET name = ?, website = ? WHERE id = ?'
        );
        $statement->execute([$name, $website, $id]);
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM publishers WHERE id = ?');
        $statement->execute([$id]);
    }
}
