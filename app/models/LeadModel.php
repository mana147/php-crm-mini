<?php

class LeadModel {
    public static function count(array $filters = []): int {
        [$where, $params] = self::buildWhere($filters);
        $stmt = get_db()->prepare("SELECT COUNT(*) FROM leads $where");
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function all(array $filters = [], int $limit = 20, int $offset = 0): array {
        [$where, $params] = self::buildWhere($filters);
        $params[] = $limit;
        $params[] = $offset;
        $stmt = get_db()->prepare("SELECT * FROM leads $where ORDER BY created_at DESC LIMIT ? OFFSET ?");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(int $id): ?array {
        $stmt = get_db()->prepare('SELECT * FROM leads WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public static function create(array $data): int {
        $db = get_db();
        $stmt = $db->prepare('INSERT INTO leads (full_name, phone, email, source, interested_course, status, note, updated_at)
                               VALUES (?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)');
        $stmt->execute([
            $data['full_name'], $data['phone'], $data['email'],
            $data['source'], $data['interested_course'], $data['status'], $data['note'],
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): void {
        $stmt = get_db()->prepare('UPDATE leads SET full_name=?, phone=?, email=?, source=?, interested_course=?, status=?, note=?, updated_at=CURRENT_TIMESTAMP WHERE id=?');
        $stmt->execute([
            $data['full_name'], $data['phone'], $data['email'],
            $data['source'], $data['interested_course'], $data['status'], $data['note'],
            $id,
        ]);
    }

    public static function delete(int $id): void {
        get_db()->prepare('DELETE FROM leads WHERE id = ?')->execute([$id]);
    }

    public static function recent(int $limit = 5): array {
        $stmt = get_db()->prepare('SELECT * FROM leads ORDER BY created_at DESC LIMIT ?');
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }

    private static function buildWhere(array $filters): array {
        $conditions = [];
        $params     = [];
        if (!empty($filters['search'])) {
            $conditions[] = '(full_name LIKE ? OR phone LIKE ? OR email LIKE ?)';
            $s = '%' . $filters['search'] . '%';
            $params = array_merge($params, [$s, $s, $s]);
        }
        if (!empty($filters['status'])) {
            $conditions[] = 'status = ?';
            $params[]     = $filters['status'];
        }
        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }
}
