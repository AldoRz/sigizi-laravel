@extends('bidan.layout')

@section('title', 'Registrasi Anak')

@section('content')

@if(session('success'))
    <div class="box" style="background:#dff5e4;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="box" style="background:#ffdede;">
        Data belum lengkap atau ada format yang salah.
    </div>
@endif

<div class="box">
    <h3>Tambah Data Anak</h3>

    <form action="{{ route('bidan.registrasi-anak.simpan') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div>
                <label>Orang Tua / Ibu</label>
                <select name="user_id" required>
                    <option value="">Pilih Orang Tua</option>
                    @foreach($orangTua as $ortu)
                        <option value="{{ $ortu->id }}">
                            {{ $ortu->nama }} - NIK: {{ $ortu->nik }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Nama Anak</label>
                <input type="text" name="nama_anak" required>
            </div>

            <div>
                <label>NIK Anak</label>
                <input type="text" name="nik_anak">
            </div>

            <div>
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="">Pilih</option>
                    <option value="Laki-laki">Laki - Laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div>
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" required>
            </div>

            <div>
                <label>Nama Ibu</label>
                <input type="text" name="nama_ibu">
            </div>

            <div>
                <label>Wilayah</label>
                <input type="text" name="wilayah" placeholder="Contoh: Teluk Kapuas">
            </div>

            <div>
                <label>Posyandu</label>
                <input type="text" name="posyandu" placeholder="Contoh: Posyandu Melati">
            </div>

            <div style="grid-column: span 2;">
                <label>Alamat</label>
                <input type="text" name="alamat">
            </div>
        </div>

        <button type="submit" class="btn-green-full">Simpan Data Anak</button>
    </form>
</div>

<div class="box">
    <h3>Data Anak Terdaftar</h3>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NIK</th>
                <th>JK</th>
                <th>Tgl Lahir</th>
                <th>Nama Ibu</th>
                <th>Wilayah</th>
                <th>Posyandu</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($anak as $item)
                <tr>
                    <td><b>{{ $item->nama_anak }}</b></td>
                    <td>{{ $item->nik_anak ?? '-' }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ date('d M Y', strtotime($item->tanggal_lahir)) }}</td>
                    <td>{{ $item->nama_ibu ?? '-' }}</td>
                    <td>{{ $item->wilayah ?? '-' }}</td>
                    <td>{{ $item->posyandu ?? '-' }}</td>
                    <td>
                        <button onclick="openEditAnak{{ $item->id }}()" class="btn-action">Edit</button>

                        <form action="{{ route('bidan.registrasi-anak.hapus', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus data anak ini?')" class="btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>

                <tr id="editAnak{{ $item->id }}" style="display:none;">
                    <td colspan="8">
                        <form action="{{ route('bidan.registrasi-anak.update', $item->id) }}" method="POST">
                            @csrf

                            <div class="form-grid">
                                <div>
                                    <label>Orang Tua</label>
                                    <select name="user_id" required>
                                        @foreach($orangTua as $ortu)
                                            <option value="{{ $ortu->id }}" {{ $item->user_id == $ortu->id ? 'selected' : '' }}>
                                                {{ $ortu->nama }} - {{ $ortu->nik }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label>Nama Anak</label>
                                    <input type="text" name="nama_anak" value="{{ $item->nama_anak }}" required>
                                </div>

                                <div>
                                    <label>NIK Anak</label>
                                    <input type="text" name="nik_anak" value="{{ $item->nik_anak }}">
                                </div>

                                <div>
                                    <label>Jenis Kelamin</label>
                                    <select name="jenis_kelamin" required>
                                        <option value="Laki-laki" {{ $item->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki - Laki</option>
                                        <option value="Perempuan" {{ $item->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div>
                                    <label>Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" value="{{ $item->tanggal_lahir }}" required>
                                </div>

                                <div>
                                    <label>Nama Ibu</label>
                                    <input type="text" name="nama_ibu" value="{{ $item->nama_ibu }}">
                                </div>

                                <div>
                                    <label>Wilayah</label>
                                    <input type="text" name="wilayah" value="{{ $item->wilayah }}">
                                </div>

                                <div>
                                    <label>Posyandu</label>
                                    <input type="text" name="posyandu" value="{{ $item->posyandu }}">
                                </div>

                                <div style="grid-column: span 2;">
                                    <label>Alamat</label>
                                    <input type="text" name="alamat" value="{{ $item->alamat }}">
                                </div>
                            </div>

                            <button type="submit" class="btn-green-full">Update Data</button>
                        </form>
                    </td>
                </tr>

                <script>
                    function openEditAnak{{ $item->id }}() {
                        const row = document.getElementById('editAnak{{ $item->id }}');
                        row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
                    }
                </script>
            @empty
                <tr>
                    <td colspan="8">Belum ada data anak.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection