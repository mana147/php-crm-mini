<?php

function h(mixed $value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

function flash(string $key, string $message): void {
    $_SESSION['flash'][$key] = $message;
}

function get_flash(string $key): ?string {
    $msg = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $msg;
}

function paginate(int $total, int $per_page, int $current): array {
    $total_pages = (int)ceil($total / $per_page);
    $current     = max(1, min($current, max(1, $total_pages)));
    return [
        'total'       => $total,
        'per_page'    => $per_page,
        'current'     => $current,
        'total_pages' => $total_pages,
        'offset'      => ($current - 1) * $per_page,
        'has_prev'    => $current > 1,
        'has_next'    => $current < $total_pages,
    ];
}

function url(string $page, array $params = []): string {
    $params = array_merge(['page' => $page], $params);
    return '/public/index.php?' . http_build_query($params);
}

function selected(mixed $value, mixed $compare): string {
    return (string)$value === (string)$compare ? 'selected' : '';
}

function status_badge(string $status): string {
    $map = [
        'New'           => 'secondary',
        'Contacted'     => 'info',
        'Trial Booked'  => 'warning',
        'Converted'     => 'success',
        'Lost'          => 'danger',
        'Studying'      => 'success',
        'Paused'        => 'warning',
        'Finished'      => 'primary',
        'Dropped'       => 'danger',
        'Scheduled'     => 'info',
        'Done'          => 'success',
        'Cancelled'     => 'danger',
        'No-show'       => 'warning',
        'Pending'       => 'warning',
    ];
    $color = $map[$status] ?? 'secondary';
    return '<span class="badge bg-' . $color . '">' . h($status) . '</span>';
}
