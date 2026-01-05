<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #0b0b0b;
            color: #fff;
        }
        .sidebar {
            width: 240px;
            background: #111;
            min-height: 100vh;
        }
        .sidebar a {
            color: #bbb;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }
        .sidebar a.active,
        .sidebar a:hover {
            background: #1c1c1c;
            color: #ffc107;
        }
        .content {
            padding: 30px;
        }
        .card-dark {
            background: #151515;
            border: none;
            color: #fff;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <h5 class="text-center py-3 border-bottom">magail</h5>

        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.article.index') }}" class="{{ request()->routeIs('admin.article.*') ? 'active' : '' }}">
            Article News
        </a>

        <a href="{{ route('admin.category.index') }}" class="{{ request()->routeIs('admin.category.*') ? 'active' : '' }}">
            Category
        </a>
    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1 content">
        @yield('content')
    </div>
</div>

</body>
</html>
