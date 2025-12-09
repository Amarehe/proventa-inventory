<?php

namespace App\Models;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBrgMasuk extends Model
{
    protected $table = 'detail_brg_masuk';

    protected $fillable = [
        'brg_masuk_id',
        'barang_id',
        'jumlah',
        'harga',
        'total',
    ];

    protected $with = ['brgMasuk', 'barang'];

    // Relasi ke BrgMasuk
    public function brgMasuk(): BelongsTo
    {
        return $this->belongsTo(BarangMasuk::class, 'brg_masuk_id');
    }

    // Relasi ke Barang
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }
}
