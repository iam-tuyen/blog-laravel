@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <article class="panel narrow">
        <h1>{{ $post->title }}</h1>
        <p>
            <span class="badge">{{ $post->category->name }}</span>
            <span class="badge">{{ $post->status === 'published' ? 'Đã xuất bản' : 'Bản nháp' }}</span>
        </p>
        <p><strong>Tác giả:</strong> {{ $post->author->name }}</p>
        <p><strong>Tóm tắt:</strong> {{ $post->summary }}</p>
        <hr>
        <div style="line-height: 1.65; white-space: pre-line;">{{ $post->content }}</div>
        <div class="form-actions">
            <a class="btn secondary" href="{{ route('posts.index') }}">Quay lại</a>
            <a class="btn" href="{{ route('posts.edit', $post) }}">Sửa</a>
        </div>
    </article>
@endsection
