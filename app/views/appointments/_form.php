<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Loại đối tượng <span class="text-danger">*</span></label>
        <select name="related_type" id="relatedType" class="form-select" onchange="switchRelated()">
            <option value="lead"    <?= selected($appt['related_type'], 'lead') ?>>Lead</option>
            <option value="student" <?= selected($appt['related_type'], 'student') ?>>Học viên</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Chọn Lead / Học viên <span class="text-danger">*</span></label>
        <select name="related_id" id="relatedId" class="form-select" required>
            <option value="">— Chọn —</option>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Ngày hẹn <span class="text-danger">*</span></label>
        <input type="date" name="appointment_date" class="form-control" required
               value="<?= h($appt['appointment_date']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Giờ</label>
        <input type="time" name="appointment_time" class="form-control"
               value="<?= h($appt['appointment_time']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Loại cuộc hẹn</label>
        <select name="type" class="form-select">
            <option value="">— Chọn loại —</option>
            <?php foreach ($types as $t): ?>
                <option value="<?= h($t) ?>" <?= selected($appt['type'], $t) ?>><?= h($t) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= selected($appt['status'], $s) ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Ghi chú</label>
        <textarea name="note" class="form-control" rows="2"><?= h($appt['note']) ?></textarea>
    </div>
</div>

<script>
const leadsData    = <?= json_encode(array_map(fn($l) => ['id'=>$l['id'],'name'=>$l['full_name']], $leads)) ?>;
const studentsData = <?= json_encode(array_map(fn($s) => ['id'=>$s['id'],'name'=>$s['full_name']], $students)) ?>;
const currentRelatedId = <?= (int)$appt['related_id'] ?>;

function switchRelated() {
    const type = document.getElementById('relatedType').value;
    const sel  = document.getElementById('relatedId');
    const data = type === 'student' ? studentsData : leadsData;
    sel.innerHTML = '<option value="">— Chọn —</option>';
    data.forEach(function(item) {
        const opt = document.createElement('option');
        opt.value = item.id;
        opt.text  = item.name;
        if (item.id === currentRelatedId) opt.selected = true;
        sel.appendChild(opt);
    });
}
document.addEventListener('DOMContentLoaded', switchRelated);
</script>
