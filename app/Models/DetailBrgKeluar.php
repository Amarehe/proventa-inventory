<?php

namespace App\Models;

use App\Models\Barang;
use App\Models\Barangkeluar;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailBrgKeluar extends Model
{
    protected $table = 'detail_brg_keluar';

    protected $fillable = [
        'brg_keluar_id',
        'barang_id',
        'jumlah',
        'harga',
        'total',
    ];

    protected $with = ['brgKeluar', 'barang'];

    // Relasi ke BrgKeluar
    public function brgKeluar(): BelongsTo
    {
        return $this->belongsTo(Barangkeluar::class, 'brg_keluar_id');
    }

    // Relasi ke Barang
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    // Override create untuk menggunakan average cost sesuai tanggal transaksi
    public static function createWithAverageCost($data, $tanggalKeluar)
    {
        $barang = Barang::find($data['barang_id']);

        if ($barang) {
            // Gunakan average cost berdasarkan tanggal transaksi
            $avgCost = $barang->getAverageCostByDate($tanggalKeluar);
            $data['harga'] = $avgCost;
            $data['total'] = $avgCost * $data['jumlah'];
        }

        return self::create($data);
    }
}
