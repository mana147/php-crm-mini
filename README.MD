# Mini CRM — Trung tâm tiếng Anh

Hệ thống CRM nội bộ đơn giản để quản lý khách hàng tiềm năng, học viên, lịch hẹn tư vấn và chăm sóc khách hàng.

---

## Yêu cầu môi trường

- PHP 8.0 trở lên (có extension `pdo_sqlite`)
- Không cần MySQL, không cần Composer
- Trình duyệt hiện đại (Chrome, Firefox, Edge)

---

## Cách cài đặt

### 1. Clone hoặc copy project

```bash
git clone <repo-url> php-crm-mini
cd php-crm-mini
```

### 2. Tạo database và dữ liệu mẫu

```bash
php database/seed.php
```

Lệnh này sẽ:
- Tạo file `database/database.sqlite`
- Tạo tất cả các bảng
- Tạo tài khoản admin mặc định
- Thêm dữ liệu mẫu (leads, học viên, lịch hẹn, tasks, ghi chú)

### 3. Chạy local bằng PHP built-in server

```bash
php -S localhost:8000 -t public
```

Mở trình duyệt: http://localhost:8000

---

## Tài khoản đăng nhập mặc định

| Trường | Giá trị |
|--------|---------|
| Tên đăng nhập | `admin` |
| Mật khẩu | `admin123` |

> **Lưu ý:** Đổi mật khẩu ngay sau khi deploy lên production.

---

## Cấu trúc thư mục

```
php-crm-mini/
├── app/
│   ├── config/
│   │   ├── app.php           # Cấu hình app, debug mode, session
│   │   └── database.php      # Kết nối PDO SQLite
│   ├── helpers/
│   │   ├── auth.php          # require_login(), current_user()
│   │   └── functions.php     # h(), redirect(), flash(), paginate(), url()
│   ├── controllers/          # Logic xử lý request
│   ├── models/               # Truy vấn database
│   └── views/                # Giao diện HTML/PHP
│       ├── layouts/main.php  # Layout chung (sidebar + header)
│       ├── auth/
│       ├── dashboard/
│       ├── leads/
│       ├── students/
│       ├── appointments/
│       └── tasks/
├── public/
│   ├── index.php             # Front controller (điểm vào duy nhất)
│   ├── .htaccess
│   └── assets/css, js
├── database/
│   ├── schema.sql            # Định nghĩa bảng
│   ├── seed.php              # Khởi tạo database + dữ liệu mẫu
│   └── database.sqlite       # File database (tự tạo khi chạy seed.php)
└── README.MD
```

---

## Các module

| Module | Chức năng |
|--------|-----------|
| **Đăng nhập** | Session auth, hash mật khẩu bcrypt |
| **Dashboard** | Thống kê tổng quan, leads mới, tasks sắp hạn |
| **Leads** | CRUD + tìm kiếm + lọc theo trạng thái + phân trang |
| **Học viên** | CRUD + tìm kiếm + lọc + phân trang |
| **Lịch hẹn** | CRUD + lọc, hỗ trợ cả Lead và Học viên |
| **Tasks** | CRUD + lọc + đánh dấu hoàn thành nhanh |
| **Ghi chú** | Thêm/xóa ghi chú trong trang chi tiết Lead/Học viên |

---

## Ghi chú khi deploy lên hosting

### Shared hosting (cPanel)

1. Upload toàn bộ thư mục lên `public_html/crm/`
2. Chạy `php database/seed.php` qua SSH hoặc cPanel Terminal
3. Truy cập: `https://yourdomain.com/crm/public/`

### VPS (Nginx)

```nginx
server {
    root /var/www/crm/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Bảo mật production

Trong `app/config/app.php`, đổi:

```php
define('DEBUG_MODE', false);
```

---

## Mở rộng trong tương lai

- Quản lý nhiều người dùng / phân quyền (admin, tư vấn viên)
- Xuất Excel/CSV danh sách leads, học viên
- Lịch hẹn dạng calendar view
- Thông báo nhắc nhở task qua email
- Báo cáo tỷ lệ chuyển đổi lead → học viên
- API REST tích hợp app mobile
