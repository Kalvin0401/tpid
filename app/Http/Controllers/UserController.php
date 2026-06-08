<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Fungsi untuk menyimpan user baru dari form Modal
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,admin' // Sesuaikan dengan opsi di select form Anda
        ]);

        // 2. Simpan ke database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Password harus di-hash (enkripsi)
            'role' => $request->role,
        ]);

        // 3. Kembali ke halaman dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'User baru berhasil ditambahkan!');
    }

    // Fungsi untuk menghapus user
    public function destroy(User $user)
    {
        // Opsional: Mencegah admin menghapus akunnya sendiri yang sedang login
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.dashboard')->withErrors(['Gagal: Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        // Hapus user
        $user->delete();

        // Kembali ke dashboard
        return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus!');
    }
}