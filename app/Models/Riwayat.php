<?php

namespace App\Models;

use Database\Factories\RiwayatFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'sertipikat_id',
    'nama_menyerahkan',
    'nama_menerima',
    'keperluan',
    'tanggal',
    'bukti_path',
])]
class Riwayat extends Model
{
    /** @use HasFactory<RiwayatFactory> */
    use HasFactory;

    public function sertipikat(): BelongsTo
    {
        return $this->belongsTo(Sertipikat::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }
}
