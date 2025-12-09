<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.role.index', [
            'title' => 'Daftar Role Pengguna',
            'active' => 'role',
            'show' => 'role',
            'roles' => Role::all()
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
            'role' => 'required|string|unique:role,role',
        ], [
            'role.required' => 'Nama role harus diisi',
            'role.unique' => 'Nama role sudah terdaftar',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan role baru!');
        }

        // Buat role baru
        Role::create([
            'role' => $request->role,
        ]);

        return redirect()->route('role.index')
            ->with('success', 'Role baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'role' => 'required|string|unique:role,role,' . $role->id,
        ], [
            'role.required' => 'Nama role harus diisi',
            'role.unique' => 'Nama role sudah terdaftar',
        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal mengupdate role!');
        }

        // Update role
        $role->update($request->all());

        return redirect()->route('role.index')
            ->with('success', 'Role berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $namarole = $role->role;
        $role->delete();

        return redirect()->route('role.index')
            ->with('success', "Role $namarole berhasil dihapus");
    }
}
