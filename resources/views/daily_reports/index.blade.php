@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Laporan Harian</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Laporan Harian</li>
    </ol>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="fas fa-list me-1"></i> Pilih Siswa untuk Mengisi Laporan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%" class="text-center">Foto</th>
                            <th width="15%">NIS</th>
                            <th width="40%">Nama</th>
                            <th width="15%">Kelas</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    @if($student->foto_path)
                                        <img src="{{ asset('storage/' . $student->foto_path) }}" width="40" height="40" class="rounded-circle object-fit-cover">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ $student->nama }}" width="40" height="40" class="rounded-circle">
                                    @endif
                                </td>
                                <td>{{ $student->nis }}</td>
                                <td class="fw-bold">{{ $student->nama }}</td>
                                <td>{{ $student->kelas }}</td>
                                
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('daily_reports.create', $student->id) }}" class="btn btn-primary btn-sm" title="Isi Laporan">
                                            <i class="fas fa-edit"></i> Isi
                                        </a>
                                        <a href="{{ route('daily_reports.history', $student->id) }}" class="btn btn-info btn-sm text-white" title="Lihat Riwayat">
                                            <i class="fas fa-history"></i> Riwayat
                                        </a>
                                    </div>
                                </td>
                                </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data siswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection