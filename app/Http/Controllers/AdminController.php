<?php

namespace App\Http\Controllers;

use App\Models\Anak;
use App\Models\Pengukuran;
use App\Models\User;
use App\Models\JadwalPosyandu;
use App\Models\Artikel;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
{
    $totalBalita = Anak::count();
    $totalPengguna = User::count();

    // Ambil pengukuran terakhir dari setiap anak
    $pengukuranTerakhirSemuaAnak = Pengukuran::with('anak')
        ->orderByDesc('tanggal_pengukuran')
        ->get()
        ->groupBy('anak_id')
        ->map(function ($items) {
            return $items->first();
        })
        ->values();

    // Hitung status berdasarkan z_score, bukan status_gizi lama
    $kasusStunting = $pengukuranTerakhirSemuaAnak->filter(function ($item) {
        return $item->z_score !== null && $item->z_score <= -2;
    })->count();

    $perluPantau = $pengukuranTerakhirSemuaAnak->filter(function ($item) {
        return $item->z_score !== null && $item->z_score > -2 && $item->z_score <= -1;
    })->count();

    $giziBaik = $pengukuranTerakhirSemuaAnak->filter(function ($item) {
        return $item->z_score !== null && $item->z_score > -1;
    })->count();

    $pengukuranTerbaru = Pengukuran::with('anak')
        ->latest('tanggal_pengukuran')
        ->take(10)
        ->get();

    return view('admin.dashboard', compact(
        'totalBalita',
        'totalPengguna',
        'kasusStunting',
        'perluPantau',
        'giziBaik',
        'pengukuranTerbaru'
    ));
}

    // =========================
    // REGISTRASI ANAK
    // =========================

    public function registrasiAnak()
    {
        $anak = Anak::with('user')->latest()->get();
        $orangTua = User::where('role', 'orang_tua')->get();

        return view('admin.registrasi-anak', compact('anak', 'orangTua'));
    }

    public function simpanAnak(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_anak' => 'required|string|max:255',
            'nik_anak' => 'nullable|string|max:50',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string|max:20',
            'nama_ibu' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'wilayah' => 'nullable|string|max:255',
            'posyandu' => 'nullable|string|max:255',
        ]);

        Anak::create([
            'user_id' => $request->user_id,
            'nama_anak' => $request->nama_anak,
            'nik_anak' => $request->nik_anak,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_ibu' => $request->nama_ibu,
            'alamat' => $request->alamat,
            'wilayah' => $request->wilayah,
            'posyandu' => $request->posyandu,
        ]);

        return back()->with('success', 'Data anak berhasil ditambahkan.');
    }

    public function updateAnak(Request $request, $id)
    {
        $anak = Anak::findOrFail($id);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama_anak' => 'required|string|max:255',
            'nik_anak' => 'nullable|string|max:50',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string|max:20',
            'nama_ibu' => 'nullable|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'wilayah' => 'nullable|string|max:255',
            'posyandu' => 'nullable|string|max:255',
        ]);

        $anak->update([
            'user_id' => $request->user_id,
            'nama_anak' => $request->nama_anak,
            'nik_anak' => $request->nik_anak,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nama_ibu' => $request->nama_ibu,
            'alamat' => $request->alamat,
            'wilayah' => $request->wilayah,
            'posyandu' => $request->posyandu,
        ]);

        return back()->with('success', 'Data anak berhasil diperbarui.');
    }

    public function hapusAnak($id)
    {
        $anak = Anak::findOrFail($id);
        $anak->delete();

        return back()->with('success', 'Data anak berhasil dihapus.');
    }

    // =========================
    // PENGUKURAN FISIK
    // =========================

    public function pengukuranFisik()
    {
        $anak = Anak::latest()->get();

        $pengukuran = Pengukuran::with('anak')
            ->latest('tanggal_pengukuran')
            ->get();

        return view('admin.pengukuran-fisik', compact('anak', 'pengukuran'));
    }

    public function simpanPengukuran(Request $request)
    {
        $request->validate([
            'anak_id' => 'required|exists:anak,id',
            'tanggal_pengukuran' => 'required|date',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'lingkar_kepala' => 'nullable|numeric',
            'lingkar_lengan' => 'nullable|numeric',
            'z_score' => 'nullable|numeric',
            'status_gizi' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $statusGizi = 'Normal';

        if ($request->z_score !== null) {
            if ($request->z_score <= -2) {
                $statusGizi = 'Stunting';
            } elseif ($request->z_score > -2 && $request->z_score <= -1) {
                $statusGizi = 'Perlu Pantau';
            } else {
                $statusGizi = 'Normal'; 
            }
        }
        Pengukuran::create([
            'anak_id' => $request->anak_id,
            'tanggal_pengukuran' => $request->tanggal_pengukuran,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_kepala' => $request->lingkar_kepala,
            'lingkar_lengan' => $request->lingkar_lengan,
            'z_score' => $request->z_score,
            'status_gizi' => $statusGizi,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Data pengukuran berhasil ditambahkan.');
    }

    public function updatePengukuran(Request $request, $id)
    {
        $pengukuran = Pengukuran::findOrFail($id);

        $request->validate([
            'anak_id' => 'required|exists:anak,id',
            'tanggal_pengukuran' => 'required|date',
            'berat_badan' => 'required|numeric',
            'tinggi_badan' => 'required|numeric',
            'lingkar_kepala' => 'nullable|numeric',
            'lingkar_lengan' => 'nullable|numeric',
            'z_score' => 'nullable|numeric',
            'status_gizi' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        $statusGizi = 'Normal';

        if ($request->z_score !== null) {
            if ($request->z_score <= -2) {
                $statusGizi = 'Stunting';
            } elseif ($request->z_score > -2 && $request->z_score <= -1) {
                $statusGizi = 'Perlu Pantau';
            } else {
                $statusGizi = 'Normal';
            }
        }
        $pengukuran->update([
            'anak_id' => $request->anak_id,
            'tanggal_pengukuran' => $request->tanggal_pengukuran,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'lingkar_kepala' => $request->lingkar_kepala,
            'lingkar_lengan' => $request->lingkar_lengan,
            'z_score' => $request->z_score,
            'status_gizi' => $statusGizi,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Data pengukuran berhasil diperbarui.');
    }

    public function hapusPengukuran($id)
    {
        $pengukuran = Pengukuran::findOrFail($id);
        $pengukuran->delete();

        return back()->with('success', 'Data pengukuran berhasil dihapus.');
    }

    // =========================
    // HALAMAN LAIN SEMENTARA
    // =========================

    public function deteksiStunting()
{
    $pengukuranTerakhir = Pengukuran::with('anak')
        ->orderByDesc('tanggal_pengukuran')
        ->get()
        ->groupBy('anak_id')
        ->map(function ($items) {
            return $items->first();
        })
        ->values();

    $stunting = $pengukuranTerakhir->filter(function ($item) {
        return $item->z_score !== null && $item->z_score <= -2;
    });

    $perluPantau = $pengukuranTerakhir->filter(function ($item) {
        return $item->z_score !== null && $item->z_score > -2 && $item->z_score <= -1;
    });

    $normal = $pengukuranTerakhir->filter(function ($item) {
        return $item->z_score !== null && $item->z_score > -1;
    });

    return view('admin.deteksi-stunting', compact(
        'pengukuranTerakhir',
        'stunting',
        'perluPantau',
        'normal'
    ));
}

    public function jadwal()
{
    $jadwal = JadwalPosyandu::latest('tanggal')->get();

    return view('admin.jadwal', compact('jadwal'));
}

public function simpanJadwal(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'tanggal' => 'required|date',
        'jam' => 'required|string|max:100',
        'tempat' => 'required|string|max:255',
        'bidan' => 'nullable|string|max:255',
        'keterangan' => 'nullable|string',
    ]);

    JadwalPosyandu::create([
        'judul' => $request->judul,
        'tanggal' => $request->tanggal,
        'jam' => $request->jam,
        'tempat' => $request->tempat,
        'bidan' => $request->bidan,
        'keterangan' => $request->keterangan,
    ]);

    return back()->with('success', 'Jadwal berhasil ditambahkan.');
}

public function updateJadwal(Request $request, $id)
{
    $jadwal = JadwalPosyandu::findOrFail($id);

    $request->validate([
        'judul' => 'required|string|max:255',
        'tanggal' => 'required|date',
        'jam' => 'required|string|max:100',
        'tempat' => 'required|string|max:255',
        'bidan' => 'nullable|string|max:255',
        'keterangan' => 'nullable|string',
    ]);

    $jadwal->update([
        'judul' => $request->judul,
        'tanggal' => $request->tanggal,
        'jam' => $request->jam,
        'tempat' => $request->tempat,
        'bidan' => $request->bidan,
        'keterangan' => $request->keterangan,
    ]);

    return back()->with('success', 'Jadwal berhasil diperbarui.');
}

public function hapusJadwal($id)
{
    JadwalPosyandu::findOrFail($id)->delete();

    return back()->with('success', 'Jadwal berhasil dihapus.');
}

    public function artikel()
{
    $artikel = Artikel::latest()->get();

    return view('admin.artikel', compact('artikel'));
}

public function simpanArtikel(Request $request)
{
    $request->validate([
        'judul' => 'required|string|max:255',
        'kategori' => 'nullable|string|max:100',
        'isi' => 'nullable|string',
        'penulis' => 'nullable|string|max:255',
    ]);

    Artikel::create([
        'judul' => $request->judul,
        'kategori' => $request->kategori,
        'isi' => $request->isi,
        'penulis' => $request->penulis,
    ]);

    return back()->with('success', 'Artikel berhasil ditambahkan.');
}

public function updateArtikel(Request $request, $id)
{
    $artikel = Artikel::findOrFail($id);

    $request->validate([
        'judul' => 'required|string|max:255',
        'kategori' => 'nullable|string|max:100',
        'isi' => 'nullable|string',
        'penulis' => 'nullable|string|max:255',
    ]);

    $artikel->update([
        'judul' => $request->judul,
        'kategori' => $request->kategori,
        'isi' => $request->isi,
        'penulis' => $request->penulis,
    ]);

    return back()->with('success', 'Artikel berhasil diperbarui.');
}

public function hapusArtikel($id)
{
    Artikel::findOrFail($id)->delete();

    return back()->with('success', 'Artikel berhasil dihapus.');
}

    public function pelaporan()
{
    $totalBalita = Anak::count();

    $pengukuranTerakhir = Pengukuran::with('anak')
        ->orderByDesc('tanggal_pengukuran')
        ->get()
        ->groupBy('anak_id')
        ->map(function ($items) {
            return $items->first();
        })
        ->values();

    $kasusStunting = $pengukuranTerakhir->filter(function ($item) {
        return $item->z_score !== null && $item->z_score <= -2;
    })->count();

    $perluPantau = $pengukuranTerakhir->filter(function ($item) {
        return $item->z_score !== null && $item->z_score > -2 && $item->z_score <= -1;
    })->count();

    $giziBaik = $pengukuranTerakhir->filter(function ($item) {
        return $item->z_score !== null && $item->z_score > -1;
    })->count();

    $rekapWilayah = Anak::select('wilayah')
        ->whereNotNull('wilayah')
        ->get()
        ->groupBy('wilayah')
        ->map(function ($items, $wilayah) use ($pengukuranTerakhir) {
            $anakIds = $items->pluck('id');

            $total = $items->count();

            $stunting = $pengukuranTerakhir->filter(function ($ukur) use ($anakIds) {
                return $anakIds->contains($ukur->anak_id)
                    && $ukur->z_score !== null
                    && $ukur->z_score <= -2;
            })->count();

            $presentase = $total > 0 ? round(($stunting / $total) * 100) : 0;

            return [
                'wilayah' => $wilayah,
                'total_balita' => $total,
                'stunting' => $stunting,
                'presentase' => $presentase,
            ];
        })
        ->values();

    $semuaPengukuran = Pengukuran::with('anak')
        ->latest('tanggal_pengukuran')
        ->get();

    return view('admin.pelaporan', compact(
        'totalBalita',
        'kasusStunting',
        'perluPantau',
        'giziBaik',
        'rekapWilayah',
        'semuaPengukuran'
    ));
}

    public function manajemenPengguna()
{
    $pengguna = User::latest()->get();

    return view('admin.manajemen-pengguna', compact('pengguna'));
}

public function simpanPengguna(Request $request)
{
    $request->validate([
        'nama' => 'required|string|max:255',
        'username' => 'nullable|string|max:255|unique:users,username',
        'nik' => 'nullable|string|max:50|unique:users,nik',
        'nip' => 'nullable|string|max:50|unique:users,nip',
        'password' => 'required|string|min:6',
        'role' => 'required|in:admin,bidan,orang_tua',
        'alamat' => 'nullable|string|max:255',
        'no_hp' => 'nullable|string|max:30',
        'pekerjaan_orang_tua' => 'nullable|string|max:255',
    ]);

    if ($request->role === 'admin' && !$request->username) {
        return back()->withErrors(['username' => 'Admin wajib memakai username.']);
    }

    if ($request->role === 'bidan' && !$request->nip) {
        return back()->withErrors(['nip' => 'Bidan wajib memakai NIP.']);
    }

    if ($request->role === 'orang_tua' && !$request->nik) {
        return back()->withErrors(['nik' => 'Orang tua wajib memakai NIK.']);
    }

    User::create([
        'nama' => $request->nama,
        'username' => $request->username,
        'nik' => $request->nik,
        'nip' => $request->nip,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        'pekerjaan_orang_tua' => $request->pekerjaan_orang_tua,
    ]);

    return back()->with('success', 'Pengguna berhasil ditambahkan.');
}

public function updatePengguna(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'nama' => 'required|string|max:255',
        'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
        'nik' => 'nullable|string|max:50|unique:users,nik,' . $user->id,
        'nip' => 'nullable|string|max:50|unique:users,nip,' . $user->id,
        'password' => 'nullable|string|min:6',
        'role' => 'required|in:admin,bidan,orang_tua',
        'alamat' => 'nullable|string|max:255',
        'no_hp' => 'nullable|string|max:30',
        'pekerjaan_orang_tua' => 'nullable|string|max:255',
    ]);

    if ($request->role === 'admin' && !$request->username) {
        return back()->withErrors(['username' => 'Admin wajib memakai username.']);
    }

    if ($request->role === 'bidan' && !$request->nip) {
        return back()->withErrors(['nip' => 'Bidan wajib memakai NIP.']);
    }

    if ($request->role === 'orang_tua' && !$request->nik) {
        return back()->withErrors(['nik' => 'Orang tua wajib memakai NIK.']);
    }

    $data = [
        'nama' => $request->nama,
        'username' => $request->username,
        'nik' => $request->nik,
        'nip' => $request->nip,
        'role' => $request->role,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        'pekerjaan_orang_tua' => $request->pekerjaan_orang_tua,
    ];

    if ($request->password) {
        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    return back()->with('success', 'Pengguna berhasil diperbarui.');
}

public function hapusPengguna($id)
{
    $user = User::findOrFail($id);

    if (auth()->id() === $user->id) {
        return back()->withErrors(['hapus' => 'Akun yang sedang login tidak boleh dihapus.']);
    }

    $user->delete();

    return back()->with('success', 'Pengguna berhasil dihapus.');
}

    public function profil()
{
    $user = auth()->user();

    return view('admin.profil', compact('user'));
}

public function updateProfil(Request $request)
{
    $user = auth()->user();

    $request->validate([
        'nama' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users,username,' . $user->id,
        'password' => 'nullable|string|min:6|confirmed',
        'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $data = [
        'nama' => $request->nama,
        'username' => $request->username,
    ];

    if ($request->password) {
        $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
    }

    if ($request->hasFile('foto_profil')) {
        $filename = time() . '_' . $request->file('foto_profil')->getClientOriginalName();
        $request->file('foto_profil')->move(public_path('uploads/profil'), $filename);
        $data['foto_profil'] = 'uploads/profil/' . $filename;
    }

    $user->update($data);

    return back()->with('success', 'Profil berhasil diperbarui.');
}
    
}