<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Họ tên <span class="text-danger">*</span></label>
        <input type="text" name="full_name" class="form-control" required value="<?= h($lead['full_name']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="<?= h($lead['phone']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= h($lead['email']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Nguồn</label>
        <select name="source" class="form-select">
            <option value="">— Chọn nguồn —</option>
            <?php foreach ($sources as $s): ?>
                <option value="<?= h($s) ?>" <?= selected($lead['source'], $s) ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Khóa học quan tâm</label>
        <select name="interested_course" class="form-select">
            <option value="">— Chọn khóa —</option>
            <?php foreach ($courses as $c): ?>
                <option value="<?= h($c) ?>" <?= selected($lead['interested_course'], $c) ?>><?= h($c) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= selected($lead['status'], $s) ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Ghi chú</label>
        <textarea name="note" class="form-control" rows="3"><?= h($lead['note']) ?></textarea>
    </div>
</div>
