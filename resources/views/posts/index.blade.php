@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
    <section class="panel">
        <div class="section-title">
            <h1>Danh sách bài viết</h1>
            <a class="btn" href="{{ route('posts.create') }}">Thêm bài viết</a>
        </div>

        <form class="filters" method="GET" action="{{ route('posts.index') }}">
            <div>
                <label for="keyword">Từ khóa</label>
                <input id="keyword" name="keyword" value="{{ $filters['keyword'] ?? '' }}" placeholder="Nhập tiêu đề, tóm tắt...">
            </div>
            <div>
                <label for="category_id">Danh mục</label>
                <select id="category_id" name="category_id">
                    <option value="">Tất cả</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ ($filters['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status">Trạng thái</label>
                <select id="status" name="status">
                    <option value="">Tất cả</option>
                    <option value="draft" {{ ($filters['status'] ?? '') === 'draft' ? 'selected' : '' }}>Bản nháp</option>
                    <option value="published" {{ ($filters['status'] ?? '') === 'published' ? 'selected' : '' }}>Đã xuất bản</option>
                </select>
            </div>
            <button class="btn" type="submit">Lọc</button>
        </form>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Danh mục</th>
                    <th>Tác giả</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>
                            <strong>{{ $post->title }}</strong>
                            <small>{{ $post->summary }}</small>
                        </td>
                        <td>{{ $post->category->name }}</td>
                        <td>{{ $post->author->name }}</td>
                        <td>
                            <span class="badge">{{ $post->status === 'published' ? 'Đã xuất bản' : 'Bản nháp' }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('posts.show', $post) }}">Xem</a>
                                <a href="{{ route('posts.edit', $post) }}">Sửa</a>
                                <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Không có bài viết phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 16px;">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
