<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile.index', compact('user'));
    }

    // INI BAGIAN YANG DITAMBAHKAN (Untuk menampilkan halaman Gambar 2)
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // INI VERSI UPDATE YANG SUDAH LENGKAP (Menyimpan NIP, Alamat, dll)
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi Lengkap (Nama, Email, dan Foto Maks 1MB)
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'nip' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'agama' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ], [
            'foto_profil.max' => 'Ukuran foto profil tidak boleh lebih dari 1 MB.',
            'foto_profil.image' => 'File yang diupload harus berupa gambar.',
        ]);

        // 2. Simpan semua data teks ke database
        // fill() otomatis mengisi kolom yang namanya sama dengan inputan form
        $user->fill($request->except('foto_profil'));

        // 3. Logika Upload Foto (Hapus yang lama, simpan yang baru)
        if ($request->hasFile('foto_profil')) {
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $path = $request->file('foto_profil')->store('profiles', 'public');
            $user->foto_profil = $path;
        }

        $user->save();

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    // Hapus foto profil
    public function deletePhoto()
    {
        $user = Auth::user();

        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $user->foto_profil = null;
        $user->save();

        return redirect()->route('profile.index')->with('success', 'Foto profil berhasil dihapus.');
    }
}