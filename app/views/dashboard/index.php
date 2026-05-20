<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body">
                <div class="stat-number"><?= $total_leads ?></div>
                <div class="stat-label"><i class="bi bi-person-lines-fill"></i> Leads</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#2980b9">
            <div class="card-body">
                <div class="stat-number"><?= $total_students ?></div>
                <div class="stat-label"><i class="bi bi-mortarboard"></i> Học viên</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#8e44ad">
            <div class="card-body">
                <div class="stat-number"><?= $total_appts ?></div>
                <div class="stat-label"><i class="bi bi-calendar-check"></i> Lịch hẹn</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card h-100" style="border-left-color:#e67e22">
            <div class="card-body">
                <div class="stat-number"><?= $total_tasks ?></div>
                <div class="stat-label"><i class="bi bi-check2-square"></i> Tasks đang chờ</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-clock-history"></i> Leads mới nhất</span>
                <a href="<?= url('leads') ?>" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 small">
                    <thead>
                        <tr>
                            <th>Họ tên</th>
                            <th>SĐT</th>
                            <th>Khóa quan tâm</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($recent_leads)): ?>
                        <tr><td colspan="4" class="text-muted text-center py-3">Chưa có lead nào</td></tr>
                    <?php else: ?>
                        <?php foreach ($recent_leads as $lead): ?>
                        <tr>
                            <td><a href="<?= url('lead_show', ['id' => $lead['id']]) ?>"><?= h($lead['full_name']) ?></a></td>
                            <td><?= h($lead['phone']) ?></td>
                            <td><?= h($lead['interested_course']) ?></td>
                            <td><?= status_badge($lead['status']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-exclamation-circle"></i> Tasks sắp đến hạn</span>
                <a href="<?= url('tasks') ?>" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0 small">
                    <thead>
                        <tr>
                            <th>Tiêu đề</th>
                            <th>Liên quan</th>
                            <th>Hạn</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (empty($upcoming_tasks)): ?>
                        <tr><td colspan="3" class="text-muted text-center py-3">Không có task nào</td></tr>
                    <?php else: ?>
                        <?php foreach ($upcoming_tasks as $task): ?>
                        <?php $overdue = $task['due_date'] && $task['due_date'] < date('Y-m-d'); ?>
                        <tr>
                            <td><?= h($task['title']) ?></td>
                            <td>
                                <span class="badge bg-secondary"><?= $task['related_type'] === 'student' ? 'HV' : 'Lead' ?></span>
                                <?= h($task['related_name']) ?>
                            </td>
                            <td class="<?= $overdue ? 'overdue' : '' ?>">
                                <?= $task['due_date'] ? date('d/m', strtotime($task['due_date'])) : '—' ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
