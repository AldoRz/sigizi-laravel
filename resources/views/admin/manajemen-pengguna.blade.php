@extends('admin.layout')

@section('title', 'Manajemen Pengguna')

@section('content')

@if(session('success'))
    <div class="box" style="background:#dff5e4;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="box" style="background:#ffdede;">
        Data pengguna belum lengkap atau ada data yang sudah dipakai.
    </div>
@endif

<div style="display:flex; justify-content:flex-end; margin-bottom:10px;">
    <button onclick="toggleTambahPengguna()" class="btn-green-full" style="width:auto; padding:7px 20px;">
        + Tambah Pengguna
    </button>
</div>

<div class="box" id="formTambahPengguna" style="display:none;">
    <h3>Tambah Pengguna</h3>

    <form action="{{ route('admin.manajemen-pengguna.simpan') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div>
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required>
            </div>

            <div>
                <label>Role</label>
                <select name="role" required>
                    <option value="">Pilih Role</option>
                    <option value="admin">Admin</option>
                    <option value="bidan">Bidan</option>
                    <option value="orang_tua">Orang Tua</option>
                </select>
            </div>

            <div>
                <label>Username</label>
                <input type="text" name="username" placeholder="Wajib untuk admin">
            </div>

            <div>
                <label>NIP</label>
                <input type="text" name="nip" placeholder="Wajib untuk bidan">
            </div>

            <div>
                <label>NIK</label>
                <input type="text" name="nik" placeholder="Wajib untuk orang tua">
            </div>

            <div>
                <label>Password</label>
                <input type="password" name="password" required>
            </div>

            <div>
                <label>No HP</label>
                <input type="text" name="no_hp">
            </div>

            <div>
                <label>Pekerjaan Orang Tua</label>
                <input type="text" name="pekerjaan_orang_tua">
            </div>

            <div style="grid-column: span 2;">
                <label>Alamat</label>
                <input type="text" name="alamat">
            </div>
        </div>

        <button type="submit" class="btn-green-full">Simpan Pengguna</button>
    </form>
</div>

<div class="box">
    <h3>Data Pengguna</h3>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Role</th>
                <th>Username</th>
                <th>NIK</th>
                <th>NIP</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pengguna as $item)
                <tr>
                    <td><b>{{ $item->nama }}</b></td>
                    <td>
                        @if($item->role === 'admin')
                            <span class="badge badge-normal">Admin</span>
                        @elseif($item->role === 'bidan')
                            <span class="badge badge-pantau">Bidan</span>
                        @else
                            <span class="badge badge-normal">Orang Tua</span>
                        @endif
                    </td>
                    <td>{{ $item->username ?? '-' }}</td>
                    <td>{{ $item->nik ?? '-' }}</td>
                    <td>{{ $item->nip ?? '-' }}</td>
                    <td>{{ $item->no_hp ?? '-' }}</td>
                    <td>
                        <button onclick="toggleEditPengguna{{ $item->id }}()" class="btn-action">Edit</button>

                        @if(auth()->id() !== $item->id)
                            <form action="{{ route('admin.manajemen-pengguna.hapus', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Hapus pengguna ini?')" class="btn-delete">Hapus</button>
                            </form>
                        @else
                            <span style="font-size:12px;">Akun aktif</span>
                        @endif
                    </td>
                </tr>

                <tr id="editPengguna{{ $item->id }}" style="display:none;">
                    <td colspan="7">
                        <form action="{{ route('admin.manajemen-pengguna.update', $item->id) }}" method="POST">
                            @csrf

                            <div class="form-grid">
                                <div>
                                    <label>Nama Lengkap</label>
                                    <input type="text" name="nama" value="{{ $item->nama }}" required>
                                </div>

                                <div>
                                    <label>Role</label>
                                    <select name="role" required>
                                        <option value="admin" {{ $item->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="bidan" {{ $item->role === 'bidan' ? 'selected' : '' }}>Bidan</option>
                                        <option value="orang_tua" {{ $item->role === 'orang_tua' ? 'selected' : '' }}>Orang Tua</option>
                                    </select>
                                </div>

                                <div>
                                    <label>Username</label>
                                    <input type="text" name="username" value="{{ $item->username }}">
                                </div>

                                <div>
                                    <label>NIP</label>
                                    <input type="text" name="nip" value="{{ $item->nip }}">
                                </div>

                                <div>
                                    <label>NIK</label>
                                    <input type="text" name="nik" value="{{ $item->nik }}">
                                </div>

                                <div>
                                    <label>Password Baru</label>
                                    <input type="password" name="password" placeholder="Kosongkan jika tidak diganti">
                                </div>

                                <div>
                                    <label>No HP</label>
                                    <input type="text" name="no_hp" value="{{ $item->no_hp }}">
                                </div>

                                <div>
                                    <label>Pekerjaan Orang Tua</label>
                                    <input type="text" name="pekerjaan_orang_tua" value="{{ $item->pekerjaan_orang_tua }}">
                                </div>

                                <div style="grid-column: span 2;">
                                    <label>Alamat</label>
                                    <input type="text" name="alamat" value="{{ $item->alamat }}">
                                </div>
                            </div>

                            <button type="submit" class="btn-green-full">Update Pengguna</button>
                        </form>
                    </td>
                </tr>

                <script>
                    function toggleEditPengguna{{ $item->id }}() {
                        const row = document.getElementById('editPengguna{{ $item->id }}');
                        row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
                    }
                </script>
            @empty
                <tr>
                    <td colspan="7">Belum ada pengguna.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
    function toggleTambahPengguna() {
        const form = document.getElementById('formTambahPengguna');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
</script>

@endsection