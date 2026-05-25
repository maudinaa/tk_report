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

                <div class="table-responsive mb-4">
                    <table class="table table-bordered border-secondary mb-0">
                        <tbody>
                            <tr>
                                <td class="bg-white fw-bold text-center py-2" style="border-bottom: 2px solid #000;">Uraian Laporan</td>
                            </tr>
                            <tr>
                                <td class="p-0">
                                    <textarea name="uraian_laporan" class="form-control border-0" rows="15" placeholder="Tuliskan uraian laporan di sini..." required style="resize: none; border-radius: 0;">{{ old('uraian_laporan') }}</textarea>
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
                                    <textarea name="masukan_guru" class="form-control border-0" rows="5" placeholder="Tuliskan masukan guru di sini..." required style="resize: none; border-radius: 0;">{{ old('masukan_guru') }}</textarea>
                                </td>
                            </tr>
                        </tbody>
                    </table>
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