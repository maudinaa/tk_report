<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminStudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('user');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                  ->orWhere('nis', 'like', "%$search%")
                  ->orWhere('kelas', 'like', "%$search%");
            });
        }

        $students = $query->orderBy('nama')->get();
        return view('admin.students.index', compact('students'));
    }

    public function show($id)
    {
        $student = Student::with(['user', 'dailyReports', 'weeklyReports'])->findOrFail($id);
        
        // Ambil riwayat laporan terbaru
        $dailyReports = $student->dailyReports()->latest()->take(10)->get();
        $weeklyReports = $student->weeklyReports()->latest()->get();

        return view('admin.students.show', compact('student', 'dailyReports', 'weeklyReports'));
    }

    public function create()
    {
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.students.create', compact('teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'nullable|string|max:255|unique:students',
            'user_id' => 'required|exists:users,id',
            'kelas' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'foto_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_path')) {
            $data['foto_path'] = $request->file('foto_path')->store('student_photos', 'public');
        }

        Student::create($data);

        return redirect()->route('admin.students.index')->with('success', 'Data Siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $teachers = User::where('role', 'teacher')->get();
        return view('admin.students.edit', compact('student', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'nullable|string|max:255|unique:students,nis,' . $id,
            'user_id' => 'required|exists:users,id',
            'kelas' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'foto_path' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'alamat' => 'nullable|string',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto_path')) {
            if ($student->foto_path) {
                Storage::delete('public/' . $student->foto_path);
            }
            $data['foto_path'] = $request->file('foto_path')->store('student_photos', 'public');
        }

        $student->update($data);

        return redirect()->route('admin.students.index')->with('success', 'Data Siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        
        if ($student->foto_path) {
            Storage::delete('public/' . $student->foto_path);
        }

        $student->delete();
        return redirect()->route('admin.students.index')->with('success', "Data Siswa {$student->nama} berhasil dihapus.");
    }
}
