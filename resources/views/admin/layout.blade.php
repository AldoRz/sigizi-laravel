<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin SiGizi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            background: #faf6f6;
            color: #111;
        }

        .app {
            display: flex;
            width: 100%;
            min-height: 100vh;
            background: #faf6f6;
        }

        .sidebar {
            width: 208px;
            min-height: 100vh;
            background: #1f5328;
            color: white;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .logo {
            padding: 18px 22px 12px;
            border-bottom: 2px solid rgba(255,255,255,0.25);
        }

        .logo-main {
            font-size: 25px;
            font-weight: bold;
            color: #9be59f;
            letter-spacing: 1px;
        }

        .logo-small {
            font-size: 10px;
            font-weight: bold;
            margin-top: 4px;
            letter-spacing: 1px;
        }

        .role-box {
            margin: 12px 8px 18px;
            background: #3d834b;
            padding: 8px 12px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }

        .menu-title {
            margin: 14px 14px 8px;
            font-size: 12px;
            color: #d6e4d6;
            text-transform: uppercase;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 9px 18px;
            margin: 3px 8px;
            border-radius: 4px;
            font-size: 13px;
        }

        .menu a.active,
        .menu a:hover {
            background: #397d47;
        }

        .logout-area {
            border-top: 3px solid #d9dfd8;
            padding: 14px 12px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: transparent;
            color: white;
            text-align: left;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            padding: 10px;
        }

        .content {
            flex: 1;
            min-height: 100vh;
            background: #faf6f6;
        }

        .topbar {
            height: 72px;
            background: #faf6f6;
            padding: 22px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar h1 {
            margin: 0;
            font-size: 24px;
        }

        .topbar small {
            color: #555;
            font-size: 14px;
        }

        .top-profile {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notif-icon {
            border: 1px solid #333;
            border-radius: 3px;
            padding: 2px 6px;
            font-size: 13px;
        }

        .user-pill {
            background: #e9e9e9;
            padding: 8px 10px;
            border-radius: 5px;
            font-family: Georgia, serif;
            font-size: 16px;
        }

        .main {
            padding: 10px 22px 32px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #333;
            border-radius: 7px;
            padding: 28px 20px 18px;
            min-height: 100px;
        }

        .stat-card h2 {
            margin: 0 0 6px;
            font-size: 26px;
        }

        .stat-card p {
            margin: 0;
            color: #777;
            font-size: 13px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 14px;
        }

        .box {
            background: #fff;
            border: 1px solid #333;
            border-radius: 7px;
            padding: 14px 18px;
        }

        .box h3 {
            margin: 0 0 14px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 9px 12px;
            border-bottom: 1px solid #333;
            font-size: 13px;
        }

        td {
            padding: 9px 12px;
            font-size: 13px;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            color: white;
        }

        .badge-normal {
            background: #2e7d3c;
        }

        .badge-pantau {
            background: #f0a13a;
        }

        .badge-stunting {
            background: #ef3b32;
        }

        .progress-row {
            display: grid;
            grid-template-columns: 90px 1fr 30px;
            align-items: center;
            gap: 8px;
            margin: 10px 0;
            font-size: 14px;
        }

        .bar {
            height: 13px;
            border-radius: 20px;
            background: #e8e8e8;
            overflow: hidden;
        }

        .fill {
            height: 100%;
            background: #acccad;
            border-radius: 20px;
        }

        .status-row {
            display: grid;
            grid-template-columns: 150px 1fr 45px;
            align-items: center;
            gap: 10px;
            margin: 14px 0;
            font-size: 14px;
        }

        .color-box {
            width: 18px;
            height: 18px;
            display: inline-block;
            margin-right: 8px;
            vertical-align: middle;
        }

        .btn-small {
            border: 1px solid #333;
            background: #fff;
            padding: 4px 12px;
            border-radius: 3px;
            font-size: 12px;
            text-decoration: none;
            color: #111;
        }

        .btn-green {
            background: #5f9063;
            color: white;
            border-color: #5f9063;
        }

        @media (max-width: 900px) {
            .app {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .stats-grid,
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
        .form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px 16px;
    margin-bottom: 14px;
}

label {
    display: block;
    font-size: 13px;
    margin-bottom: 5px;
}

input, select, textarea {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #333;
    border-radius: 5px;
    background: white;
}

.btn-green-full {
    width: 100%;
    background: #5f9063;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
}

.btn-action {
    border: 1px solid #2e7d3c;
    background: white;
    color: #2e7d3c;
    padding: 4px 8px;
    border-radius: 3px;
    cursor: pointer;
    font-size: 12px;
}

.btn-delete {
    border: 1px solid #ef3b32;
    background: white;
    color: #ef3b32;
    padding: 4px 8px;
    border-radius: 3px;
    cursor: pointer;
    font-size: 12px;
}
    </style>

    @yield('extra_css')
</head>
<body>

<div class="app">
    <aside class="sidebar">
        <div>
            <div class="logo">
                <div class="logo-main">SIGIZI</div>
                <div class="logo-small">PUSKESMAS<br>SUNGAI DURIAN</div>
            </div>

            <div class="role-box">Administrator</div>

            <nav class="menu">
    <div class="menu-title">Menu Utama</div>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        Dashboard
    </a>

    <a href="{{ route('admin.registrasi-anak') }}" class="{{ request()->routeIs('admin.registrasi-anak') ? 'active' : '' }}">
        Registrasi Anak
    </a>

    <a href="{{ route('admin.pengukuran-fisik') }}" class="{{ request()->routeIs('admin.pengukuran-fisik') ? 'active' : '' }}">
        Pengukuran Fisik
    </a>

    <a href="{{ route('admin.deteksi-stunting') }}" class="{{ request()->routeIs('admin.deteksi-stunting') ? 'active' : '' }}">
        Deteksi Stunting
    </a>

    <div class="menu-title">Informasi</div>

    <a href="{{ route('admin.jadwal') }}" class="{{ request()->routeIs('admin.jadwal') ? 'active' : '' }}">
        Jadwal & Notifikasi
    </a>

    <a href="{{ route('admin.artikel') }}" class="{{ request()->routeIs('admin.artikel') ? 'active' : '' }}">
        Artikel Gizi
    </a>

    <div class="menu-title">Manajemen</div>

    <a href="{{ route('admin.pelaporan') }}" class="{{ request()->routeIs('admin.pelaporan') ? 'active' : '' }}">
        Pelaporan
    </a>

    <a href="{{ route('admin.manajemen-pengguna') }}" class="{{ request()->routeIs('admin.manajemen-pengguna') ? 'active' : '' }}">
        Manajemen Pengguna
    </a>

    <div class="menu-title">Sistem</div>

    <a href="{{ route('admin.profil') }}" class="{{ request()->routeIs('admin.profil') ? 'active' : '' }}">
        Pengguna
    </a>
</nav>
        </div>

        <div class="logout-area">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn" type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <section class="content">
        <header class="topbar">
            <div>
                <h1>@yield('title')</h1>
                @hasSection('subtitle')
                    <small>@yield('subtitle')</small>
                @endif
            </div>

            <div class="top-profile">
                <span class="notif-icon">↗</span>
                <span class="user-pill">{{ \Illuminate\Support\Facades\Auth::user()->nama }}</span>
            </div>
        </header>

        <main class="main">
            @yield('content')
        </main>
    </section>
</div>

@yield('extra_js')
</body>
</html>