<?php

namespace App\Http\Controllers;

use App\Models\Satuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SatuanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.satuan.index', [
            'title' => 'Daftar Satuan Barang',
            'active' => 'satuan',
            'show' => 'satuan',
            'satuans' => Satuan::all()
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
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nm_satuan' => 'required|string|unique:satuan,nm_satuan',
        ], [
            'nm_satuan.required' => 'Satuan barang harus diisi',
            'nm_satuan.unique' => 'Satuan barang sudah terdaftar',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan satuan barang baru!');
        }

        // Buat satuan baru
        Satuan::create([
            'nm_satuan' => $request->nm_satuan,
        ]);

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Satuan $satuan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Satuan $satuan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Satuan $satuan)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nm_satuan' => 'required|string|unique:satuan,nm_satuan,' . $satuan->id,
        ], [
            'nm_satuan.required' => 'Satuan barang harus diisi',
            'nm_satuan.unique' => 'Satuan barang sudah terdaftar',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal mengupdate satuan barang!');
        }

        // Update satuan
        $satuan->update($request->all());

        return redirect()->route('satuan.index')
            ->with('success', 'Satuan barang berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Satuan $satuan)
    {
        $nm_satuan = $satuan->nm_satuan;
        $satuan->delete();

        return redirect()->route('satuan.index')
            ->with('success', "Satuan $nm_satuan berhasil dihapus");
    }
}
