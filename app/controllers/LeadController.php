<?php

class LeadController {
    private const SOURCES  = ['Facebook', 'Website', 'Referral', 'Walk-in', 'Other'];
    private const COURSES  = ['IELTS', 'TOEIC', 'Giao tiếp', 'Mất gốc', 'Thiếu niên', 'Khác'];
    private const STATUSES = ['New', 'Contacted', 'Trial Booked', 'Converted', 'Lost'];

    public static function index(): void {
        $page_title = 'Quản lý Leads';
        $search  = trim($_GET['search'] ?? '');
        $status  = $_GET['status'] ?? '';
        $page_no = max(1, (int)($_GET['p'] ?? 1));
        $filters = array_filter(compact('search', 'status'));

        $total  = LeadModel::count($filters);
        $pager  = paginate($total, 20, $page_no);
        $leads  = LeadModel::all($filters, $pager['per_page'], $pager['offset']);
        $statuses = self::STATUSES;

        ob_start();
        require APP_PATH . '/views/leads/index.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function show(): void {
        $lead = self::findOrAbort();
        $page_title = 'Chi tiết Lead: ' . $lead['full_name'];
        $notes = NoteModel::forEntity('lead', $lead['id']);
        $tasks = TaskModel::all(['related_type' => 'lead'], 100, 0);
        $tasks = array_filter($tasks, fn($t) => $t['related_id'] == $lead['id']);
        $appointments = AppointmentModel::all(['related_type' => 'lead'], 100, 0);
        $appointments = array_filter($appointments, fn($a) => $a['related_id'] == $lead['id']);

        ob_start();
        require APP_PATH . '/views/leads/show.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function create(): void {
        $page_title = 'Thêm Lead mới';
        $errors = [];
        $lead   = ['full_name'=>'','phone'=>'','email'=>'','source'=>'','interested_course'=>'','status'=>'New','note'=>''];
        $sources  = self::SOURCES;
        $courses  = self::COURSES;
        $statuses = self::STATUSES;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                LeadModel::create($data);
                flash('success', 'Đã thêm lead thành công!');
                redirect(url('leads'));
            }
            $lead = $data;
        }

        ob_start();
        require APP_PATH . '/views/leads/create.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function edit(): void {
        $lead = self::findOrAbort();
        $page_title = 'Sửa Lead: ' . $lead['full_name'];
        $errors   = [];
        $sources  = self::SOURCES;
        $courses  = self::COURSES;
        $statuses = self::STATUSES;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                LeadModel::update($lead['id'], $data);
                flash('success', 'Đã cập nhật lead thành công!');
                redirect(url('lead_show', ['id' => $lead['id']]));
            }
            $lead = array_merge($lead, $data);
        }

        ob_start();
        require APP_PATH . '/views/leads/edit.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function delete(): void {
        $lead = self::findOrAbort();
        LeadModel::delete($lead['id']);
        flash('success', 'Đã xóa lead "' . $lead['full_name'] . '".');
        redirect(url('leads'));
    }

    private static function findOrAbort(): array {
        $id   = (int)($_GET['id'] ?? 0);
        $lead = $id ? LeadModel::find($id) : null;
        if (!$lead) {
            flash('error', 'Không tìm thấy lead.');
            redirect(url('leads'));
        }
        return $lead;
    }

    private static function extractPost(): array {
        return [
            'full_name'         => trim($_POST['full_name'] ?? ''),
            'phone'             => trim($_POST['phone'] ?? ''),
            'email'             => trim($_POST['email'] ?? ''),
            'source'            => $_POST['source'] ?? '',
            'interested_course' => $_POST['interested_course'] ?? '',
            'status'            => $_POST['status'] ?? 'New',
            'note'              => trim($_POST['note'] ?? ''),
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
