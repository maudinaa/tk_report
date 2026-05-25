@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Siswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Siswa</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div class="fw-bold">
                <i class="fas fa-table me-1"></i> Data Siswa
            </div>
            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah Siswa
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%" class="text-center">Foto</th>
                            <th width="15%">NIS</th>
                             <th width="20%">Nama</th>
                             <th width="10%">Kelas</th>
                             <th width="5%" class="text-center">J.K</th>
                             <th width="20%">Alamat</th>
                             <th width="15%" class="text-center">Operasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    @if($student->foto_path)
                                        <img src="{{ asset('storage/' . $student->foto_path) }}" alt="Foto" width="50" height="50" class="rounded-circle object-fit-cover border">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ $student->nama }}" alt="Foto" width="50" height="50" class="rounded-circle border">
                                    @endif
                                </td>
                                <td>{{ $student->nis }}</td>
                                 <td class="fw-bold">{{ $student->nama }}</td>
                                 <td>{{ $student->kelas }}</td>
                                 <td class="text-center">{{ $student->jenis_kelamin }}</td>
                                 <td>{{ $student->alamat }}</td>
                                <td class="text-center">
                                     <div class="d-flex justify-content-center gap-2">
                                         <a href="{{ route('students.show', $student->id) }}" class="btn btn-info btn-sm text-white" title="Detail Profil">
                                             <i class="fas fa-eye"></i>
                                         </a>
                                         <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm text-white" title="Edit">
                                             <i class="fas fa-pencil-alt"></i>
                                         </a>

                                        <form action="{{ route('students.destroy', $student->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data siswa ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle me-1"></i> Belum ada data siswa. Silakan tambah data baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection