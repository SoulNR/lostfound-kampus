<?php

namespace Database\Seeders;

use App\Models\BarangTemuan;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $samsil = User::create([
            'nama' => 'Samsil Griff Fredly',
            'npm_nip' => '202343500491',
            'email' => 'samsil@kampus.id',
            'no_hp' => '081234567891',
            'role' => 'admin',
            'password' => Hash::make('123456'),
        ]);

        $soul = User::create([
            'nama' => 'Soul Nurrahman',
            'npm_nip' => '202343500432',
            'email' => 'soul@kampus.id',
            'no_hp' => '081234567892',
            'role' => 'mahasiswa',
            'password' => Hash::make('123456'),
        ]);

        $elektronik = Kategori::create(['nama_kategori' => 'Elektronik']);
        $dokumen = Kategori::create(['nama_kategori' => 'Dokumen']);
        $aksesoris = Kategori::create(['nama_kategori' => 'Aksesori']);
        $lainnya = Kategori::create(['nama_kategori' => 'Lainnya']);

        BarangTemuan::create([
            'id_pelapor' => $samsil->id,
            'kategori_id' => $elektronik->id,
            'nama_barang' => 'Flashdisk SanDisk 32GB',
            'deskripsi' => 'Flashdisk warna hitam merah ditemukan tertancap di PC Lab Komputer 2.',
            'lokasi_temuan' => 'Lab Komputer 2, Gedung R.4',
            'waktu_temuan' => now()->subDays(2),
            'foto' => 'demo/flashdisk.jpg',
            'status' => 'Tersedia',
        ]);

        BarangTemuan::create([
            'id_pelapor' => $soul->id,
            'kategori_id' => $aksesoris->id,
            'nama_barang' => 'Dompet Kulit Coklat',
            'deskripsi' => 'Dompet kulit warna coklat tanpa kartu identitas, ditemukan di meja kantin.',
            'lokasi_temuan' => 'Kantin Utama Kampus',
            'waktu_temuan' => now()->subDay(),
            'foto' => 'demo/dompet.jpg',
            'status' => 'Tersedia',
        ]);

        BarangTemuan::create([
            'id_pelapor' => $samsil->id,
            'kategori_id' => $dokumen->id,
            'nama_barang' => 'Kartu Tanda Mahasiswa (KTM)',
            'deskripsi' => 'KTM atas nama mahasiswa Teknik Informatika ditemukan di area parkir motor.',
            'lokasi_temuan' => 'Parkiran Motor Gedung B',
            'waktu_temuan' => now()->subHours(10),
            'foto' => 'demo/ktm.jpg',
            'status' => 'Tersedia',
        ]);

        BarangTemuan::create([
            'id_pelapor' => $soul->id,
            'kategori_id' => $lainnya->id,
            'nama_barang' => 'Payung Lipat Hitam',
            'deskripsi' => 'Payung lipat otomatis warna hitam polos tertinggal di ruang kelas S7C.',
            'lokasi_temuan' => 'Gedung R.5 Lantai 2',
            'waktu_temuan' => now()->subHours(4),
            'foto' => 'demo/payung.jpg',
            'status' => 'Menunggu Verifikasi Laporan',
        ]);
    }
}
