@extends('admin.layout')

@section('title', 'Pelaporan')

@section('content')

<div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom:12px;">
    <button onclick="window.print()" class="btn-small">Cetak / Unduh PDF</button>
</div>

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
        <h3>Presentase Stunting per Wilayah</h3>

        @forelse($rekapWilayah as $item)
            <div class="progress-row">
                <span>{{ $item['wilayah'] }}</span>
                <div class="bar">
                    <div class="fill" style="width: {{ $item['presentase'] }}%;"></div>
                </div>
                <span>{{ $item['stunting'] }}</span>
            </div>
        @empty
            <p>Belum ada data wilayah.</p>
        @endforelse
    </div>

    <div class="box">
        <h3>Rekap per Wilayah</h3>

        <table>
            <thead>
                <tr>
                    <th>Wilayah</th>
                    <th>Total Balita</th>
                    <th>Stunting</th>
                    <th>Presentase</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekapWilayah as $item)
                    <tr>
                        <td>{{ $item['wilayah'] }}</td>
                        <td>{{ $item['total_balita'] }}</td>
                        <td>{{ $item['stunting'] }}</td>
                        <td>{{ $item['presentase'] }}%</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Belum ada data wilayah.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="box">
    <h3>Rekap Lengkap - Semua Pengukuran</h3>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Usia</th>
                <th>Wilayah</th>
                <th>BB (Kg)</th>
                <th>TB (Cm)</th>
                <th>Z-Score TB/U</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>

        <tbody>
            @forelse($semuaPengukuran as $item)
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
                    <td>{{ $anak->wilayah ?? '-' }}</td>
                    <td>{{ $item->berat_badan }}</td>
                    <td>{{ $item->tinggi_badan }}</td>
                    <td>{{ $item->z_score }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $statusText }}</span></td>
                    <td>{{ date('d M Y', strtotime($item->tanggal_pengukuran)) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data pengukuran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection