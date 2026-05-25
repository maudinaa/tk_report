@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Profil Siswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('students.index') }}">Siswa</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>

    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="fas fa-user-graduate me-2 text-primary"></i> Data Lengkap: {{ $student->nama }}</span>
            <div class="gap-2 d-flex">
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm text-white fw-bold">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm fw-bold">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-3 text-center mb-4 mb-md-0">
                    @if($student->foto_path)
                        <img src="{{ asset('storage/' . $student->foto_path) }}" class="rounded shadow-sm border p-1" style="object-fit: cover; width: 100%; max-width: 200px; height: 250px;" alt="{{ $student->nama }}">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($student->nama) }}&background=0D8ABC&color=fff&size=200" class="rounded shadow-sm" alt="Foto">
                    @endif
                </div>
                <div class="col-md-9">
                    <table class="table table-bordered fs-5">
                        <tr>
                            <th width="30%" class="bg-light">NIS</th>
                            <td class="fw-bold text-dark">{{ $student->nis }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nama Lengkap</th>
                            <td class="fw-bold text-primary">{{ $student->nama }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kelas</th>
                            <td><span class="badge bg-info px-3">{{ $student->kelas }}</span></td>
                        </tr>
                        <tr>
                            <th class="bg-light">Tanggal Lahir</th>
                            <td>{{ $student->tanggal_lahir ? \Carbon\Carbon::parse($student->tanggal_lahir)->translatedFormat('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Jenis Kelamin</th>
                            <td>{{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Alamat</th>
                            <td>{{ $student->alamat ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
