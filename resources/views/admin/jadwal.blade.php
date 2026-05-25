@extends('admin.layout')

@section('title', 'Jadwal dan Notifikasi')

@section('content')

@if(session('success'))
    <div class="box" style="background:#dff5e4;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="box" style="background:#ffdede;">
        Data jadwal belum lengkap atau format salah.
    </div>
@endif

<div style="display:flex; justify-content:flex-end; margin-bottom:10px;">
    <button onclick="toggleTambahJadwal()" class="btn-green-full" style="width:auto; padding:7px 20px;">
        + Tambah Jadwal
    </button>
</div>

<div class="box" id="formTambahJadwal" style="display:none;">
    <h3>Tambah Jadwal Kegiatan</h3>

    <form action="{{ route('admin.jadwal.simpan') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div>
                <label>Judul Kegiatan</label>
                <input type="text" name="judul" placeholder="Contoh: Posyandu Rutin - Posyandu Melati" required>
            </div>

            <div>
                <label>Tanggal</label>
                <input type="date" name="tanggal" required>
            </div>

            <div>
                <label>Jam</label>
                <input type="text" name="jam" placeholder="Contoh: 08:00 - 11:00" required>
            </div>

            <div>
                <label>Tempat</label>
                <input type="text" name="tempat" placeholder="Contoh: Posyandu Melati" required>
            </div>

            <div>
                <label>Bidan</label>
                <input type="text" name="bidan" placeholder="Contoh: Bidan Sari">
            </div>

            <div>
                <label>Keterangan</label>
                <input type="text" name="keterangan" placeholder="Contoh: Penimbangan, Imunisasi">
            </div>
        </div>

        <button type="submit" class="btn-green-full">Simpan Jadwal</button>
    </form>
</div>

<div class="box" style="min-height:520px;">
    <h3>Jadwal Kegiatan</h3>

    @forelse($jadwal as $item)
        <div style="border:1px solid #333; border-radius:8px; padding:10px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:flex-start;">
            <div style="display:flex; gap:14px;">
                <div style="background:#1f5328; color:white; padding:10px 14px; border-radius:4px; text-align:center;">
                    <strong>{{ date('d', strtotime($item->tanggal)) }}</strong><br>
                    {{ date('M', strtotime($item->tanggal)) }}
                </div>

                <div>
                    <b>{{ $item->judul }}</b><br>
                    {{ $item->jam }} | {{ $item->tempat }} | {{ $item->bidan ?? '-' }}<br>
                    <i>{{ $item->keterangan ?? '-' }}</i>
                </div>
            </div>

            <div>
                <button onclick="toggleEditJadwal{{ $item->id }}()" class="btn-action">Edit</button>

                <form action="{{ route('admin.jadwal.hapus', $item->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus jadwal ini?')" class="btn-delete">Hapus</button>
                </form>
            </div>
        </div>

        <div id="editJadwal{{ $item->id }}" class="box" style="display:none; background:#f9f9f9;">
            <h3>Edit Jadwal</h3>

            <form action="{{ route('admin.jadwal.update', $item->id) }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div>
                        <label>Judul</label>
                        <input type="text" name="judul" value="{{ $item->judul }}" required>
                    </div>

                    <div>
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" value="{{ $item->tanggal }}" required>
                    </div>

                    <div>
                        <label>Jam</label>
                        <input type="text" name="jam" value="{{ $item->jam }}" required>
                    </div>

                    <div>
                        <label>Tempat</label>
                        <input type="text" name="tempat" value="{{ $item->tempat }}" required>
                    </div>

                    <div>
                        <label>Bidan</label>
                        <input type="text" name="bidan" value="{{ $item->bidan }}">
                    </div>

                    <div>
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" value="{{ $item->keterangan }}">
                    </div>
                </div>

                <button type="submit" class="btn-green-full">Update Jadwal</button>
            </form>
        </div>

        <script>
            function toggleEditJadwal{{ $item->id }}() {
                const box = document.getElementById('editJadwal{{ $item->id }}');
                box.style.display = box.style.display === 'none' ? 'block' : 'none';
            }
        </script>
    @empty
        <p>Belum ada jadwal kegiatan.</p>
    @endforelse
</div>

<script>
    function toggleTambahJadwal() {
        const form = document.getElementById('formTambahJadwal');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
</script>

@endsection