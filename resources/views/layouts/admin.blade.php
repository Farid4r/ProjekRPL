<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — SMA Negeri 1</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="admin-wrapper">
        {{-- ═══ SIDEBAR ═══ --}}
        <aside class="admin-sidebar" id="adminSidebar">
            <div class="sidebar-brand">
                <div class="logo-icon">S1</div>
                <span>Admin Panel</span>
            </div>

            <nav class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span>
                    Dashboard
                </a>
                <a href="{{ route('admin.articles.index') }}" class="sidebar-link {{ request()->routeIs('admin.articles.index') ? 'active' : '' }}">
                    <span class="icon">📋</span>
                    Daftar Artikel
                </a>
                <a href="{{ route('admin.articles.create') }}" class="sidebar-link {{ request()->routeIs('admin.articles.create') ? 'active' : '' }}">
                    <span class="icon">➕</span>
                    Tambah Artikel
                </a>

                <div class="sidebar-divider"></div>

                <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
                    <span class="icon">🌐</span>
                    Lihat Website
                </a>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="sidebar-link" style="width: 100%; border: none; background: none; cursor: pointer; text-align: left; font-size: inherit; font-family: inherit;">
                        <span class="icon">🚪</span>
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        {{-- ═══ MAIN CONTENT ═══ --}}
        <main class="admin-main">
            <div class="admin-topbar">
                <h1>@yield('page-title', 'Dashboard')</h1>
                <div class="user-info">
                    <span>{{ Auth::user()->name }}</span>
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
