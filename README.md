# Blog Laravel PHTML

Dự án này là một bài thực hành Laravel cho đề tài framework PHP và RESTful API. Ứng dụng làm theo mô hình MVC, có quản lý bài viết, danh mục, đăng nhập, lọc dữ liệu và API cho bài viết.

## Chức năng chính

-   Đăng nhập và đăng xuất bằng tài khoản mẫu.
-   Quản lý danh mục: thêm, sửa, xóa, xem danh sách.
-   Quản lý bài viết: thêm, sửa, xóa, xem chi tiết.
-   Lọc bài viết theo từ khóa, danh mục và trạng thái.
-   Quan hệ giữa bảng `posts`, `categories` và `users` bằng khóa ngoại.
-   RESTful API cho bài viết với các thao tác GET, POST, PUT, DELETE.

## Công nghệ dùng trong dự án

-   Laravel
-   PHP
-   MySQL
-   Blade template

## Yêu cầu trước khi chạy

-   PHP 7.4+ hoặc 8.x
-   Composer
-   MySQL
-   Node.js và npm nếu muốn build giao diện

## Cài đặt và chạy

1. Clone project về máy.
2. Tạo file `.env` từ `.env.example`.
3. Tạo database tên `blog_laravel` trong MySQL.
4. Chạy các lệnh sau:

```powershell
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

5. Nếu cần chạy asset frontend thì dùng thêm:

```powershell
npm install
npm run dev
```

## Tài khoản mẫu

Tài khoản được tạo sẵn bởi seeder:

-   Email: `admin@example.com`
-   Mật khẩu: `password`

## Cấu trúc chính

-   `app/Http/Controllers` chứa controller cho web và API.
-   `app/Models` chứa model và quan hệ dữ liệu.
-   `database/migrations` chứa cấu trúc bảng.
-   `database/seeders` chứa dữ liệu mẫu.
-   `resources/views` chứa giao diện Blade.
-   `routes/web.php` chứa route web.
-   `routes/api.php` chứa route API.

## API bài viết

Các endpoint chính:

-   `GET /api/posts` - lấy danh sách bài viết
-   `GET /api/posts/{id}` - lấy chi tiết bài viết
-   `POST /api/posts` - thêm bài viết
-   `PUT /api/posts/{id}` - cập nhật bài viết
-   `DELETE /api/posts/{id}` - xóa bài viết

API có hỗ trợ lọc theo `keyword`, `category_id` và `status`.

## Dữ liệu mẫu

Sau khi chạy `php artisan migrate:fresh --seed`, hệ thống có sẵn:

-   1 tài khoản quản trị mẫu
-   vài danh mục mẫu
-   2 bài viết mẫu để test CRUD và API
