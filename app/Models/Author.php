<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Autores das obras.
 */
final class Author extends Model
{
    protected string $table = 'authors';

    /**
     * @return list<array<string, mixed>>
     */
    public function all(?string $search = null): array
    {
        $sql = 'SELECT a.id, a.name, a.biography, a.created_at,
                       (SELECT COUNT(*) FROM book_authors ba WHERE ba.author_id = a.id) AS books_count
                FROM authors a';

        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE a.name ILIKE ?';
            $params = ['%' . $search . '%'];
        }

        $sql .= ' ORDER BY a.name';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare('SELECT * FROM authors WHERE id = ?');
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function create(string $name, ?string $biography): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO authors (name, biography) VALUES (?, ?)'
        );
        $statement->execute([$name, $biography]);

        return (int) self::db()->lastInsertId();
    }

    public function update(int $id, string $name, ?string $biography): void
    {
        $statement = self::db()->prepare(
            'UPDATE authors SET name = ?, biography = ? WHERE id = ?'
        );
        $statement->execute([$name, $biography, $id]);
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM authors WHERE id = ?');
        $statement->execute([$id]);
    }
}
