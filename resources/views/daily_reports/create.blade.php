@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Isi Laporan Harian</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('daily_reports.index') }}">Laporan Harian</a></li>
            <li class="breadcrumb-item active">Input</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header fw-bold">
            <i class="fas fa-file-alt me-1"></i> Form Laporan Harian: <span class="text-primary">{{ $student->nama }} ({{ $student->kelas }})</span>
        </div>
        <div class="card-body">
            <form action="{{ route('daily_reports.store', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Kegiatan</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Upload Foto Kegiatan</label>
                        <input type="file" name="foto_kegiatan" class="form-control" accept="image/*">
                    </div>
                    <div class="col-md-8 mt-3 mt-md-0">
                        <label class="form-label fw-bold"><i class="fab fa-google-drive text-primary me-1"></i> Link Video (Drive/YouTube)</label>
                        <input type="url" name="video_kegiatan_url" class="form-control" placeholder="https://drive.google.com/file/d/xxxx atau https://youtu.be/xxxx">
                        <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Pastikan link Drive disetel ke <b>"Anyone with the link"</b></small>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Detail Kegiatan</label>
                    <textarea name="kegiatan" class="form-control" rows="4" placeholder="Tuliskan kegiatan siswa hari ini..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Info Menu Makan</label>
                    <textarea name="menu_makan" class="form-control" rows="2" placeholder="Contoh: Nasi, Sayur Sop, Ayam Goreng, Susu"></textarea>
                </div>
                <div class="text-end">
                    <a href="{{ route('daily_reports.index') }}" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" class="btn btn-success px-4 fw-bold"><i class="fas fa-save me-1"></i> Simpan Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection