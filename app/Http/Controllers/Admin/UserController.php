<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; // TAMBAHKAN INI UNTUK MEMPERBAIKI ERROR ID

class UserController extends Controller
{
    public function index(Request $request)
    {
        // 1. Filter: Role
        $filterableColumns = ['role'];

        // 2. Search: Nama & Email
        $searchableColumns = ['name', 'email'];

        $users = User::latest()
            ->filter($request, $filterableColumns, $searchableColumns) 
            ->paginate(5)
            ->withQueryString();

        return view('pages.admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('pages.admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'role' => 'required|in:admin,petani,mitra',
        ]);

        // Logika Status Akun
        $status = ($request->role === 'mitra') ? 'aktif' : 'aktif';

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Hash Password
            'role' => $request->role,
            // Pastikan kolom ini ada di database, jika tidak hapus baris ini
            // 'status_akun' => $status, 
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('pages.admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,petani,mitra',
            'password' => 'nullable|min:8', // Password opsional saat edit
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // PERBAIKAN DI SINI: Gunakan Auth::id() bukan auth()->id()
        if (Auth::id() == $user->id) {
            return back()->with('error', 'Gak bisa hapus diri sendiri bos!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User dihapus');
    }
}