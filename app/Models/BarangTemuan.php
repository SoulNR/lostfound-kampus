<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BarangTemuan extends Model
{
    use HasFactory;

    protected $table = 'barang_temuan';

    protected $fillable = [
        'id_pelapor',
        'kategori_id',
        'nama_barang',
        'deskripsi',
        'lokasi_temuan',
        'waktu_temuan',
        'foto',
        'status',
    ];

    protected $casts = [
        'waktu_temuan' => 'datetime',
    ];

    /** Relasi ke pelapor (User dengan role mahasiswa). */
    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pelapor');
    }

    /** Relasi ke kategori barang. */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    /** Relasi ke daftar klaim yang masuk untuk barang ini. */
    public function klaim(): HasMany
    {
        return $this->hasMany(Klaim::class, 'id_barang');
    }

    /**
     * Method Class Diagram: lapor()
     * Simpan laporan baru dengan status awal 'Menunggu Verifikasi Laporan'.
     */
    public static function lapor(array $data): self
    {
        return self::create([
            'id_pelapor'    => $data['id_pelapor'],
            'kategori_id'   => $data['kategori_id'],
            'nama_barang'   => $data['nama_barang'],
            'deskripsi'     => $data['deskripsi'],
            'lokasi_temuan' => $data['lokasi_temuan'],
            'waktu_temuan'  => $data['waktu_temuan'],
            'foto'          => $data['foto'],
            'status'        => 'Menunggu Verifikasi Laporan',
        ]);
    }

    /** Method Class Diagram: cariBarang() */
    public static function cariBarang(?string $keyword = null, ?int $kategoriId = null)
    {
        return self::query()
            ->where('status', 'Tersedia')
            ->when($keyword, fn ($q) => $q->where('nama_barang', 'like', "%{$keyword}%"))
            ->when($kategoriId, fn ($q) => $q->where('kategori_id', $kategoriId))
            ->latest('waktu_temuan')
            ->get();
    }

    /** Method Class Diagram: updateStatus() */
    public function updateStatus(string $statusBaru): bool
    {
        return $this->update(['status' => $statusBaru]);
    }
}
