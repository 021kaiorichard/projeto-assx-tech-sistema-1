<?php

declare(strict_types=1);

namespace LibraryManager\Models;

use PDO;

/**
 * Leitores (usuarios do acervo que fazem emprestimos).
 */
final class Reader extends Model
{
    protected string $table = 'readers';

    /**
     * @return list<array<string, mixed>>
     */
    public function all(?string $search = null, ?string $status = null): array
    {
        $sql = 'SELECT r.*,
                       (SELECT COUNT(*) FROM loans l
                         WHERE l.reader_id = r.id) AS loans_count,
                       (SELECT COUNT(*) FROM loans l
                         WHERE l.reader_id = r.id AND l.status = \'active\') AS active_loans
                FROM readers r';

        $conditions = [];
        $params = [];

        if ($search !== null && $search !== '') {
            $conditions[] = '(r.name ILIKE ? OR r.email ILIKE ? OR r.document ILIKE ?)';
            $like = '%' . $search . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        if ($status !== null && $status !== '') {
            $conditions[] = 'r.status = ?';
            $params[] = $status;
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY r.name';

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return $statement->fetchAll() ?: [];
    }

    /** @return array<string, mixed>|null */
    public function find(int $id): ?array
    {
        $statement = self::db()->prepare('SELECT * FROM readers WHERE id = ?');
        $statement->execute([$id]);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    public function emailTaken(string $email, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM readers WHERE email = ?';
        $params = [$email];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    public function documentTaken(string $document, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM readers WHERE document = ?';
        $params = [$document];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $ignoreId;
        }

        $statement = self::db()->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }

    /**
     * @param array{name: string, email: string|null, phone: string|null, document: string|null, address: string|null, status: string} $data
     */
    public function create(array $data): int
    {
        $statement = self::db()->prepare(
            'INSERT INTO readers (name, email, phone, document, address, status)
             VALUES (?, ?, ?, ?, ?, ?)'
        );

        $statement->execute([
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['document'],
            $data['address'],
            $data['status'],
        ]);

        return (int) self::db()->lastInsertId();
    }

    /**
     * @param array{name: string, email: string|null, phone: string|null, document: string|null, address: string|null, status: string} $data
     */
    public function update(int $id, array $data): void
    {
        $statement = self::db()->prepare(
            'UPDATE readers SET name = ?, email = ?, phone = ?, document = ?,
                    address = ?, status = ?
             WHERE id = ?'
        );

        $statement->execute([
            $data['name'],
            $data['email'],
            $data['phone'],
            $data['document'],
            $data['address'],
            $data['status'],
            $id,
        ]);
    }

    public function delete(int $id): void
    {
        $statement = self::db()->prepare('DELETE FROM readers WHERE id = ?');
        $statement->execute([$id]);
    }

    public function hasActiveLoan(int $id): bool
    {
        $statement = self::db()->prepare(
            "SELECT COUNT(*) FROM loans WHERE reader_id = ? AND status = 'active'"
        );
        $statement->execute([$id]);

        return (int) $statement->fetchColumn() > 0;
    }
}
