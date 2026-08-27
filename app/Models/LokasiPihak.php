<?php

namespace App\Models;

use Database\Factories\LokasiPihakFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'nama',
    'keterangan',
    'nama_pic',
    'no_telp',
])]
class LokasiPihak extends Model
{
    /** @use HasFactory<LokasiPihakFactory> */
    use HasFactory;

    public function sertipikats(): HasMany
    {
        return $this->hasMany(Sertipikat::class);
    }
}
