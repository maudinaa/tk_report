<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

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

    public function showChangePasswordForm()
    {
        return view('auth.change_password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:6|confirmed', 
        ], [
            'new_password.min' => 'Kata sandi baru minimal harus 6 karakter.',
            'new_password.confirmed' => 'Tulis ulang kata sandi baru tidak cocok.',
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.'
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini yang Anda masukkan salah.']);
        }

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        if ($request->has('logout_others')) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect('/login')->with('success', 'Kata sandi berhasil diubah. Silakan login kembali dengan kata sandi baru.');
        }

        return back()->with('success', 'Kata sandi berhasil diubah!');
    }

    // ==========================================
    // FITUR GOOGLE LOGIN (OAUTH)
    // ==========================================

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Mencari user berdasarkan google_id
            $user = User::where('google_id', $googleUser->id)->first();
            
            if (!$user) {
                // Mencari user berdasarkan email jika google_id belum ada
                $user = User::where('email', $googleUser->email)->first();
                
                if ($user) {
                    $user->update([
                        'google_id' => $googleUser->id
                    ]);
                } else {
                    $generatedUsername = explode('@', $googleUser->email)[0] . random_int(100, 999);
                    
                    $user = User::create([
                        'name' => $googleUser->name,
                        'email' => $googleUser->email,
                        'username' => $generatedUsername,
                        'google_id' => $googleUser->id,
                        'password' => Hash::make(Str::random(16)), 
                    ]);
                }
            }
            
            Auth::login($user);
            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            // Mencatat error asli ke dalam file log Laravel (storage/logs/laravel.log)
            Log::error('Google Login Error: ' . $e->getMessage());
            
            // Mengembalikan user ke halaman login dengan pesan yang rapi
            return redirect()->route('login')->with('error', 'Terjadi kesalahan sistem saat memproses login Google. Silakan coba lagi.');
        }
    }
}