<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\JadwalPosyandu;
use App\Models\Pengukuran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrangTuaController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Ambil semua anak milik orang tua ini
        $anakList = $user->anak()
            ->with(['pengukuran' => function ($query) {
                $query->latest('tanggal_pengukuran');
            }])
            ->latest()
            ->get();

        // Anak terbaru yang ditampilkan utama
        $anak = $anakList->first();

        $pengukuranTerakhir = null;

        if ($anak) {
            $pengukuranTerakhir = $anak->pengukuran()
                ->latest('tanggal_pengukuran')
                ->first();
        }

        $jadwal = JadwalPosyandu::latest('tanggal')->first();

        return view('orangtua.dashboard', compact(
            'user',
            'anak',
            'anakList',
            'pengukuranTerakhir',
            'jadwal'
        ));
    }

    public function perkembangan()
    {
        $user = Auth::user();

        // Ambil semua anak milik orang tua ini
        $anakList = $user->anak()->latest()->get();

        $anakIds = $anakList->pluck('id');

        // Ambil semua riwayat pengukuran dari semua anak milik orang tua
        $riwayat = Pengukuran::with('anak')
            ->whereIn('anak_id', $anakIds)
            ->orderBy('tanggal_pengukuran', 'asc')
            ->get();

        $labels = $riwayat->map(function ($item) {
            return date('d M', strtotime($item->tanggal_pengukuran));
        })->values();

        $beratData = $riwayat->pluck('berat_badan')->values();
        $tinggiData = $riwayat->pluck('tinggi_badan')->values();

        $anak = $anakList->first();

        return view('orangtua.perkembangan', compact(
            'user',
            'anak',
            'anakList',
            'riwayat',
            'labels',
            'beratData',
            'tinggiData'
        ));
    }

    public function artikel()
    {
        $user = Auth::user();
        $artikel = Artikel::latest()->get();

        return view('orangtua.artikel', compact('user', 'artikel'));
    }

    public function jadwal()
    {
        $user = Auth::user();
        $jadwal = JadwalPosyandu::latest('tanggal')->get();

        return view('orangtua.jadwal', compact('user', 'jadwal'));
    }

    public function profil()
    {
        $user = Auth::user();

        return view('orangtua.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'nik' => 'required|string|max:50|unique:users,nik,' . $user->id,
            'alamat' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:30',
            'pekerjaan_orang_tua' => 'nullable|string|max:255',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'nik' => $request->nik,
            'alamat' => $request->alamat,
            'no_hp' => $request->no_hp,
            'pekerjaan_orang_tua' => $request->pekerjaan_orang_tua,
        ];

        if ($request->hasFile('foto_profil')) {
            $filename = time() . '_' . $request->file('foto_profil')->getClientOriginalName();
            $request->file('foto_profil')->move(public_path('uploads/profil'), $filename);
            $data['foto_profil'] = 'uploads/profil/' . $filename;
        }

        $user->update($data);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}