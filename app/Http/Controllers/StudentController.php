<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::where('user_id', Auth::id())->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        // Validasi input termasuk tanggal_lahir
        $request->validate([
            'nis' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('student_photos', 'public');
        }

        Student::create([
            'user_id' => Auth::id(),
            'nis' => $request->nis,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'kelas' => $request->kelas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'foto_path' => $fotoPath,
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function show($id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nis' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'kelas' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'alamat' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        if ($request->hasFile('foto')) {
            if ($student->foto_path && Storage::disk('public')->exists($student->foto_path)) {
                Storage::disk('public')->delete($student->foto_path);
            }
            $student->foto_path = $request->file('foto')->store('student_photos', 'public');
        }

        $student->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'kelas' => $request->kelas,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil diupdate!');
    }

    public function destroy($id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($id);
        
        if ($student->foto_path && Storage::disk('public')->exists($student->foto_path)) {
            Storage::disk('public')->delete($student->foto_path);
        }
        
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}