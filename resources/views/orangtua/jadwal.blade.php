@extends('orangtua.layout')

@section('title', 'Jadwal & Notifikasi')

@section('content')

<div class="card" style="min-height:520px;">
    <h3>Jadwal Kegiatan</h3>

    @forelse($jadwal as $item)
        <div style="border:1px solid #333; border-radius:8px; padding:10px; margin-bottom:12px; display:flex; gap:14px;">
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
    @empty
        <p>Belum ada jadwal kegiatan.</p>
    @endforelse
</div>

@endsection