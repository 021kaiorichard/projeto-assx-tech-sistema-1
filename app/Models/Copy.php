<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Exemplares fisicos (unidades de um livro no acervo).
 */
final class Copy extends Model
{
    protected string $table = 'copies';

    /**
     * @return list<array<string, mixed>>
     */
    public function all(?string $search = null, ?string $status = null): array
    {
        $sql = 'SELECT c.*, b.title AS book_title, b.isbn,
                       (SELECT COUNT(*) FROM loans l
                         WHERE l.copy_id = c.id AND l.status = \'active\') AS active_loans
                FROM copies c
                JOIN books b ON b.id = c.book_id';

        $conditions = [];
        $params = [];

        if ($search !== null && $search !== '') {
            $conditions[] = '(c.inventory_code ILIKE ? OR b.title ILIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
        }

        if ($status !== null && $status !== '') {
            $conditions[] = 'c.status = ?';
            $params[] = $status;
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY b.title, c.inventory_code';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare(
            'SELECT c.*, b.title AS book_title
             FROM copies c
             JOIN books b ON b.id = c.book_id
             WHERE c.id = ?'
        );
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function codeTaken(string $code, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM copies WHERE inventory_code = ?';
        $params = [$code];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * Conta exemplares por status (para o dashboard/relatorios).
     *
     * @return array<string, int>
     */
    public function countByStatus(): array
    {
        $statement = self::db()->query(
            'SELECT status, COUNT(*) AS total FROM copies GROUP BY status'
        );

        $counts = ['available' => 0, 'loaned' => 0, 'lost' => 0, 'retired' => 0];

        foreach ($statement->fetchAll() ?: [] as $row) {
            $counts[(string) $row['status']] = (int) $row['total'];
        }

        return $counts;
    }

    /**
     * @param array{book_id: int, inventory_code: string, status: string, acquired_at?: string|null, notes?: string|null} $data
     */
    public function create(array $data): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO copies (book_id, inventory_code, status, acquired_at, notes)
             VALUES (?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $data['book_id'],
            $data['inventory_code'],
            $data['status'],
            $data['acquired_at'] ?? null,
            $data['notes'] ?? null,
        ]);

        return (int) self::db()->lastInsertId();
    }

    /**
     * @param array{book_id: int, inventory_code: string, status: string, acquired_at?: string|null, notes?: string|null} $data
     */
    public function update(int $id, array $data): void
    {
        $statement = self::db()->prepare(
            'UPDATE copies SET book_id = ?, inventory_code = ?, status = ?,
                    acquired_at = ?, notes = ?
             WHERE id = ?'
        );

        $statement->execute([
            $data['book_id'],
            $data['inventory_code'],
            $data['status'],
            $data['acquired_at'] ?? null,
            $data['notes'] ?? null,
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM copies WHERE id = ?');
        $statement->execute([$id]);
    }

    public function hasActiveLoan(int $id): bool
    {
        $statement = self::db()->prepare(
            "SELECT COUNT(*) FROM loans WHERE copy_id = ? AND status = 'active'"
        );
        $statement->execute([$id]);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * Altera o status do exemplar (usado pelos emprestimos/devolucoes).
     */
    public function setStatus(int $id, string $status): void
    {
        $statement = self::db()->prepare('UPDATE copies SET status = ? WHERE id = ?');
        $statement->execute([$status, $id]);
    }
}
