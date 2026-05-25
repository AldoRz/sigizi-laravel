@extends('orangtua.layout')

@section('title', 'Perkembangan Anak')

@section('content')
<div class="grid-2">
    <div class="card">
        <h3>Grafik Berat Badan</h3>
        <canvas id="beratChart" height="140"></canvas>
    </div>

    <div class="card">
        <h3>Grafik Tinggi Badan</h3>
        <canvas id="tinggiChart" height="140"></canvas>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0;">Riwayat Perkembangan - {{ $anak->nama_anak ?? '-' }}</h2>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>BB (Kg)</th>
                <th>TB (Cm)</th>
                <th>LK (Cm)</th>
                <th>LLA (Cm)</th>
                <th>Z TB/U</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat->sortByDesc('tanggal_pengukuran') as $item)
                <tr>
                    <td>{{ date('d M Y', strtotime($item->tanggal_pengukuran)) }}</td>
                    <td>{{ $item->anak->nama_anak ?? '-' }}</td>
                    <td>{{ $item->berat_badan }}</td>
                    <td>{{ $item->tinggi_badan }}</td>
                    <td>{{ $item->lingkar_kepala }}</td>
                    <td>{{ $item->lingkar_lengan }}</td>
                    <td>{{ $item->z_score }}</td>
                    <td><span class="badge">{{ $item->status_gizi }}</span></td>
                    <td>{{ $item->catatan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">Belum ada data perkembangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('extra_js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const labels = @json($labels);
    const beratData = @json($beratData);
    const tinggiData = @json($tinggiData);

    new Chart(document.getElementById('beratChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Berat Badan (Kg)',
                data: beratData,
                borderColor: '#2f6935',
                backgroundColor: '#2f6935',
                tension: 0.3
            }]
        },
        options: {
            responsive: true
        }
    });

    new Chart(document.getElementById('tinggiChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Tinggi Badan (Cm)',
                data: tinggiData,
                borderColor: '#2f6935',
                backgroundColor: '#2f6935',
                tension: 0.3
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
@endsection