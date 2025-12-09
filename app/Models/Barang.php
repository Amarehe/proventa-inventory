<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Satuan;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\BarangMasuk;
use App\Models\DetailBrgKeluar;
use App\Models\BarangAverageCost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Barang extends Model
{
    protected $table = 'barang';
    protected $fillable =
    [
        'kategori_id',

        'nm_barang',
        'satuan_id',
        'supplier_id',
        'stok',
    ];

    protected $with = ['kategori', 'satuan', 'supplier']; // Eager Loading

    // Tambahkan method untuk menghitung average cost
    public function hitungAverageCost()
    {
        // Gunakan relasi langsung ke detail_brg_masuk untuk menghindari ambiguous column
        $totalBarangMasuk = $this->detailBarangMasuk()->sum('jumlah');
        $totalHarga = $this->detailBarangMasuk()->sum('total'); // total dari detail_brg_masuk

        return $totalBarangMasuk > 0 ? $totalHarga / $totalBarangMasuk : 0;
    }

    // Update stok barang setelah barang keluar
    public function updateStok($jumlah, $isKeluar = true)
    {
        if ($isKeluar) {
            $this->stok -= $jumlah;
        } else {
            $this->stok += $jumlah;
        }
        $this->save();
    }

    // Method untuk menghitung average cost bulan ini - SUDAH DIPERBAIKI
    public function hitungAverageCostBulanIni($tanggalReferensi = null)
    {
        $tanggal = $tanggalReferensi ? Carbon::parse($tanggalReferensi) : now();
        $currentMonth = $tanggal->month;
        $currentYear = $tanggal->year;

        $avgCostRecord = BarangAverageCost::forMonth($this->id, $currentYear, $currentMonth)->first();

        if ($avgCostRecord) {
            return $avgCostRecord->average_cost;
        }

        $latestAvgCost = BarangAverageCost::latestForBarang($this->id)->first();

        return $latestAvgCost ? $latestAvgCost->average_cost : 0;
    }

    // Method untuk mendapatkan average cost berdasarkan tanggal transaksi
    public function getAverageCostByDate($tanggal)
    {
        $date = Carbon::parse($tanggal);
        $month = $date->month;
        $year = $date->year;

        $avgCostRecord = BarangAverageCost::forMonth($this->id, $year, $month)->first();

        if ($avgCostRecord) {
            return $avgCostRecord->average_cost;
        }

        $nearestAvgCost = BarangAverageCost::where('barang_id', $this->id)
            ->where(function ($query) use ($year, $month) {
                $query->where('tahun', '<', $year)
                    ->orWhere(function ($subQuery) use ($year, $month) {
                        $subQuery->where('tahun', $year)
                            ->where('bulan', '<', $month);
                    });
            })
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->first();

        return $nearestAvgCost ? $nearestAvgCost->average_cost : 0;
    }

    // Method untuk update average cost bulan ini - SUDAH DIPERBAIKI
    public function updateAverageCostByTanggalMasuk($jumlahMasuk, $hargaBeli, $tanggalMasuk)
    {
        $tanggal = Carbon::parse($tanggalMasuk);
        $bulan = $tanggal->month;
        $tahun = $tanggal->year;

        $avgCostRecord = BarangAverageCost::forMonth($this->id, $tahun, $bulan)->first();

        if (!$avgCostRecord) {
            // Ambil average cost dari bulan sebelumnya
            $latestAvgCost = BarangAverageCost::where('barang_id', $this->id)
                ->where(function ($query) use ($tahun, $bulan) {
                    $query->where('tahun', '<', $tahun)
                        ->orWhere(function ($subQuery) use ($tahun, $bulan) {
                            $subQuery->where('tahun', $tahun)
                                ->where('bulan', '<', $bulan);
                        });
                })
                ->orderBy('tahun', 'desc')
                ->orderBy('bulan', 'desc')
                ->first();

            // Hitung stok sebelumnya berdasarkan data sampai bulan tersebut
            $stokSebelumnya = $this->hitungStokSampaiTanggal($tanggal->copy()->startOfMonth()->subDay());
            $avgCostSebelumnya = $latestAvgCost ? $latestAvgCost->average_cost : 0;

            $avgCostRecord = BarangAverageCost::create([
                'barang_id' => $this->id,
                'tahun' => $tahun,
                'bulan' => $bulan,
                'average_cost' => $avgCostSebelumnya,
                'total_qty' => $stokSebelumnya,
                'total_value' => $avgCostSebelumnya * $stokSebelumnya,
            ]);
        }

        $totalValueBaru = $avgCostRecord->total_value + ($jumlahMasuk * $hargaBeli);
        $totalQtyBaru = $avgCostRecord->total_qty + $jumlahMasuk;
        $avgCostBaru = $totalQtyBaru > 0 ? $totalValueBaru / $totalQtyBaru : 0;

        $avgCostRecord->update([
            'average_cost' => $avgCostBaru,
            'total_qty' => $totalQtyBaru,
            'total_value' => $totalValueBaru,
        ]);

        return $avgCostBaru;
    }

    public function hitungStokSampaiTanggal($tanggal)
    {
        $tanggalEnd = Carbon::parse($tanggal)->endOfDay();

        // Hitung total barang masuk sampai tanggal tersebut
        $totalMasuk = $this->detailBarangMasuk()
            ->whereHas('brgMasuk', function ($query) use ($tanggalEnd) {
                $query->where('tgl_masuk', '<=', $tanggalEnd);
            })
            ->sum('jumlah');

        // Hitung total barang keluar sampai tanggal tersebut (jika ada)
        $totalKeluar = $this->detailKeluar()
            ->whereHas('brgKeluar', function ($query) use ($tanggalEnd) {
                $query->where('tgl_keluar', '<=', $tanggalEnd);
            })
            ->sum('jumlah');

        return $totalMasuk - $totalKeluar;
    }

    // Method alternative untuk re-calculate average cost bulan ini dari database
    public function recalculateAverageCostByMonth($tahun, $bulan)
    {
        $startDate = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $endDate = Carbon::create($tahun, $bulan, 1)->endOfMonth();

        // Ambil semua transaksi masuk pada bulan tersebut
        $transaksiMasuk = $this->detailBarangMasuk()
            ->whereHas('brgMasuk', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tgl_masuk', [$startDate, $endDate]);
            })
            ->with('brgMasuk')
            ->get();

        if ($transaksiMasuk->isEmpty()) {
            return 0;
        }

        // Ambil stok awal bulan
        $stokAwal = $this->hitungStokSampaiTanggal($startDate->copy()->subDay());

        // Ambil average cost bulan sebelumnya
        $avgCostSebelumnya = $this->getAverageCostByDate($startDate->copy()->subMonth());

        $totalValue = $stokAwal * $avgCostSebelumnya;
        $totalQty = $stokAwal;

        // Tambahkan nilai dari transaksi masuk bulan ini
        foreach ($transaksiMasuk as $detail) {
            $totalValue += $detail->total;
            $totalQty += $detail->jumlah;
        }

        $avgCostBaru = $totalQty > 0 ? $totalValue / $totalQty : 0;

        // Update atau buat record
        BarangAverageCost::updateOrCreate(
            [
                'barang_id' => $this->id,
                'tahun' => $tahun,
                'bulan' => $bulan,
            ],
            [
                'average_cost' => $avgCostBaru,
                'total_qty' => $totalQty,
                'total_value' => $totalValue,
            ]
        );

        return $avgCostBaru;
    }
    public function recalculateAllAverageCost()
    {
        // Hapus semua record average cost untuk barang ini
        BarangAverageCost::where('barang_id', $this->id)->delete();

        // Ambil semua transaksi masuk, diurutkan berdasarkan tanggal
        $transaksiMasuk = $this->detailBarangMasuk()
            ->with('brgMasuk')
            ->get()
            ->sortBy('brgMasuk.tgl_masuk');

        if ($transaksiMasuk->isEmpty()) {
            return;
        }

        // Group transaksi berdasarkan tahun-bulan dari tgl_masuk
        $transaksiPerBulan = $transaksiMasuk->groupBy(function ($item) {
            $tglMasuk = Carbon::parse($item->brgMasuk->tgl_masuk);
            return $tglMasuk->year . '-' . $tglMasuk->month;
        });

        $runningValue = 0;
        $runningQty = 0;

        foreach ($transaksiPerBulan as $yearMonth => $transaksi) {
            [$year, $month] = explode('-', $yearMonth);

            $monthlyValue = 0;
            $monthlyQty = 0;

            foreach ($transaksi as $detail) {
                $monthlyValue += $detail->total;
                $monthlyQty += $detail->jumlah;
            }

            $runningValue += $monthlyValue;
            $runningQty += $monthlyQty;

            $avgCost = $runningQty > 0 ? $runningValue / $runningQty : 0;

            BarangAverageCost::create([
                'barang_id' => $this->id,
                'tahun' => (int)$year,
                'bulan' => (int)$month,
                'average_cost' => $avgCost,
                'total_qty' => $runningQty,
                'total_value' => $runningValue,
            ]);
        }
    }


    // Relasi
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'satuan_id', 'id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function masuk(): HasMany
    {
        return $this->hasMany(BarangMasuk::class);
    }
    public function details(): HasMany
    {
        return $this->hasMany(DetailBrgMasuk::class);
    }

    public function detailKeluar(): HasMany
    {
        return $this->hasMany(DetailBrgKeluar::class);
    }
    // Relasi ke history average cost
    public function averageCosts(): HasMany
    {
        return $this->hasMany(BarangAverageCost::class);
    }

    public function detailBarangMasuk(): HasMany
    {
        return $this->hasMany(DetailBrgMasuk::class, 'barang_id');
    }
}
