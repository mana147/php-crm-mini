<?php if (!empty($errors)): ?>
    <div class="alert alert-danger py-2">
        <ul class="mb-0 small"><?php foreach ($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul>
    </div>
<?php endif; ?>

<div class="card" style="max-width:680px">
    <div class="card-body">
        <form method="POST" action="<?= url('lead_edit', ['id' => $lead['id']]) ?>">
            <?php include APP_PATH . '/views/leads/_form.php'; ?>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-primary">Cập nhật</button>
                <a href="<?= url('lead_show', ['id' => $lead['id']]) ?>" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
