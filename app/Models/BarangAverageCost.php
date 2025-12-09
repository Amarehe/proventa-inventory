<?php

namespace App\Models;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangAverageCost extends Model
{
    protected $table = 'barang_average_cost';

    protected $fillable = [
        'barang_id',
        'tahun',
        'bulan',
        'average_cost',
        'total_qty',
        'total_value',
    ];

    protected $casts = [
        'average_cost' => 'decimal:2',
        'total_value' => 'decimal:2',
    ];

    // Relasi ke Barang
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    // Scope untuk mendapatkan average cost bulan tertentu
    public function scopeForMonth($query, $barangId, $tahun, $bulan)
    {
        return $query->where('barang_id', $barangId)
            ->where('tahun', $tahun)
            ->where('bulan', $bulan);
    }

    // Scope untuk mendapatkan average cost terbaru
    public function scopeLatestForBarang($query, $barangId)
    {
        return $query->where('barang_id', $barangId)
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc');
    }
}
