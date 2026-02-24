@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Grafik Perkembangan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item active">Pilih Siswa</li>
    </ol>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="fas fa-chart-line me-1"></i> Pilih Siswa untuk Melihat Grafik
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">NIS</th>
                            <th width="40%">Nama Siswa</th>
                            <th width="20%">Kelas</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $student->nis }}</td>
                            <td class="fw-bold">{{ $student->nama }}</td>
                            <td class="text-center">{{ $student->kelas }}</td>
                            <td class="text-center">
                                <a href="{{ route('weekly_reports.chart', $student->id) }}" class="btn btn-info text-white btn-sm">
                                    <i class="fas fa-chart-area me-1"></i> Lihat Grafik
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data siswa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection