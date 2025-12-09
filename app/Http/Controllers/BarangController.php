<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Barang;
use App\Models\Satuan;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.barang.index', [
            'title' => 'Daftar Barang',
            'active' => 'barang',
            'show' => 'barang',
            'barangs' => Barang::all(),
            'kategoris' => Kategori::all(),
            'suppliers' => Supplier::all(),
            'satuans' => Satuan::all(),
        ]);
    }

    public function getStockHistory($id)
    {
        try {
            $barang = Barang::with(['kategori', 'satuan', 'supplier'])->findOrFail($id);

            // Ambil riwayat dari barang masuk
            $barangMasuk = $barang->details()
                ->with(['brgMasuk'])
                ->get()
                ->map(function ($detail) {
                    return [
                        'tanggal_raw' => $detail->brgMasuk->tgl_masuk,
                        'tanggal' => date('d/m/Y', strtotime($detail->brgMasuk->tgl_masuk)),
                        'jenis' => 'Masuk',
                        'jumlah' => $detail->jumlah,
                        
                    ];
                });

            // Ambil riwayat dari barang keluar
            $barangKeluar = $barang->detailKeluar()
                ->with(['brgKeluar'])
                ->get()
                ->map(function ($detail) {
                    return [
                        'tanggal_raw' => $detail->brgKeluar->tgl_keluar,
                        'tanggal' => date('d/m/Y', strtotime($detail->brgKeluar->tgl_keluar)),
                        'jenis' => 'Keluar',
                        'jumlah' => $detail->jumlah,
                        
                    ];
                });

            // Gabungkan dan urutkan berdasarkan tanggal (dari terlama)
            $allHistory = $barangMasuk->merge($barangKeluar)
                ->sortBy('tanggal_raw')
                ->values();

            // Hitung stok progresif
            $currentStok = 0;
            $historyWithStok = $allHistory->map(function ($item) use (&$currentStok) {
                $stokSebelum = $currentStok;

                if ($item['jenis'] === 'Masuk') {
                    $currentStok += $item['jumlah'];
                } else {
                    $currentStok -= $item['jumlah'];
                }

                return array_merge($item, [
                    'stok_sebelum' => $stokSebelum,
                    'stok_sesudah' => $currentStok
                ]);
            });

            return response()->json([
                'success' => true,
                'barang' => $barang,
                'history' => $historyWithStok
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // public function getKodeBarang($kategoriId)
    // {
    //     // Cari kategori
    //     $kategori = Kategori::findOrFail($kategoriId);

    //     // Bersihkan nama kategori: huruf besar + spasi jadi dash
    //     $kategoriNama = strtoupper(Str::slug($kategori->nm_kategori, '-'));

    //     // Cari barang terakhir dari kategori ini
    //     $lastBarang = Barang::where('kategori_id', $kategoriId)
    //         ->orderBy('kd_barang', 'desc')
    //         ->first();

    //     $lastNumber = 0;

    //     if ($lastBarang) {
    //         // Misal kd_barang = "ELEKTRONIK-003"
    //         $explode = explode('-', $lastBarang->kd_barang);
    //         if (isset($explode[count($explode) - 1])) { // ambil bagian angka
    //             $lastNumber = (int)$explode[count($explode) - 1];
    //         }
    //     }

    //     // Nomor berikutnya
    //     $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);

    //     // Buat kode baru
    //     $newKode = $kategoriNama . '-' . $newNumber;

    //     return response()->json(['kode' => $newKode]);
    // }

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
        // Validasi input
        $validator = Validator::make($request->all(), [
            'kategori_id' => 'required',
            'nm_barang' => 'required|unique:barang,nm_barang',
            'satuan_id' => 'required',
            'supplier_id' => 'required',
        ], [
            'kategori_id.required' => 'Kategori barang harus diisi!',
            'nm_barang.unique' => 'Nama barang sudah terdaftar!',
            'nm_barang.required' => 'Nama barang harus diisi',
            'satuan_id.required' => 'Satuan barang harus diisi',
            'supplier_id.required' => 'Supplier barang harus diisi',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan barang baru!');
        }

        // Buat supplier baru
        Barang::create([
            'kategori_id' => $request->kategori_id,
            'nm_barang' => $request->nm_barang,
            'satuan_id' => $request->satuan_id,
            'supplier_id' => $request->supplier_id,
        ]);

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Barang $barang)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Barang $barang)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'kategori_id' => 'required',
            'nm_barang' => 'required|unique:barang,nm_barang,' . $barang->id,
            'satuan_id' => 'required',
            'supplier_id' => 'required',
        ], [
            'kategori_id.required' => 'Kategori barang harus diisi!',
            'nm_barang.unique' => 'Nama barang sudah terdaftar!',
            'nm_barang.required' => 'Nama barang harus diisi',
            'satuan_id.required' => 'Satuan barang harus diisi',
            'supplier_id.required' => 'Supplier barang harus diisi',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal mengupdate barang!');
        }

        // Update Barang
        $barang->update($request->all());

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Barang $barang)
    {
        $nm_barang = $barang->nm_barang;
        $barang->delete();

        return redirect()->route('barang.index')
            ->with('success', "Barang $nm_barang berhasil dihapus");
    }
}
