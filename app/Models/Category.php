<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Categorias tematicas do acervo.
 */
final class Category extends Model
{
    protected string $table = 'categories';

    /**
     * @return list<array<string, mixed>>
     */
    public function all(?string $search = null): array
    {
        $sql = 'SELECT c.id, c.name, c.description, c.created_at,
                       (SELECT COUNT(*) FROM book_categories bc WHERE bc.category_id = c.id) AS books_count
                FROM categories c';

        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE c.name ILIKE ?';
            $params = ['%' . $search . '%'];
        }

        $sql .= ' ORDER BY c.name';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare('SELECT * FROM categories WHERE id = ?');
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function nameTaken(string $name, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM categories WHERE name = ?';
        $params = [$name];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    public function create(string $name, ?string $description): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO categories (name, description) VALUES (?, ?)'
        );
        $statement->execute([$name, $description]);

        return (int) self::db()->lastInsertId();
    }

    public function update(int $id, string $name, ?string $description): void
    {
        $statement = self::db()->prepare(
            'UPDATE categories SET name = ?, description = ? WHERE id = ?'
        );
        $statement->execute([$name, $description, $id]);
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM categories WHERE id = ?');
        $statement->execute([$id]);
    }
}
