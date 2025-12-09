<?php

namespace App\Models;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Satuan extends Model
{
    protected $table = 'satuan';
    protected $fillable =
    [
        'nm_satuan'
    ];

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
