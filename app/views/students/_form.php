<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Họ tên <span class="text-danger">*</span></label>
        <input type="text" name="full_name" class="form-control" required value="<?= h($student['full_name']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="<?= h($student['phone']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= h($student['email']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Ngày sinh</label>
        <input type="date" name="date_of_birth" class="form-control" value="<?= h($student['date_of_birth']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Khóa học</label>
        <input type="text" name="course_name" class="form-control" placeholder="VD: IELTS Intensive, TOEIC 650+" value="<?= h($student['course_name']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Trình độ</label>
        <input type="text" name="level" class="form-control" placeholder="VD: Beginner, Intermediate…" value="<?= h($student['level']) ?>">
    </div>
    <div class="col-md-6">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <?php foreach ($statuses as $s): ?>
                <option value="<?= h($s) ?>" <?= selected($student['status'], $s) ?>><?= h($s) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Ghi chú</label>
        <textarea name="note" class="form-control" rows="3"><?= h($student['note']) ?></textarea>
    </div>
</div>
