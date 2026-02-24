<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // MENAMPILKAN DATA SISWA
    public function index()
    {
        // Hanya ambil siswa milik guru yang sedang login
        $students = Student::where('user_id', Auth::id())->get();
        return view('students.index', compact('students'));
    }

    // MENAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('students.create');
    }

    // MENYIMPAN DATA SISWA BARU
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nis' => 'required|unique:students,nis',
            'nama' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
            'foto' => 'image|mimes:jpeg,png,jpg|max:1024', // Maksimal 1MB
        ]);

        // Proses Upload Foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('students', 'public');
        }

        // Simpan ke Database
        Student::create([
            'user_id' => Auth::id(), // Otomatis set ID guru yang login
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'foto_path' => $fotoPath,
        ]);

        return redirect()->route('students.index')->with('success', 'Tambah siswa berhasil..');
    }

    // MENAMPILKAN FORM EDIT
    public function edit($id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // UPDATE DATA SISWA
    public function update(Request $request, $id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id, // Abaikan NIS milik sendiri saat cek unik
            'nama' => 'required',
            'kelas' => 'required',
            'alamat' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        // Cek jika ada foto baru
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($student->foto_path && Storage::disk('public')->exists($student->foto_path)) {
                Storage::disk('public')->delete($student->foto_path);
            }
            // Upload foto baru
            $student->foto_path = $request->file('foto')->store('students', 'public');
        }

        $student->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'alamat' => $request->alamat,
            'foto_path' => $student->foto_path, // Update path foto (baru atau tetap)
        ]);

        return redirect()->route('students.index')->with('success', 'Update data siswa berhasil.');
    }

    // HAPUS SISWA
    public function destroy($id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($id);

        // Hapus file foto dari folder
        if ($student->foto_path && Storage::disk('public')->exists($student->foto_path)) {
            Storage::disk('public')->delete($student->foto_path);
        }

        $student->delete();

        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}