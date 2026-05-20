<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($page_title ?? APP_NAME) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/app.css">
</head>
<body>

<div class="sidebar">
    <a href="<?= url('dashboard') ?>" class="sidebar-brand">
        <?= APP_NAME ?>
        <small>Trung tâm tiếng Anh</small>
    </a>

    <?php $cur = $_GET['page'] ?? 'dashboard'; ?>
    <nav class="nav mt-1">
        <a href="<?= url('dashboard') ?>" class="nav-link <?= $cur === 'dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= url('leads') ?>" class="nav-link <?= str_starts_with($cur, 'lead') ? 'active' : '' ?>">
            <i class="bi bi-person-lines-fill"></i> Leads
        </a>
        <a href="<?= url('students') ?>" class="nav-link <?= str_starts_with($cur, 'student') ? 'active' : '' ?>">
            <i class="bi bi-mortarboard"></i> Học viên
        </a>
        <a href="<?= url('appointments') ?>" class="nav-link <?= str_starts_with($cur, 'appointment') ? 'active' : '' ?>">
            <i class="bi bi-calendar-check"></i> Lịch hẹn
        </a>
        <a href="<?= url('tasks') ?>" class="nav-link <?= str_starts_with($cur, 'task') ? 'active' : '' ?>">
            <i class="bi bi-check2-square"></i> Tasks
        </a>
    </nav>

    <div class="sidebar-footer">
        <i class="bi bi-person-circle"></i>
        <?= h($_SESSION['user_name'] ?? 'Admin') ?>
        <a href="<?= url('logout') ?>" class="text-danger small" style="text-decoration:none">
            <i class="bi bi-box-arrow-right"></i> Đăng xuất
        </a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <span class="fw-semibold text-secondary"><?= h($page_title ?? '') ?></span>
        <span class="text-muted small"><?= date('d/m/Y') ?></span>
    </div>

    <div class="page-content">
        <?php
        $success = get_flash('success');
        $error   = get_flash('error');
        if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-check-circle"></i> <?= h($success) ?>
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?= h($error) ?>
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?= $content ?? '' ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
