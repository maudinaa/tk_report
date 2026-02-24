@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Riwayat Laporan Mingguan</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 shadow-sm mt-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div class="fw-bold">Siswa: <span class="text-primary">{{ $student->nama }}</span></div>
            <a href="{{ route('weekly_reports.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="15%">Periode Tanggal</th>
                        <th width="10%">Skor</th>
                        <th width="40%">Masukan Guru</th>
                        <th width="15%">TTD Digital</th>
                        <th width="20%">Aksi</th> </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                    <tr>
                        <td class="fw-bold">
                            {{ \Carbon\Carbon::parse($report->tanggal_awal_minggu)->format('d M') }} - 
                            {{ \Carbon\Carbon::parse($report->tanggal_akhir_minggu)->format('d M Y') }}
                        </td>
                        <td><h4><span class="badge bg-success">{{ $report->progress_score }}</span></h4></td>
                        <td class="text-start">{{ Str::limit($report->masukan_guru, 50) }}</td>
                        <td>
                            @if($report->ttd_digital_path)
                                <img src="{{ asset('storage/' . $report->ttd_digital_path) }}" width="60" class="border">
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('weekly_reports.print', $report->id) }}" target="_blank" class="btn btn-primary btn-sm" title="Cetak">
                                    <i class="fas fa-print"></i> Cetak
                                </a>
                                <a href="{{ route('weekly_reports.edit', $report->id) }}" class="btn btn-warning btn-sm text-white" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('weekly_reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection