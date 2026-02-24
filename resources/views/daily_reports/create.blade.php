@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Isi Laporan Harian</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('daily_reports.index') }}">Laporan Harian</a></li>
        <li class="breadcrumb-item active">Input</li>
    </ol>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-white fw-bold">
            <i class="fas fa-file-alt me-1"></i> Form Laporan Harian: <span class="text-primary">{{ $student->nama }}</span> ({{ $student->kelas }})
        </div>
        <div class="card-body">
            <form action="{{ route('daily_reports.store', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tanggal Kegiatan</label>
                        <input type="date" class="form-control" name="tanggal" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Upload Foto Kegiatan</label>
                        <input type="file" class="form-control" name="foto_kegiatan" accept="image/*">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Detail Kegiatan</label>
                    <textarea class="form-control" name="kegiatan" rows="4" placeholder="Tuliskan kegiatan siswa hari ini..." required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Info Menu Makan</label>
                    <textarea class="form-control" name="menu_makan" rows="2" placeholder="Contoh: Nasi, Sayur Sop, Ayam Goreng, Susu" required></textarea>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('daily_reports.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Simpan Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection