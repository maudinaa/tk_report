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

                <div class="table-responsive mb-4">
                    <table class="table table-bordered border-secondary mb-0">
                        <tbody>
                            <tr>
                                <td class="bg-white fw-bold text-center py-2" style="border-bottom: 2px solid #000;">Uraian Laporan</td>
                            </tr>
                            <tr>
                                <td class="p-0">
                                    <textarea name="uraian_laporan" class="form-control border-0" rows="15" placeholder="Tuliskan uraian laporan di sini..." required style="resize: none; border-radius: 0;">{{ old('uraian_laporan', $report->uraian_laporan ?? ($report->nilai_agama . "\n" . $report->jati_diri . "\n" . $report->dasar_literasi)) }}</textarea>
                                </td>
                            </tr>
                            <tr>
                                <td class="fst-italic bg-light py-2" style="border-top: 2px solid #000; border-bottom: 2px solid #000;">
                                    Keterangan: uraian di atas menyangkut elemen - elemen: Nilai Agama dan Budi Pekerti, Jati Diri (Sosial Emosional dan Fisik), Dasar Literasi (Matematika, Sains dan Teknologi).
                                </td>
                            </tr>
                            <tr>
                                <td class="p-0">
                                    <div class="p-2 fw-bold bg-white">Masukan Guru:</div>
                                    <textarea name="masukan_guru" class="form-control border-0" rows="5" placeholder="Tuliskan masukan guru di sini..." required style="resize: none; border-radius: 0;">{{ old('masukan_guru', $report->masukan_guru) }}</textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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