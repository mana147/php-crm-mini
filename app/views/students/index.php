<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Danh sách Học viên <span class="badge bg-secondary"><?= $total ?></span></h5>
    <a href="<?= url('student_create') ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Thêm Học viên
    </a>
</div>

<form class="row g-2 mb-3" method="GET" action="/public/index.php">
    <input type="hidden" name="page" value="students">
    <div class="col-md-5">
        <input type="text" name="search" class="form-control form-control-sm"
               placeholder="Tìm theo tên, SĐT, email…" value="<?= h($search) ?>">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
            <option value="">— Tất cả trạng thái —</option>
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= selected($status, $s) ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-secondary btn-sm" type="submit">Lọc</button>
        <a href="<?= url('students') ?>" class="btn btn-outline-secondary btn-sm">Reset</a>
    </div>
</form>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0 small">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Họ tên</th>
                    <th>SĐT</th>
                    <th>Khóa học</th>
                    <th>Trình độ</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php if (empty($students)): ?>
                <tr><td colspan="8" class="text-muted text-center py-4">Không có kết quả nào.</td></tr>
            <?php else: ?>
                <?php foreach ($students as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><a href="<?= url('student_show', ['id' => $s['id']]) ?>"><?= h($s['full_name']) ?></a></td>
                    <td><?= h($s['phone']) ?></td>
                    <td><?= h($s['course_name']) ?></td>
                    <td><?= h($s['level']) ?></td>
                    <td><?= status_badge($s['status']) ?></td>
                    <td><?= date('d/m/Y', strtotime($s['created_at'])) ?></td>
                    <td class="text-end" style="white-space:nowrap">
                        <a href="<?= url('student_edit', ['id' => $s['id']]) ?>" class="btn btn-outline-secondary btn-sm py-0">Sửa</a>
                        <a href="<?= url('student_delete', ['id' => $s['id']]) ?>" class="btn btn-outline-danger btn-sm py-0"
                           data-confirm="Xóa học viên này?">Xóa</a>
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
            <li class="page-item"><a class="page-link" href="<?= url('students', array_merge(array_filter(compact('search','status')),['p'=>$pager['current']-1])) ?>">&#8249;</a></li>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pager['total_pages']; $i++): ?>
            <li class="page-item <?= $i === $pager['current'] ? 'active' : '' ?>">
                <a class="page-link" href="<?= url('students', array_merge(array_filter(compact('search','status')),['p'=>$i])) ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <?php if ($pager['has_next']): ?>
            <li class="page-item"><a class="page-link" href="<?= url('students', array_merge(array_filter(compact('search','status')),['p'=>$pager['current']+1])) ?>">&#8250;</a></li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>
