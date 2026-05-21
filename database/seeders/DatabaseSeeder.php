<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'PHTML',
                'password' => Hash::make('password'),
            ]
        );

        $php = Category::updateOrCreate(
            ['slug' => 'lap-trinh-php'],
            [
                'name' => 'Lập trình PHP',
                'description' => 'Bài viết về PHP và Laravel',
            ]
        );

        $database = Category::updateOrCreate(
            ['slug' => 'co-so-du-lieu'],
            [
                'name' => 'Cơ sở dữ liệu',
                'description' => 'Thiết kế bảng, khóa chính và khóa ngoại',
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'hoc-tap'],
            [
                'name' => 'Học tập',
                'description' => 'Ghi chú và kinh nghiệm học lập trình',
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'gioi-thieu-he-thong-blog-bang-laravel'],
            [
                'user_id' => $author->id,
                'category_id' => $php->id,
                'title' => 'Giới thiệu hệ thống blog bằng Laravel',
                'summary' => 'Bài viết mẫu cho chức năng quản lý blog bằng framework Laravel.',
                'content' => 'Dự án sử dụng Route, Controller, Model, Migration, Seeder, Blade và Eloquent ORM của Laravel.',
                'status' => 'published',
                'published_at' => now(),
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'bang-posts-co-khoa-ngoai'],
            [
                'user_id' => $author->id,
                'category_id' => $database->id,
                'title' => 'Bảng posts có khóa ngoại',
                'summary' => 'Bảng posts liên kết với users và categories.',
                'content' => 'Mỗi bài viết thuộc một tác giả và một danh mục. Laravel migration khai báo khóa ngoại bằng foreignId()->constrained().',
                'status' => 'draft',
                'published_at' => null,
            ]
        );
    }
}
