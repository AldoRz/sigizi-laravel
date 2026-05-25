@extends('orangtua.layout')

@section('title', 'Dashboard')

@section('content')

@if(isset($anakList) && $anakList->count() > 0)
    <div class="card">
        <h3>Daftar Anak Terdaftar</h3>

        <table>
            <thead>
                <tr>
                    <th>Nama Anak</th>
                    <th>NIK Anak</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Lahir</th>
                    <th>Wilayah</th>
                    <th>Posyandu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($anakList as $dataAnak)
                    <tr>
                        <td><b>{{ $dataAnak->nama_anak }}</b></td>
                        <td>{{ $dataAnak->nik_anak ?? '-' }}</td>
                        <td>{{ $dataAnak->jenis_kelamin }}</td>
                        <td>{{ date('d M Y', strtotime($dataAnak->tanggal_lahir)) }}</td>
                        <td>{{ $dataAnak->wilayah ?? '-' }}</td>
                        <td>{{ $dataAnak->posyandu ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

<div class="green-highlight">
    <h2 style="margin:0 0 6px;">{{ $anak->nama_anak ?? '-' }}</h2>

    <div style="font-size:16px;">
        {{ $anak ? date('d M Y', strtotime($anak->tanggal_lahir)) : '-' }}
        - {{ $anak->jenis_kelamin ?? '-' }}
    </div>

    <div style="margin-top:8px;">
        {{ $anak->alamat ?? '-' }}, {{ $anak->posyandu ?? '-' }}
    </div>

    <div style="margin-top:12px;">
        Status Gizi :
        <span class="badge">{{ $pengukuranTerakhir->status_gizi ?? 'Belum ada' }}</span>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h3>Pengukuran Terakhir</h3>
        <table>
            <tr>
                <td>Berat Badan</td>
                <td>{{ $pengukuranTerakhir->berat_badan ?? '-' }} Kg</td>
            </tr>
            <tr>
                <td>Tinggi Badan</td>
                <td>{{ $pengukuranTerakhir->tinggi_badan ?? '-' }} Cm</td>
            </tr>
            <tr>
                <td>Z-Score TB/U</td>
                <td>{{ $pengukuranTerakhir->z_score ?? '-' }}</td>
            </tr>
            <tr>
                <td>Status Gizi</td>
                <td><span class="badge">{{ $pengukuranTerakhir->status_gizi ?? '-' }}</span></td>
            </tr>
            <tr>
                <td>Catatan Bidan</td>
                <td>{{ $pengukuranTerakhir->catatan ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <div class="card">
        <h3>Jadwal Posyandu Terdekat</h3>

        @if($jadwal)
            <div style="border:1px solid #333; border-radius:10px; padding:10px;">
                <strong>{{ date('d', strtotime($jadwal->tanggal)) }}</strong>
                {{ date('M', strtotime($jadwal->tanggal)) }}
                <br><br>

                <strong>{{ $jadwal->judul }}</strong><br>
                {{ $jadwal->jam }} | {{ $jadwal->tempat }} | {{ $jadwal->bidan }}
                <br><br>

                <i>{{ $jadwal->keterangan }}</i>
            </div>
        @else
            Belum ada jadwal.
        @endif
    </div>
</div>

@endsection