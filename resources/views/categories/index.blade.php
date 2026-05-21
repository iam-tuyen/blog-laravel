@extends('layouts.app')

@section('title', 'Danh sách danh mục')

@section('content')
    @if (session('error'))
        <div class="success" style="background: #fee2e2; color: #991b1b; border-color: #fecaca;">
            {{ session('error') }}
        </div>
    @endif

    <section class="panel">
        <div class="section-title">
            <h1>Danh sách danh mục</h1>
            <a class="btn" href="{{ route('categories.create') }}">Thêm danh mục</a>
        </div>
    </section>

    <section class="panel">
        <table>
            <thead>
                <tr>
                    <th>Tên danh mục</th>
                    <th>Mô tả</th>
                    <th>Số bài viết</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td><strong>{{ $category->name }}</strong></td>
                        <td>{{ $category->description }}</td>
                        <td>{{ $category->posts_count }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('categories.edit', $category) }}">Sửa</a>
                                <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn danger" type="submit">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Chưa có danh mục.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection
