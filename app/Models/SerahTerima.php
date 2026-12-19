<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SerahTerima extends Model
{
    use HasFactory;

    protected $table = 'serah_terima';

    protected $fillable = [
        'id_klaim',
        'id_petugas',
        'tanggal_serah',
        'catatan',
    ];

    protected $casts = [
        'tanggal_serah' => 'datetime',
    ];

    public function klaim(): BelongsTo
    {
        return $this->belongsTo(Klaim::class, 'id_klaim');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_petugas');
    }
}
