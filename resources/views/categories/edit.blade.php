@extends('layouts.app')

@section('title', 'Sửa danh mục')

@section('content')
    <section class="panel narrow">
        <h1>Sửa danh mục</h1>

        <form method="POST" action="{{ route('categories.update', $category) }}">
            @method('PUT')
            @include('categories._form')
        </form>
    </section>
@endsection
