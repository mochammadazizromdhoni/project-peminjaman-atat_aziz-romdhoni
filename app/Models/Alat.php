<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alat extends Model
{
protected $fillable = [
        'kategori_id',
        'nama_alat',
        'stok',
        'foto',
    ];

    // Relasi: Alat ini dimiliki oleh satu Kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}
