<?php

class TaskController {
    private const STATUSES = ['Pending', 'Done', 'Cancelled'];

    public static function index(): void {
        $page_title   = 'Quản lý Tasks';
        $status       = $_GET['status'] ?? '';
        $related_type = $_GET['related_type'] ?? '';
        $page_no      = max(1, (int)($_GET['p'] ?? 1));
        $filters      = array_filter(compact('status', 'related_type'));

        $total    = TaskModel::count($filters);
        $pager    = paginate($total, 20, $page_no);
        $tasks    = TaskModel::all($filters, $pager['per_page'], $pager['offset']);
        $statuses = self::STATUSES;

        ob_start();
        require APP_PATH . '/views/tasks/index.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function create(): void {
        $page_title = 'Tạo Task';
        $errors  = [];
        $task    = [
            'related_type' => $_GET['related_type'] ?? 'lead',
            'related_id'   => (int)($_GET['related_id'] ?? 0),
            'title'        => '',
            'description'  => '',
            'due_date'     => '',
            'status'       => 'Pending',
        ];
        $statuses = self::STATUSES;
        $leads    = LeadModel::all([], 500, 0);
        $students = StudentModel::all([], 500, 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                TaskModel::create($data);
                flash('success', 'Đã tạo task thành công!');
                $back = $_POST['back'] ?? '';
                $back_id = (int)($_POST['back_id'] ?? 0);
                if ($back && $back_id) redirect(url($back, ['id' => $back_id]));
                redirect(url('tasks'));
            }
            $task = $data;
        }

        ob_start();
        require APP_PATH . '/views/tasks/create.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function edit(): void {
        $task = self::findOrAbort();
        $page_title = 'Sửa Task';
        $errors   = [];
        $statuses = self::STATUSES;
        $leads    = LeadModel::all([], 500, 0);
        $students = StudentModel::all([], 500, 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                TaskModel::update($task['id'], $data);
                flash('success', 'Đã cập nhật task!');
                redirect(url('tasks'));
            }
            $task = array_merge($task, $data);
        }

        ob_start();
        require APP_PATH . '/views/tasks/edit.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function markDone(): void {
        $task = self::findOrAbort();
        TaskModel::markDone($task['id']);
        flash('success', 'Task đã đánh dấu hoàn thành.');
        $ref = $_SERVER['HTTP_REFERER'] ?? url('tasks');
        redirect($ref);
    }

    public static function delete(): void {
        $task = self::findOrAbort();
        TaskModel::delete($task['id']);
        flash('success', 'Đã xóa task.');
        redirect(url('tasks'));
    }

    private static function findOrAbort(): array {
        $id   = (int)($_GET['id'] ?? 0);
        $task = $id ? TaskModel::find($id) : null;
        if (!$task) {
            flash('error', 'Không tìm thấy task.');
            redirect(url('tasks'));
        }
        return $task;
    }

    private static function extractPost(): array {
        return [
            'related_type' => $_POST['related_type'] ?? 'lead',
            'related_id'   => (int)($_POST['related_id'] ?? 0),
            'title'        => trim($_POST['title'] ?? ''),
            'description'  => trim($_POST['description'] ?? ''),
            'due_date'     => $_POST['due_date'] ?? '',
            'status'       => $_POST['status'] ?? 'Pending',
        ];
    }

    private static function validate(array $data): array {
        $errors = [];
        if ($data['title'] === '')   $errors[] = 'Tiêu đề không được để trống.';
        if (empty($data['related_id'])) $errors[] = 'Vui lòng chọn Lead hoặc Học viên.';
        return $errors;
    }
}
