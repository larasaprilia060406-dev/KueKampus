<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - KueKampus</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #fffaf5;
            color: #49352b;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            display: flex;
            flex-direction: column;
            width: 250px;
            background: #49352b;
            color: #fffaf5;
            padding: 28px 18px;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: #d8c5b8;
            margin-bottom: 35px;
        }

        .menu-label {
            font-size: 11px;
            color: #c9ad9b;
            text-transform: uppercase;
            margin: 20px 12px 10px;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #f5e9df;
            padding: 12px 14px;
            margin-bottom: 6px;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #75452e;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            width: calc(100% - 250px);
            min-height: 100vh;
        }

        .topbar {
            background: white;
            padding: 20px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee2d8;
        }

        .page-title {
            font-size: 21px;
            font-weight: bold;
        }

        .admin-info {
            font-size: 13px;
            color: #75452e;
        }

        .content {
            padding: 30px 32px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main-content {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .content {
                padding: 20px 15px;
            }

            .topbar {
                padding: 18px 15px;
            }
        }

        .sidebar-account {
            margin-top: auto;
        }

        @stack('styles')
    </style>
</head>

<body>

    <div class="admin-wrapper">

        <aside class="sidebar">
            <div class="brand">KueKampus</div>
            <div class="sidebar-subtitle">Admin Panel</div>

            <div class="menu-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                Dashboard
            </a>

            <a href="{{ route('products.index') }}"
                class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                Manajemen Produk
            </a>

            <a href="{{ route('categories.index') }}"
                class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                Manajemen Kategori
            </a>

            <a href="{{ route('admin.orders.index') }}"
                class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                Manajemen Pesanan
            </a>

            <div class="sidebar-account">
                <div class="menu-label">Akun</div>

                <a href="{{ route('logout') }}"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>
            </div>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </aside>

        <main class="main-content">
            <header class="topbar">
                <div class="page-title">@yield('title', 'Dashboard')</div>

                <div class="admin-info">
                    {{ Auth::user()->name ?? 'Administrator' }}
                </div>
            </header>

            <section class="content">
                @yield('content')
            </section>
        </main>

    </div>

</body>

</html>