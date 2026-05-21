@extends('layouts.app')

@section('title', 'Thêm bài viết')

@section('content')
    <section class="panel narrow">
        <h1>Thêm bài viết</h1>

        <form method="POST" action="{{ route('posts.store') }}">
            @include('posts._form')
        </form>
    </section>
@endsection
