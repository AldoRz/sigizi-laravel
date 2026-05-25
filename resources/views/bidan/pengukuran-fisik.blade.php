@extends('bidan.layout')

@section('title', 'Pengukuran Anak')

@section('content')

@if(session('success'))
    <div class="box" style="background:#dff5e4;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="box" style="background:#ffdede;">
        Data pengukuran belum lengkap atau format salah.
    </div>
@endif

<div class="box">
    <h3>Tambah Pengukuran Fisik</h3>

    <form action="{{ route('bidan.pengukuran-fisik.simpan') }}" method="POST">
        @csrf

        <div class="form-grid">
            <div>
                <label>Nama Anak</label>
                <select name="anak_id" required>
                    <option value="">Pilih Anak</option>
                    @foreach($anak as $item)
                        <option value="{{ $item->id }}">
                            {{ $item->nama_anak }} - {{ $item->posyandu }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Tanggal Pengukuran</label>
                <input type="date" name="tanggal_pengukuran" required>
            </div>

            <div>
                <label>Berat Badan (Kg)</label>
                <input type="number" step="0.01" name="berat_badan" required>
            </div>

            <div>
                <label>Tinggi Badan (Cm)</label>
                <input type="number" step="0.01" name="tinggi_badan" required>
            </div>

            <div>
                <label>Lingkar Kepala (Cm)</label>
                <input type="number" step="0.01" name="lingkar_kepala">
            </div>

            <div>
                <label>Lingkar Lengan (Cm)</label>
                <input type="number" step="0.01" name="lingkar_lengan">
            </div>

            <div>
                <label>Z-Score TB/U</label>
                <input type="number" step="0.01" name="z_score">
            </div>


            <div style="grid-column: span 2;">
                <label>Catatan</label>
                <input type="text" name="catatan" placeholder="Contoh: Tumbuh Baik">
            </div>
        </div>

        <button type="submit" class="btn-green-full">Simpan Pengukuran</button>
    </form>
</div>

<div class="box">
    <h3>Pengukuran Terbaru</h3>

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
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($pengukuran as $item)
                <tr>
                    <td>{{ date('d M Y', strtotime($item->tanggal_pengukuran)) }}</td>
                    <td><b>{{ $item->anak->nama_anak ?? '-' }}</b></td>
                    <td>{{ $item->berat_badan }}</td>
                    <td>{{ $item->tinggi_badan }}</td>
                    <td>{{ $item->lingkar_kepala }}</td>
                    <td>{{ $item->lingkar_lengan }}</td>
                    <td>{{ $item->z_score }}</td>
                    <td>
    @php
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

    <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
</td>
                    <td>{{ $item->catatan }}</td>
                    <td>
                        <button onclick="openEditPengukuran{{ $item->id }}()" class="btn-action">Edit</button>

                        <form action="{{ route('bidan.pengukuran-fisik.hapus', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Hapus data pengukuran ini?')" class="btn-delete">Hapus</button>
                        </form>
                    </td>
                </tr>

                <tr id="editPengukuran{{ $item->id }}" style="display:none;">
                    <td colspan="10">
                        <form action="{{ route('bidan.pengukuran-fisik.update', $item->id) }}" method="POST">
                            @csrf

                            <div class="form-grid">
                                <div>
                                    <label>Nama Anak</label>
                                    <select name="anak_id" required>
                                        @foreach($anak as $dataAnak)
                                            <option value="{{ $dataAnak->id }}" {{ $item->anak_id == $dataAnak->id ? 'selected' : '' }}>
                                                {{ $dataAnak->nama_anak }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label>Tanggal Pengukuran</label>
                                    <input type="date" name="tanggal_pengukuran" value="{{ $item->tanggal_pengukuran }}" required>
                                </div>

                                <div>
                                    <label>BB (Kg)</label>
                                    <input type="number" step="0.01" name="berat_badan" value="{{ $item->berat_badan }}" required>
                                </div>

                                <div>
                                    <label>TB (Cm)</label>
                                    <input type="number" step="0.01" name="tinggi_badan" value="{{ $item->tinggi_badan }}" required>
                                </div>

                                <div>
                                    <label>LK (Cm)</label>
                                    <input type="number" step="0.01" name="lingkar_kepala" value="{{ $item->lingkar_kepala }}">
                                </div>

                                <div>
                                    <label>LLA (Cm)</label>
                                    <input type="number" step="0.01" name="lingkar_lengan" value="{{ $item->lingkar_lengan }}">
                                </div>

                                <div>
                                    <label>Z TB/U</label>
                                    <input type="number" step="0.01" name="z_score" value="{{ $item->z_score }}">
                                </div>

                                <div>
                                    <label>Status</label>
                                    <select name="status_gizi" required>
                                        <option value="Normal" {{ $item->status_gizi == 'Normal' ? 'selected' : '' }}>Normal</option>
                                        <option value="Perlu Pantau" {{ $item->status_gizi == 'Perlu Pantau' ? 'selected' : '' }}>Perlu Pantau</option>
                                        <option value="Stunting" {{ $item->status_gizi == 'Stunting' ? 'selected' : '' }}>Stunting</option>
                                    </select>
                                </div>

                                <div style="grid-column: span 2;">
                                    <label>Catatan</label>
                                    <input type="text" name="catatan" value="{{ $item->catatan }}">
                                </div>
                            </div>

                            <button type="submit" class="btn-green-full">Update Pengukuran</button>
                        </form>
                    </td>
                </tr>

                <script>
                    function openEditPengukuran{{ $item->id }}() {
                        const row = document.getElementById('editPengukuran{{ $item->id }}');
                        row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
                    }
                </script>
            @empty
                <tr>
                    <td colspan="10">Belum ada data pengukuran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection