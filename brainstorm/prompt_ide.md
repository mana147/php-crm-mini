prompt mini CRM : 

Bạn là một senior full-stack developer. Hãy tạo cho tôi một project hoàn chỉnh cho hệ thống CRM mini đơn giản dùng:

- Backend: PHP 8.x., không dùng framework lớn
- Database: MySQL
- Frontend: HTML, CSS, JavaScript thuần , màu sắc thiết kế đơn giản hết mức có thể , ít nhất là khoảng 3 màu.
- Kiến trúc: đơn giản, dễ deploy lên shared hosting hoặc VPS
- Mục tiêu: dùng nội bộ cho một trung tâm tiếng Anh nhỏ để quản lý khách hàng tiềm năng, học viên, tư vấn và chăm sóc.

YÊU CẦU CHUNG

Hãy tạo source code đầy đủ, có cấu trúc thư mục rõ ràng, có file hướng dẫn cài đặt, có database SQLite tự khởi tạo được.

Code phải tương thích PHP 8.x.

Hệ thống cần có giao diện quản trị đơn giản, dễ dùng, responsive cơ bản trên desktop và mobile.

CÁC MODULE CẦN CÓ

1. Đăng nhập / đăng xuất

- Trang login
- Session authentication
- Tài khoản admin mặc định
- Bảo vệ các trang nội bộ, nếu chưa đăng nhập thì redirect về login
- Mật khẩu cần được hash bằng password_hash/password_verify

2. Dashboard

Hiển thị các thống kê cơ bản:

- Tổng số khách hàng tiềm năng
- Tổng số học viên
- Tổng số lịch hẹn tư vấn
- Tổng số task chăm sóc cần xử lý
- Danh sách lead mới nhất
- Danh sách task sắp đến hạn

3. Quản lý Lead / Khách hàng tiềm năng

Cần có CRUD đầy đủ:

- Thêm lead
- Sửa lead
- Xóa lead
- Xem chi tiết lead
- Tìm kiếm lead
- Lọc lead theo trạng thái

Các trường dữ liệu:

- id
- full_name
- phone
- email
- source: Facebook, Website, Referral, Walk-in, Other
- interested_course: IELTS, TOEIC, Giao tiếp, Mất gốc, Thiếu niên, Khác
- status: New, Contacted, Trial Booked, Converted, Lost
- note
- created_at
- updated_at

4. Quản lý học viên

CRUD đầy đủ:

- Thêm học viên
- Sửa học viên
- Xóa học viên
- Xem chi tiết học viên
- Tìm kiếm học viên

Các trường dữ liệu:

- id
- full_name
- phone
- email
- date_of_birth
- course_name
- level
- status: Studying, Paused, Finished, Dropped
- note
- created_at
- updated_at

5. Quản lý lịch hẹn tư vấn / học thử

CRUD đầy đủ:

- Tạo lịch hẹn
- Sửa lịch hẹn
- Xóa lịch hẹn
- Danh sách lịch hẹn

Các trường dữ liệu:

- id
- lead_id
- appointment_date
- appointment_time
- type: Consultation, Placement Test, Trial Class
- status: Scheduled, Done, Cancelled, No-show
- note
- created_at
- updated_at

6. Quản lý task chăm sóc khách hàng

CRUD đầy đủ:

- Tạo task
- Sửa task
- Đánh dấu hoàn thành
- Xóa task
- Lọc task theo trạng thái

Các trường dữ liệu:

- id
- related_type: lead hoặc student
- related_id
- title
- description
- due_date
- status: Pending, Done, Cancelled
- created_at
- updated_at

7. Ghi chú chăm sóc

Mỗi lead hoặc học viên có thể có nhiều ghi chú.

Các trường dữ liệu:

- id
- related_type: lead hoặc student
- related_id
- content
- created_at

DATABASE

Sử dụng SQLite qua PDO.

Cần có:

- File database.sqlite nằm trong thư mục /database
- File schema.sql để tạo bảng
- File seed.php để tạo dữ liệu mẫu và tài khoản admin mặc định

Các bảng tối thiểu:

- users
- leads
- students
- appointments
- tasks
- notes

YÊU CẦU KỸ THUẬT

1. Cấu trúc thư mục gợi ý:

/mini-crm
  /app
    /config
      database.php
      app.php
    /helpers
      auth.php
      functions.php
    /controllers
    /models
    /views
      /layouts
      /auth
      /dashboard
      /leads
      /students
      /appointments
      /tasks
  /public
    index.php
    .htaccess
    /assets
      /css
      /js
  /database
    database.sqlite
    schema.sql
    seed.php
  README.md

2. Routing

Có thể dùng routing đơn giản qua query string, ví dụ:

- /public/index.php?page=dashboard
- /public/index.php?page=leads
- /public/index.php?page=lead_create
- /public/index.php?page=lead_edit&id=1

Không cần dùng router phức tạp.

3. Bảo mật cơ bản

- Dùng PDO prepared statements
- Escape output bằng htmlspecialchars
- Validate dữ liệu đầu vào cơ bản
- Bảo vệ trang admin bằng session
- Hash password
- Không để lỗi PHP hiển thị trong production mode
- Có file config để bật/tắt debug

4. Giao diện

Thiết kế giao diện admin đơn giản:

- Sidebar menu
- Header
- Dashboard card
- Table danh sách
- Form thêm/sửa
- Button rõ ràng: Add, Edit, Delete, Save, Cancel
- Có thông báo success/error bằng session flash message

Có thể dùng Bootstrap 5 qua CDN để nhanh.

5. Chức năng tìm kiếm/lọc

Cần có:

- Tìm kiếm lead theo tên, số điện thoại, email
- Lọc lead theo status
- Tìm kiếm học viên theo tên, số điện thoại, email
- Lọc task theo status
- Lọc appointment theo status

6. README.md

Viết file README.md bằng tiếng Việt, gồm:

- Giới thiệu project
- Yêu cầu môi trường
- Cách cài đặt
- Cách tạo database
- Cách chạy local bằng PHP built-in server
- Tài khoản admin mặc định
- Cấu trúc thư mục
- Ghi chú khi deploy lên hosting

Ví dụ chạy local:

php -S localhost:8000 -t public

YÊU CẦU ĐẦU RA

Hãy tạo toàn bộ source code cần thiết.

Sau khi tạo xong, hãy liệt kê:

1. Cấu trúc thư mục
2. Các file chính đã tạo
3. Hướng dẫn cài đặt
4. Tài khoản đăng nhập mặc định
5. Các điểm có thể mở rộng trong tương lai

LƯU Ý QUAN TRỌNG

- Không dùng Laravel, Symfony hoặc framework nặng.
- Ưu tiên code dễ đọc, dễ sửa, dễ deploy.
- Project phải chạy được ngay sau khi setup database.
- Nếu cần đơn giản hóa, hãy ưu tiên tính ổn định và dễ hiểu hơn là kiến trúc phức tạp.