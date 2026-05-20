<?php
/**
 * Seed script — chạy một lần để khởi tạo database và dữ liệu mẫu.
 * Cách dùng: php database/seed.php
 */

define('BASE_PATH', dirname(__DIR__));
define('DB_PATH',   BASE_PATH . '/database/database.sqlite');

try {
    $pdo = new PDO('sqlite:' . DB_PATH, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON;');
} catch (PDOException $e) {
    die('Lỗi kết nối database: ' . $e->getMessage() . PHP_EOL);
}

// Apply schema
$schema = file_get_contents(BASE_PATH . '/database/schema.sql');
$pdo->exec($schema);
echo "✓ Schema đã được tạo\n";

// --- Users ---
$pdo->exec("DELETE FROM users");
$stmt = $pdo->prepare("INSERT INTO users (username, full_name, password_hash) VALUES (?, ?, ?)");
$stmt->execute(['admin', 'Quản trị viên', password_hash('admin123', PASSWORD_DEFAULT)]);
echo "✓ Tài khoản admin tạo xong (admin / admin123)\n";

// --- Leads ---
$pdo->exec("DELETE FROM leads");
$leads = [
    ['Nguyễn Văn An',    '0901234567', 'an@gmail.com',     'Facebook',  'IELTS',     'New',         'Quan tâm khóa IELTS 6.5'],
    ['Trần Thị Bình',    '0912345678', 'binh@gmail.com',   'Website',   'TOEIC',     'Contacted',   'Đã gọi điện tư vấn lần 1'],
    ['Lê Hoàng Cường',   '0923456789', 'cuong@gmail.com',  'Referral',  'Giao tiếp', 'Trial Booked','Đã đặt lịch học thử thứ 7'],
    ['Phạm Thị Dung',    '0934567890', 'dung@gmail.com',   'Walk-in',   'Mất gốc',   'Converted',   'Đã đóng học phí khóa A1'],
    ['Hoàng Minh Em',    '0945678901', 'em@gmail.com',     'Other',     'Thiếu niên','Lost',        'Không liên lạc được'],
    ['Võ Thị Phương',    '0956789012', 'phuong@gmail.com', 'Facebook',  'IELTS',     'New',         ''],
    ['Đặng Quốc Hùng',   '0967890123', 'hung@gmail.com',   'Website',   'TOEIC',     'Contacted',   'Gửi brochure qua email'],
];
$stmt = $pdo->prepare("INSERT INTO leads (full_name, phone, email, source, interested_course, status, note) VALUES (?,?,?,?,?,?,?)");
foreach ($leads as $l) $stmt->execute($l);
echo "✓ " . count($leads) . " leads mẫu đã tạo\n";

// --- Students ---
$pdo->exec("DELETE FROM students");
$students = [
    ['Nguyễn Thị Hoa',   '0978901234', 'hoa@gmail.com',    '2000-05-15', 'IELTS Intensive',   'Intermediate', 'Studying',  ''],
    ['Trần Văn Khoa',    '0989012345', 'khoa@gmail.com',   '1998-11-20', 'TOEIC 650+',        'Pre-Int',      'Studying',  'Học tốt, chăm chỉ'],
    ['Lê Thị Linh',      '0990123456', 'linh@gmail.com',   '2002-03-08', 'Giao tiếp cơ bản',  'Beginner',     'Paused',    'Tạm dừng do bận việc'],
    ['Phạm Đức Mạnh',    '0901234568', 'manh@gmail.com',   '1995-07-22', 'IELTS Academic',    'Upper-Int',    'Finished',  'Đạt 7.0, tốt nghiệp'],
    ['Hoàng Thị Nga',    '0912345679', 'nga@gmail.com',    '2003-01-30', 'Thiếu niên A1',     'Beginner',     'Studying',  ''],
];
$stmt = $pdo->prepare("INSERT INTO students (full_name, phone, email, date_of_birth, course_name, level, status, note) VALUES (?,?,?,?,?,?,?,?)");
foreach ($students as $s) $stmt->execute($s);
echo "✓ " . count($students) . " học viên mẫu đã tạo\n";

// --- Appointments ---
$pdo->exec("DELETE FROM appointments");
$appointments = [
    ['lead',    1, date('Y-m-d', strtotime('+1 day')),  '10:00', 'Consultation',    'Scheduled', 'Tư vấn IELTS lần đầu'],
    ['lead',    2, date('Y-m-d', strtotime('+2 days')), '14:00', 'Trial Class',     'Scheduled', 'Học thử TOEIC'],
    ['lead',    3, date('Y-m-d', strtotime('-1 day')),  '09:00', 'Placement Test',  'Done',      'Kết quả: B1'],
    ['student', 1, date('Y-m-d', strtotime('+3 days')), '16:00', 'Consultation',    'Scheduled', 'Tư vấn tiến độ học'],
    ['lead',    6, date('Y-m-d', strtotime('+5 days')), '11:00', 'Consultation',    'Scheduled', ''],
];
$stmt = $pdo->prepare("INSERT INTO appointments (related_type, related_id, appointment_date, appointment_time, type, status, note) VALUES (?,?,?,?,?,?,?)");
foreach ($appointments as $a) $stmt->execute($a);
echo "✓ " . count($appointments) . " lịch hẹn mẫu đã tạo\n";

// --- Tasks ---
$pdo->exec("DELETE FROM tasks");
$tasks = [
    ['lead',    1, 'Gọi điện xác nhận lịch tư vấn',      'Gọi trước 1 ngày',               date('Y-m-d', strtotime('+1 day')),  'Pending'],
    ['lead',    2, 'Gửi email tài liệu TOEIC',            'Gửi brochure + lịch học thử',    date('Y-m-d', strtotime('+1 day')),  'Pending'],
    ['lead',    5, 'Follow up lại sau 2 tuần',            'Đã lost, thử liên hệ lại',       date('Y-m-d', strtotime('+14 days')),'Pending'],
    ['student', 3, 'Liên hệ học viên đang tạm dừng',     'Hỏi lý do và tư vấn tiếp tục',   date('Y-m-d', strtotime('+2 days')), 'Pending'],
    ['student', 1, 'Gửi kết quả kiểm tra giữa kỳ',       '',                               date('Y-m-d', strtotime('-2 days')), 'Done'],
    ['lead',    7, 'Gửi thông tin học phí',               '',                               date('Y-m-d'),                       'Pending'],
];
$stmt = $pdo->prepare("INSERT INTO tasks (related_type, related_id, title, description, due_date, status) VALUES (?,?,?,?,?,?)");
foreach ($tasks as $t) $stmt->execute($t);
echo "✓ " . count($tasks) . " tasks mẫu đã tạo\n";

// --- Notes ---
$pdo->exec("DELETE FROM notes");
$notes = [
    ['lead',    1, 'Khách hỏi về học phí và lộ trình IELTS 6.5 trong 6 tháng'],
    ['lead',    1, 'Đã tư vấn qua điện thoại 15 phút, khách quan tâm'],
    ['lead',    2, 'Gửi email giới thiệu khóa TOEIC 650+'],
    ['student', 1, 'Học tốt, cần tăng kỹ năng writing'],
    ['student', 2, 'Điểm mock test lần 1: 580, cần cải thiện listening'],
    ['student', 3, 'Bận công việc, xin tạm dừng 1 tháng'],
];
$stmt = $pdo->prepare("INSERT INTO notes (related_type, related_id, content) VALUES (?,?,?)");
foreach ($notes as $n) $stmt->execute($n);
echo "✓ " . count($notes) . " ghi chú mẫu đã tạo\n";

echo "\n✅ Database khởi tạo thành công!\n";
echo "   Tài khoản đăng nhập: admin / admin123\n";
echo "   File database: " . DB_PATH . "\n";
