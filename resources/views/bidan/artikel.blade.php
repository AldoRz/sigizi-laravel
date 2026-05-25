@extends('bidan.layout')

@section('title', 'Artikel')

@section('content')

@if(session('success'))
    <div class="box" style="background:#dff5e4;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="box" style="background:#ffdede;">
        Data artikel belum lengkap atau format salah.
    </div>
@endif

<div style="display:flex; gap:12px; margin-bottom:10px;">
    <input type="text" placeholder="Cari Artikel" style="flex:1;">
    <button onclick="toggleTambahArtikel()" class="btn-green-full" style="width:auto; padding:7px 20px;">
        + Tulis Artikel
    </button>
</div>

<div class="box" id="formTambahArtikel" style="display:none;">
    <h3>Tambah Artikel Gizi</h3>

    <form action="{{ route('bidan.artikel.simpan') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div>
                <label>Judul Artikel</label>
                <input type="text" name="judul" placeholder="Contoh: Menu MPASI Bergizi untuk Bayi 6-12 Bulan" required>
            </div>

            <div>
                <label>Kategori</label>
                <input type="text" name="kategori" placeholder="Contoh: Gizi">
            </div>

            <div>
                <label>Penulis</label>
                <input type="text" name="penulis" placeholder="Contoh: Bidan Sari">
            </div>

            <div style="grid-column: span 2;">
                <label>Isi Artikel</label>
                <textarea name="isi" rows="5" placeholder="Tulis isi artikel di sini..."></textarea>
            </div>
        </div>

        <button type="submit" class="btn-green-full">Simpan Artikel</button>
    </form>
</div>

<div style="display:grid; grid-template-columns: repeat(2, 1fr); gap:16px;">
    @forelse($artikel as $item)
        <div class="box" style="padding:0; overflow:hidden;">
            <div style="height:105px; background:#8ccf84; display:flex; align-items:center; justify-content:center; font-size:38px; color:#1f5328;">
                ▤
            </div>

            <div style="padding:12px;">
                <span style="background:#76a87a; color:white; padding:3px 9px; border-radius:4px; font-size:12px;">
                    {{ $item->kategori ?? 'Gizi' }}
                </span>

                <h3 style="margin:10px 0 8px;">{{ $item->judul }}</h3>

                <p style="font-size:13px; color:#555;">
                    👤 {{ $item->penulis ?? '-' }}
                </p>

                <p>{{ \Illuminate\Support\Str::limit($item->isi, 130) }}</p>

                <div style="margin-top:12px;">
                    <button onclick="toggleEditArtikel{{ $item->id }}()" class="btn-action">Edit</button>

                    <form action="{{ route('bidan.artikel.hapus', $item->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Hapus artikel ini?')" class="btn-delete">Hapus</button>
                    </form>
                </div>
            </div>
        </div>

        <div id="editArtikel{{ $item->id }}" class="box" style="display:none; grid-column: span 2; background:#f9f9f9;">
            <h3>Edit Artikel</h3>

            <form action="{{ route('bidan.artikel.update', $item->id) }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div>
                        <label>Judul</label>
                        <input type="text" name="judul" value="{{ $item->judul }}" required>
                    </div>

                    <div>
                        <label>Kategori</label>
                        <input type="text" name="kategori" value="{{ $item->kategori }}">
                    </div>

                    <div>
                        <label>Penulis</label>
                        <input type="text" name="penulis" value="{{ $item->penulis }}">
                    </div>

                    <div style="grid-column: span 2;">
                        <label>Isi Artikel</label>
                        <textarea name="isi" rows="5">{{ $item->isi }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn-green-full">Update Artikel</button>
            </form>
        </div>

        <script>
            function toggleEditArtikel{{ $item->id }}() {
                const box = document.getElementById('editArtikel{{ $item->id }}');
                box.style.display = box.style.display === 'none' ? 'block' : 'none';
            }
        </script>
    @empty
        <div class="box">
            Belum ada artikel.
        </div>
    @endforelse
</div>

<script>
    function toggleTambahArtikel() {
        const form = document.getElementById('formTambahArtikel');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
</script>

@endsection