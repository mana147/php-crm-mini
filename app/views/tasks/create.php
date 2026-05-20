<?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2">
        <ul class="mb-0 small"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card" style="max-width:680px">
    <div class="card-body">
        <form method="POST" action="<?= url('task_create') ?>">
            <input type="hidden" name="back"    value="<?= h($_GET['back'] ?? '') ?>">
            <input type="hidden" name="back_id" value="<?= h($_GET['back_id'] ?? '') ?>">
            <?php include APP_PATH . '/views/tasks/_form.php'; ?>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Lưu Task</button>
                <a href="<?= url('tasks') ?>" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
