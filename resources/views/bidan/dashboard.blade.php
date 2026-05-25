@extends('bidan.layout')

@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang kembali')

@section('content')

@php
    $totalStatus = $kasusStunting + $perluPantau + $giziBaik;

    $persenNormal = $totalStatus > 0 ? round(($giziBaik / $totalStatus) * 100) : 0;
    $persenPantau = $totalStatus > 0 ? round(($perluPantau / $totalStatus) * 100) : 0;
    $persenStunting = $totalStatus > 0 ? round(($kasusStunting / $totalStatus) * 100) : 0;
@endphp

<div class="stats-grid">
    <div class="stat-card">
        <h2>{{ $totalBalita }}</h2>
        <p>Total Balita Terdaftar</p>
    </div>

    <div class="stat-card">
        <h2>{{ $kasusStunting }}</h2>
        <p>Kasus Stunting Aktif</p>
    </div>

    <div class="stat-card">
        <h2>{{ $perluPantau }}</h2>
        <p>Berisiko Stunting</p>
    </div>

    <div class="stat-card">
        <h2>{{ $giziBaik }}</h2>
        <p>Gizi Baik</p>
    </div>
</div>

<div class="grid-2">
    <div class="box">
        <h3>Sebaran Stunting per Wilayah</h3>

        <div class="progress-row">
            <span>Mekar Sari</span>
            <div class="bar">
                <div class="fill" style="width: 0%;"></div>
            </div>
            <span>0</span>
        </div>

        <div class="progress-row">
            <span>Limbung</span>
            <div class="bar">
                <div class="fill" style="width: 0%;"></div>
            </div>
            <span>0</span>
        </div>

        <div class="progress-row">
            <span>Madu Sari</span>
            <div class="bar">
                <div class="fill" style="width: 0%;"></div>
            </div>
            <span>0</span>
        </div>

        <div class="progress-row">
            <span>Teluk Kapuas</span>
            <div class="bar">
                <div class="fill" style="width: {{ $kasusStunting > 0 ? 60 : 0 }}%;"></div>
            </div>
            <span>{{ $kasusStunting }}</span>
        </div>
    </div>

    <div class="box">
        <h3>Status Gizi (Terakhir Diukur)</h3>

        <div class="status-row">
            <span>
                <span class="color-box" style="background:#5b8e5f;"></span>
                Normal
            </span>
            <div class="bar">
                <div class="fill" style="width: {{ $persenNormal }}%; background:#9dcc9f;"></div>
            </div>
            <span>{{ $persenNormal }}%</span>
        </div>

        <div class="status-row">
            <span>
                <span class="color-box" style="background:#f0a13a;"></span>
                Perlu Pantau
            </span>
            <div class="bar">
                <div class="fill" style="width: {{ $persenPantau }}%; background:#e5bc7b;"></div>
            </div>
            <span>{{ $persenPantau }}%</span>
        </div>

        <div class="status-row">
            <span>
                <span class="color-box" style="background:#ef3b32;"></span>
                Stunting
            </span>
            <div class="bar">
                <div class="fill" style="width: {{ $persenStunting }}%; background:#ed7474;"></div>
            </div>
            <span>{{ $persenStunting }}%</span>
        </div>
    </div>
</div>

<div class="box">
    <h3>Pengukuran Terbaru</h3>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Usia</th>
                <th>BB (Kg)</th>
                <th>TB(Cm)</th>
                <th>Z-Score TB/U</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pengukuranTerbaru as $item)
                @php
                    $anak = $item->anak;

                    $usiaBulan = $anak
                        ? \Carbon\Carbon::parse($anak->tanggal_lahir)->diffInMonths(\Carbon\Carbon::parse($item->tanggal_pengukuran))
                        : 0;

                    if ($item->z_score !== null && $item->z_score <= -2) {
                        $statusText = 'Stunting';
                        $badgeClass = 'badge-stunting';
                    } elseif ($item->z_score !== null && $item->z_score > -2 && $item->z_score <= -1) {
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
                    <td>{{ $item->berat_badan }}</td>
                    <td>{{ $item->tinggi_badan }}</td>
                    <td>{{ $item->z_score }}</td>
                    <td>
                        <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                    </td>
                    <td>{{ date('d M Y', strtotime($item->tanggal_pengukuran)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data pengukuran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection