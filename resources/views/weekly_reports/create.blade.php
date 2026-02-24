@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Isi Laporan Mingguan</h1>
    <div class="card mb-4 shadow-sm mt-3">
        <div class="card-header bg-white fw-bold">Form Laporan: {{ $student->nama }}</div>
        <div class="card-body">
            <form action="{{ route('weekly_reports.store', $student->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Semester</label>
                        <input type="text" name="semester" class="form-control" placeholder="Contoh: I" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Minggu Ke</label>
                        <input type="text" name="minggu_ke" class="form-control" placeholder="Contoh: 1" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal_minggu" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir_minggu" class="form-control" required>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tema</label>
                        <input type="text" name="tema" class="form-control" placeholder="Contoh: Binatang" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Subtopik</label>
                        <input type="text" name="subtema" class="form-control" placeholder="Contoh: Binatang Air" required>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="form-label fw-bold">1. Nilai Agama dan budi Pekerti</label>
                    <textarea name="nilai_agama" class="form-control" rows="3" placeholder="Gunakan tanda strip (-) untuk daftar poin" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">2. Jati Diri</label>
                    <textarea name="jati_diri" class="form-control" rows="3" placeholder="Gunakan tanda strip (-) untuk daftar poin" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">3. Dasar Literasi</label>
                    <textarea name="dasar_literasi" class="form-control" rows="4" placeholder="Gunakan tanda strip (-) untuk daftar poin" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Masukan Guru</label>
                    <textarea name="masukan_guru" class="form-control" rows="3" placeholder="Tulis masukan guru di sini..." required></textarea>
                </div>

                <hr>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Skor Perkembangan (1-100)</label>
                        <input type="number" name="progress_score" class="form-control" min="1" max="100" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Upload TTD Digital Guru</label>
                        <input type="file" name="ttd_digital" class="form-control" accept="image/*" required>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('weekly_reports.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection