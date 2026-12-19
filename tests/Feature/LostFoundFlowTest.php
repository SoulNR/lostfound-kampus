<?php

namespace Tests\Feature;

use App\Models\BarangTemuan;
use App\Models\Kategori;
use App\Models\Klaim;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LostFoundFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_full_lost_and_found_workflow(): void
    {
        Storage::fake('public');

        $admin = User::create([
            'nama' => 'Admin Test',
            'npm_nip' => '19850001',
            'email' => 'admin@test.ac.id',
            'no_hp' => '0811111111',
            'role' => 'admin',
            'password' => bcrypt('password123'),
        ]);

        $penemu = User::create([
            'nama' => 'Penemu Test',
            'npm_nip' => '20230001',
            'email' => 'penemu@test.ac.id',
            'no_hp' => '0822222222',
            'role' => 'mahasiswa',
            'password' => bcrypt('password123'),
        ]);

        $pencari = User::create([
            'nama' => 'Pencari Test',
            'npm_nip' => '20230002',
            'email' => 'pencari@test.ac.id',
            'no_hp' => '0833333333',
            'role' => 'mahasiswa',
            'password' => bcrypt('password123'),
        ]);

        $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);

        // 1. Mahasiswa cannot access admin dashboard
        $this->actingAs($penemu)->get('/admin/dashboard')->assertStatus(403);

        // 2. Penemu reports an item
        $this->actingAs($penemu)->post('/lapor-barang', [
            'nama_barang' => 'Charger Laptop Asus',
            'kategori_id' => $kategori->id,
            'deskripsi' => 'Charger hitam ditemukan di meja lab.',
            'lokasi_temuan' => 'Lab Komputer 1',
            'waktu_temuan' => now()->format('Y-m-d H:i:s'),
            'foto' => UploadedFile::fake()->image('charger.jpg'),
        ])->assertRedirect(route('riwayat.index'));

        $barang = BarangTemuan::firstOrFail();
        $this->assertEquals('Menunggu Verifikasi Laporan', $barang->status);

        // 3. Admin approves report -> Tersedia
        $this->actingAs($admin)->post("/admin/laporan/{$barang->id}/verifikasi", [
            'keputusan' => 'Tersedia',
        ])->assertSessionHas('success');

        $this->assertEquals('Tersedia', $barang->fresh()->status);

        // 4. Penemu cannot claim their own item
        $this->actingAs($penemu)->get("/barang/{$barang->id}/klaim")->assertRedirect();

        // 5. Pencari searches and claims the item
        $this->actingAs($pencari)->get('/cari-barang?q=Charger')->assertStatus(200)->assertSee('Charger Laptop Asus');

        $this->actingAs($pencari)->post("/barang/{$barang->id}/klaim", [
            'bukti_kepemilikan' => UploadedFile::fake()->image('nota.jpg'),
            'deskripsi_klaim' => 'Ada stiker nama kecil di bagian adaptor.',
            'kontak_aktif' => '0833333333',
            'pernyataan' => 'on',
        ])->assertRedirect(route('riwayat.index'));

        $this->assertEquals('Diklaim', $barang->fresh()->status);
        $klaim = Klaim::firstOrFail();
        $this->assertEquals('Menunggu', $klaim->status_klaim);
        $this->assertEquals('0833333333', $klaim->kontak_klaim);

        // 6. Admin approves claim
        $this->actingAs($admin)->post("/admin/klaim/{$klaim->id}/verifikasi", [
            'keputusan' => 'Disetujui',
        ])->assertSessionHas('success');

        $this->assertEquals('Disetujui', $klaim->fresh()->status_klaim);

        // 7. Admin records handover -> Selesai
        $this->actingAs($admin)->post("/admin/serah-terima/{$klaim->id}", [
            'tanggal_serah' => now()->format('Y-m-d H:i:s'),
            'catatan' => 'KTM sesuai',
        ])->assertSessionHas('success');

        $this->assertEquals('Selesai', $barang->fresh()->status);

        // 8. Admin pages render cleanly
        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/master')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/rekap')->assertStatus(200);

        // 9. Security checks: private claim proof (IDOR protection) + headers + no leaked demo creds
        $this->actingAs($penemu)->get("/klaim/{$klaim->id}/bukti")->assertStatus(403);
        $this->actingAs($pencari)->get("/klaim/{$klaim->id}/bukti")->assertStatus(200);
        $this->actingAs($admin)->get("/klaim/{$klaim->id}/bukti")->assertStatus(200);

        auth()->logout();
        $loginResp = $this->get('/login');
        $loginResp->assertStatus(200)
            ->assertDontSee('password123')
            ->assertDontSee('soul@kampus.ac.id')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }
}
