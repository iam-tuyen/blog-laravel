@extends('layouts.app')

@section('title', 'Đăng nhập')

@section('content')
    <section class="panel narrow">
        <h1>Đăng nhập</h1>

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', 'admin@example.com') }}" required autofocus>
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <label for="password">Mật khẩu</label>
            <input id="password" type="password" name="password" value="password" required>
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <div class="form-actions">
                <button class="btn" type="submit">Đăng nhập</button>
            </div>
        </form>
    </section>
@endsection
