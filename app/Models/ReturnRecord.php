<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Devolucoes de exemplares (historico de devolucao).
 */
final class ReturnRecord extends Model
{
    protected string $table = 'returns';

    /** @return list<array<string, mixed>> */
    public function all(?string $search = null): array
    {
        $sql = 'SELECT r.*,
                       l.id AS loan_id,
                       rd.name AS reader_name,
                       c.inventory_code,
                       b.title AS book_title,
                       u.name AS user_name
                FROM returns r
                JOIN loans l ON l.id = r.loan_id
                JOIN readers rd ON rd.id = l.reader_id
                JOIN copies c ON c.id = l.copy_id
                JOIN books b ON b.id = c.book_id
                JOIN users u ON u.id = r.user_id';

        $params = [];

        if ($search !== null && $search !== '') {
            $sql .= ' WHERE rd.name ILIKE ? OR b.title ILIKE ? OR c.inventory_code ILIKE ?';
            $like = '%' . $search . '%';
            $params = [$like, $like, $like];
        }

        $sql .= ' ORDER BY r.returned_at DESC';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare(
            'SELECT r.*, l.id AS loan_id, rd.name AS reader_name
             FROM returns r
             JOIN loans l ON l.id = r.loan_id
             JOIN readers rd ON rd.id = l.reader_id
             WHERE r.id = ?'
        );
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @param array{loan_id: int, user_id: int, returned_at: string, copy_condition: string, observations?: string|null} $data
     */
    public function create(array $data): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO returns (loan_id, user_id, returned_at, copy_condition, observations)
             VALUES (?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $data['loan_id'],
            $data['user_id'],
            $data['returned_at'],
            $data['copy_condition'],
            $data['observations'] ?? null,
        ]);

        return (int) self::db()->lastInsertId();
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM returns WHERE id = ?');
        $statement->execute([$id]);
    }
}
