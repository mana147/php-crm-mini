<?php

class StudentController {
    private const STATUSES = ['Studying', 'Paused', 'Finished', 'Dropped'];

    public static function index(): void {
        $page_title = 'Quản lý Học viên';
        $search  = trim($_GET['search'] ?? '');
        $status  = $_GET['status'] ?? '';
        $page_no = max(1, (int)($_GET['p'] ?? 1));
        $filters = array_filter(compact('search', 'status'));

        $total    = StudentModel::count($filters);
        $pager    = paginate($total, 20, $page_no);
        $students = StudentModel::all($filters, $pager['per_page'], $pager['offset']);
        $statuses = self::STATUSES;

        ob_start();
        require APP_PATH . '/views/students/index.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function show(): void {
        $student = self::findOrAbort();
        $page_title = 'Học viên: ' . $student['full_name'];
        $notes = NoteModel::forEntity('student', $student['id']);
        $tasks = TaskModel::all(['related_type' => 'student'], 100, 0);
        $tasks = array_filter($tasks, fn($t) => $t['related_id'] == $student['id']);
        $appointments = AppointmentModel::all(['related_type' => 'student'], 100, 0);
        $appointments = array_filter($appointments, fn($a) => $a['related_id'] == $student['id']);

        ob_start();
        require APP_PATH . '/views/students/show.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function create(): void {
        $page_title = 'Thêm Học viên mới';
        $errors  = [];
        $student = ['full_name'=>'','phone'=>'','email'=>'','date_of_birth'=>'','course_name'=>'','level'=>'','status'=>'Studying','note'=>''];
        $statuses = self::STATUSES;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                StudentModel::create($data);
                flash('success', 'Đã thêm học viên thành công!');
                redirect(url('students'));
            }
            $student = $data;
        }

        ob_start();
        require APP_PATH . '/views/students/create.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function edit(): void {
        $student = self::findOrAbort();
        $page_title = 'Sửa Học viên: ' . $student['full_name'];
        $errors   = [];
        $statuses = self::STATUSES;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                StudentModel::update($student['id'], $data);
                flash('success', 'Đã cập nhật học viên!');
                redirect(url('student_show', ['id' => $student['id']]));
            }
            $student = array_merge($student, $data);
        }

        ob_start();
        require APP_PATH . '/views/students/edit.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function delete(): void {
        $student = self::findOrAbort();
        StudentModel::delete($student['id']);
        flash('success', 'Đã xóa học viên "' . $student['full_name'] . '".');
        redirect(url('students'));
    }

    private static function findOrAbort(): array {
        $id      = (int)($_GET['id'] ?? 0);
        $student = $id ? StudentModel::find($id) : null;
        if (!$student) {
            flash('error', 'Không tìm thấy học viên.');
            redirect(url('students'));
        }
        return $student;
    }

    private static function extractPost(): array {
        return [
            'full_name'     => trim($_POST['full_name'] ?? ''),
            'phone'         => trim($_POST['phone'] ?? ''),
            'email'         => trim($_POST['email'] ?? ''),
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'course_name'   => trim($_POST['course_name'] ?? ''),
            'level'         => trim($_POST['level'] ?? ''),
            'status'        => $_POST['status'] ?? 'Studying',
            'note'          => trim($_POST['note'] ?? ''),
        ];
    }

    private static function validate(array $data): array {
        $errors = [];
        if ($data['full_name'] === '') $errors[] = 'Họ tên không được để trống.';
        if ($data['email'] !== '' && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        }
        return $errors;
    }
}
