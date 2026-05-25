@extends('orangtua.layout')

@section('title', 'Artikel Gizi')

@section('content')

<div style="margin-bottom:10px;">
    <input type="text" placeholder="Cari Artikel" style="width:100%; padding:7px 12px; border:1px solid #333;">
</div>

<div style="display:grid; grid-template-columns: repeat(2, 1fr); gap:16px;">
    @forelse($artikel as $item)
        <div class="card" style="padding:0; overflow:hidden;">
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

                <p>{{ \Illuminate\Support\Str::limit($item->isi, 160) }}</p>
            </div>
        </div>
    @empty
        <div class="card">
            Belum ada artikel gizi.
        </div>
    @endforelse
</div>

@endsection