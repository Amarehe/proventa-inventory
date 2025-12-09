<?php

namespace App\Models;

use App\Models\User;
use App\Models\DetailBrgMasuk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangMasuk extends Model
{
    protected $table = 'brg_masuk';
    protected $fillable = [
        'no_pib',
        'tgl_masuk',
        'total',
        'keterangan',
        'author_id'

    ];

    protected $with = ['author']; // Eager Loading


    // public function barang(): BelongsTo
    // {
    //     return $this->belongsTo(Barang::class, 'barang_id', 'id');
    // }
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke DetailBrgMasuk
    public function details(): HasMany
    {
        return $this->hasMany(DetailBrgMasuk::class, 'brg_masuk_id');
    }
}
