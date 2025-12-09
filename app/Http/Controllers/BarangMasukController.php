<?php

namespace App\Http\Controllers;

use Log;
use PDF;
use Exception;
use App\Models\Barang;
use App\Models\Barangkeluar;
use App\Models\BarangMasuk;
use App\Models\DetailBrgKeluar;
use Illuminate\Http\Request;
use App\Models\DetailBrgMasuk;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BarangMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // // Generate kode transaksi otomatis
        // $lastTransaction = BarangMasuk::orderBy('id', 'desc')->first();

        // if ($lastTransaction) {
        //     // Extract nomor urut dari kode transaksi terakhir
        //     $lastNumber = intval(substr($lastTransaction->kd_transaksi, 3));
        //     $newNumber = $lastNumber + 1;
        // } else {
        //     $newNumber = 1;
        // }

        // // Format nomor dengan leading zeros (001, 002, dll)
        // $kodeTransaksi = 'BM-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // Initialize query
        $barangmasuks = BarangMasuk::with('details.barang') // Eager load details and barang
            ->orderBy('tgl_masuk', 'asc');

        // Apply date filter if requested
        if ($request->filled(['start_date', 'end_date'])) {
            $barangmasuks->whereBetween('tgl_masuk', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Execute the query
        $barangmasuks = $barangmasuks->get();

        return view('dashboard.brg_masuk.index', [
            'title' => 'Daftar Barang Masuk',
            'active' => 'barangmasuk',
            'show' => 'barangmasuk',
            'barangs' => Barang::all(),
            'barangmasuks' => $barangmasuks,

        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'no_pib' => 'required|unique:brg_masuk,no_pib',
            'tgl_masuk' => 'required|date',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah.*' => 'required|numeric|min:1',
            'harga.*' => 'required|numeric|min:1',
            'total.*' => 'required|numeric|min:1',
        ], [
            // Pesan untuk 'no_pib'
            'no_pib.required' => 'Nomor PIB wajib diisi.',
            'no_pib.unique' => 'Nomor PIB ini sudah digunakan.',

            // Pesan untuk 'tgl_masuk'
            'tgl_masuk.required' => 'Tanggal Masuk wajib diisi.',
            'tgl_masuk.date' => 'Format Tanggal Masuk tidak valid.',

            // Pesan untuk input array 'barang_id.*'
            'barang_id.*.required' => 'Barang pada setiap baris wajib dipilih.',
            'barang_id.*.exists' => 'Barang yang dipilih tidak valid atau tidak ada dalam database.',

            // Pesan untuk input array 'jumlah.*'
            'jumlah.*.required' => 'Jumlah pada setiap baris wajib diisi.',
            'jumlah.*.numeric' => 'Jumlah harus berupa angka.',
            'jumlah.*.min' => 'Jumlah barang minimal harus 1.',

            // Pesan untuk input array 'harga.*'
            'harga.*.required' => 'Harga pada setiap baris wajib diisi.',
            'harga.*.numeric' => 'Harga harus berupa angka.',
            'harga.*.min' => 'Harga tidak boleh sama dengan 0 atau negatif.',

            // Pesan untuk input array 'total.*'
            'total.*.required' => 'Total pada setiap baris wajib diisi.',
            'total.*.numeric' => 'Total harus berupa angka.',
            'total.*.min' => 'Harga tidak boleh sama dengan 0 atau negatif',
        ]);

        if ($validator->fails()) {
            \Log::info($validator->errors()->all()); // Log all validation errors
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan barang masuk baru!');
        }

        try {
            DB::beginTransaction();

            // Calculate total
            $totalKeseluruhan = 0;
            if (is_array($request->total)) {
                $totalKeseluruhan = array_sum($request->total);
            }

            // Create header for barang masuk
            $barangMasuk = BarangMasuk::create([
                'no_pib' => $request->no_pib,
                'tgl_masuk' => $request->tgl_masuk,
                'total' => $totalKeseluruhan,
                'keterangan' => $request->keterangan,
                'author_id' => auth()->id(),
            ]);

            // Save detail barang masuk and update average cost
            if (is_array($request->barang_id)) {
                foreach ($request->barang_id as $index => $barangId) {
                    $jumlah = $request->jumlah[$index];
                    $harga = $request->harga[$index];

                    // Buat detail barang masuk
                    DetailBrgMasuk::create([
                        'brg_masuk_id' => $barangMasuk->id,
                        'barang_id' => $barangId,
                        'jumlah' => $jumlah,
                        'harga' => $harga,
                        'total' => $request->total[$index],
                    ]);

                    // Update stock dan average cost
                    $barang = Barang::find($barangId);
                    if ($barang) {
                        // Update stok terlebih dahulu
                        $barang->updateStok($jumlah, false); // false for incoming stock

                        $barang->updateAverageCostByTanggalMasuk(
                            $jumlah,
                            $harga,
                            $barangMasuk->tgl_masuk  // <-- PENTING: Gunakan tgl_masuk dari barang masuk
                        );
                    }
                }
            }

            DB::commit();

            return redirect()->route('barangMasuk.index')
                ->with('success', 'Barang masuk berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(BarangMasuk $barangMasuk)
    {
        $title = 'Detail Barang Masuk';
        // Find the barang masuk record by ID with its relationship to barang and satuan
        $brgMasuk = $barangMasuk->load(['author', 'details.barang.supplier']);

        // Calculate total quantity
        $totalQuantity = $brgMasuk->details->sum('jumlah');
        return view('dashboard.brg_masuk.show', compact('brgMasuk', 'title', 'totalQuantity'));
    }

    public function generatePdf($id)
    {
        $brgMasuk = BarangMasuk::with(['details.barang.satuan', 'details.barang.supplier', 'author'])
            ->findOrFail($id);

        $totalQuantity = $brgMasuk->details->sum('jumlah');

        $printData = [
            'printed_at' => now()->format('d/m/Y H:i:s'),
            'printed_by' => auth()->user()->name,
            'company_name' => config('app.name', 'PT. PROVENTA PERSADA PROTEKSI'),
            'company_email' => 'sales@proventapersada.com'
        ];

        // Jika menggunakan DomPDF atau library PDF lainnya

        // Ganti simbol "/" dan "\" dengan "-"
        $filename = 'barang-masuk-' . str_replace(['/', '\\'], '_', $brgMasuk->no_pib) . '.pdf';
        $pdf = PDF::loadView('dashboard.brg_masuk.print', compact('brgMasuk', 'printData', 'totalQuantity'));
        return $pdf->download($filename);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangMasuk $barangMasuk)
    {
        //
    }

    public function editJson($id)
    {
        $barangMasuk = BarangMasuk::findOrFail($id); // Sesuaikan dengan nama model Anda
        $details = DetailBrgMasuk::with('barang') // Sesuaikan dengan nama model detail Anda
            ->where('brg_masuk_id', $id) // Sesuaikan dengan nama kolom foreign key
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'barang_id' => $item->barang_id,
                    'jumlah' => $item->jumlah,
                    'harga' => $item->harga,
                    'total' => $item->total, // atau $item->subtotal, sesuai dengan nama kolom
                    'subtotal' => $item->total // untuk kompatibilitas
                ];
            });

        return response()->json([
            'barangMasuk' => $barangMasuk,
            'details' => $details
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi similar dengan store
        $validator = Validator::make($request->all(), [
            'no_pib' => 'required|unique:brg_masuk,no_pib,' . $id,
            'tgl_masuk' => 'required|date',
            'barang_id.*' => 'required|exists:barang,id',
            'jumlah.*' => 'required|numeric|min:1',
            'harga.*' => 'required|numeric|min:0',
            'total.*' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal mengupdate barang masuk!');
        }

        try {
            DB::beginTransaction();

            $barangMasuk = BarangMasuk::findOrFail($id);

            // Kembalikan stok lama
            foreach ($barangMasuk->details as $detail) {
                $barang = Barang::find($detail->barang_id);
                if ($barang) {
                    $barang->updateStok($detail->jumlah, true); // true untuk mengurangi stok (kembalikan)
                }
            }

            // Hapus detail lama
            $barangMasuk->details()->delete();

            // Hitung total baru
            $totalKeseluruhan = is_array($request->total) ? array_sum($request->total) : 0;

            // Update header
            $barangMasuk->update([
                'no_pib' => $request->no_pib,
                'tgl_masuk' => $request->tgl_masuk,
                'total' => $totalKeseluruhan,
                'keterangan' => $request->keterangan,
            ]);

            // Buat detail baru dan update stok
            if (is_array($request->barang_id)) {
                foreach ($request->barang_id as $index => $barangId) {
                    DetailBrgMasuk::create([
                        'brg_masuk_id' => $barangMasuk->id,
                        'barang_id' => $barangId,
                        'jumlah' => $request->jumlah[$index],
                        'harga' => $request->harga[$index],
                        'total' => $request->total[$index],
                    ]);

                    // Update stok dengan data baru
                    $barang = Barang::find($barangId);
                    if ($barang) {
                        $barang->updateStok($request->jumlah[$index], false);
                    }
                }
            }

            DB::commit();

            return redirect()->route('barangMasuk.index')
                ->with('success', 'Barang masuk berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $barangMasuk = BarangMasuk::with('details')->findOrFail($id);

            // Kembalikan stok
            foreach ($barangMasuk->details as $detail) {
                $barang = Barang::find($detail->barang_id);
                if ($barang) {
                    $barang->updateStok($detail->jumlah, true); // true untuk mengurangi stok
                }
            }

            // Hapus detail dan header
            $barangMasuk->details()->delete();
            $barangMasuk->delete();

            DB::commit();

            return redirect()->route('barangMasuk.index')
                ->with('success', 'Barang masuk berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function laporanForm()
    {
        return view('dashboard.brg_masuk.laporan-form', [
            'title' => 'Laporan Barang Masuk',
            'active' => 'barangmasuk',
            'show' => 'laporan-barangmasuk',
            'barangs' => Barang::all()
        ]);
    }

    /**
     * Generate and display report based on filters.
     */
    public function generateLaporan(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ], [
            'start_date.required' => 'Tanggal awal harus diisi!',
            'start_date.date' => 'Format tanggal awal tidak valid!',
            'end_date.required' => 'Tanggal akhir harus diisi!',
            'end_date.date' => 'Format tanggal akhir tidak valid!',
            'end_date.after_or_equal' => 'Tanggal akhir harus setelah atau sama dengan tanggal awal!',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal membuat laporan!');
        }

        // Inisialisasi query
        $query = BarangMasuk::whereBetween('tgl_masuk', [$request->start_date, $request->end_date]);

        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            // Filter transaksi yang memiliki barang yang dipilih
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('barang_id', $request->barang_id);
            });

            // Eager load hanya detail untuk barang yang dipilih
            $query->with(['details' => function ($q) use ($request) {
                $q->where('barang_id', $request->barang_id)
                    ->with('barang.satuan');
            }]);
        } else {
            // Jika tidak ada filter barang, load semua details
            $query->with('details.barang.satuan');
        }

        $query->orderBy('tgl_masuk', 'asc');

        // Dapatkan data
        $barangmasuks = $query->get();

        // Hitung total
        $totalBarang = $barangmasuks->sum(function ($brg) {
            return $brg->details->sum('jumlah');
        });
        $totalNilai = $barangmasuks->sum('total');

        // Format tanggal untuk judul laporan
        $startDate = date('d-m-Y', strtotime($request->start_date));
        $endDate = date('d-m-Y', strtotime($request->end_date));

        // Ambil data barang jika filter barang digunakan
        $selectedBarang = null;
        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            $selectedBarang = Barang::find($request->barang_id);
        }

        // Ambil data barang jika filter barang digunakan
        $selectedBarangId = null; // Initialize selectedBarangId
        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            $selectedBarangId = $request->barang_id; // Store the selected barang ID
        }


        // Cek jika ini adalah laporan bulanan
        $isBulanan = $request->filled(['bulan', 'tahun']);
        $periodTitle = '';

        if ($isBulanan) {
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

            $periodTitle = $bulanNames[$request->bulan] . ' ' . $request->tahun;
        }

        // Summary calculation
        $summaryBarang = [];

        $barangkeluars = Barangkeluar::whereBetween('tgl_keluar', [$request->start_date, $request->end_date])
            ->with('details.barang.satuan')
            ->get();

        // Hitung total barang masuk dalam periode
        foreach ($barangmasuks as $brg) {
            foreach ($brg->details as $detail) {
                $kategori = $detail->barang->kategori ? $detail->barang->kategori->nm_kategori : '';
                $namaBarang = $detail->barang ? $detail->barang->nm_barang : 'N/A';
                $satuan = $detail->barang->satuan ? $detail->barang->satuan->nm_satuan : '';
                $barangId = $detail->barang ? $detail->barang->id : null;
                $key = $namaBarang . '|' . $satuan;

                if (!isset($summaryBarang[$key])) {
                    $summaryBarang[$key] = [
                        'kategori' => $kategori,
                        'nama' => $namaBarang,
                        'satuan' => $satuan,
                        'barang_id' => $barangId,
                        'jumlah_masuk' => 0,
                        'jumlah_keluar' => 0, // initialize field
                        'stok_awal' => 0,
                        'total_stok' => 0
                    ];
                }
                $summaryBarang[$key]['jumlah_masuk'] += $detail->jumlah;
            }
        }

        // Hitung total barang keluar dalam periode
        foreach ($barangkeluars as $brg) {
            foreach ($brg->details as $detail) {
                $kategori = $detail->barang->kategori ? $detail->barang->kategori->nm_kategori : '';
                $namaBarang = $detail->barang ? $detail->barang->nm_barang : 'N/A';
                $satuan = $detail->barang->satuan ? $detail->barang->satuan->nm_satuan : '';
                $barangId = $detail->barang ? $detail->barang->id : null;
                $key = $namaBarang . '|' . $satuan;
                if (!isset($summaryBarang[$key])) {
                    $summaryBarang[$key] = [
                        'kategori' => $kategori,
                        'nama' => $namaBarang,
                        'satuan' => $satuan,
                        'barang_id' => $barangId,
                        'jumlah_masuk' => 0,
                        'jumlah_keluar' => 0, // initialize field
                        'stok_awal' => 0,
                        'total_stok' => 0,
                    ];
                }
                $summaryBarang[$key]['jumlah_keluar'] += $detail->jumlah;
            }
        }

        // Hitung stok akhir bulan sebelumnya untuk setiap barang
        foreach ($summaryBarang as $key => &$item) {
            if ($item['barang_id']) {
                // Ambil tanggal awal periode untuk menghitung stok sebelumnya
                $tanggalAwal = isset($startDate) ? $startDate : date('Y-m-01');
                $tanggalSebelumnya = date('Y-m-t', strtotime($tanggalAwal . ' -1 month'));

                // Hitung total barang masuk sampai akhir bulan sebelumnya
                $totalMasukSebelumnya = DetailBrgMasuk::whereHas('brgMasuk', function ($q) use ($tanggalSebelumnya) {
                    $q->where('tgl_masuk', '<=', $tanggalSebelumnya);
                })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // Hitung total barang keluar sampai akhir bulan sebelumnya
                $totalKeluarSebelumnya = DetailBrgKeluar::whereHas('brgKeluar', function ($q) use ($tanggalSebelumnya) {
                    $q->where('tgl_keluar', '<=', $tanggalSebelumnya);
                })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // Stok akhir bulan sebelumnya
                $item['stok_awal'] = $totalMasukSebelumnya - $totalKeluarSebelumnya;

                // Total stok sekarang: stok awal + masuk periode - keluar periode
                $item['total_stok'] = $item['stok_awal'] + $item['jumlah_masuk'] - $item['jumlah_keluar'];
            }
        }

        // Sort berdasarkan nama barang
        ksort($summaryBarang);

        return view('dashboard.brg_masuk.laporan', [
            'title' => 'Laporan Barang Masuk',
            'active' => 'barangmasuk',
            'show' => 'laporan-barangmasuk',
            'barangmasuks' => $barangmasuks,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedBarang' => $selectedBarang,
            'selectedBarangId' => $selectedBarangId,
            'totalBarang' => $totalBarang,
            'totalNilai' => $totalNilai,
            'isBulanan' => $isBulanan,
            'periodTitle' => $periodTitle,
            'filter' => $request->all(),
            'summaryBarang' => $summaryBarang // Pass summaryBarang to the view
        ]);
    }

    public function downloadPDF(Request $request)
    {
        $query = BarangMasuk::whereBetween('tgl_masuk', [$request->start_date, $request->end_date]);

        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            // Filter transaksi yang memiliki barang yang dipilih
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('barang_id', $request->barang_id);
            });

            // Eager load hanya detail untuk barang yang dipilih
            $query->with(['details' => function ($q) use ($request) {
                $q->where('barang_id', $request->barang_id)
                    ->with('barang.satuan');
            }]);
        } else {
            // Jika tidak ada filter barang, load semua details
            $query->with('details.barang.satuan');
        }

        $query->orderBy('tgl_masuk', 'asc');

        // Dapatkan data
        $barangmasuks = $query->get();

        // Hitung total
        $totalBarang = $barangmasuks->sum(function ($brg) {
            return $brg->details->sum('jumlah');
        });
        $totalNilai = $barangmasuks->sum('total');

        // Format tanggal untuk judul laporan
        $startDate = date('d-m-Y', strtotime($request->start_date));
        $endDate = date('d-m-Y', strtotime($request->end_date));

        // Ambil data barang jika filter barang digunakan
        $selectedBarang = null;
        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            $selectedBarang = Barang::find($request->barang_id);
        }

        // Ambil data barang jika filter barang digunakan
        $selectedBarangId = null; // Initialize selectedBarangId
        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            $selectedBarangId = $request->barang_id; // Store the selected barang ID
        }


        // Cek jika ini adalah laporan bulanan
        $isBulanan = $request->filled(['bulan', 'tahun']);
        $periodTitle = '';

        if ($isBulanan) {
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

            $periodTitle = $bulanNames[$request->bulan] . ' ' . $request->tahun;
        }

        // Summary calculation
        $summaryBarang = [];

        $barangkeluars = Barangkeluar::whereBetween('tgl_keluar', [$request->start_date, $request->end_date])
            ->with('details.barang.satuan')
            ->get();

        // Hitung total barang masuk dalam periode
        foreach ($barangmasuks as $brg) {
            foreach ($brg->details as $detail) {
                $kategori = $detail->barang->kategori ? $detail->barang->kategori->nm_kategori : '';
                $namaBarang = $detail->barang ? $detail->barang->nm_barang : 'N/A';
                $satuan = $detail->barang->satuan ? $detail->barang->satuan->nm_satuan : '';
                $barangId = $detail->barang ? $detail->barang->id : null;
                $key = $namaBarang . '|' . $satuan;

                if (!isset($summaryBarang[$key])) {
                    $summaryBarang[$key] = [
                        'kategori' => $kategori,
                        'nama' => $namaBarang,
                        'satuan' => $satuan,
                        'barang_id' => $barangId,
                        'jumlah_masuk' => 0,
                        'jumlah_keluar' => 0, // initialize field
                        'stok_awal' => 0,
                        'total_stok' => 0
                    ];
                }
                $summaryBarang[$key]['jumlah_masuk'] += $detail->jumlah;
            }
        }

        // Hitung total barang keluar dalam periode
        foreach ($barangkeluars as $brg) {
            foreach ($brg->details as $detail) {
                $kategori = $detail->barang->kategori ? $detail->barang->kategori->nm_kategori : '';
                $namaBarang = $detail->barang ? $detail->barang->nm_barang : 'N/A';
                $satuan = $detail->barang->satuan ? $detail->barang->satuan->nm_satuan : '';
                $barangId = $detail->barang ? $detail->barang->id : null;
                $key = $namaBarang . '|' . $satuan;
                if (!isset($summaryBarang[$key])) {
                    $summaryBarang[$key] = [
                        'kategori' => $kategori,
                        'nama' => $namaBarang,
                        'satuan' => $satuan,
                        'barang_id' => $barangId,
                        'jumlah_masuk' => 0,
                        'jumlah_keluar' => 0, // initialize field
                        'stok_awal' => 0,
                        'total_stok' => 0,
                    ];
                }
                $summaryBarang[$key]['jumlah_keluar'] += $detail->jumlah;
            }
        }

        // Hitung stok akhir bulan sebelumnya untuk setiap barang
        foreach ($summaryBarang as $key => &$item) {
            if ($item['barang_id']) {
                // Ambil tanggal awal periode untuk menghitung stok sebelumnya
                $tanggalAwal = isset($startDate) ? $startDate : date('Y-m-01');
                $tanggalSebelumnya = date('Y-m-t', strtotime($tanggalAwal . ' -1 month'));

                // Hitung total barang masuk sampai akhir bulan sebelumnya
                $totalMasukSebelumnya = DetailBrgMasuk::whereHas('brgMasuk', function ($q) use ($tanggalSebelumnya) {
                    $q->where('tgl_masuk', '<=', $tanggalSebelumnya);
                })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // Hitung total barang keluar sampai akhir bulan sebelumnya
                $totalKeluarSebelumnya = DetailBrgKeluar::whereHas('brgKeluar', function ($q) use ($tanggalSebelumnya) {
                    $q->where('tgl_keluar', '<=', $tanggalSebelumnya);
                })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // Stok akhir bulan sebelumnya
                $item['stok_awal'] = $totalMasukSebelumnya - $totalKeluarSebelumnya;

                // Total stok sekarang: stok awal + masuk periode - keluar periode
                $item['total_stok'] = $item['stok_awal'] + $item['jumlah_masuk'] - $item['jumlah_keluar'];
            }
        }

        // Sort berdasarkan nama barang
        ksort($summaryBarang);

        // Buat filename untuk PDF
        $filename = 'laporan_barang_masuk_';
        $filename .= $isBulanan ? preg_replace('/[\/\\\\]/', '_', $periodTitle)
            : preg_replace('/[\/\\\\]/', '_', $startDate) . '_sd_' . preg_replace('/[\/\\\\]/', '_', $endDate);

        if ($selectedBarang) {
            $filename .= '_' . str_replace([' ', '/', '\\'], '_', $selectedBarang->nm_barang);
        }
        $filename .= '.pdf';


        // Menggunakan DomPDF untuk membuat dan mengunduh PDF
        $pdf = PDF::loadView('dashboard.brg_masuk.pdf-laporan', [
            'barangmasuks' => $barangmasuks,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedBarang' => $selectedBarang,
            'totalBarang' => $totalBarang,
            'totalNilai' => $totalNilai,
            'isBulanan' => $isBulanan,
            'periodTitle' => $periodTitle,
            'selectedBarangId' => $selectedBarangId,
            'summaryBarang' => $summaryBarang // Pass summaryBarang to the view
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }
}
