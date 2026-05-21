@extends('layouts.app')

@section('title', 'Sửa bài viết')

@section('content')
    <section class="panel narrow">
        <h1>Sửa bài viết</h1>

        <form method="POST" action="{{ route('posts.update', $post) }}">
            @method('PUT')
            @include('posts._form')
        </form>
    </section>
@endsection
