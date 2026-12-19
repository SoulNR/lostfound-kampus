<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

class Klaim extends Model
{
    use HasFactory;

    protected $table = 'klaim';

    protected $fillable = [
        'id_barang',
        'id_pengklaim',
        'bukti_kepemilikan',
        'deskripsi_klaim',
        'kontak_klaim',
        'status_klaim',
        'tanggal_klaim',
    ];

    protected $casts = [
        'tanggal_klaim' => 'datetime',
    ];

    /** Relasi ke barang temuan yang diklaim. */
    public function barangTemuan(): BelongsTo
    {
        return $this->belongsTo(BarangTemuan::class, 'id_barang');
    }

    /** Relasi ke mahasiswa pengklaim. */
    public function pengklaim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengklaim');
    }

    /** Relasi ke data serah terima (model SerahTerima dibuat di modul admin). */
    public function serahTerima(): HasOne
    {
        return $this->hasOne(SerahTerima::class, 'id_klaim');
    }

    /**
     * Method Class Diagram: ajukanKlaim()
     * Simpan pengajuan klaim baru dengan status awal 'Menunggu'.
     */
    public static function ajukanKlaim(array $data): self
    {
        return self::create([
            'id_barang'         => $data['id_barang'],
            'id_pengklaim'      => $data['id_pengklaim'],
            'bukti_kepemilikan' => $data['bukti_kepemilikan'],
            'deskripsi_klaim'   => $data['deskripsi_klaim'],
            'kontak_klaim'      => $data['kontak_klaim'],
            'status_klaim'      => 'Menunggu',
            'tanggal_klaim'     => now(),
        ]);
    }

    /**
     * Method Class Diagram: verifikasiKlaim()
     * $keputusan: 'Disetujui' atau 'Ditolak'.
     * Jika ditolak, barang dikembalikan ke status 'Tersedia' agar bisa
     * diklaim mahasiswa lain (karena saat klaim dikirim status jadi 'Diklaim').
     */
    public function verifikasiKlaim(string $keputusan): bool
    {
        return DB::transaction(function () use ($keputusan) {
            $this->update(['status_klaim' => $keputusan]);

            if ($keputusan === 'Ditolak') {
                $this->barangTemuan->updateStatus('Tersedia');
            }

            return true;
        });
    }
}
