@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Laporan Harian</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('daily_reports.index') }}">Laporan Harian</a></li>
        <li class="breadcrumb-item"><a href="{{ route('daily_reports.history', $report->student_id) }}">Riwayat</a></li>
        <li class="breadcrumb-item active">Edit</li>
    </ol>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="fas fa-edit me-1"></i> Edit Laporan: <span class="text-primary">{{ $report->student->nama }}</span>
        </div>
        <div class="card-body">
            <form action="{{ route('daily_reports.update', $report->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Kegiatan</label>
                        <input type="date" class="form-control" name="tanggal" value="{{ old('tanggal', $report->tanggal) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ganti Foto Kegiatan (Opsional)</label>
                        <input type="file" class="form-control" name="foto_kegiatan" accept="image/*">
                        
                        @if($report->foto_kegiatan_path)
                            <div class="mt-2">
                                <small class="text-muted">Foto saat ini:</small><br>
                                <img src="{{ asset('storage/' . $report->foto_kegiatan_path) }}" alt="Foto Kegiatan" width="100" class="img-thumbnail mt-1">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-12">
                        <label class="form-label fw-bold"><i class="fab fa-google-drive text-primary me-1"></i> Link Video (Drive/YouTube)</label>
                        <input type="url" name="video_kegiatan_url" class="form-control" value="{{ old('video_kegiatan_url', $report->video_kegiatan_path) }}" placeholder="https://drive.google.com/file/d/xxxx">
                        <small class="text-muted">Kosongkan jika tidak ada video. Pastikan link Drive bisa diakses publik.</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Detail Kegiatan</label>
                    <textarea class="form-control" name="kegiatan" rows="4" required>{{ old('kegiatan', $report->kegiatan) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Info Menu Makan</label>
                    <textarea class="form-control" name="menu_makan" rows="2" required>{{ old('menu_makan', $report->menu_makan) }}</textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('daily_reports.history', $report->student_id) }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Update Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection