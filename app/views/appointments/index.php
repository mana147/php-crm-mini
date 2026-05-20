<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Lịch hẹn <span class="badge bg-secondary"><?= $total ?></span></h5>
    <a href="<?= url('appointment_create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Tạo lịch hẹn
    </a>
</div>

<form class="row g-2 mb-3" method="GET" action="/public/index.php">
    <input type="hidden" name="page" value="appointments">
    <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
            <option value="">— Tất cả trạng thái —</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= selected($status, $s) ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-3">
        <select name="related_type" class="form-select form-select-sm">
            <option value="">— Lead & Học viên —</option>
            <option value="lead"    <?= selected($related_type, 'lead') ?>>Lead</option>
            <option value="student" <?= selected($related_type, 'student') ?>>Học viên</option>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary btn-sm" type="submit">Lọc</button>
        <a href="<?= url('appointments') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 small">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Đối tượng</th>
                    <th>Họ tên</th>
                    <th>Ngày hẹn</th>
                    <th>Giờ</th>
                    <th>Loại</th>
                    <th>Trạng thái</th>
                    <th>Ghi chú</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($appointments)): ?>
                <tr><td colspan="9" class="text-muted text-center py-4">Không có lịch hẹn nào.</td></tr>
            <?php else: ?>
                <?php foreach ($appointments as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><span class="badge bg-secondary"><?= $a['related_type'] === 'student' ? 'HV' : 'Lead' ?></span></td>
                    <td><?= h($a['related_name']) ?></td>
                    <td><?= date('d/m/Y', strtotime($a['appointment_date'])) ?></td>
                    <td><?= h($a['appointment_time'] ?: '—') ?></td>
                    <td><?= h($a['type']) ?></td>
                    <td><?= status_badge($a['status']) ?></td>
                    <td class="text-truncate" style="max-width:140px"><?= h($a['note']) ?></td>
                    <td class="text-end" style="white-space:nowrap">
                        <a href="<?= url('appointment_edit', ['id' => $a['id']]) ?>" class="btn btn-outline-secondary btn-sm py-0">Sửa</a>
                        <a href="<?= url('appointment_delete', ['id' => $a['id']]) ?>" class="btn btn-outline-danger btn-sm py-0"
                           data-confirm="Xóa lịch hẹn này?">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pager['total_pages'] > 1): ?>
<nav class="mt-3">
    <ul class="pagination pagination-sm justify-content-center">
        <?php if ($pager['has_prev']): ?>
            <li class="page-item"><a class="page-link" href="<?= url('appointments', array_merge(array_filter(compact('status','related_type')),['p'=>$pager['current']-1])) ?>">&#8249;</a></li>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pager['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pager['current'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= url('appointments', array_merge(array_filter(compact('status','related_type')),['p'=>$i])) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <?php if ($pager['has_next']): ?>
            <li class="page-item"><a class="page-link" href="<?= url('appointments', array_merge(array_filter(compact('status','related_type')),['p'=>$pager['current']+1])) ?>">&#8250;</a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>
