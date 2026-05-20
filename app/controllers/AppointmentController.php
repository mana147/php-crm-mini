<?php

class AppointmentController {
    private const TYPES    = ['Consultation', 'Placement Test', 'Trial Class'];
    private const STATUSES = ['Scheduled', 'Done', 'Cancelled', 'No-show'];

    public static function index(): void {
        $page_title = 'Quản lý Lịch hẹn';
        $status       = $_GET['status'] ?? '';
        $related_type = $_GET['related_type'] ?? '';
        $page_no      = max(1, (int)($_GET['p'] ?? 1));
        $filters      = array_filter(compact('status', 'related_type'));

        $total        = AppointmentModel::count($filters);
        $pager        = paginate($total, 20, $page_no);
        $appointments = AppointmentModel::all($filters, $pager['per_page'], $pager['offset']);
        $statuses     = self::STATUSES;

        ob_start();
        require APP_PATH . '/views/appointments/index.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function create(): void {
        $page_title = 'Tạo Lịch hẹn';
        $errors = [];
        $appt   = [
            'related_type'     => $_GET['related_type'] ?? 'lead',
            'related_id'       => (int)($_GET['related_id'] ?? 0),
            'appointment_date' => '',
            'appointment_time' => '',
            'type'             => '',
            'status'           => 'Scheduled',
            'note'             => '',
        ];
        $types    = self::TYPES;
        $statuses = self::STATUSES;
        $leads    = LeadModel::all([], 500, 0);
        $students = StudentModel::all([], 500, 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                AppointmentModel::create($data);
                flash('success', 'Đã tạo lịch hẹn thành công!');
                redirect(url('appointments'));
            }
            $appt = $data;
        }

        ob_start();
        require APP_PATH . '/views/appointments/create.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function edit(): void {
        $appt = self::findOrAbort();
        $page_title = 'Sửa Lịch hẹn';
        $errors   = [];
        $types    = self::TYPES;
        $statuses = self::STATUSES;
        $leads    = LeadModel::all([], 500, 0);
        $students = StudentModel::all([], 500, 0);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data   = self::extractPost();
            $errors = self::validate($data);
            if (empty($errors)) {
                AppointmentModel::update($appt['id'], $data);
                flash('success', 'Đã cập nhật lịch hẹn!');
                redirect(url('appointments'));
            }
            $appt = array_merge($appt, $data);
        }

        ob_start();
        require APP_PATH . '/views/appointments/edit.php';
        $content = ob_get_clean();
        require APP_PATH . '/views/layouts/main.php';
    }

    public static function delete(): void {
        $appt = self::findOrAbort();
        AppointmentModel::delete($appt['id']);
        flash('success', 'Đã xóa lịch hẹn.');
        redirect(url('appointments'));
    }

    private static function findOrAbort(): array {
        $id   = (int)($_GET['id'] ?? 0);
        $appt = $id ? AppointmentModel::find($id) : null;
        if (!$appt) {
            flash('error', 'Không tìm thấy lịch hẹn.');
            redirect(url('appointments'));
        }
        return $appt;
    }

    private static function extractPost(): array {
        return [
            'related_type'     => $_POST['related_type'] ?? 'lead',
            'related_id'       => (int)($_POST['related_id'] ?? 0),
            'appointment_date' => $_POST['appointment_date'] ?? '',
            'appointment_time' => $_POST['appointment_time'] ?? '',
            'type'             => $_POST['type'] ?? '',
            'status'           => $_POST['status'] ?? 'Scheduled',
            'note'             => trim($_POST['note'] ?? ''),
        ];
    }

    private static function validate(array $data): array {
        $errors = [];
        if (empty($data['related_id'])) $errors[] = 'Vui lòng chọn Lead hoặc Học viên.';
        if (empty($data['appointment_date'])) $errors[] = 'Ngày hẹn không được để trống.';
        return $errors;
    }
}
