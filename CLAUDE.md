# CLAUDE.md — Mini CRM

## Project overview

Mini CRM nội bộ cho trung tâm tiếng Anh. PHP 8.x thuần (không framework, không Composer), SQLite via PDO, Bootstrap 5 CDN.

## Running locally

```bash
php database/seed.php          # Khởi tạo DB lần đầu (hoặc reset)
php -S localhost:8000 -t public  # Dev server
```

Login: `admin / admin123`

## Architecture

- **Front controller**: [public/index.php](public/index.php) — routing duy nhất qua query string `?page=X`
- **Controllers**: [app/controllers/](app/controllers/) — static methods, mỗi file một class
- **Models**: [app/models/](app/models/) — static methods, dùng `get_db()` từ [app/config/database.php](app/config/database.php)
- **Views**: [app/views/](app/views/) — PHP thuần, layout chung tại [app/views/layouts/main.php](app/views/layouts/main.php)
- **Helpers**: [app/helpers/functions.php](app/helpers/functions.php) — `h()`, `url()`, `flash()`, `redirect()`, `paginate()`, `status_badge()`

## Routing pattern

```
?page=leads               → LeadController::index()
?page=lead_show&id=1      → LeadController::show()
?page=lead_create         → LeadController::create()
?page=lead_edit&id=1      → LeadController::edit()
?page=lead_delete&id=1    → LeadController::delete()
```

Tất cả routes được đăng ký trong `$routes` array tại [public/index.php](public/index.php).

## Database

- SQLite tại `database/database.sqlite` (không commit file này)
- Schema: [database/schema.sql](database/schema.sql)
- Seed: [database/seed.php](database/seed.php) — chạy lại để reset hoàn toàn

**6 tables:** `users`, `leads`, `students`, `appointments`, `tasks`, `notes`

**Polymorphic pattern** — `appointments`, `tasks`, `notes` dùng `related_type` (`lead`/`student`) + `related_id` thay vì foreign key cứng.

## Key conventions

- Output luôn dùng `h($value)` (`htmlspecialchars`) — không bao giờ echo trực tiếp biến từ DB/user input
- Redirect dùng `redirect(url('page_name', ['id' => $id]))` — không dùng `header()` trực tiếp
- Flash messages: `flash('success', 'message')` trước redirect, hiển thị tự động trong layout
- Controllers dùng `ob_start()` / `ob_get_clean()` để capture view content vào `$content`, sau đó `require layout`
- Mỗi module list view có pagination qua helper `paginate()`

## Adding a new module

1. Tạo model tại `app/models/NewModel.php` (static methods: `all`, `find`, `create`, `update`, `delete`, `count`)
2. Tạo controller tại `app/controllers/NewController.php`
3. Tạo views tại `app/views/new_module/` (index, show, create, edit, _form)
4. Thêm routes vào `$routes` array trong [public/index.php](public/index.php)
5. Thêm nav link vào [app/views/layouts/main.php](app/views/layouts/main.php)
6. Thêm `require_once` cho model và controller mới vào [public/index.php](public/index.php)

## Security rules

- PDO prepared statements cho tất cả queries — không bao giờ string concat SQL
- `require_login()` được gọi trong front controller trước khi dispatch (trừ `login`/`logout`)
- Debug mode: tắt `DEBUG_MODE` trong [app/config/app.php](app/config/app.php) khi deploy production
- Không commit `database/database.sqlite`

## Style

- 3 màu chính: `#2C3E50` (navy sidebar), `#27AE60` (green action), `#ECF0F1` (light bg)
- Bootstrap 5 CDN + custom CSS tại [public/assets/css/app.css](public/assets/css/app.css)
- Table headers dùng navy background, buttons dùng green primary
