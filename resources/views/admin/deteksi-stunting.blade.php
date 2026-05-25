@extends('admin.layout')

@section('title', 'Deteksi Stunting')

@section('content')

<div class="stats-grid" style="grid-template-columns: repeat(3, 1fr);">
    <div class="stat-card" style="background:#ffb3b3;">
        <p style="color:#e53935; font-weight:bold;">Stunting</p>
        <h2>{{ $stunting->count() }}</h2>
        <p style="color:#e53935;">Z-Score TB/U <= -2 SD</p>
    </div>

    <div class="stat-card" style="background:#fff29a;">
        <p style="color:#d98c00; font-weight:bold;">Perlu di Pantau</p>
        <h2>{{ $perluPantau->count() }}</h2>
        <p style="color:#d98c00;">Z-Score TB/U -2 SD sampai -1 SD</p>
    </div>

    <div class="stat-card" style="background:#e0f3dd;">
        <p style="color:#59b96b; font-weight:bold;">Normal</p>
        <h2>{{ $normal->count() }}</h2>
        <p style="color:#59b96b;">Z-Score TB/U > -1 SD</p>
    </div>
</div>

<div class="box" style="min-height:50px;"></div>

<div class="box">
    <div style="display:flex; gap:35px; margin-bottom:12px;">
        <h3 style="margin:0; color:#111;">Stunting</h3>
        <h3 style="margin:0; color:#111;">Perlu Pantau</h3>
        <h3 style="margin:0; color:#111;">Normal</h3>
    </div>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Usia</th>
                <th>JK</th>
                <th>TB (Cm)</th>
                <th>Z-Score TB/U</th>
                <th>Status</th>
                <th>Wilayah</th>
                <th>Ukur Terakhir</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pengukuranTerakhir as $item)
                @php
                    $anak = $item->anak;
                    $usiaBulan = $anak ? \Carbon\Carbon::parse($anak->tanggal_lahir)->diffInMonths(\Carbon\Carbon::parse($item->tanggal_pengukuran)) : 0;

                    if ($item->z_score === null) {
                        $statusText = 'Belum Dinilai';
                        $badgeClass = '';
                    } elseif ($item->z_score <= -2) {
                        $statusText = 'Stunting';
                        $badgeClass = 'badge-stunting';
                    } elseif ($item->z_score > -2 && $item->z_score <= -1) {
                        $statusText = 'Perlu Pantau';
                        $badgeClass = 'badge-pantau';
                    } else {
                        $statusText = 'Normal';
                        $badgeClass = 'badge-normal';
                    }
                @endphp

                <tr>
                    <td><b>{{ $anak->nama_anak ?? '-' }}</b></td>
                    <td>{{ $usiaBulan }}bln</td>
                    <td>{{ $anak->jenis_kelamin ?? '-' }}</td>
                    <td>{{ $item->tinggi_badan }}</td>
                    <td>{{ $item->z_score ?? '-' }}</td>
                    <td>
                        @if($badgeClass)
                            <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                        @else
                            {{ $statusText }}
                        @endif
                    </td>
                    <td>{{ $anak->wilayah ?? '-' }}</td>
                    <td>{{ date('d M Y', strtotime($item->tanggal_pengukuran)) }}</td>
                    <td>👁</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data pengukuran untuk deteksi stunting.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection