<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = [
        'nama_kategori',
    ];

    // Relasi: Satu Kategori memiliki banyak Alat
    public function alat()
    {
        return $this->hasMany(Alat::class);
    }
}
