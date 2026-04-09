<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Pengaduan Sarana Sekolah')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            color: #333;
        }

        /* Top Navbar */
        .navbar {
            background: #2c3e50;
            color: white;
            padding: 0 20px;
            height: 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-size: 1.3rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
        }

        .navbar-menu {
            display: flex;
            gap: 30px;
            align-items: center;
        }

        .navbar-menu a {
            color: white;
            text-decoration: none;
            font-size: 0.95rem;
            transition: opacity 0.3s;
        }

        .navbar-menu a:hover {
            opacity: 0.8;
        }

        .navbar-logout {
            background: #3498db;
            padding: 8px 16px;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
            border: none;
            color: white;
            font-size: 0.9rem;
        }

        .navbar-logout:hover {
            background: #2980b9;
        }

        .toggle-sidebar {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 60px;
            width: 280px;
            height: calc(100vh - 60px);
            background: #34495e;
            color: white;
            overflow-y: auto;
            transition: transform 0.3s ease;
            z-index: 999;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            border-bottom: 1px solid #2c3e50;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 20px;
            color: #ecf0f1;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.95rem;
        }

        .sidebar-menu a:hover {
            background: #2c3e50;
            padding-left: 24px;
            color: #3498db;
        }

        .sidebar-menu a.active {
            background: #3498db;
            color: white;
            padding-left: 24px;
        }

        /* Main Content */
        .main-container {
            margin-top: 60px;
            margin-left: 280px;
            transition: margin-left 0.3s ease;
            min-height: calc(100vh - 60px);
        }

        .main-container.sidebar-collapsed {
            margin-left: 0;
        }

        .content {
            padding: 30px;
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 60px;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .navbar-menu {
                gap: 15px;
            }

            .toggle-sidebar {
                display: block;
            }

            .main-container {
                margin-left: 0;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .content {
                padding: 20px;
            }
        }

        /* Section Styles */
        .dashboard-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .toggle-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            margin-left: auto;
            transition: background 0.3s;
        }

        .toggle-btn:hover {
            background: #2980b9;
        }

        .toggle-btn.collapsed::after {
            content: ' ▶';
        }

        .toggle-btn:not(.collapsed)::after {
            content: ' ▼';
        }

        .section-content {
            display: block;
        }

        .section-content.collapsed {
            display: none;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-brand">
            <button class="toggle-sidebar" onclick="toggleSidebar()">☰</button>
            📋 Pengaduan Sarana Sekolah
        </div>
        <div class="navbar-menu">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline">
                    @csrf
                    <button type="submit" class="navbar-logout">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </div>
    </nav>

    <aside class="sidebar" id="sidebar">
        <ul class="sidebar-menu">
            @if(auth()->check() && auth()->user()->isAdmin())
                <li><a href="{{ route('admin.home') }}">📊 Dashboard Admin</a></li>
                <li><a href="{{ route('admin.laporan-aspirasi') }}">📋 Laporan Aspirasi</a></li>
                <li><a href="{{ route('admin.kategori') }}">🏷️ Kategori</a></li>
                <li><a href="{{ route('admin.feedback') }}">💬 Umpan Balik</a></li>
            @else
                <li><a href="{{ route('dashboard') }}">📊 Dashboard</a></li>
                <li><a href="{{ route('user.aspirasi-histori') }}">📚 Histori Aspirasi</a></li>
                <li><a href="{{ route('user.umpan-balik') }}">💬 Umpan Balik</a></li>
                <li><a href="{{ route('user.progres-perbaikan') }}">🎯 Progres Perbaikan</a></li>
                <li style="border:none; padding:0; margin-top:12px; margin-bottom:12px;">
                    <a href="{{ route('aspirasis.create') }}" style="background:#27ae60; color:white; font-weight:700; padding:12px 20px !important;">
                        ➕ Buat Aspirasi Baru
                    </a>
                </li>
            @endif
        </ul>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

    <div class="main-container" id="mainContainer">
        <div class="content">
            @yield('content')
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        }

        function toggleSection(button) {
            const content = button.nextElementSibling;
            button.classList.toggle('collapsed');
            content.classList.toggle('collapsed');
        }

        document.querySelectorAll('.sidebar-menu a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    closeSidebar();
                }
            });
        });
    </script>
</body>
</html>