<?php

class TaskModel {
    public static function count(array $filters = []): int {
        [$where, $params] = self::buildWhere($filters);
        $stmt = get_db()->prepare("SELECT COUNT(*) FROM tasks $where");
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function all(array $filters = [], int $limit = 20, int $offset = 0): array {
        [$where, $params] = self::buildWhere($filters);
        $params[] = $limit;
        $params[] = $offset;
        $stmt = get_db()->prepare("SELECT * FROM tasks $where ORDER BY due_date ASC, created_at DESC LIMIT ? OFFSET ?");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();
        return array_map([self::class, 'attachName'], $rows);
    }

    public static function find(int $id): ?array {
        $stmt = get_db()->prepare('SELECT * FROM tasks WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? self::attachName($row) : null;
    }

    public static function create(array $data): int {
        $db   = get_db();
        $stmt = $db->prepare('INSERT INTO tasks (related_type, related_id, title, description, due_date, status, updated_at)
                               VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)');
        $stmt->execute([
            $data['related_type'], $data['related_id'], $data['title'],
            $data['description'], $data['due_date'] ?: null, $data['status'],
        ]);
        return (int)$db->lastInsertId();
    }

    public static function update(int $id, array $data): void {
        $stmt = get_db()->prepare('UPDATE tasks SET related_type=?, related_id=?, title=?, description=?, due_date=?, status=?, updated_at=CURRENT_TIMESTAMP WHERE id=?');
        $stmt->execute([
            $data['related_type'], $data['related_id'], $data['title'],
            $data['description'], $data['due_date'] ?: null, $data['status'],
            $id,
        ]);
    }

    public static function markDone(int $id): void {
        get_db()->prepare("UPDATE tasks SET status='Done', updated_at=CURRENT_TIMESTAMP WHERE id=?")->execute([$id]);
    }

    public static function delete(int $id): void {
        get_db()->prepare('DELETE FROM tasks WHERE id = ?')->execute([$id]);
    }

    public static function pendingCount(): int {
        return (int)get_db()->query("SELECT COUNT(*) FROM tasks WHERE status='Pending'")->fetchColumn();
    }

    public static function upcoming(int $limit = 5): array {
        $stmt = get_db()->prepare("SELECT * FROM tasks WHERE status='Pending' ORDER BY due_date ASC LIMIT ?");
        $stmt->execute([$limit]);
        $rows = $stmt->fetchAll();
        return array_map([self::class, 'attachName'], $rows);
    }

    private static function attachName(array $row): array {
        $table = $row['related_type'] === 'student' ? 'students' : 'leads';
        $stmt  = get_db()->prepare("SELECT full_name FROM $table WHERE id = ? LIMIT 1");
        $stmt->execute([$row['related_id']]);
        $row['related_name'] = $stmt->fetchColumn() ?: '(Không tìm thấy)';
        return $row;
    }

    private static function buildWhere(array $filters): array {
        $conditions = [];
        $params     = [];
        if (!empty($filters['status'])) {
            $conditions[] = 'status = ?';
            $params[]     = $filters['status'];
        }
        if (!empty($filters['related_type'])) {
            $conditions[] = 'related_type = ?';
            $params[]     = $filters['related_type'];
        }
        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        return [$where, $params];
    }
}
