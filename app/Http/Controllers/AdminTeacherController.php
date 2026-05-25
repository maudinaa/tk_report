<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminTeacherController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'teacher');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('username', 'like', "%$search%")
                  ->orWhere('nip', 'like', "%$search%");
            });
        }

        $teachers = $query->orderBy('name')->get();
        return view('admin.teachers.index', compact('teachers'));
    }

    public function show($id)
    {
        // Ambil data guru beserta siswa asuhannya
        $teacher = User::with(['students.weeklyReports', 'calendarEvents'])->findOrFail($id);
        
        $students = $teacher->students()->orderBy('nama')->get();

        // Ambil data untuk grafik agregat (rata-rata skor per minggu untuk seluruh siswa guru ini)
        $weeklyReports = \App\Models\WeeklyReport::whereIn('student_id', $students->pluck('id'))
                            ->orderBy('minggu_ke', 'asc')
                            ->get()
                            ->groupBy('minggu_ke');

        $chartLabels = [];
        $chartData = [];

        foreach ($weeklyReports as $minggu => $reports) {
            $chartLabels[] = 'Minggu ' . $minggu;
            $chartData[] = round($reports->avg('progress_score'), 1);
        }

        // Ambil kalender khusus guru ini
        $events = $teacher->calendarEvents()->orderBy('date', 'desc')->get();

        return view('admin.teachers.show', compact('teacher', 'students', 'chartLabels', 'chartData', 'events'));
    }

    public function create()
    {
        return view('admin.teachers.create');
    }

    public function store(Request $request)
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
            'role' => 'teacher',
        ]);

        return redirect()->route('admin.teachers.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $teacher = User::findOrFail($id);
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function update(Request $request, $id)
    {
        $teacher = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'nip' => 'nullable|string|max:255',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'username', 'email', 'nip', 'no_hp', 'alamat', 'tempat_lahir', 'tanggal_lahir', 'agama']);

        if ($request->hasFile('foto_profil')) {
            if ($teacher->foto_profil) {
                Storage::delete('public/' . $teacher->foto_profil);
            }
            $data['foto_profil'] = $request->file('foto_profil')->store('profile_photos', 'public');
        }

        $teacher->update($data);

        return redirect()->route('admin.teachers.index')->with('success', 'Profil Guru berhasil diperbarui.');
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|string|min:6',
        ]);

        $user = User::findOrFail($id);
        $user->update(['password' => Hash::make($request->new_password)]);

        return back()->with('success', "Password untuk {$user->name} berhasil diubah.");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if ($user->foto_profil) {
            Storage::delete('public/' . $user->foto_profil);
        }

        $user->delete();
        return redirect()->route('admin.teachers.index')->with('success', "Akun Guru {$user->name} berhasil dihapus.");
    }
}
