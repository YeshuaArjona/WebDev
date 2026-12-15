<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBlog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin: 0; font-family: system-ui, sans-serif; background: #f4f2ed; color: #1d1d1d; }
        header { display: flex; justify-content: space-between; align-items: center; padding: 18px 30px; background: #fff; border-bottom: 1px solid #e5e5e5; }
        .brand { font-weight: 700; font-size: 18px; }
        nav a { margin-left: 20px; color: #777; text-decoration: none; }
        nav a.active { color: #1f5fa8; font-weight: 600; }
        main { padding: 30px; }
        .table { --bs-table-bg: #fff; }
    </style>
</head>
<body>

    <header>
        <span class="brand">MyBlog</span>
        <nav>
            <a href="{{ route('trash.index') }}" class="{{ request()->routeIs('trash.*') ? 'active' : '' }}">Trash</a>
            <a href="{{ route('user.list') }}" class="{{ request()->routeIs('user.list') ? 'active' : '' }}">Users</a>
            <a href="{{ route('user.blog') }}" class="{{ request()->routeIs('user.blog') ? 'active' : '' }}">Blogs</a>
            <a href="{{ route('user.newblog') }}" class="{{ request()->routeIs('user.newblog') ? 'active' : '' }}">New blog</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> <x-delete-confirm />

</body>
</html>