<?php

namespace App\Models;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{

    protected $table = 'supplier';
    protected $fillable = [
        'nama',
        'email',
        'alamat',
        'no_telp',
        'contact_person',
    ];

    public function barang(): HasMany
    {
        return $this->hasMany(Barang::class);
    }
}
