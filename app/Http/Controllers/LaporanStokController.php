<?php

namespace App\Http\Controllers;

use PDF;
use Carbon\Carbon;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Barangkeluar;
use App\Models\DetailBrgKeluar;
use App\Models\DetailBrgMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class LaporanStokController extends Controller
{
    /**
     * Show the form for generating stock report.
     */
    public function laporanForm()
    {
        return view('dashboard.laporan_stok.form', [
            'title' => 'Laporan Stok Barang',
            'active' => 'laporan',
            'show' => 'laporan-stok',
            'barangs' => Barang::all()
        ]);
    }

    /**
     * Generate and display stock report based on filters.
     */
    public function generateLaporan(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|min:2020|max:' . (date('Y') + 1),
        ], [
            'bulan.required' => 'Bulan harus dipilih!',
            'bulan.between' => 'Bulan harus antara 1-12!',
            'tahun.required' => 'Tahun harus diisi!',
            'tahun.integer' => 'Tahun harus berupa angka!',
            'tahun.min' => 'Tahun minimal 2020!',
            'tahun.max' => 'Tahun maksimal ' . (date('Y') + 1) . '!',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal membuat laporan!');
        }

        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;
        $barang_id = $request->barang_id;
        $hargaRataRataAkhir = 0;

        // Periode laporan
        $startDate = Carbon::createFromFormat('Y-m-d', "$tahun-$bulan-01")->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m-d', "$tahun-$bulan-01")->endOfMonth();

        // Periode bulan sebelumnya untuk stok awal
        $prevMonth = $startDate->copy()->subMonth();
        $prevStartDate = $prevMonth->startOfMonth();
        $prevEndDate = $prevMonth->endOfMonth();

        // Hitung stok awal (stok akhir bulan sebelumnya)
        $stokAwal = $this->hitungStokAkhir($barang_id, $prevEndDate);

        // Dapatkan tanggal terakhir bulan sebelumnya
        $lastDateOfPrevMonth = $prevEndDate->format('Y-m-d');

        // Query barang
        $barangQuery = Barang::with(['kategori', 'satuan', 'supplier']);

        $barangs = $barangQuery->get();

        $laporanData = [];

        foreach ($barangs as $barang) {
            // Hitung stok awal (stok akhir bulan sebelumnya)
            $stokAwal = $this->hitungStokAkhir($barang->id, $prevEndDate);

            // Hitung barang masuk bulan ini
            $barangMasuk = DetailBrgMasuk::join('brg_masuk', 'detail_brg_masuk.brg_masuk_id', '=', 'brg_masuk.id')
                ->where('detail_brg_masuk.barang_id', $barang->id)
                ->whereBetween('brg_masuk.tgl_masuk', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->sum('detail_brg_masuk.jumlah');

            // Hitung barang keluar bulan ini
            $barangKeluar = DetailBrgKeluar::join('brg_keluar', 'detail_brg_keluar.brg_keluar_id', '=', 'brg_keluar.id')
                ->where('detail_brg_keluar.barang_id', $barang->id)
                ->whereBetween('brg_keluar.tgl_keluar', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->sum('detail_brg_keluar.jumlah');

            // Stok akhir
            $stokAkhir = $stokAwal + $barangMasuk - $barangKeluar;

            // PERBAIKAN: Gunakan average cost berdasarkan tanggal akhir bulan laporan
            $hargaSatuan = $barang->getAverageCostByDate($endDate->format('Y-m-d'));

            // Total nilai stok akhir
            $totalNilai = $stokAkhir * $hargaSatuan;

            // Jika ada pergerakan stok atau stok tersedia, tambahkan ke laporan
            if ($stokAwal > 0 || $barangMasuk > 0 || $barangKeluar > 0 || $stokAkhir > 0) {
                $laporanData[] = [
                    'barang' => $barang,
                    'stok_awal' => $stokAwal,
                    'barang_masuk' => $barangMasuk,
                    'barang_keluar' => $barangKeluar,
                    'stok_akhir' => $stokAkhir,
                    'harga_satuan' => $hargaSatuan,
                    'total_nilai' => $totalNilai,
                ];
            }
        }

        // Hitung total keseluruhan
        $totalStokAwal = collect($laporanData)->sum('stok_awal');
        $totalBarangMasuk = collect($laporanData)->sum('barang_masuk');
        $totalBarangKeluar = collect($laporanData)->sum('barang_keluar');
        $totalStokAkhir = collect($laporanData)->sum('stok_akhir');
        $totalNilaiKeseluruhan = collect($laporanData)->sum('total_nilai');

        // Nama bulan
        $bulanNames = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $periodTitle = $bulanNames[$bulan] . ' ' . $tahun;

        // Mendapatkan tanggal terakhir dari bulan
        $date = Carbon::createFromFormat('Y-m-d', "$tahun-$bulan-01")->endOfMonth();
        $lastDateOfMonth = $date->format('d') . ' ' . $bulanNames[$bulan] . ' ' . $date->format('Y');

        // Jika 1 Barang
        $transaksiGabungan = [];
        $selectedBarangStokAwal = 0;

        // Jika hanya satu barang yang dipilih, proses detail transaksi
        if ($barang_id && $barang_id != 'all') {
            // Hitung stok awal untuk barang yang dipilih
            $selectedBarangStokAwal = $this->hitungStokAkhir($barang_id, $prevEndDate);
            $stokBerjalan = $selectedBarangStokAwal;

            // Ambil barang dan harga rata-rata
            $barang = Barang::findOrFail($barang_id);
            $hargaRataRata = $barang->getAverageCostByDate($endDate->format('Y-m-d'));
            $hargaRataRataStokAwal = $barang->getAverageCostByDate($prevEndDate->format('Y-m-d'));
            
            // Siapkan data untuk dikirim ke view
            $hargaRataRataAkhir = $hargaRataRata; // Untuk konsistensi nama variabel di view

            // 1. Ambil barang masuk
            $barangMasukDetails = DetailBrgMasuk::with(['brgMasuk', 'barang'])
                ->join('brg_masuk', 'detail_brg_masuk.brg_masuk_id', '=', 'brg_masuk.id')
                ->where('detail_brg_masuk.barang_id', $barang_id)
                ->whereBetween('brg_masuk.tgl_masuk', [$startDate, $endDate])
                ->orderBy('brg_masuk.tgl_masuk')
                ->get();

            // 2. Ambil barang keluar
            $barangKeluarDetails = DetailBrgKeluar::with(['brgKeluar', 'barang'])
                ->join('brg_keluar', 'detail_brg_keluar.brg_keluar_id', '=', 'brg_keluar.id')
                ->where('detail_brg_keluar.barang_id', $barang_id)
                ->whereBetween('brg_keluar.tgl_keluar', [$startDate, $endDate])
                ->orderBy('brg_keluar.tgl_keluar')
                ->get();

            // 3. PERBAIKAN: Gabungkan semua transaksi tanpa update stok dulu
            $semuaTransaksi = [];

            // Tambahkan transaksi masuk
            foreach ($barangMasukDetails as $masuk) {
                $hargaSatuan = $masuk->harga;
                $totalNilai = $masuk->jumlah * $hargaSatuan;

                $semuaTransaksi[] = [
                    'tanggal' => $masuk->brgMasuk->tgl_masuk,
                    'jenis' => 'MASUK',
                    'jumlah' => $masuk->jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'total_nilai' => $totalNilai,
                    'no_transaksi' => $masuk->brgMasuk->no_brg_masuk,
                    'keterangan' => 'Pembelian barang'
                ];
            }

            // Tambahkan transaksi keluar
            foreach ($barangKeluarDetails as $keluar) {
                $hargaSatuanKeluar = $barang->getAverageCostByDate($keluar->brgKeluar->tgl_keluar);
                $totalNilai = $keluar->jumlah * $hargaSatuanKeluar;

                $semuaTransaksi[] = [
                    'tanggal' => $keluar->brgKeluar->tgl_keluar,
                    'jenis' => 'KELUAR',
                    'jumlah' => $keluar->jumlah,
                    'harga_satuan' => $hargaSatuanKeluar,
                    'total_nilai' => $totalNilai,
                    'no_transaksi' => $keluar->brgKeluar->no_brg_keluar,
                    'keterangan' => $keluar->brgKeluar->keperluan ?? '-'
                ];
            }

            // 4. Urutkan berdasarkan tanggal kronologis
            usort($semuaTransaksi, function ($a, $b) {
                return strtotime($a['tanggal']) - strtotime($b['tanggal']);
            });

            // 5. Proses transaksi berurutan dengan stok yang benar
            $transaksiGabungan = [];
            $stokBerjalan = $selectedBarangStokAwal;

            foreach ($semuaTransaksi as $trans) {
                $stokSebelum = $stokBerjalan;

                if ($trans['jenis'] == 'MASUK') {
                    $stokSesudah = $stokBerjalan + $trans['jumlah'];
                    $formattedJumlah = '+ ' . number_format($trans['jumlah'], 0, ',', '.');
                    $badgeClass = 'bg-success';
                    $textColor = 'text-success';
                } else {
                    $stokSesudah = $stokBerjalan - $trans['jumlah'];
                    $formattedJumlah = '- ' . number_format($trans['jumlah'], 0, ',', '.');
                    $badgeClass = 'bg-danger';
                    $textColor = 'text-danger';
                }

                $transaksiGabungan[] = [
                    'tanggal' => $trans['tanggal'],
                    'jenis' => $trans['jenis'],
                    'jumlah' => $trans['jumlah'],
                    'formatted_jumlah' => $formattedJumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'badge_class' => $badgeClass,
                    'text_color' => $textColor,
                    'harga_satuan' => $trans['harga_satuan'],
                    'total_nilai' => $trans['total_nilai'],
                    'no_transaksi' => $trans['no_transaksi'],
                    'hargaAvg' => $hargaRataRata,
                    'keterangan' => $trans['keterangan']
                ];

                // Update stok berjalan untuk transaksi berikutnya
                $stokBerjalan = $stokSesudah;
            }

            /// Validasi jika array kosong
            if (!empty($transaksiGabungan)) {
                $stokAkhir = end($transaksiGabungan)['stok_sesudah'];
                $totalNilaiKeseluruhan = $stokAkhir * $hargaRataRata;
            } else {
                // Jika tidak ada transaksi, gunakan stok awal
                $stokAkhir = $selectedBarangStokAwal;
                $totalNilaiKeseluruhan = $stokAkhir * $hargaRataRataStokAwal;
            }

        } else {
            // Hitung untuk semua barang (seperti sebelumnya)
            $totalNilaiKeseluruhan = collect($laporanData)->sum('total_nilai');
        }

        // dd([
        //     'stok_akhir' => $stokAkhir,
        //     'harga_rata_rata_akhir' => $hargaRataRataAkhir,
        //     'total_nilai_keseluruhan' => $totalNilaiKeseluruhan
        // ]);


        // Ambil data barang yang dipilih
        $selectedBarang = null;
        if ($barang_id && $barang_id != 'all') {
            $selectedBarang = Barang::find($barang_id);
        }

        return view('dashboard.laporan_stok.laporan', [
            'title' => 'Laporan Stok Barang',
            'active' => 'laporan',
            'show' => 'laporan-stok',
            'laporanData' => $laporanData,
            'periodTitle' => $periodTitle,
            'lastDateOfMonth' => $lastDateOfMonth,
            'lastDateOfPrevMonth' => $lastDateOfPrevMonth,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'stokAwal' => $stokAwal,
            'selectedBarang' => $selectedBarang,
            'selectedBarangStokAwal' => $selectedBarangStokAwal,
            'hargaRataRataStokAwal' => $hargaRataRataStokAwal ?? 0,
            'totalStokAwal' => $totalStokAwal,
            'totalBarangMasuk' => $totalBarangMasuk,
            'totalBarangKeluar' => $totalBarangKeluar,
            'totalStokAkhir' => $totalStokAkhir,
            'totalNilaiKeseluruhan' => $totalNilaiKeseluruhan,
            'transaksiGabungan' => $transaksiGabungan,
            'stokAkhir' => $stokAkhir,
            'hargaRataRataAkhir' => $hargaRataRataAkhir,
            'barangMasukDetails' => $barangMasukDetails ?? [],
            'barangKeluarDetails' => $barangKeluarDetails ?? [],
            'filter' => $request->all()
        ]);
    }

    /**
     * Hitung stok akhir sampai tanggal tertentu
     */
    private function hitungStokAkhir($barangId, $tanggalAkhir)
    {
        // Hitung total barang masuk sampai tanggal tersebut
        $totalMasuk = DetailBrgMasuk::join('brg_masuk', 'detail_brg_masuk.brg_masuk_id', '=', 'brg_masuk.id')
            ->where('detail_brg_masuk.barang_id', $barangId)
            ->where('brg_masuk.tgl_masuk', '<=', $tanggalAkhir->format('Y-m-d'))
            ->sum('detail_brg_masuk.jumlah');

        // Hitung total barang keluar sampai tanggal tersebut
        $totalKeluar = DetailBrgKeluar::join('brg_keluar', 'detail_brg_keluar.brg_keluar_id', '=', 'brg_keluar.id')
            ->where('detail_brg_keluar.barang_id', $barangId)
            ->where('brg_keluar.tgl_keluar', '<=', $tanggalAkhir->format('Y-m-d'))
            ->sum('detail_brg_keluar.jumlah');

        return $totalMasuk - $totalKeluar;
    }


    /**
     * Download report as PDF.
     */
    public function downloadPDF(Request $request)
    {
        $bulan = str_pad($request->bulan, 2, '0', STR_PAD_LEFT);
        $tahun = $request->tahun;
        $barang_id = $request->barang_id;
        $hargaRataRataAkhir = 0;

        // Periode laporan
        $startDate = Carbon::createFromFormat('Y-m-d', "$tahun-$bulan-01")->startOfMonth();
        $endDate = Carbon::createFromFormat('Y-m-d', "$tahun-$bulan-01")->endOfMonth();

        // Periode bulan sebelumnya untuk stok awal
        $prevMonth = $startDate->copy()->subMonth();
        $prevStartDate = $prevMonth->startOfMonth();
        $prevEndDate = $prevMonth->endOfMonth();

        // Hitung stok awal (stok akhir bulan sebelumnya)
        $stokAwal = $this->hitungStokAkhir($barang_id, $prevEndDate);

        // Dapatkan tanggal terakhir bulan sebelumnya
        $lastDateOfPrevMonth = $prevEndDate->format('Y-m-d');

        // Query barang
        $barangQuery = Barang::with(['kategori', 'satuan', 'supplier']);

        $barangs = $barangQuery->get();

        $laporanData = [];

        foreach ($barangs as $barang) {
            // Hitung stok awal (stok akhir bulan sebelumnya)
            $stokAwal = $this->hitungStokAkhir($barang->id, $prevEndDate);

            // Hitung barang masuk bulan ini
            $barangMasuk = DetailBrgMasuk::join('brg_masuk', 'detail_brg_masuk.brg_masuk_id', '=', 'brg_masuk.id')
                ->where('detail_brg_masuk.barang_id', $barang->id)
                ->whereBetween('brg_masuk.tgl_masuk', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->sum('detail_brg_masuk.jumlah');

            // Hitung barang keluar bulan ini
            $barangKeluar = DetailBrgKeluar::join('brg_keluar', 'detail_brg_keluar.brg_keluar_id', '=', 'brg_keluar.id')
                ->where('detail_brg_keluar.barang_id', $barang->id)
                ->whereBetween('brg_keluar.tgl_keluar', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
                ->sum('detail_brg_keluar.jumlah');

            // Stok akhir
            $stokAkhir = $stokAwal + $barangMasuk - $barangKeluar;

            // PERBAIKAN: Gunakan average cost berdasarkan tanggal akhir bulan laporan
            $hargaSatuan = $barang->getAverageCostByDate($endDate->format('Y-m-d'));

            // Total nilai stok akhir
            $totalNilai = $stokAkhir * $hargaSatuan;

            // Jika ada pergerakan stok atau stok tersedia, tambahkan ke laporan
            if ($stokAwal > 0 || $barangMasuk > 0 || $barangKeluar > 0 || $stokAkhir > 0) {
                $laporanData[] = [
                    'barang' => $barang,
                    'stok_awal' => $stokAwal,
                    'barang_masuk' => $barangMasuk,
                    'barang_keluar' => $barangKeluar,
                    'stok_akhir' => $stokAkhir,
                    'harga_satuan' => $hargaSatuan,
                    'total_nilai' => $totalNilai,
                ];
            }
        }

        // Hitung total keseluruhan
        $totalStokAwal = collect($laporanData)->sum('stok_awal');
        $totalBarangMasuk = collect($laporanData)->sum('barang_masuk');
        $totalBarangKeluar = collect($laporanData)->sum('barang_keluar');
        $totalStokAkhir = collect($laporanData)->sum('stok_akhir');
        $totalNilaiKeseluruhan = collect($laporanData)->sum('total_nilai');

        // Nama bulan
        $bulanNames = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember'
        ];

        $periodTitle = $bulanNames[$bulan] . ' ' . $tahun;

        // Mendapatkan tanggal terakhir dari bulan
        $date = Carbon::createFromFormat('Y-m-d', "$tahun-$bulan-01")->endOfMonth();
        $lastDateOfMonth = $date->format('d') . ' ' . $bulanNames[$bulan] . ' ' . $date->format('Y');

        // Jika 1 Barang
        $transaksiGabungan = [];
        $selectedBarangStokAwal = 0;

        // SOLUSI: Gabungkan semua transaksi berdasarkan tanggal kronologis

        // Jika hanya satu barang yang dipilih, proses detail transaksi
        if ($barang_id && $barang_id != 'all') {
            // Hitung stok awal untuk barang yang dipilih
            $selectedBarangStokAwal = $this->hitungStokAkhir($barang_id, $prevEndDate);
            $stokBerjalan = $selectedBarangStokAwal;

            // Ambil barang dan harga rata-rata
            $barang = Barang::findOrFail($barang_id);
            $hargaRataRata = $barang->getAverageCostByDate($endDate->format('Y-m-d'));
            $hargaRataRataStokAwal = $barang->getAverageCostByDate($prevEndDate->format('Y-m-d'));
            $hargaRataRataAkhir = $hargaRataRata;

            // 1. Ambil barang masuk
            $barangMasukDetails = DetailBrgMasuk::with(['brgMasuk', 'barang'])
                ->join('brg_masuk', 'detail_brg_masuk.brg_masuk_id', '=', 'brg_masuk.id')
                ->where('detail_brg_masuk.barang_id', $barang_id)
                ->whereBetween('brg_masuk.tgl_masuk', [$startDate, $endDate])
                ->orderBy('brg_masuk.tgl_masuk')
                ->get();

            // 2. Ambil barang keluar
            $barangKeluarDetails = DetailBrgKeluar::with(['brgKeluar', 'barang'])
                ->join('brg_keluar', 'detail_brg_keluar.brg_keluar_id', '=', 'brg_keluar.id')
                ->where('detail_brg_keluar.barang_id', $barang_id)
                ->whereBetween('brg_keluar.tgl_keluar', [$startDate, $endDate])
                ->orderBy('brg_keluar.tgl_keluar')
                ->get();

            // 3. PERBAIKAN: Gabungkan semua transaksi tanpa update stok dulu
            $semuaTransaksi = [];

            // Tambahkan transaksi masuk
            foreach ($barangMasukDetails as $masuk) {
                $hargaSatuan = $masuk->harga;
                $totalNilai = $masuk->jumlah * $hargaSatuan;

                $semuaTransaksi[] = [
                    'tanggal' => $masuk->brgMasuk->tgl_masuk,
                    'jenis' => 'MASUK',
                    'jumlah' => $masuk->jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'total_nilai' => $totalNilai,
                    'no_transaksi' => $masuk->brgMasuk->no_brg_masuk,
                    'keterangan' => 'Pembelian barang'
                ];
            }

            // Tambahkan transaksi keluar
            foreach ($barangKeluarDetails as $keluar) {
                $hargaSatuanKeluar = $barang->getAverageCostByDate($keluar->brgKeluar->tgl_keluar);
                $totalNilai = $keluar->jumlah * $hargaSatuanKeluar;

                $semuaTransaksi[] = [
                    'tanggal' => $keluar->brgKeluar->tgl_keluar,
                    'jenis' => 'KELUAR',
                    'jumlah' => $keluar->jumlah,
                    'harga_satuan' => $hargaSatuanKeluar,
                    'total_nilai' => $totalNilai,
                    'no_transaksi' => $keluar->brgKeluar->no_brg_keluar,
                    'keterangan' => $keluar->brgKeluar->keperluan ?? '-'
                ];
            }

            // 4. Urutkan berdasarkan tanggal kronologis
            usort($semuaTransaksi, function ($a, $b) {
                return strtotime($a['tanggal']) - strtotime($b['tanggal']);
            });

            // 5. Proses transaksi berurutan dengan stok yang benar
            $transaksiGabungan = [];
            $stokBerjalan = $selectedBarangStokAwal;

            foreach ($semuaTransaksi as $trans) {
                $stokSebelum = $stokBerjalan;

                if ($trans['jenis'] == 'MASUK') {
                    $stokSesudah = $stokBerjalan + $trans['jumlah'];
                    $formattedJumlah = '+ ' . number_format($trans['jumlah'], 0, ',', '.');
                    $badgeClass = 'bg-success';
                    $textColor = 'green';
                } else {
                    $stokSesudah = $stokBerjalan - $trans['jumlah'];
                    $formattedJumlah = '- ' . number_format($trans['jumlah'], 0, ',', '.');
                    $badgeClass = 'bg-danger';
                    $textColor = 'red';
                }

                $transaksiGabungan[] = [
                    'tanggal' => $trans['tanggal'],
                    'jenis' => $trans['jenis'],
                    'jumlah' => $trans['jumlah'],
                    'formatted_jumlah' => $formattedJumlah,
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $stokSesudah,
                    'badge_class' => $badgeClass,
                    'text_color' => $textColor,
                    'harga_satuan' => $trans['harga_satuan'],
                    'total_nilai' => $trans['total_nilai'],
                    'no_transaksi' => $trans['no_transaksi'],
                    'hargaAvg' => $hargaRataRata,
                    'keterangan' => $trans['keterangan']
                ];

                // Update stok berjalan untuk transaksi berikutnya
                $stokBerjalan = $stokSesudah;
            }

            // 6. Hitung total nilai dengan stok akhir yang benar
            if (!empty($transaksiGabungan)) {
                $stokAkhir = end($transaksiGabungan)['stok_sesudah'];
            } else {
                $stokAkhir = $selectedBarangStokAwal;
            }

            
            $totalNilaiKeseluruhan = $stokAkhir * $hargaRataRataAkhir;
        }
        // Ambil data barang yang dipilih
        $selectedBarang = null;
        if ($barang_id && $barang_id != 'all') {
            $selectedBarang = Barang::find($barang_id);
        }

        // Buat filename untuk PDF
        $filename = 'laporan_stok_' . preg_replace('/[\/\\\\]/', '_', $periodTitle);
        if ($selectedBarang) {
            $filename .= '_' . str_replace([' ', '/', '\\'], '_', $selectedBarang->nm_barang);
        }


        $filename .= '.pdf';

        // Menggunakan DomPDF untuk membuat dan mengunduh PDF
        $pdf = PDF::loadView('dashboard.laporan_stok.pdf-laporan', [
            'laporanData' => $laporanData,
            'periodTitle' => $periodTitle,
            'lastDateOfMonth' => $lastDateOfMonth,
            'lastDateOfPrevMonth' => $lastDateOfPrevMonth,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'stokAwal' => $stokAwal,
            'selectedBarang' => $selectedBarang,
            'selectedBarangStokAwal' => $selectedBarangStokAwal,
            'hargaRataRataStokAwal' => $hargaRataRataStokAwal ?? 0,
            'totalStokAwal' => $totalStokAwal,
            'totalBarangMasuk' => $totalBarangMasuk,
            'totalBarangKeluar' => $totalBarangKeluar,
            'totalStokAkhir' => $totalStokAkhir,
            'totalNilaiKeseluruhan' => $totalNilaiKeseluruhan,
            'transaksiGabungan' => $transaksiGabungan,
            'stokAkhir' => $stokAkhir,
            'hargaRataRataAkhir' => $hargaRataRataAkhir,
            'barangMasukDetails' => $barangMasukDetails ?? [],
            'barangKeluarDetails' => $barangKeluarDetails ?? [],
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
