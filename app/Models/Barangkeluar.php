<?php

namespace App\Models;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Barangkeluar extends Model
{
    protected $table = 'brg_keluar';
    
    protected $fillable = [
        'no_po',
        'no_do',
        'tgl_keluar',
        'total',
        'keterangan',
        'customer_id',
        'author_id'
    ];

    protected $with = ['customer', 'author'];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke DetailBrgKeluar
    public function details(): HasMany
    {
        return $this->hasMany(DetailBrgKeluar::class, 'brg_keluar_id');
    }
}
