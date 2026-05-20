<?php

class NoteController {
    public static function create(): void {
        $type    = $_POST['related_type'] ?? '';
        $id      = (int)($_POST['related_id'] ?? 0);
        $content = trim($_POST['content'] ?? '');

        if ($content !== '' && $id > 0 && in_array($type, ['lead', 'student'])) {
            NoteModel::create($type, $id, $content);
            flash('success', 'Đã thêm ghi chú.');
        }

        $page   = $type === 'student' ? 'student_show' : 'lead_show';
        redirect(url($page, ['id' => $id]));
    }

    public static function delete(): void {
        $note_id = (int)($_GET['id'] ?? 0);
        $back    = $_GET['back'] ?? 'leads';
        $back_id = (int)($_GET['back_id'] ?? 0);

        if ($note_id > 0) {
            NoteModel::delete($note_id);
            flash('success', 'Đã xóa ghi chú.');
        }

        redirect(url($back, ['id' => $back_id]));
    }
}
