@extends('admin.layout')

@section('title', 'Profil')

@section('content')

@if(session('success'))
    <div class="box" style="background:#dff5e4;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="box" style="background:#ffdede;">
        <b>Terjadi kesalahan:</b>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid-2">
    <div class="box" style="min-height:310px;">
        <h3>Informasi Akun</h3>

        <div style="display:flex; align-items:center; gap:18px; margin-top:28px;">
            @if($user->foto_profil)
                <img src="{{ asset($user->foto_profil) }}" style="width:82px; height:82px; border-radius:50%; object-fit:cover;">
            @else
                <div style="width:82px; height:82px; border-radius:50%; background:#63c486; display:flex; align-items:center; justify-content:center; font-size:36px; font-weight:bold;">
                    {{ strtoupper(substr($user->nama, 0, 1)) }}
                </div>
            @endif

            <div>
                <h2 style="margin:0;">{{ $user->nama }}</h2>
                <p style="margin:4px 0;">Administrator</p>
            </div>
        </div>

        <table style="margin-top:25px;">
            <tr>
                <td>Identitas Login</td>
                <td><span class="badge badge-normal">User : Admin</span></td>
            </tr>
            <tr>
                <td>Metode Login</td>
                <td>Login : Username + Password</td>
            </tr>
            <tr>
                <td>Username</td>
                <td>{{ $user->username }}</td>
            </tr>
        </table>
    </div>

    <div class="box">
        <h3>Edit Profil</h3>

        <form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="text-align:center; margin-bottom:14px;">
                @if($user->foto_profil)
                    <img src="{{ asset($user->foto_profil) }}" style="width:82px; height:82px; border-radius:50%; object-fit:cover;">
                @else
                    <div style="width:82px; height:82px; border-radius:50%; background:#63c486; display:inline-flex; align-items:center; justify-content:center; font-size:36px; font-weight:bold;">
                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                    </div>
                @endif

                <br><br>
                <input type="file" name="foto_profil">
            </div>

            <label>Nama Lengkap</label>
            <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required>

            <label>Username</label>
            <input type="text" name="username" value="{{ old('username', $user->username) }}" required>

            <label>Ubah Password</label>
            <input type="password" name="password" placeholder="Kosongkan jika tidak diganti">

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" placeholder="Ulangi password baru">

            <button type="submit" class="btn-green-full">Simpan Perubahan</button>
        </form>
    </div>
</div>

@endsection