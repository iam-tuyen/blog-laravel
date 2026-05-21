<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Quản lý blog')</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; background: #f5f7f3; color: #263238; font-family: Arial, sans-serif; }
        a { color: #2f6f4e; text-decoration: none; }
        header { min-height: 64px; padding: 14px 28px; background: linear-gradient(90deg, #244b3a, #3f7d5a); color: white; display: flex; justify-content: space-between; align-items: center; gap: 18px; }
        main { max-width: 1100px; margin: 28px auto; padding: 0 18px; }
        .nav { display: flex; align-items: center; gap: 18px; }
        .nav a { color: white; font-size: 20px; font-weight: 700; line-height: 1.2; }
        .user-actions { display: flex; align-items: center; gap: 12px; }
        .panel { background: white; border: 1px solid #dfe7dc; border-radius: 8px; padding: 20px; margin-bottom: 18px; box-shadow: 0 8px 22px rgba(38, 50, 56, 0.06); }
        .section-title { display: flex; justify-content: space-between; align-items: center; gap: 14px; }
        .btn { display: inline-block; border: 0; border-radius: 6px; padding: 9px 14px; background: #3f7d5a; color: white; cursor: pointer; font-size: 14px; }
        .btn.secondary { background: #60736a; }
        .btn.danger { background: #c2410c; }
        label { display: block; margin: 12px 0 6px; font-weight: 700; }
        input, select, textarea { width: 100%; border: 1px solid #c8d6c2; border-radius: 6px; padding: 10px; font-size: 15px; background: #fffefb; color: #263238; }
        input:focus, select:focus, textarea:focus { outline: 2px solid #9ccc8a; border-color: #3f7d5a; }
        textarea { min-height: 180px; resize: vertical; }
        .filters { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 12px; align-items: end; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border-bottom: 1px solid #e4eadf; padding: 12px; text-align: left; vertical-align: top; }
        th { background: #eef5ea; color: #244b3a; }
        td small { display: block; color: #60736a; margin-top: 4px; }
        .actions { display: flex; gap: 10px; align-items: center; }
        .badge { display: inline-block; border-radius: 999px; padding: 4px 9px; background: #e8f3df; color: #2f6f4e; font-size: 12px; }
        .success { padding: 10px 12px; border-radius: 6px; margin-bottom: 12px; background: #e8f3df; color: #2f6f4e; border: 1px solid #c8d6c2; }
        .error { color: #b91c1c; font-size: 13px; margin-top: 4px; }
        .form-actions { display: flex; gap: 10px; margin-top: 16px; }
        .narrow { max-width: 760px; margin-left: auto; margin-right: auto; }
        @media (max-width: 760px) {
            .filters, .section-title { display: grid; grid-template-columns: 1fr; }
            .actions { flex-direction: column; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <header>
        <div class="nav">
            <a class="brand" href="{{ route('posts.index') }}">Quản lý Blog</a>
            @auth
                <a href="{{ route('categories.index') }}">Quản lý danh mục</a>
            @endauth
        </div>
        @auth
            <form class="user-actions" method="POST" action="{{ route('logout') }}">
                @csrf
                <span>{{ auth()->user()->name }}</span>
                <button class="btn secondary" type="submit">Đăng xuất</button>
            </form>
        @endauth
    </header>

    <main>
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>
