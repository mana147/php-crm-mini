<?php

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        redirect('/public/index.php?page=login');
    }
}

function current_user(): ?array {
    if (empty($_SESSION['user_id'])) return null;
    static $user = null;
    if ($user === null) {
        $db   = get_db();
        $stmt = $db->prepare('SELECT id, username, full_name FROM users WHERE id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch() ?: null;
    }
    return $user;
}

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}
