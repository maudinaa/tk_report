<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        // Mendapatkan semua user kecuali admin yang sedang login
        $users = User::where('id', '!=', auth()->id())->get();
        return view('admin.users.index', compact('users'));
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $user = User::findOrFail($id);
        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', "Password untuk {$user->name} berhasil diubah.");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Verifikasi agar admin tidak menghapus dirinya sendiri (sudah dicek di index, tapi untuk keamanan tambahan)
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        $user->delete();
        return back()->with('success', "Akun {$user->name} berhasil dihapus.");
    }

    public function promoteAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->role = 'admin';
        $user->save();

        return back()->with('success', "{$user->name} sekarang telah menjadi Admin.");
    }
}
