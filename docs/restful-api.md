# RESTful API cho bài viết

Laravel tự thêm tiền tố `/api` cho các route trong `routes/api.php`.

## Khái niệm RESTful API

RESTful API là cách xây dựng API dựa trên tài nguyên. Trong dự án này, tài nguyên chính là `posts`.

Các phương thức HTTP được dùng:

-   `GET`: đọc dữ liệu.
-   `POST`: thêm dữ liệu mới.
-   `PUT`: cập nhật dữ liệu.
-   `DELETE`: xóa dữ liệu.

API trả dữ liệu dạng JSON để ứng dụng khác có thể sử dụng.

## Danh sách API

| Phương thức | URL               | Chức năng              |
| ----------- | ----------------- | ---------------------- |
| GET         | `/api/posts`      | Lấy danh sách bài viết |
| GET         | `/api/posts/{id}` | Lấy chi tiết bài viết  |
| POST        | `/api/posts`      | Thêm bài viết          |
| PUT         | `/api/posts/{id}` | Sửa bài viết           |
| DELETE      | `/api/posts/{id}` | Xóa bài viết           |

## Lọc dữ liệu

```text
GET http://127.0.0.1:8000/api/posts?keyword=Laravel
GET http://127.0.0.1:8000/api/posts?category_id=1
GET http://127.0.0.1:8000/api/posts?status=published
```

## Ví dụ thêm bài viết

```http
POST http://127.0.0.1:8000/api/posts
Content-Type: application/json
Accept: application/json
```

```json
{
    "category_id": 1,
    "title": "Bài viết tạo từ RESTful API",
    "summary": "Ví dụ thêm bài viết bằng API Laravel.",
    "content": "Nội dung bài viết được gửi bằng JSON.",
    "status": "published"
}
```

## Ví dụ sửa bài viết

```http
PUT http://127.0.0.1:8000/api/posts/1
Content-Type: application/json
Accept: application/json
```

```json
{
    "category_id": 1,
    "title": "Bài viết đã cập nhật bằng API",
    "summary": "Tóm tắt mới.",
    "content": "Nội dung mới.",
    "status": "draft"
}
```

## Ví dụ xóa bài viết

```text
DELETE http://127.0.0.1:8000/api/posts/1
```
