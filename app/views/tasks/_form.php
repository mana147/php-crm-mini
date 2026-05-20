<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Loại đối tượng</label>
        <select name="related_type" id="taskRelatedType" class="form-select" onchange="switchTaskRelated()">
            <option value="lead"    <?= selected($task['related_type'], 'lead') ?>>Lead</option>
            <option value="student" <?= selected($task['related_type'], 'student') ?>>Học viên</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Chọn Lead / Học viên <span class="text-danger">*</span></label>
        <select name="related_id" id="taskRelatedId" class="form-select" required>
            <option value="">— Chọn —</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Tiêu đề <span class="text-danger">*</span></label>
        <input type="text" name="title" class="form-control" required value="<?= h($task['title']) ?>">
    </div>
    <div class="col-12">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="2"><?= h($task['description']) ?></textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">Ngày đến hạn</label>
        <input type="date" name="due_date" class="form-control" value="<?= h($task['due_date']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= selected($task['status'], $s) ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<script>
const taskLeads    = <?= json_encode(array_map(fn($l) => ['id'=>$l['id'],'name'=>$l['full_name']], $leads)) ?>;
const taskStudents = <?= json_encode(array_map(fn($s) => ['id'=>$s['id'],'name'=>$s['full_name']], $students)) ?>;
const taskCurrentId = <?= (int)$task['related_id'] ?>;

function switchTaskRelated() {
    const type = document.getElementById('taskRelatedType').value;
    const sel  = document.getElementById('taskRelatedId');
    const data = type === 'student' ? taskStudents : taskLeads;
    sel.innerHTML = '<option value="">— Chọn —</option>';
    data.forEach(function(item) {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.text  = item.name;
        if (item.id === taskCurrentId) opt.selected = true;
        sel.appendChild(opt);
    });
}
document.addEventListener('DOMContentLoaded', switchTaskRelated);
</script>
