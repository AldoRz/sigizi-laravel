<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login SiGizi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        * {
    box-sizing: border-box;
    font-family: Georgia, serif;
}

html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh;
}

body {
    background: #ffffff;
}

.wrapper {
    width: 100%;
    min-height: 100vh;
    display: flex;
    background: #fff;
    overflow: hidden;
}

.left-panel {
    width: 64%;
    min-height: 100vh;
    position: relative;
    color: white;
    background: url('{{ asset("images/login-bg.jpg") }}') center center/cover no-repeat;
}

.left-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,0,0,0.55);
}

.left-content {
    position: relative;
    z-index: 2;
    padding: 38px 52px;
    height: 100%;
}

.logo-area {
    margin-bottom: 34px;
}

.logo-title {
    font-size: 25px;
    font-weight: bold;
    color: #72d879;
}

.logo-sub {
    font-size: 11px;
    letter-spacing: 1px;
    color: white;
}

.mini-badge {
    display: inline-block;
    background: #75c887;
    color: #fff;
    font-size: 14px;
    padding: 7px 14px;
    border-radius: 3px;
    margin-top: 18px;
    margin-bottom: 18px;
}

.headline {
    font-size: 44px;
    line-height: 1.25;
    font-weight: bold;
    max-width: 520px;
    margin-bottom: 28px;
    letter-spacing: 1px;
}

.headline span {
    color: #58d15c;
}

.desc {
    font-size: 17px;
    max-width: 560px;
    line-height: 1.6;
    margin-bottom: 34px;
}

.stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px 28px;
    max-width: 680px;
}

.stat-box {
    background: linear-gradient(90deg, #69cf8f, #52c655);
    border-radius: 7px;
    padding: 14px 20px;
    color: white;
}

.stat-box strong {
    display: block;
    font-size: 28px;
    margin-bottom: 4px;
}

.right-panel {
    width: 36%;
    min-height: 100vh;
    background: #ffffff;
    padding: 110px 42px 40px;
}

.right-panel h1 {
    font-size: 30px;
    margin: 0 0 12px;
}

.right-panel p {
    font-size: 17px;
    color: #222;
    line-height: 1.5;
    margin-bottom: 60px;
}

.role-title {
    font-size: 16px;
    margin-bottom: 12px;
    font-weight: bold;
}

.role-buttons {
    display: flex;
    gap: 14px;
    margin-bottom: 24px;
}

.role-btn {
    flex: 1;
    border: 1px solid #444;
    background: white;
    padding: 16px 8px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    box-shadow: 0 3px 5px rgba(0,0,0,0.18);
}

.role-btn.active {
    background: #61c984;
    color: #111;
}

.form-group {
    margin-bottom: 18px;
}

label {
    font-size: 14px;
    display: block;
    margin-bottom: 7px;
    color: #111;
}

input {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #555;
    border-radius: 8px;
    font-size: 15px;
    background: #fff;
    box-shadow: 0 3px 5px rgba(0,0,0,0.12);
}

.login-btn {
    width: 100%;
    background: #58c663;
    border: none;
    color: #111;
    font-weight: bold;
    font-size: 18px;
    padding: 13px;
    border-radius: 8px;
    cursor: pointer;
    margin-top: 20px;
    box-shadow: 0 3px 5px rgba(0,0,0,0.18);
}

.small-register {
    text-align: center;
    margin-top: 80px;
    font-size: 14px;
}

.small-register a {
    color: red;
    text-decoration: none;
}

.alert {
    background: #ffdede;
    color: #b10000;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
}

@media (max-width: 900px) {
    .wrapper {
        flex-direction: column;
    }

    .left-panel,
    .right-panel {
        width: 100%;
        min-height: auto;
    }

    .right-panel {
        padding: 40px 25px;
    }

    .stats {
        grid-template-columns: 1fr;
    }
}
    </style>
</head>
<body>

<div class="wrapper">
    <div class="left-panel">
        <div class="left-overlay"></div>
        <div class="left-content">
            <div class="logo-area">
                {{-- GANTI LOGO NANTI --}}
                {{-- Taruh logo di public/images/logo-sigizi.png lalu tampilkan di sini jika mau --}}
                <div class="logo-title">SIGIZI</div>
                <small>PUSKESMAS SUNGAI DURIAN</small>
            </div>

            <div class="mini-badge">Aplikasi Monitoring Balita</div>

            <div class="headline">
                Pantau Tumbuh <br>
                Kembang <span>Balita</span> <br>
                Lebih Cerdas
            </div>

            <div class="desc">
                Sistem Informasi terintegrasu untuk deteksi dini struntingh,
                pemantauan antropométrica, dan laporan gizi berbasis data WHO.
            </div>

            <div class="stats">
                <div class="stat-box">
                    <strong>247+</strong>
                    Balita terdaftar
                </div>
                <div class="stat-box">
                    <strong>12%</strong>
                    Risiko Stunting
                </div>
                <div class="stat-box">
                    <strong>8x</strong>
                    Posyandu Aktif
                </div>
                <div class="stat-box">
                    <strong>3</strong>
                    Peran Pengguna
                </div>
            </div>
        </div>
    </div>

    <div class="right-panel">
        <h1>Selamat Datang</h1>
        <p>
            Masuk ke akun “SIGIZI” Anda untuk memulai pemantauan balita.
        </p>

        @if(session('error'))
            <div class="alert">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="role-title">Masuk sebagai :</div>

            <input type="hidden" name="role" id="roleInput" value="admin">

            <div class="role-buttons">
                <button type="button" class="role-btn active" onclick="setRole(this, 'admin')">Admin</button>
                <button type="button" class="role-btn" onclick="setRole(this, 'bidan')">Bidan</button>
                <button type="button" class="role-btn" onclick="setRole(this, 'orang_tua')">Orang Tua</button>
            </div>

            <div class="form-group">
                <label id="loginLabel">Username</label>
                <input type="text" name="login_id" id="loginInput" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>

            <button class="login-btn" type="submit">LOGIN</button>
        </form>

        <div class="small-register">
            Belum punya akun? Klik dibawah ini untuk pendaftaran <br>
            <a href="#">Register</a>
        </div>
    </div>
</div>

<script>
    function setRole(button, role) {
        document.getElementById('roleInput').value = role;

        document.querySelectorAll('.role-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        button.classList.add('active');

        const label = document.getElementById('loginLabel');
        const input = document.getElementById('loginInput');

        if (role === 'admin') {
            label.innerText = 'Username';
            input.placeholder = 'Masukkan username';
        } else if (role === 'bidan') {
            label.innerText = 'NIP';
            input.placeholder = 'Masukkan NIP';
        } else {
            label.innerText = 'NIK';
            input.placeholder = 'Masukkan NIK';
        }
    }
</script>

</body>
</html>