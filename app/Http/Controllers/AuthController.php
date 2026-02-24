<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6', 
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard');
        }

        return back()->with('error', 'Username atau Password salah!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // === FITUR BARU: GANTI PASSWORD ===
    public function showChangePasswordForm()
    {
        return view('auth.change_password');
    }

    public function updatePassword(Request $request)
    {
        // Validasi input sesuai permintaan (minimal 6 karakter)
        $request->validate([
            'current_password' => 'required',
            // 'confirmed' otomatis akan mengecek input bernama 'new_password_confirmation'
            'new_password' => 'required|string|min:6|confirmed', 
        ], [
            'new_password.min' => 'Kata sandi baru minimal harus 6 karakter.',
            'new_password.confirmed' => 'Tulis ulang kata sandi baru tidak cocok.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.'
        ]);

        // Cek apakah password lama yang dimasukkan sudah benar
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini yang Anda masukkan salah.']);
        }

        // Update password di database
        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Fitur tambahan: Jika opsi logout dari perangkat lain dicentang
        // Karena ini environment lokal, kita logout saja user secara penuh dan minta login ulang 
        // sebagai simulasi keamanan terbaik setelah ganti password.
        if ($request->has('logout_others')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login')->with('success', 'Kata sandi berhasil diubah. Silakan login kembali dengan kata sandi baru.');
        }

        return back()->with('success', 'Kata sandi berhasil diubah!');
    }
}