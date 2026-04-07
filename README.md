<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
# Course Management (CourseHub)

Ứng dụng mẫu quản lý khóa học bằng Laravel, hỗ trợ các chức năng chính:

- Quản lý `Khóa học` (CRUD)
- Quản lý `Bài học` theo từng khóa (CRUD)
- Quản lý `Đăng ký` / Học viên (đăng ký khóa học)
- Dashboard thống kê (tổng khóa học, học viên, doanh thu, top khóa)

Ứng dụng dùng để minh họa cách tổ chức dự án Laravel cho hệ thống e-learning nhỏ.

---

**Kết quả chính**

- Giao diện dashboard với các ô khóa học (click vào ô để xem chi tiết khóa và bài học).
- Trang quản lý bài học cho phép tạo bài học bằng cách chọn khóa (global) hoặc tạo trực tiếp từ trang khóa.
- Route và view đã được chuẩn hóa: bài học sử dụng namespace `courses.lessons.*`.

---

**Công nghệ**

- PHP 8.x, Laravel 12+
- MySQL (qua XAMPP)
- Blade templates, Bootstrap 5 cho UI

---

**Cấu trúc chính (tập trung)**

- `routes/web.php` — định nghĩa route (courses, lessons, enrollments, dashboard)
- `app/Http/Controllers/CourseController.php` — CRUD khóa học ([xem](app/Http/Controllers/CourseController.php))
- `app/Http/Controllers/LessonController.php` — CRUD bài học, thêm `createGlobal`/`storeGlobal` và `indexGlobal` để hỗ trợ chọn khóa từ trang tổng ([xem](app/Http/Controllers/LessonController.php))
- `resources/views/courses/` — view danh sách và chi tiết khóa (`show.blade.php`)
- `resources/views/lessons/` — view quản lý bài học (index, create, edit, form, index_global)
- `database/migrations/` — migrations cho `courses`, `lessons`, `students`, `enrollments`
- `database/seeders/` — seeder mẫu `CourseSeeder` để dễ test

---

**Yêu cầu**

- PHP >= 8.0
- Composer
- MySQL (XAMPP)

---

**Cài đặt & Chạy (Local, XAMPP)**

1. Cài依 dependencies:

```bash
composer install
```

2. Tạo file `.env` và cấu hình DB (hoặc copy mẫu):

```bash
cp .env.example .env
php artisan key:generate
# chỉnh DB trong .env: DB_DATABASE=course_management, DB_HOST=127.0.0.1, DB_PORT=3306 (hoặc 3307 nếu XAMPP của bạn dùng)
```

3. Tạo database trong phpMyAdmin: `course_management` (hoặc tên bạn cấu hình trong `.env`).

4. Chạy migrations và seed dữ liệu mẫu:

```bash
php artisan migrate
php artisan db:seed
```

5. Khởi động server dev:

```bash
php artisan serve --host=127.0.0.1 --port=8000
# Mở http://127.0.0.1:8000
```

---

**Thêm dữ liệu test bằng SQL**

Nếu muốn chèn nhanh dữ liệu bằng SQL, dùng file SQL hoặc dán các lệnh INSERT (ví dụ trong `README` cũ). Hoặc chạy seeder `CourseSeeder` (đã bao gồm trong `DatabaseSeeder`).

---

**Các route quan trọng**

- `GET /dashboard` — Dashboard tổng quan
- `resource('courses')` — các route CRUD cho khóa học
- `GET /courses/{course}/lessons` — danh sách bài học cho khóa
- `GET /lessons` — trang tổng quản lý bài học (chọn khóa và xem)
- `GET /lessons/create` — tạo bài học (global, chọn khóa)

Xem chi tiết ở [routes/web.php](routes/web.php).

---

**Kiểm tra nhanh (smoke tests)**

- Mở `http://127.0.0.1:8000/dashboard` — xem tổng khóa học, top khóa, khóa mới.
- Vào `Khóa Học` → Click vào một ô khóa để vào trang chi tiết (`resources/views/courses/show.blade.php`).
- Vào `Bài Học` (menu) để chọn khóa và quản lý bài học toàn cục.

---

**Gợi ý debug**

- Nếu thấy lỗi kết nối DB: kiểm tra `.env` và chắc chắn MySQL (XAMPP) đang chạy.
- Nếu route không tìm thấy: chạy `php artisan route:clear` và `php artisan view:clear`.
- Nếu view lỗi parse: chạy `php artisan view:clear`.

---

**Góp ý & Phát triển tiếp**

- Tinh chỉnh UI (hover effect, modal xem bài học) — file view nằm ở `resources/views/`.
- Thêm API endpoints cho frontend SPA hoặc tích hợp Vue/React.
- Viết unit/feature tests cho controllers (thư mục `tests/`).

---

**License**

Project này sử dụng giấy phép MIT. Xem file `LICENSE` để biết chi tiết.

---

Nếu bạn muốn, tôi có thể:

- tạo file README tiếng Anh song song,
- commit + push README này lên branch `fix/lessons-ui` và mở PR,
- hoặc mở rộng phần hướng dẫn deploy (nginx, supervisor, queue).

Chọn một bước tiếp theo nhé.
