<div class="d-flex gap-2 mb-3">
    <a href="<?= url('student_edit', ['id' => $student['id']]) ?>" class="btn btn-primary btn-sm">
        <i class="bi bi-pencil"></i> Sửa
    </a>
    <a href="<?= url('student_delete', ['id' => $student['id']]) ?>" class="btn btn-outline-danger btn-sm"
       data-confirm="Xóa học viên này?">
        <i class="bi bi-trash"></i> Xóa
    </a>
    <a href="<?= url('students') ?>" class="btn btn-outline-secondary btn-sm ms-auto">
        <i class="bi bi-arrow-left"></i> Quay lại
    </a>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header fw-semibold">Thông tin Học viên</div>
            <div class="card-body">
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Họ tên</dt>     <dd class="col-7"><?= h($student['full_name']) ?></dd>
                    <dt class="col-5 text-muted">SĐT</dt>         <dd class="col-7"><?= h($student['phone'] ?: '—') ?></dd>
                    <dt class="col-5 text-muted">Email</dt>       <dd class="col-7"><?= h($student['email'] ?: '—') ?></dd>
                    <dt class="col-5 text-muted">Ngày sinh</dt>   <dd class="col-7"><?= $student['date_of_birth'] ? date('d/m/Y', strtotime($student['date_of_birth'])) : '—' ?></dd>
                    <dt class="col-5 text-muted">Khóa học</dt>    <dd class="col-7"><?= h($student['course_name'] ?: '—') ?></dd>
                    <dt class="col-5 text-muted">Trình độ</dt>    <dd class="col-7"><?= h($student['level'] ?: '—') ?></dd>
                    <dt class="col-5 text-muted">Trạng thái</dt>  <dd class="col-7"><?= status_badge($student['status']) ?></dd>
                    <dt class="col-5 text-muted">Ngày tạo</dt>    <dd class="col-7"><?= date('d/m/Y H:i', strtotime($student['created_at'])) ?></dd>
                    <?php if ($student['note']): ?>
                    <dt class="col-5 text-muted">Ghi chú</dt>     <dd class="col-7"><?= nl2br(h($student['note'])) ?></dd>
                    <?php endif; ?>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <!-- Tasks -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-check2-square"></i> Tasks</span>
                <a href="<?= url('task_create', ['related_type' => 'student', 'related_id' => $student['id']]) ?>"
                   class="btn btn-outline-primary btn-sm py-0">+ Thêm task</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover small mb-0">
                    <thead><tr><th>Tiêu đề</th><th>Hạn</th><th>Trạng thái</th><th></th></tr></thead>
                    <tbody>
                    <?php if (empty($tasks)): ?>
                        <tr><td colspan="4" class="text-muted text-center py-2">Chưa có task</td></tr>
                    <?php else: ?>
                        <?php foreach ($tasks as $task): ?>
                        <?php $overdue = $task['due_date'] && $task['due_date'] < date('Y-m-d') && $task['status'] === 'Pending'; ?>
                        <tr>
                            <td><?= h($task['title']) ?></td>
                            <td class="<?= $overdue ? 'overdue' : '' ?>"><?= $task['due_date'] ? date('d/m/Y', strtotime($task['due_date'])) : '—' ?></td>
                            <td><?= status_badge($task['status']) ?></td>
                            <td class="text-end" style="white-space:nowrap">
                                <?php if ($task['status'] === 'Pending'): ?>
                                <a href="<?= url('task_done', ['id' => $task['id']]) ?>" class="btn btn-outline-success btn-sm py-0">Done</a>
                                <?php endif; ?>
                                <a href="<?= url('task_edit', ['id' => $task['id']]) ?>" class="btn btn-outline-secondary btn-sm py-0">Sửa</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Appointments -->
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-calendar-check"></i> Lịch hẹn</span>
                <a href="<?= url('appointment_create', ['related_type' => 'student', 'related_id' => $student['id']]) ?>"
                   class="btn btn-outline-primary btn-sm py-0">+ Thêm</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover small mb-0">
                    <thead><tr><th>Ngày</th><th>Giờ</th><th>Loại</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                    <?php if (empty($appointments)): ?>
                        <tr><td colspan="4" class="text-muted text-center py-2">Chưa có lịch hẹn</td></tr>
                    <?php else: ?>
                        <?php foreach ($appointments as $appt): ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($appt['appointment_date'])) ?></td>
                            <td><?= h($appt['appointment_time'] ?: '—') ?></td>
                            <td><?= h($appt['type']) ?></td>
                            <td><?= status_badge($appt['status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Notes -->
        <div class="card">
            <div class="card-header fw-semibold"><i class="bi bi-journal-text"></i> Ghi chú chăm sóc</div>
            <div class="card-body">
                <form method="POST" action="<?= url('note_create') ?>" class="d-flex gap-2 mb-3">
                    <input type="hidden" name="related_type" value="student">
                    <input type="hidden" name="related_id" value="<?= $student['id'] ?>">
                    <input type="text" name="content" class="form-control form-control-sm" placeholder="Thêm ghi chú…" required>
                    <button class="btn btn-primary btn-sm" style="white-space:nowrap">Lưu</button>
                </form>
                <?php if (empty($notes)): ?>
                    <p class="text-muted small mb-0">Chưa có ghi chú nào.</p>
                <?php else: ?>
                    <?php foreach ($notes as $note): ?>
                    <div class="d-flex justify-content-between align-items-start border-bottom py-2 small">
                        <div><?= nl2br(h($note['content'])) ?></div>
                        <div class="text-muted text-end ms-3" style="white-space:nowrap">
                            <?= date('d/m H:i', strtotime($note['created_at'])) ?>
                            <a href="<?= url('note_delete', ['id' => $note['id'], 'back' => 'student_show', 'back_id' => $student['id']]) ?>"
                               class="text-danger ms-1" data-confirm="Xóa ghi chú này?">×</a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
