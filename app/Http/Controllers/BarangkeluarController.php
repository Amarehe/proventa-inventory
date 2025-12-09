<?php

namespace App\Http\Controllers;

use Log;
use PDF;
use Exception;
use Carbon\Carbon;
use App\Models\Barang;
use App\Models\Customer;
use App\Models\Barangkeluar;
use Illuminate\Http\Request;
use App\Models\DetailBrgKeluar;
use App\Models\BarangAverageCost;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class BarangkeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $title = 'Daftar Barang Keluar';
        $brgKeluar = Barangkeluar::with('customer')->orderBy('created_at', 'asc');


        // Apply date filter if requested
        if ($request->filled(['start_date', 'end_date'])) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date|after_or_equal:start_date',
            ]);

            $brgKeluar->whereBetween('tgl_keluar', [
                $request->start_date,
                $request->end_date
            ]);
        }
        // Initialize query
        $brgKeluar = Barangkeluar::orderBy('tgl_keluar', 'asc');

        // Execute the query
        $brgKeluar = $brgKeluar->get();

        $customers = Customer::all();
        $barang = Barang::whereRaw('stok > 0')->get();
        // $kd_transaksi = $this->generateKodeTransaksi();
        

        return view('dashboard.brg_keluar.index', compact('brgKeluar', 'customers', 'barang', 'title'));
    }


    // // Generate kode transaksi otomatis (BK-001)
    // private function generateKodeTransaksi()
    // {
    //     $latest = Barangkeluar::orderBy('created_at', 'desc')->first();

    //     if (!$latest) {
    //         return 'BK-001';
    //     }

    //     $string = preg_replace('/[^0-9]/', '', $latest->kd_transaksi);
    //     $number = $string ? (int) $string + 1 : 1;

    //     return 'BK-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    // }

    // Generate nomor DO (001/DO/MM/YYYY)
    private function generateNoDO($tanggal_keluar)
    {
        $date = Carbon::parse($tanggal_keluar);
        $month = $date->format('m');
        $year = $date->format('Y');

        // Cari nomor DO terakhir untuk tahun yang sama (tidak peduli bulan)
        $latest = Barangkeluar::whereYear('tgl_keluar', $year)
            ->orderByRaw('CAST(SUBSTRING_INDEX(no_do, "/", 1) AS UNSIGNED) DESC')
            ->first();

        $number = 1;

        if ($latest) {
            // Extract nomor dari format 001/DO/MM-YYYY
            $parts = explode('/', $latest->no_do);
            $number = (int) $parts[0] + 1;
        }

        return str_pad($number, 3, '0', STR_PAD_LEFT) . '/DO/' . $month . '-' . $year;
    }

    // update controller method untuk handle AJAX request
    public function generateDoNumber(Request $request)
    {
        $tanggal_keluar = $request->input('tgl_keluar');

        if (!$tanggal_keluar) {
            return response()->json(['error' => 'Tanggal keluar tidak boleh kosong'], 400);
        }

        $no_do = $this->generateNoDO($tanggal_keluar);

        return response()->json(['no_do' => $no_do]);
    }

    // Endpoint API untuk mendapatkan data barang
    public function getBarang($id)
    {
        \Log::info("Mencari barang dengan ID: " . $id);
        $barang = Barang::find($id);
        if (!$barang) {
            \Log::error("Barang tidak ditemukan dengan ID: " . $id);
            return response()->json(['error' => 'Barang tidak ditemukan'], 404);
        }
        $harga = $barang->hitungAverageCost();

        return response()->json([
            'stok' => $barang->stok,
            'harga' => $harga,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::all();
        $barang = Barang::whereRaw('stok > 0')->get();
    

        return view('dashboard.brg_keluar.create', compact('customers', 'barang', 'no_do'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'no_po' => 'required|unique:brg_keluar,no_po',
            'no_do' => 'required|unique:brg_keluar,no_do',
            'tgl_keluar' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'barang_id' => 'required|array',
            'barang_id.*' => 'exists:barang,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'numeric|min:1',
        ], [
            'no_po.required' => 'Nomor PO harus diisi!',
            'no_po.unique' => 'Nomor PO sudah digunakan!',
            'no_do.required' => 'Nomor DO harus diisi!',
            'no_do.unique' => 'Nomor DO sudah digunakan!',
            'tgl_keluar.required' => 'Tanggal keluar harus diisi!',
            'tgl_keluar.date' => 'Tanggal keluar harus berupa tanggal yang valid!',
            'customer_id.required' => 'Customer harus diisi!',
            'customer_id.exists' => 'Customer tidak ditemukan!',
            'barang_id.required' => 'Barang harus diisi!',
            'barang_id.array' => 'Barang harus berupa array!',
            'barang_id.*.exists' => 'Salah satu barang tidak ditemukan!',
            'jumlah.required' => 'Jumlah harus diisi!',
            'jumlah.array' => 'Jumlah harus berupa array!',
            'jumlah.*.numeric' => 'Jumlah harus diisi dengan angka!',
            'jumlah.*.min' => 'Jumlah harus lebih dari 0 dan tidak boleh negatif!',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan barang keluar baru!');
        }

        DB::beginTransaction();

        try {
            $brgKeluar = Barangkeluar::create([
                'no_po' => $request->no_po,
                'no_do' => $request->no_do,
                'tgl_keluar' => $request->tgl_keluar,
                'customer_id' => $request->customer_id,
                'keterangan' => $request->keterangan,
                'author_id' => auth()->id(),
                'total' => 0, // Akan diupdate setelah detail ditambahkan
            ]);

            $totalKeseluruhan = 0;

            // Save detail barang keluar dengan average cost sesuai tanggal
            if (is_array($request->barang_id)) {
                foreach ($request->barang_id as $index => $barangId) {
                    $jumlah = $request->jumlah[$index];

                    $barang = Barang::find($barangId);
                    if ($barang) {
                        // Cek stok
                        if ($barang->stok < $jumlah) {
                            return back()->withErrors([
                                'error' => "Stok barang {$barang->nama} tidak mencukupi. Stok tersedia: {$barang->stok}"
                            ])->withInput();
                        }

                        // Gunakan average cost berdasarkan tanggal transaksi
                        $harga = $barang->getAverageCostByDate($request->tgl_keluar);
                        $subtotal = $harga * $jumlah;

                        // Simpan detail barang keluar
                        DetailBrgKeluar::create([
                            'brg_keluar_id' => $brgKeluar->id,
                            'barang_id' => $barangId,
                            'jumlah' => $jumlah,
                            'harga' => $harga,
                            'total' => $subtotal,
                        ]);

                        // Update stok
                        $barang->updateStok($jumlah, true); // true for outgoing stock

                        $totalKeseluruhan += $subtotal;
                    }
                }
            }

            // Update total transaksi
            $brgKeluar->update(['total' => $totalKeseluruhan]);

            DB::commit();

            return redirect()->route('barangkeluar.index')
                ->with('success', 'Data barang keluar berhasil disimpan.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(Barangkeluar $barangkeluar)
    {
        $title = 'Detail Barang Keluar';
        $brgKeluar = $barangkeluar->load(['customer', 'details.barang']);

        $totalQuantity = $brgKeluar->details->sum('jumlah');
        return view('dashboard.brg_keluar.show', compact('brgKeluar', 'title', 'totalQuantity'));
    }

    public function generatePdf($id)
    {
        $brgKeluar = Barangkeluar::with(['details.barang.satuan', 'author'])
            ->findOrFail($id);

        $totalQuantity = $brgKeluar->details->sum('jumlah');

        $printData = [
            'printed_at' => now()->format('d/m/Y H:i:s'),
            'printed_by' => auth()->user()->name,
            'company_name' => config('app.name', 'PT. PROVENTA PERSADA PROTEKSI'),
            'company_email' => 'sales@proventapersada.com'
        ];

        // Jika menggunakan DomPDF atau library PDF lainnya
        // Ganti simbol "/" dan "\" dengan "-"
        $filename = 'barang-keluar-' . str_replace(['/', '\\'], '_', $brgKeluar->no_po) . '.pdf';

        $pdf = PDF::loadView('dashboard.brg_keluar.print', compact('brgKeluar', 'printData', 'totalQuantity'));
        return $pdf->download($filename);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barangkeluar $barangkeluar)
    {
        //
    }

    public function editJson($id)
    {
        $barangKeluar = Barangkeluar::findOrFail($id);
        $details = DetailBrgKeluar::with('barang')
            ->where('brg_keluar_id', $id)
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'barang_id' => $item->barang_id,
                    'jumlah' => $item->jumlah,
                    'harga' => $item->harga,
                    'subtotal' => $item->subtotal,
                    'stok_tersedia' => $item->barang->stok + $item->jumlah // Add current quantity to available stock for editing
                ];
            });

        return response()->json([
            'barangKeluar' => $barangKeluar,
            'details' => $details
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'tgl_keluar' => 'required|date',
            'customer_id' => 'required|exists:customers,id',
            'barang_id' => 'required|array',
            'barang_id.*' => 'exists:barang,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'numeric|min:1',
        ], [
            'tgl_keluar.required' => 'Tanggal keluar harus diisi!',
            'tgl_keluar.date' => 'Tanggal keluar harus berupa tanggal yang valid!',
            'customer_id.required' => 'Customer harus diisi!',
            'customer_id.exists' => 'Customer tidak ditemukan!',
            'barang_id.required' => 'Barang harus diisi!',
            'barang_id.array' => 'Barang harus berupa array!',
            'barang_id.*.exists' => 'Salah satu barang tidak ditemukan!',
            'jumlah.required' => 'Jumlah harus diisi!',
            'jumlah.array' => 'Jumlah harus berupa array!',
            'jumlah.*.numeric' => 'Jumlah harus diisi dengan angka!',
            'jumlah.*.min' => 'Jumlah harus lebih dari 0!',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal memperbarui barang keluar!');
        }

        DB::beginTransaction();

        try {
            // Ambil data barang keluar yang akan diupdate
            $brgKeluar = Barangkeluar::findOrFail($id);

            // Ambil detail barang keluar yang ada
            $detailBarangKeluar = DetailBrgKeluar::where('brg_keluar_id', $id)->get();

            // Kembalikan stok barang berdasarkan detail yang ada
            foreach ($detailBarangKeluar as $detail) {
                $barang = Barang::findOrFail($detail->barang_id);
                $barang->updateStok(-$detail->jumlah); // Kembalikan stok
            }

            // Update header
            $brgKeluar->tgl_keluar = $request->tgl_keluar;
            $brgKeluar->customer_id = $request->customer_id;
            $brgKeluar->keterangan = $request->keterangan;
            $brgKeluar->save();

            // Hapus detail yang ada
            DetailBrgKeluar::where('brg_keluar_id', $id)->delete();

            $total = 0;

            for ($i = 0; $i < count($request->barang_id); $i++) {
                $barangId = $request->barang_id[$i];
                $jumlah = $request->jumlah[$i];

                $barang = Barang::findOrFail($barangId);

                // Cek stok
                if ($barang->stok < $jumlah) {
                    throw new \Exception("Stok barang {$barang->nama} tidak mencukupi.");
                }

                // Hitung harga dengan metode average cost
                $harga = $barang->hitungAverageCost();
                $subtotal = $harga * $jumlah;

                // Simpan detail barang keluar
                DetailBrgKeluar::create([
                    'brg_keluar_id' => $brgKeluar->id,
                    'barang_id' => $barangId,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                    'total' => $subtotal,
                ]);

                // Update stok barang
                $barang->updateStok($jumlah);

                $total += $subtotal;
            }

            // Update total pada transaksi
            $brgKeluar->update(['total' => $total]);

            DB::commit();

            return redirect()->route('barangkeluar.index')
                ->with('success', 'Data barang keluar berhasil diperbarui.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $brgKeluar = Barangkeluar::with('details')->findOrFail($id);

            // Kembalikan stok barang
            foreach ($brgKeluar->details as $detail) {
                $barang = Barang::findOrFail($detail->barang_id);
                $barang->updateStok($detail->jumlah, false);
            }

            $brgKeluar->delete(); // Akan menghapus juga detail_brg_keluar karena onDelete cascade

            DB::commit();

            return redirect()->route('barangkeluar.index')
                ->with('success', 'Data barang keluar berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function laporanForm()
    {
        return view('dashboard.brg_keluar.laporan-form', [
            'title' => 'Laporan Barang Keluar',
            'active' => 'barangkeluar',
            'show' => 'laporan-barangkeluar',
            'barangs' => Barang::all(),
            'customers' => Customer::all()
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
        $query = Barangkeluar::whereBetween('tgl_keluar', [$request->start_date, $request->end_date]);

        // Filter berdasarkan customer jika dipilih
        if ($request->filled('customer_id') && $request->customer_id != 'all') {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter berdasarkan barang jika dipilih
        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            // Filter transaksi yang memiliki barang yang dipilih
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('barang_id', $request->barang_id);
            });

            // Eager load hanya detail untuk barang yang dipilih + customer
            $query->with([
                'customer',
                'details' => function ($q) use ($request) {
                    $q->where('barang_id', $request->barang_id)
                        ->with('barang.satuan');
                }
            ]);
        } else {
            // Jika tidak ada filter barang, load semua details + customer
            $query->with(['customer', 'details.barang.satuan']);
        }

        $query->orderBy('tgl_keluar', 'asc');

        // Dapatkan data
        $barangkeluars = $query->get();

        // Hitung total
        $totalNilai = $barangkeluars->sum('total');

        // Hitung total barang yang berbeda dengan jumlah
        $totalBarang = 0;
        foreach ($barangkeluars as $barangkeluar) {
            foreach ($barangkeluar->details as $detail) {
                $totalBarang += $detail->jumlah;
            }
        }

        // Format tanggal untuk judul laporan
        $startDate = date('d-m-Y', strtotime($request->start_date));
        $endDate = date('d-m-Y', strtotime($request->end_date));

        // Ambil data customer jika filter customer digunakan
        $selectedCustomer = null;
        if ($request->filled('customer_id') && $request->customer_id != 'all') {
            $selectedCustomer = Customer::find($request->customer_id);
        }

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

                // // Hitung total barang masuk sampai akhir bulan sebelumnya
                // $totalMasukSebelumnya = DetailBrgMasuk::whereHas('brgMasuk', function ($q) use ($tanggalSebelumnya) {
                //     $q->where('tgl_masuk', '<=', $tanggalSebelumnya);
                // })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // Hitung total barang keluar sampai akhir bulan sebelumnya
                $totalKeluarSebelumnya = DetailBrgKeluar::whereHas('brgKeluar', function ($q) use ($tanggalSebelumnya) {
                    $q->where('tgl_keluar', '<=', $tanggalSebelumnya);
                })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // // Stok akhir bulan sebelumnya
                // $item['stok_awal'] = $totalMasukSebelumnya - $totalKeluarSebelumnya;

                // Total stok sekarang: stok awal + masuk periode - keluar periode
                $item['total_stok'] = $item['stok_awal'] + $item['jumlah_masuk'] - $item['jumlah_keluar'];
            }
        }

        // Sort berdasarkan nama barang
        ksort($summaryBarang);

        return view('dashboard.brg_keluar.laporan', [
            'title' => 'Laporan Barang Keluar',
            'active' => 'barangkeluar',
            'show' => 'laporan-barangkeluar',
            'barangkeluars' => $barangkeluars,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedCustomer' => $selectedCustomer,
            'selectedBarang' => $selectedBarang,
            'totalBarang' => $totalBarang,
            'totalNilai' => $totalNilai,
            'isBulanan' => $isBulanan,
            'periodTitle' => $periodTitle,
            'filter' => $request->all(),
            'summaryBarang' => $summaryBarang,
            'selectedBarangId' => $selectedBarangId, // Pass summaryBarang to the view
        ]);
    }

    // Tambahkan method ini di BarangkeluarController.php

    /**
     * Generate Delivery Order dari Barang Keluar
     */
    public function generateDeliveryOrder($id)
    {
        try {
            $brgKeluar = Barangkeluar::with(['customer', 'details.barang.satuan'])->findOrFail($id);

            return view('dashboard.brg_keluar.delivery-order', [
                'title' => 'Delivery Order',
                'brgKeluar' => $brgKeluar
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Download Delivery Order as PDF
     */
    public function downloadDeliveryOrderPDF($id)
    {
        try {
            $brgKeluar = Barangkeluar::with(['customer', 'details.barang.satuan'])->findOrFail($id);

            // Bersihkan nama file dari karakter yang tidak diizinkan
            $cleanNoDO = preg_replace('/[^A-Za-z0-9\-_]/', '_', $brgKeluar->no_do);
            $filename = 'delivery_order_' . $cleanNoDO . '.pdf';

            $pdf = PDF::loadView('dashboard.brg_keluar.delivery-order-pdf', [
                'brgKeluar' => $brgKeluar
            ])->setPaper('a4', 'portrait');

            return $pdf->download($filename);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Download report as PDF.
     */
    public function downloadPDF(Request $request)
    {
        // Inisialisasi query
        $query = Barangkeluar::whereBetween('tgl_keluar', [$request->start_date, $request->end_date]);

        // Filter berdasarkan customer jika dipilih
        if ($request->filled('customer_id') && $request->customer_id != 'all') {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter berdasarkan barang jika dipilih
        if ($request->filled('barang_id') && $request->barang_id != 'all') {
            // Filter transaksi yang memiliki barang yang dipilih
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('barang_id', $request->barang_id);
            });

            // Eager load hanya detail untuk barang yang dipilih + customer
            $query->with([
                'customer',
                'details' => function ($q) use ($request) {
                    $q->where('barang_id', $request->barang_id)
                        ->with('barang.satuan');
                }
            ]);
        } else {
            // Jika tidak ada filter barang, load semua details + customer
            $query->with(['customer', 'details.barang.satuan']);
        }

        $query->orderBy('tgl_keluar', 'asc');

        // Dapatkan data
        $barangkeluars = $query->get();

        // Hitung total
        $totalNilai = $barangkeluars->sum('total');

        // Hitung total barang yang berbeda dengan jumlah
        $totalBarang = 0;
        foreach ($barangkeluars as $barangkeluar) {
            foreach ($barangkeluar->details as $detail) {
                $totalBarang += $detail->jumlah;
            }
        }

        // Format tanggal untuk judul laporan
        $startDate = date('d-m-Y', strtotime($request->start_date));
        $endDate = date('d-m-Y', strtotime($request->end_date));

        // Ambil data customer jika filter customer digunakan
        $selectedCustomer = null;
        if ($request->filled('customer_id') && $request->customer_id != 'all') {
            $selectedCustomer = Customer::find($request->customer_id);
        }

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

                // // Hitung total barang masuk sampai akhir bulan sebelumnya
                // $totalMasukSebelumnya = DetailBrgMasuk::whereHas('brgMasuk', function ($q) use ($tanggalSebelumnya) {
                //     $q->where('tgl_masuk', '<=', $tanggalSebelumnya);
                // })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // Hitung total barang keluar sampai akhir bulan sebelumnya
                $totalKeluarSebelumnya = DetailBrgKeluar::whereHas('brgKeluar', function ($q) use ($tanggalSebelumnya) {
                    $q->where('tgl_keluar', '<=', $tanggalSebelumnya);
                })->where('barang_id', $item['barang_id'])->sum('jumlah');

                // // Stok akhir bulan sebelumnya
                // $item['stok_awal'] = $totalMasukSebelumnya - $totalKeluarSebelumnya;

                // Total stok sekarang: stok awal + masuk periode - keluar periode
                $item['total_stok'] = $item['stok_awal'] + $item['jumlah_masuk'] - $item['jumlah_keluar'];
            }
        }

        // Sort berdasarkan nama barang
        ksort($summaryBarang);

        // Buat filename untuk PDF
        $filename = 'laporan_barang_keluar_';
        $filename .= $isBulanan ? preg_replace('/[\/\\\\]/', '_', $periodTitle)
            : preg_replace('/[\/\\\\]/', '_', $startDate) . '_sd_' . preg_replace('/[\/\\\\]/', '_', $endDate);

        if ($selectedBarang) {
            $filename .= '_' . str_replace([' ', '/', '\\'], '_', $selectedBarang->nm_barang);
        }
        $filename .= '.pdf';


        // Menggunakan DomPDF untuk membuat dan mengunduh PDF
        $pdf = PDF::loadView('dashboard.brg_keluar.pdf-laporan', [
            'barangkeluars' => $barangkeluars,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedCustomer' => $selectedCustomer,
            'selectedBarang' => $selectedBarang,
            'selectedBarangId' => $selectedBarangId,
            'totalBarang' => $totalBarang,
            'totalNilai' => $totalNilai,
            'isBulanan' => $isBulanan,
            'periodTitle' => $periodTitle,
            'summaryBarang' => $summaryBarang,
            'selectedBarangId' => $selectedBarangId,
        ])->setPaper('a4', 'landscape');

        return $pdf->download($filename);
    }

    public function getRiwayatHarga($id)
    {
        try {
            $barang = Barang::find($id);
            if (!$barang) {
                return response()->json(['error' => 'Barang tidak ditemukan'], 404);
            }

            // Ambil data 12 bulan terakhir
            $tanggalMulai = now()->subMonths(12)->startOfMonth();
            $tanggalAkhir = now()->endOfMonth();

            // Ambil riwayat transaksi masuk dengan detail
            $riwayatTransaksi = $barang->detailBarangMasuk()
                ->with(['brgMasuk' => function ($query) {
                    $query->select('id', 'tgl_masuk', 'total', 'no_pib');
                }])
                ->whereHas('brgMasuk', function ($query) use ($tanggalMulai, $tanggalAkhir) {
                    $query->whereBetween('tgl_masuk', [$tanggalMulai, $tanggalAkhir]);
                })
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($detail) {
                    $hargaSatuan = $detail->jumlah > 0 ? $detail->total / $detail->jumlah : 0;
                    return [
                        'tanggal' => $detail->brgMasuk->tgl_masuk,
                        'total' => $detail->brgMasuk->total ?? '-',
                        'no_po' => $detail->brgMasuk->no_pib,
                        'qty' => $detail->jumlah,
                        'harga_satuan' => $hargaSatuan,
                        'total_value' => $detail->total,
                        'tanggal_formatted' => Carbon::parse($detail->brgMasuk->tgl_masuk)->format('d/m/Y')
                    ];
                });

            // Ambil data average cost per bulan untuk 12 bulan terakhir
            $riwayatAverage = collect();
            for ($i = 11; $i >= 0; $i--) {
                $tanggal = now()->subMonths($i);
                $avgCostRecord = BarangAverageCost::forMonth($id, $tanggal->year, $tanggal->month)->first();

                if ($avgCostRecord) {
                    $riwayatAverage->push([
                        'bulan' => $tanggal->format('M Y'),
                        'average_cost' => $avgCostRecord->average_cost,
                        'total_qty' => $avgCostRecord->total_qty,
                        'total_value' => $avgCostRecord->total_value
                    ]);
                }
            }

            // Hitung harga rata-rata saat ini
            $averageCostCurrent = $barang->hitungAverageCost();

            return response()->json([
                'success' => true,
                'barang' => [
                    'id' => $barang->id,
                    'nama' => $barang->nm_barang,
                    'stok_current' => $barang->stok
                ],
                'riwayat_transaksi' => $riwayatTransaksi,
                'riwayat_average' => $riwayatAverage,
                'average_cost_current' => $averageCostCurrent
            ]);
        } catch (\Exception $e) {
            \Log::error("Error mengambil riwayat harga untuk barang ID {$id}: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Terjadi kesalahan saat mengambil data riwayat harga'
            ], 500);
        }
    }
}
