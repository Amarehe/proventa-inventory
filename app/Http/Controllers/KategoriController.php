<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.kategori.index', [
            'title' => 'Daftar Kategori Barang',
            'active' => 'kategori',
            'show' => 'kategori',
            'kategoris' => Kategori::all()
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
            'nm_kategori' => 'required|string|unique:kategori,nm_kategori',
        ], [
            'nm_kategori.required' => 'Kategori barang harus diisi',
            'nm_kategori.unique' => 'Kategori barang sudah terdaftar',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan kategori baru!');
        }

        // Buat kategori baru
        Kategori::create([
            'nm_kategori' => $request->nm_kategori,
        ]);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori barang berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'nm_kategori' => 'required|string|unique:kategori,nm_kategori,' . $kategori->id,
        ], [
            'nm_kategori.required' => 'Kategori barang harus diisi',
            'nm_kategori.unique' => 'Kategori barang sudah terdaftar',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal mengupdate kategori!');
        }

        // Update kategori
        $kategori->update($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori barang berhasil diupdate!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        $nm_kategori = $kategori->nm_kategori;
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', "Kategori $nm_kategori berhasil dihapus");
    }
}
