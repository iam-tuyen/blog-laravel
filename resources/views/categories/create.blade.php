@extends('layouts.app')

@section('title', 'Thêm danh mục')

@section('content')
    <section class="panel narrow">
        <h1>Thêm danh mục</h1>

        <form method="POST" action="{{ route('categories.store') }}">
            @include('categories._form')
        </form>
    </section>
@endsection
