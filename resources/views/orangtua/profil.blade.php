@extends('orangtua.layout')

@section('title', 'Profil Pengguna')

@section('content')
@if(session('success'))
    <div class="card" style="background:#dff5e4; border-color:#4b9156;">
        {{ session('success') }}
    </div>
@endif

<div class="grid-2">
    <div class="card">
        <h2 style="margin-top:0;">Informasi Akun</h2>

        <div style="display:flex; align-items:center; gap:16px; margin:20px 0;">
            @if($user->foto_profil)
                <img src="{{ asset($user->foto_profil) }}" class="profile-photo" alt="Foto Profil">
            @else
                <div class="profile-photo" style="display:flex;align-items:center;justify-content:center;font-size:34px;font-weight:bold;">
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>
            @endif

            <div>
                <div style="font-size:32px; font-weight:bold;">{{ $user->nama }}</div>
                <div>Orang Tua</div>
            </div>
        </div>

        <table>
            <tr>
                <td>Identitas Login</td>
                <td><span class="badge">User : Orang Tua</span></td>
            </tr>
            <tr>
                <td>Metode Login</td>
                <td>Login : NIK</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>{{ $user->nik }}</td>
            </tr>
            <tr>
                <td>Username</td>
                <td>{{ $user->username ?? '-' }}</td>
            </tr>
            <tr>
                <td>No HP</td>
                <td>{{ $user->no_hp ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>{{ $user->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <td>Pekerjaan Orang Tua</td>
                <td>{{ $user->pekerjaan_orang_tua ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h2 style="margin-top:0;">Edit Profil</h2>

        <form action="{{ route('orangtua.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="text-align:center; margin-bottom:15px;">
                @if($user->foto_profil)
                    <img src="{{ asset($user->foto_profil) }}" class="profile-photo" alt="Foto Profil">
                @else
                    <div class="profile-photo" style="display:inline-flex;align-items:center;justify-content:center;font-size:34px;font-weight:bold;">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </div>
                @endif
                <br><br>
                <input type="file" name="foto_profil">
            </div>

            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $user->nama) }}">

            <label>Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}">

            <label>NIK</label>
            <input type="text" name="nik" value="{{ old('nik', $user->nik) }}">

            <label>Alamat</label>
            <input type="text" name="alamat" value="{{ old('alamat', $user->alamat) }}">

            <label>No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}">

            <label>Pekerjaan Orang Tua</label>
            <input type="text" name="pekerjaan_orang_tua" value="{{ old('pekerjaan_orang_tua', $user->pekerjaan_orang_tua) }}">

            <button type="submit" class="btn-save">Simpan Perubahan</button>
        </form>
    </div>
</div>
@endsection