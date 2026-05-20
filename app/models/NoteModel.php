<?php

class NoteModel {
    public static function forEntity(string $type, int $id): array {
        $stmt = get_db()->prepare('SELECT * FROM notes WHERE related_type = ? AND related_id = ? ORDER BY created_at DESC');
        $stmt->execute([$type, $id]);
        return $stmt->fetchAll();
    }

    public static function create(string $type, int $id, string $content): void {
        $stmt = get_db()->prepare('INSERT INTO notes (related_type, related_id, content) VALUES (?, ?, ?)');
        $stmt->execute([$type, $id, $content]);
    }

    public static function delete(int $id): void {
        get_db()->prepare('DELETE FROM notes WHERE id = ?')->execute([$id]);
    }
}
