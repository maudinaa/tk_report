@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Riwayat Harian</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('daily_reports.index') }}">Laporan Harian</a></li>
            <li class="breadcrumb-item active">Riwayat</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <span class="fw-bold"><i class="fas fa-history me-1 text-primary"></i> Riwayat Laporan: <span class="text-primary">{{ $student->nama }} ({{ $student->kelas }})</span></span>
            <a href="{{ route('daily_reports.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="15%">Media</th>
                            <th>Detail Kegiatan</th>
                            <th>Menu Makan</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $index => $r)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ \Carbon\Carbon::parse($r->tanggal)->translatedFormat('d M Y') }}</td>
                            <td>
                                @if($r->foto_kegiatan_path)
                                    <img src="{{ asset('storage/'.$r->foto_kegiatan_path) }}" width="60" class="img-thumbnail rounded mb-1">
                                @endif
                                
                                @if($r->video_kegiatan_path)
                                    <div class="mt-1">
                                        <a href="{{ $r->video_kegiatan_path }}" target="_blank" class="btn btn-outline-primary btn-xs" style="font-size: 0.7rem; padding: 2px 5px;">
                                            <i class="fas fa-video me-1"></i> Video
                                        </a>
                                    </div>
                                @endif

                                @if(!$r->foto_kegiatan_path && !$r->video_kegiatan_path)
                                    <span class="text-muted small">No Media</span>
                                @endif
                            </td>
                            <td class="text-start">{{ $r->kegiatan }}</td>
                            <td class="text-start">{{ $r->menu_makan ?? '-' }}</td>
                            <td>
                                <a href="{{ route('daily_reports.edit', $r->id) }}" class="btn btn-warning btn-sm text-white rounded-3 shadow-sm mb-1">
                                    <i class="fas fa-pencil-alt"></i> Edit
                                </a>

                                <form action="{{ route('daily_reports.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm rounded-3 shadow-sm mb-1">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada riwayat laporan untuk siswa ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
