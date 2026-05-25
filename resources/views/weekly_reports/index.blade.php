@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Laporan Mingguan</h1>
    
    <div class="card mb-4 shadow-sm mt-3">
        <div class="card-header bg-white fw-bold">
            <i class="fas fa-list me-1"></i> Pilih Siswa
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">NIS</th>
                            <th width="40%">Nama Siswa</th>
                            <th width="15%">Kelas</th>
                            @if(Auth::user()->role === 'admin')
                            <th width="15%">Guru</th>
                            @endif
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $student->nis }}</td>
                            <td class="fw-bold">{{ $student->nama }}</td>
                            <td class="text-center">{{ $student->kelas }}</td>
                            @if(Auth::user()->role === 'admin')
                            <td class="text-center small">{{ $student->user->name ?? '-' }}</td>
                            @endif
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('weekly_reports.create', $student->id) }}" class="btn btn-primary btn-sm">
                                        <i class="fas fa-edit"></i> Isi Laporan
                                    </a>
                                    <a href="{{ route('weekly_reports.history', $student->id) }}" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-history"></i> Riwayat
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-4">Belum ada data siswa. Silakan tambahkan siswa terlebih dahulu.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection