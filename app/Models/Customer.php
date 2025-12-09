<?php

namespace App\Models;

use App\Models\Barangkeluar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $table = 'customers';
    protected $fillable = [
        'nama',
        'email',
        'alamat',
        'no_telepon',
        'contact_person',
    ];

    public function barangkeluar(): HasMany
    {
        return $this->hasMany(Barangkeluar::class);
    }
}
