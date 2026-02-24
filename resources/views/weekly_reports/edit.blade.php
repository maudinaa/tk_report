@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit Laporan Mingguan</h1>
    <div class="card mb-4 shadow-sm mt-3">
        <div class="card-header bg-white fw-bold">Edit Laporan: {{ $report->student->nama }}</div>
        <div class="card-body">
            <form action="{{ route('weekly_reports.update', $report->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Semester</label>
                        <input type="text" name="semester" class="form-control" value="{{ old('semester', $report->semester) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Minggu Ke</label>
                        <input type="text" name="minggu_ke" class="form-control" value="{{ old('minggu_ke', $report->minggu_ke) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal_minggu" class="form-control" value="{{ old('tanggal_awal_minggu', $report->tanggal_awal_minggu) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir_minggu" class="form-control" value="{{ old('tanggal_akhir_minggu', $report->tanggal_akhir_minggu) }}" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tema</label>
                        <input type="text" name="tema" class="form-control" value="{{ old('tema', $report->tema) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Subtopik</label>
                        <input type="text" name="subtema" class="form-control" value="{{ old('subtema', $report->subtema) }}" required>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label fw-bold">1. Nilai Agama dan budi Pekerti</label>
                    <textarea name="nilai_agama" class="form-control" rows="3" required>{{ old('nilai_agama', $report->nilai_agama) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">2. Jati Diri</label>
                    <textarea name="jati_diri" class="form-control" rows="3" required>{{ old('jati_diri', $report->jati_diri) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">3. Dasar Literasi</label>
                    <textarea name="dasar_literasi" class="form-control" rows="4" required>{{ old('dasar_literasi', $report->dasar_literasi) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Masukan Guru</label>
                    <textarea name="masukan_guru" class="form-control" rows="3" required>{{ old('masukan_guru', $report->masukan_guru) }}</textarea>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Skor Perkembangan (1-100)</label>
                        <input type="number" name="progress_score" class="form-control" min="1" max="100" value="{{ old('progress_score', $report->progress_score) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Ganti TTD Digital (Opsional)</label>
                        <input type="file" name="ttd_digital" class="form-control" accept="image/*">
                        @if($report->ttd_digital_path)
                            <div class="mt-2">
                                <small class="text-muted">TTD saat ini:</small><br>
                                <img src="{{ asset('storage/' . $report->ttd_digital_path) }}" alt="TTD" width="80" class="border mt-1">
                            </div>
                        @endif
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('weekly_reports.history', $report->student_id) }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Update Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection