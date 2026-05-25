<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SiGizi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh;
}

body {
    background: #f7f2f2;
}

.app-shell {
    width: 100%;
    min-height: 100vh;
    background: #f7f2f2;
    display: flex;
}

        .sidebar {
    width: 255px;
    min-height: 100vh;
    background: #1f5b27;
    color: #fff;
    padding: 18px 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    flex-shrink: 0;
}

        .logo-box {
            margin-bottom: 18px;
        }

        .logo-title {
            font-size: 24px;
            font-weight: bold;
            color: #c8ffd2;
        }

        .logo-sub {
            font-size: 11px;
            color: #fff;
            margin-top: 4px;
        }

        .role-box {
            background: #3f8450;
            border-radius: 6px;
            padding: 12px;
            margin-top: 18px;
            margin-bottom: 18px;
            font-weight: bold;
        }

        .menu-title {
            font-size: 13px;
            color: #d0e6d2;
            margin: 16px 0 8px;
            text-transform: uppercase;
        }

        .menu a, .logout-btn {
            display: block;
            width: 100%;
            padding: 12px 12px;
            margin-bottom: 8px;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            background: transparent;
            border: none;
            text-align: left;
            cursor: pointer;
        }

        .menu a.active, .menu a:hover, .logout-btn:hover {
            background: #4b9156;
        }

        .bottom-logout {
            border-top: 3px solid #d9dfd8;
            padding-top: 14px;
        }

        .content-wrap {
    flex: 1;
    min-height: 100vh;
    background: #f7f2f2;
}

        .topbar {
    height: 92px;
    background: #fff;
    padding: 22px 28px;
    border-bottom: 4px solid #d3d3d3;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

        .topbar h1 {
            margin: 0;
            font-size: 24px;
        }

        .profile-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #9be1b0;
            padding: 8px 14px;
            border-radius: 4px;
        }

        .main-content {
    padding: 22px 34px;
}

        .card {
            background: #fff;
            border: 1px solid #444;
            border-radius: 12px;
            padding: 14px;
            margin-bottom: 14px;
        }

        .green-highlight {
            background: linear-gradient(90deg, #487c51, #719d79);
            color: white;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 16px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border-bottom: 1px solid #999;
            padding: 8px;
            text-align: left;
            font-size: 14px;
        }

        .badge {
            background: #2e6b34;
            color: white;
            padding: 3px 10px;
            border-radius: 6px;
            display: inline-block;
            font-size: 13px;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #444;
            border-radius: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .btn-save {
            width: 100%;
            background: #63c486;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .profile-photo {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            object-fit: cover;
            background: #63c486;
        }

        @media (max-width: 900px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
    @yield('extra_css')
</head>
<body>

<div class="app-shell">
    <div class="sidebar">
        <div>
            <div class="logo-box">
                {{-- NANTI BISA TARUH LOGO --}}
                <div class="logo-title">SIGIZI</div>
                <div class="logo-sub">PUSKESMAS SUNGAI DURIAN</div>
            </div>

            <div class="role-box">👤 Orang Tua</div>

            <div class="menu">
                <div class="menu-title">Menu Utama</div>

                <a href="{{ route('orangtua.dashboard') }}" class="{{ request()->routeIs('orangtua.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('orangtua.perkembangan') }}" class="{{ request()->routeIs('orangtua.perkembangan') ? 'active' : '' }}">Perkembangan Anak</a>
                <a href="{{ route('orangtua.artikel') }}" class="{{ request()->routeIs('orangtua.artikel') ? 'active' : '' }}">Artikel Gizi</a>
                <a href="{{ route('orangtua.jadwal') }}" class="{{ request()->routeIs('orangtua.jadwal') ? 'active' : '' }}">Jadwal & Notifikasi</a>

                <div class="menu-title">Sistem</div>
                <a href="{{ route('orangtua.profil') }}" class="{{ request()->routeIs('orangtua.profil') ? 'active' : '' }}">Pengguna</a>
            </div>
        </div>

        <div class="bottom-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-btn" type="submit">Keluar</button>
            </form>
        </div>
    </div>

    <div class="content-wrap">
        <div class="topbar">
            <h1>@yield('title')</h1>
            <div class="profile-box">
                @if(Auth::user()->foto_profil)
                    <img src="{{ asset(Auth::user()->foto_profil) }}" alt="Foto" style="width:24px;height:24px;border-radius:50%;object-fit:cover;">
                @else
                    👤
                @endif
                <span>{{ Auth::user()->nama }}</span>
            </div>
        </div>

        <div class="main-content">
            @yield('content')
        </div>
    </div>
</div>

@yield('extra_js')
</body>
</html>