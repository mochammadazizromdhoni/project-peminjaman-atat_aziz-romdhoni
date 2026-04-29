<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'alat_id',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tgl_dikembalikan',
        'status',
    ];

    // Relasi ke User (Siapa yang meminjam)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    } 

    // Relasi ke Alat (Barang apa yang dipinjam)
    public function alat(): BelongsTo
    {
        return $this->belongsTo(Alat::class);
    } 
}
