<?php

namespace App\Models;

use Database\Factories\SertipikatFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'lokasi_pihak_id',
    'nomor_sertipikat',
    'jenis',
    'atas_nama',
    'luas',
    'nomor_kavling',
    'cluster_perumahan',
    'tanggal_terbit',
    'scan_path',
    'catatan',
])]
class Sertipikat extends Model
{
    /** @use HasFactory<SertipikatFactory> */
    use HasFactory;

    public function lokasiPihak(): BelongsTo
    {
        return $this->belongsTo(LokasiPihak::class);
    }

    public function riwayats(): HasMany
    {
        return $this->hasMany(Riwayat::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'luas' => 'decimal:2',
            'tanggal_terbit' => 'date',
        ];
    }
}
