<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Anak;
use App\Models\Pengukuran;
use App\Models\Artikel;
use App\Models\JadwalPosyandu;
use Illuminate\Support\Facades\Hash;

class OrangTuaSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
    ['username' => 'admin'],
    [
        'nama' => 'Admin Puskesmas',
        'nik' => null,
        'nip' => null,
        'password' => Hash::make('123456'),
        'role' => 'admin',
    ]
);

User::updateOrCreate(
    ['nip' => '8765678987'],
    [
        'nama' => 'Bidan Sari',
        'username' => 'bidan_sari',
        'nik' => null,
        'password' => Hash::make('123456'),
        'role' => 'bidan',
    ]
);
        $orangTua = User::create([
            'nama' => 'Erina',
            'username' => 'erina',
            'nik' => '1234567890',
            'nip' => null,
            'password' => Hash::make('123456'),
            'role' => 'orang_tua',
        ]);

        $anak = Anak::create([
            'user_id' => $orangTua->id,
            'nama_anak' => 'Muhammad Raffa',
            'tanggal_lahir' => '2024-05-10',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Mekar Sari',
            'posyandu' => 'Posyandu Melati',
        ]);

        Pengukuran::create([
            'anak_id' => $anak->id,
            'tanggal_pengukuran' => '2026-03-15',
            'berat_badan' => 8,
            'tinggi_badan' => 77.5,
            'lingkar_kepala' => 46.5,
            'lingkar_lengan' => 14.8,
            'z_score' => -0.8,
            'status_gizi' => 'Normal',
            'catatan' => 'Tumbuh Baik',
        ]);

        Pengukuran::create([
            'anak_id' => $anak->id,
            'tanggal_pengukuran' => '2026-04-15',
            'berat_badan' => 9.7,
            'tinggi_badan' => 78.5,
            'lingkar_kepala' => 46.8,
            'lingkar_lengan' => 15,
            'z_score' => -1,
            'status_gizi' => 'Normal',
            'catatan' => 'Tumbuh Baik',
        ]);

        Pengukuran::create([
            'anak_id' => $anak->id,
            'tanggal_pengukuran' => '2026-05-15',
            'berat_badan' => 10.2,
            'tinggi_badan' => 82.5,
            'lingkar_kepala' => 46.5,
            'lingkar_lengan' => 15.2,
            'z_score' => -1,
            'status_gizi' => 'Normal',
            'catatan' => 'Tumbuh Baik',
        ]);

        Artikel::create([
            'judul' => 'Menu MPASI Bergizi untuk Bayi 6-12 Bulan',
            'kategori' => 'Gizi',
            'isi' => 'MPASI harus mengandung karbohidrat, protein, lemak sehat, sayur, dan buah.',
            'penulis' => 'Bidan Sari',
        ]);

        JadwalPosyandu::create([
            'judul' => 'Posyandu Rutin - Posyandu Melati',
            'tanggal' => '2026-05-14',
            'jam' => '08:00 - 11:00',
            'tempat' => 'Posyandu Melati',
            'bidan' => 'Bidan Sari',
            'keterangan' => 'Penimbangan, Imunisasi',
        ]);
    }
}