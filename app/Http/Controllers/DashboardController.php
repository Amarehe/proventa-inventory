<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBrgKeluar;
use App\Models\DetailBrgMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role->role === 'Admin Support') {
            $data = $this->getAdminSupportDashboardData();
            return view('dashboard.admin_gudang', $data);
        } else {
            $data = $this->getDashboardData();
            return view('dashboard.index', $data);
        }
    }

    // Dashboard data for Admin Support role
    public function getAdminSupportDashboardData()
    {
        $user = Auth::user();
        $today = Carbon::now()->toDateString();

        // 📦 Barang Masuk Hari Ini (yang diinput sendiri)
        $barangMasukHariIni = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($today, $user) {
            $query->whereDate('tgl_masuk', $today)
                ->where('author_id', $user->id);
        })->sum('jumlah');

        // 📤 Barang Keluar Hari Ini (yang diinput sendiri)  
        $barangKeluarHariIni = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($today, $user) {
            $query->whereDate('tgl_keluar', $today)
                ->where('author_id', $user->id);
        })->sum('jumlah');

        // 🔄 Transaksi Terakhir yang Diinput Sendiri
        $transaksiTerakhir = $this->getPersonalRecentTransactions($user->id);

        // 🚨 Notifikasi Barang Stok Menipis (semua role bisa lihat)
        $stokMenipis = $this->_getStokMenipisData();

        // 📅 Riwayat Transaksi Personal (7 hari terakhir)
        $riwayatTransaksi = $this->getPersonalTransactionHistory($user->id);

        // Statistik personal untuk grafik
        $personalChartData = $this->getPersonalChartData($user->id);

        return [
            'title' => 'Dashboard Admin Support',
            'role' => 'admin_support',
            'barangMasukHariIni' => $barangMasukHariIni,
            'barangKeluarHariIni' => $barangKeluarHariIni,
            'transaksiTerakhir' => $transaksiTerakhir,
            'stokMenipis' => $stokMenipis,
            'riwayatTransaksi' => $riwayatTransaksi,
            'personalChartData' => $personalChartData,
            'userName' => $user->name,
            'notifikasiStok' => $this->getStokMenipisNotifications(),
        ];
    }

    // Get personal recent transactions (last 10 transactions by user)
    private function getPersonalRecentTransactions($userId)
    {
        $activities = collect();

        // Get latest incoming transactions by user
        $barangMasuk = DetailBrgMasuk::with(['barang', 'brgMasuk'])
            ->whereHas('brgMasuk', function ($query) use ($userId) {
                $query->where('author_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'masuk',
                    'icon' => 'fas fa-arrow-down',
                    'color' => 'success',
                    'title' => 'Barang Masuk',
                    'description' => $item->barang->nm_barang . ' - ' . $item->jumlah . ' ' . ($item->barang->satuan->nm_satuan ?? ''),
                    'time' => $item->created_at->diffForHumans(),
                    'created_at' => $item->created_at,
                    'transaction_id' => $item->brgMasuk->id,
                ];
            });

        // Get latest outgoing transactions by user
        $barangKeluar = DetailBrgKeluar::with(['barang', 'brgKeluar'])
            ->whereHas('brgKeluar', function ($query) use ($userId) {
                $query->where('author_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'keluar',
                    'icon' => 'fas fa-arrow-up',
                    'color' => 'warning',
                    'title' => 'Barang Keluar',
                    'description' => $item->barang->nm_barang . ' - ' . $item->jumlah . ' ' . ($item->barang->satuan->nm_satuan ?? ''),
                    'time' => $item->created_at->diffForHumans(),
                    'created_at' => $item->created_at,
                    'transaction_id' => $item->brgKeluar->id,
                ];
            });

        return $barangMasuk->concat($barangKeluar)
            ->sortByDesc('created_at')
            ->take(10)
            ->values();
    }

    // Get personal transaction history (7 days)

    private function getPersonalTransactionHistory($userId)
    {
        $history = [];
        setlocale(LC_TIME, 'id_ID.utf8');

        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);

            // ... (logika query database tidak perlu diubah)
            $masuk = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($date, $userId) {
                $query->whereYear('tgl_masuk', $date->year)
                    ->whereMonth('tgl_masuk', $date->month)
                    ->where('author_id', $userId);
            })->sum('jumlah');

            $keluar = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($date, $userId) {
                $query->whereYear('tgl_keluar', $date->year)
                    ->whereMonth('tgl_keluar', $date->month)
                    ->where('author_id', $userId);
            })->sum('jumlah');

            if ($masuk > 0 || $keluar > 0) {
                $history[] = [
                    'bulan' => $date->translatedFormat('F Y'),
                    'masuk' => $masuk,
                    'keluar' => $keluar,
                    'total_transaksi' => $masuk + $keluar,
                ];
            }
        }

        // KEMBALIKAN ARRAY DENGAN URUTAN ASLINYA (terlama ke terbaru)
        return $history;
}

    // Get personal chart data for last 30 days
    private function getPersonalChartData($userId)
    {
        $days = [];
        $barangMasuk = [];
        $barangKeluar = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->toDateString();

            $days[] = $date->format('d/m');

            $masuk = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($dateString, $userId) {
                $query->whereDate('tgl_masuk', $dateString)
                    ->where('author_id', $userId);
            })->sum('jumlah');

            $keluar = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($dateString, $userId) {
                $query->whereDate('tgl_keluar', $dateString)
                    ->where('author_id', $userId);
            })->sum('jumlah');

            $barangMasuk[] = $masuk;
            $barangKeluar[] = $keluar;
        }

        return [
            'labels' => $days,
            'barangMasuk' => $barangMasuk,
            'barangKeluar' => $barangKeluar,
        ];
    }

    // Get stock notifications (for all roles)
    private function getStokMenipisNotifications()
    {
        return Barang::with(['kategori', 'satuan'])
            ->where('stok', '<=', 10)
            ->where('stok', '>', 0)
            ->orderBy('stok', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'nm_barang' => $item->nm_barang,
                    'stok' => $item->stok,
                    'satuan' => $item->satuan->nm_satuan ?? '',
                    'kategori' => $item->kategori->nm_kategori ?? '',
                    'status' => $item->stok <= 5 ? 'Kritis' : 'Menipis',
                    'level' => $item->stok <= 5 ? 'danger' : 'warning',
                ];
            });
    }

    // API endpoint for Admin Support dashboard
    public function getAdminSupportDashboardJson()
    {
        $user = Auth::user();

        if ($user->role !== 'admin_support') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $data = $this->getAdminSupportDashboardData();
        return response()->json($data);
    }

    // API endpoint for personal transactions
    public function getPersonalTransactions()
    {
        $user = Auth::user();
        $transactions = $this->getPersonalRecentTransactions($user->id);

        return response()->json($transactions);
    }

    // API endpoint for personal daily report
    public function getPersonalDailyReport(Request $request)
    {
        $user = Auth::user();
        $date = $request->get('date', Carbon::now()->toDateString());

        $barangMasuk = DetailBrgMasuk::with('barang')
            ->whereHas('brgMasuk', function ($query) use ($date, $user) {
                $query->whereDate('tgl_masuk', $date)
                    ->where('author_id', $user->id);
            })
            ->get();

        $barangKeluar = DetailBrgKeluar::with(['barang', 'brgKeluar'])
            ->whereHas('brgKeluar', function ($query) use ($date, $user) {
                $query->whereDate('tgl_keluar', $date)
                    ->where('author_id', $user->id);
            })
            ->get();

        $totalMasuk = $barangMasuk->sum('jumlah');
        $totalKeluar = $barangKeluar->sum('jumlah');

        return response()->json([
            'tanggal' => $date,
            'user' => $user->name,
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'total_transaksi' => $totalMasuk + $totalKeluar,
            'detail_masuk' => $barangMasuk,
            'detail_keluar' => $barangKeluar,
        ]);
    }

    // ========== EXISTING METHODS FOR ADMIN ROLE ==========

    // Method to get Top Barang data (internal)
    private function _getTopBarangData()
    {
        return Barang::with(['kategori', 'satuan'])
            ->orderBy('stok', 'desc')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'nm_barang' => $item->nm_barang,
                    'stok' => $item->stok,
                    'satuan' => $item->satuan->nm_satuan ?? '',
                    'kategori' => $item->kategori->nm_kategori ?? '',
                    'harga_rata_rata' => $item->harga_rata_rata,
                ];
            });
    }

    // Method to get Stok Menipis data (internal)
    private function _getStokMenipisData()
    {
        return Barang::with(['kategori', 'satuan'])
            ->where('stok', '<=', 10)
            ->where('stok', '>', 0)
            ->orderBy('stok', 'asc')
            ->get()
            ->map(function ($item) {
                return [
                    'nm_barang' => $item->nm_barang,
                    'stok' => $item->stok,
                    'satuan' => $item->satuan->nm_satuan ?? '',
                    'kategori' => $item->kategori->nm_kategori ?? '',
                    'status' => $item->stok <= 5 ? 'Kritis' : 'Menipis',
                ];
            });
    }

    // Method to get Barang By Kategori data (internal)
    private function _getBarangByKategoriData()
    {
        return Barang::select('kategori_id', DB::raw('SUM(stok) as total_stok'), DB::raw('COUNT(*) as jumlah_item'))
            ->with('kategori')
            ->groupBy('kategori_id')
            ->get()
            ->map(function ($item) {
                return [
                    'kategori' => $item->kategori->nm_kategori ?? 'Tidak Ada Kategori',
                    'total_stok' => $item->total_stok,
                    'jumlah_item' => $item->jumlah_item,
                ];
            });
    }

    public function getDashboardData()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $today = Carbon::now()->toDateString();

        // 📦 Total Barang di Gudang
        $totalBarang = Barang::sum('stok');

        // 🚚 Total Barang Masuk Bulan Ini (sum from details)
        $totalBarangMasukBulanIni = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($currentMonth, $currentYear) {
            $query->whereMonth('tgl_masuk', $currentMonth)
                ->whereYear('tgl_masuk', $currentYear);
        })->sum('jumlah');

        // 📤 Total Barang Keluar Bulan Ini
        $totalBarangKeluarBulanIni = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($currentMonth, $currentYear) {
            $query->whereMonth('tgl_keluar', $currentMonth)
                ->whereYear('tgl_keluar', $currentYear);
        })->sum('jumlah');

        // // 💰 Nilai Total Inventori (sum total from barang masuk header)
        // $nilaiTotalInventori = BarangMasuk::whereMonth('tgl_masuk', $currentMonth)
        //     ->whereYear('tgl_masuk', $currentYear)
        //     ->sum('total');

        // Data for today's activities
        $barangMasukHariIni = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($today) {
            $query->whereDate('tgl_masuk', $today);
        })->sum('jumlah');

        $barangKeluarHariIni = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($today) {
            $query->whereDate('tgl_keluar', $today);
        })->sum('jumlah');

        // Recent activities
        $aktivitasTerbaru = $this->getRecentActivities();

        // Trend data (comparison with last month)
        $trendData = $this->getTrendData();

        // Monthly chart data
        $chartData = $this->getMonthlyChartData();

        // Additional internal method calls
        $topBarang = $this->_getTopBarangData();
        $stokMenipis = $this->_getStokMenipisData();
        $barangByKategori = $this->_getBarangByKategoriData();

        return [
            'title' => 'Dashboard',
            'role' => 'admin',
            'totalBarang' => $totalBarang,
            'totalBarangMasukBulanIni' => $totalBarangMasukBulanIni,
            'totalBarangKeluarBulanIni' => $totalBarangKeluarBulanIni,
            // 'nilaiTotalInventori' => $nilaiTotalInventori,
            'barangMasukHariIni' => $barangMasukHariIni,
            'barangKeluarHariIni' => $barangKeluarHariIni,
            'aktivitasTerbaru' => $aktivitasTerbaru,
            'trendData' => $trendData,
            'chartData' => $chartData,
            'statusGudang' => $this->getWarehouseStatus($totalBarang, $totalBarangMasukBulanIni, $totalBarangKeluarBulanIni),
            'topBarang' => $topBarang,
            'stokMenipis' => $stokMenipis,
            'barangByKategori' => $barangByKategori,
        ];
    }

    // Other methods remain mostly unchanged, but fix usage of sum('jumlah') from BarangMasuk to DetailBrgMasuk accordingly

    public function getRecentActivities()
    {
        $activities = collect();

        // Get 3 latest incoming details transactions
        $barangMasuk = DetailBrgMasuk::with(['barang', 'brgMasuk', 'brgMasuk.author'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'masuk',
                    'icon' => 'fas fa-arrow-down',
                    'color' => 'success',
                    'title' => 'Barang Masuk',
                    'description' => $item->barang->nm_barang . ' - ' . $item->jumlah . ' ' . ($item->barang->satuan->nm_satuan ?? ''),
                    'author' => $item->brgMasuk->author->name ?? 'Unknown User',
                    'author_id' => $item->brgMasuk->author_id ?? null,
                    'time' => $item->created_at->diffForHumans(),
                    'created_at' => $item->created_at,
                ];
            });

        // Get 3 latest outgoing transactions
        $barangKeluar = DetailBrgKeluar::with(['barang', 'brgKeluar', 'brgKeluar.author'])
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'keluar',
                    'icon' => 'fas fa-arrow-up',
                    'color' => 'warning',
                    'title' => 'Barang Keluar',
                    'description' => $item->barang->nm_barang . ' - ' . $item->jumlah . ' ' . ($item->barang->satuan->nm_satuan ?? ''),
                    'author' => $item->brgKeluar->author->name ?? 'Unknown user',
                    'author_id' => $item->brgKeluar->author_id ?? null,
                    'time' => $item->created_at->diffForHumans(),
                    'created_at' => $item->created_at,
                ];
            });

        // Combine and sort by created time descending
        $activities = $barangMasuk->concat($barangKeluar)
            ->sortByDesc('created_at')
            ->take(6);

        // Add alert for low stock
        $stokMenipisAlert = Barang::where('stok', '<=', 10)
            ->where('stok', '>', 0)
            ->take(2)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'alert',
                    'icon' => 'fas fa-exclamation-triangle',
                    'color' => 'danger',
                    'title' => 'Stok Menipis',
                    'description' => $item->nm_barang . ' - Sisa ' . $item->stok . ' ' . ($item->satuan->nm_satuan ?? ''),
                    'author' => 'System',
                    'author_id' => null,
                    'time' => 'Peringatan aktif',
                    'created_at' => Carbon::now(),
                ];
            });

        return $activities->concat($stokMenipisAlert)->take(8)->values();
    }

    public function getTrendData()
    {
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;
        $lastMonth = Carbon::now()->subMonth()->month;
        $lastMonthYear = Carbon::now()->subMonth()->year;

        // Data current month - from details
        $currentMonthData = [
            'masuk' => DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($currentMonth, $currentYear) {
                $query->whereMonth('tgl_masuk', $currentMonth)
                    ->whereYear('tgl_masuk', $currentYear);
            })->sum('jumlah'),
            'keluar' => DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($currentMonth, $currentYear) {
                $query->whereMonth('tgl_keluar', $currentMonth)
                    ->whereYear('tgl_keluar', $currentYear);
            })->sum('jumlah'),
        ];

        // Data last month - from details
        $lastMonthData = [
            'masuk' => DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($lastMonth, $lastMonthYear) {
                $query->whereMonth('tgl_masuk', $lastMonth)
                    ->whereYear('tgl_masuk', $lastMonthYear);
            })->sum('jumlah'),
            'keluar' => DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($lastMonth, $lastMonthYear) {
                $query->whereMonth('tgl_keluar', $lastMonth)
                    ->whereYear('tgl_keluar', $lastMonthYear);
            })->sum('jumlah'),
        ];

        // Calculate percentage changes
        $trendMasuk = $lastMonthData['masuk'] > 0
            ? (($currentMonthData['masuk'] - $lastMonthData['masuk']) / $lastMonthData['masuk']) * 100
            : ($currentMonthData['masuk'] > 0 ? 100 : 0);

        $trendKeluar = $lastMonthData['keluar'] > 0
            ? (($currentMonthData['keluar'] - $lastMonthData['keluar']) / $lastMonthData['keluar']) * 100
            : ($currentMonthData['keluar'] > 0 ? 100 : 0);

        return [
            'masuk' => [
                'value' => $trendMasuk,
                'direction' => $trendMasuk >= 0 ? 'up' : 'down',
            ],
            'keluar' => [
                'value' => abs($trendKeluar),
                'direction' => $trendKeluar >= 0 ? 'up' : 'down',
            ],
        ];
    }

    public function getMonthlyChartData()
    {
        $months = [];
        $barangMasuk = [];
        $barangKeluar = [];

        // Get last 6 months data
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->month;
            $year = $date->year;

            $months[] = $date->format('M Y');

            // Barang masuk sum jumlah from detail for each month
            $masuk = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($month, $year) {
                $query->whereMonth('tgl_masuk', $month)
                    ->whereYear('tgl_masuk', $year);
            })->sum('jumlah');
            $barangMasuk[] = $masuk;

            // Barang keluar sum jumlah from details
            $keluar = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($month, $year) {
                $query->whereMonth('tgl_keluar', $month)
                    ->whereYear('tgl_keluar', $year);
            })->sum('jumlah');
            $barangKeluar[] = $keluar;
        }

        return [
            'labels' => $months,
            'barangMasuk' => $barangMasuk,
            'barangKeluar' => $barangKeluar,
        ];
    }

    public function getWarehouseStatus($totalBarang, $barangMasuk, $barangKeluar)
    {
        if ($barangKeluar == 0) {
            return $barangMasuk > 0
                ? ['status' => 'Optimal', 'class' => 'success']
                : ['status' => 'Stabil', 'class' => 'info'];
        }

        $ratio = $barangMasuk / $barangKeluar;

        if ($ratio > 1.2) {
            return ['status' => 'Optimal', 'class' => 'success'];
        } elseif ($ratio > 0.8) {
            return ['status' => 'Stabil', 'class' => 'info'];
        } elseif ($ratio > 0.5) {
            return ['status' => 'Perlu Perhatian', 'class' => 'warning'];
        } else {
            return ['status' => 'Kritis', 'class' => 'danger'];
        }
    }

    // Remaining API methods are adapted similarly, summing on details tables for jumlah instead of BarangMasuk directly

    public function getDashboardDataJson()
    {
        $data = $this->getDashboardData();
        return response()->json($data);
    }

    public function getRecentActivitiesJson()
    {
        $activities = $this->getRecentActivities();
        return response()->json($activities);
    }

    public function getBarangByKategori()
    {
        $data = $this->_getBarangByKategoriData();
        return response()->json($data);
    }

    public function getTopBarang()
    {
        $data = $this->_getTopBarangData();
        return response()->json($data);
    }

    public function getStokMenipis()
    {
        $data = $this->_getStokMenipisData();
        return response()->json($data);
    }

    public function getDailyReport(Request $request)
    {
        $date = $request->get('date', Carbon::now()->toDateString());

        $barangMasuk = DetailBrgMasuk::with('barang')
            ->whereHas('brgMasuk', function ($query) use ($date) {
                $query->whereDate('tgl_masuk', $date);
            })
            ->get();

        $barangKeluar = DetailBrgKeluar::with(['barang', 'brgKeluar'])
            ->whereHas('brgKeluar', function ($query) use ($date) {
                $query->whereDate('tgl_keluar', $date);
            })
            ->get();

        $totalMasuk = $barangMasuk->sum('jumlah');
        $totalKeluar = $barangKeluar->sum('jumlah');
        $nilaiMasuk = $barangMasuk->sum('total');

        // Calculate nilaiKeluar, assuming DetailBrgKeluar may not have total field
        $nilaiKeluar = $barangKeluar->sum(function ($item) {
            return $item->jumlah * ($item->barang->harga_rata_rata ?? 0);
        });

        return response()->json([
            'tanggal' => $date,
            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'nilai_masuk' => $nilaiMasuk,
            'nilai_keluar' => $nilaiKeluar,
            'selisih_stok' => $totalMasuk - $totalKeluar,
            'selisih_nilai' => $nilaiMasuk - $nilaiKeluar,
            'detail_masuk' => $barangMasuk,
            'detail_keluar' => $barangKeluar,
        ]);
    }

    public function getMonthlyReport(Request $request)
    {
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $barangMasuk = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($month, $year) {
            $query->whereMonth('tgl_masuk', $month)
                ->whereYear('tgl_masuk', $year);
        })->sum('jumlah');

        $barangKeluarQuery = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($month, $year) {
            $query->whereMonth('tgl_keluar', $month)
                ->whereYear('tgl_keluar', $year);
        });

        $barangKeluar = $barangKeluarQuery->sum('jumlah');

        $nilaiMasuk = BarangMasuk::whereMonth('tgl_masuk', $month)
            ->whereYear('tgl_masuk', $year)
            ->sum('total');

        // Calculate nilaiKeluar, assume no total field in DetailBrgKeluar
        $nilaiKeluar = DetailBrgKeluar::with('barang')
            ->whereHas('brgKeluar', function ($query) use ($month, $year) {
                $query->whereMonth('tgl_keluar', $month)
                    ->whereYear('tgl_keluar', $year);
            })
            ->get()
            ->sum(function ($item) {
                return $item->jumlah * ($item->barang->harga_rata_rata ?? 0);
            });

        // Data per day in month
        $dailyData = [];
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::createFromDate($year, $month, $day)->toDateString();

            $dailyMasuk = DetailBrgMasuk::whereHas('brgMasuk', function ($query) use ($date) {
                $query->whereDate('tgl_masuk', $date);
            })->sum('jumlah');

            $dailyKeluar = DetailBrgKeluar::whereHas('brgKeluar', function ($query) use ($date) {
                $query->whereDate('tgl_keluar', $date);
            })->sum('jumlah');

            $dailyData[] = [
                'tanggal' => $date,
                'masuk' => $dailyMasuk,
                'keluar' => $dailyKeluar,
            ];
        }

        return response()->json([
            'bulan' => $month,
            'tahun' => $year,
            'total_masuk' => $barangMasuk,
            'total_keluar' => $barangKeluar,
            'nilai_masuk' => $nilaiMasuk,
            'nilai_keluar' => $nilaiKeluar,
            'selisih_stok' => $barangMasuk - $barangKeluar,
            'selisih_nilai' => $nilaiMasuk - $nilaiKeluar,
            'data_harian' => $dailyData,
        ]);
    }
}
