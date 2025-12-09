<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('dashboard.user.index', [
            'title' => 'Daftar Pengguna',
            'active' => 'user',
            'show' => 'user',
            'users' => User::all(),
            'roles' => Role::all(),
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
            'username' => 'required|string|max:15|min:4|unique:users,username',
            'name' => 'required|string|min:3|max:255',
            'password' => 'required|min:6|max:255',
            'role_id' => 'required',
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah terdaftar',
            'username.max' => 'Username maximal 15 karakter',
            'username.min' => 'Username minimal 4 karakter',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'role_id.required' => 'Role pengguna harus diisi',

        ]);

        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal menambahkan user baru!');
        }



        // Buat supplier baru
        User::create([
            'username' => $request->username,
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,

        ]);

        return redirect()->route('user.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $passwordRules = $request->filled('password') ? 'min:6|max:255' : '';
        

        // Validasi input
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:15|min:4|unique:users,username,' . $user->id,
            'name' => 'required|string|min:3|max:255',
            'password' => $passwordRules,
            'role_id' => 'required',
        ], [
            'name.required' => 'Nama harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah terdaftar',
            'username.min' => 'Username minimal 4 karakter',
            'username.max' => 'Username maximal 15 karakter',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 6 karakter',
            'role_id.required' => 'Role pengguna harus diisi',

        ]);


        // Jika validasi gagal, kembalikan dengan pesan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Gagal mengupdate data pengguna!');
        }

        // Siapkan data untuk update
        $userData = [
            'username' => $request->username,
            'name' => $request->name,
            'role_id' => $request->role_id,
        ];

        // Hanya update password jika field diisi
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }

        // Update Barang
        $user->update($userData);

        return redirect()->route('user.index')
            ->with('success', 'Data pengguna berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $username = $user->username;
        $user->delete();

        return redirect()->route('user.index')
            ->with('success', "Pengguna $username berhasil dihapus");
    }
}
