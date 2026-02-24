@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Laporan Mingguan</h1>
    <div class="card mb-4 shadow-sm mt-3">
        <div class="card-header bg-white fw-bold"><i class="fas fa-list me-1"></i> Pilih Siswa</div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">NIS</th>
                            <th width="30%">Nama Siswa</th>
                            <th width="15%">Kelas</th>
                            <th width="35%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ $student->nis }}</td>
                            <td class="fw-bold">{{ $student->nama }}</td>
                            <td class="text-center">{{ $student->kelas }}</td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('weekly_reports.create', $student->id) }}" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i> Isi Laporan</a>
                                    <a href="{{ route('weekly_reports.history', $student->id) }}" class="btn btn-secondary btn-sm"><i class="fas fa-history"></i> Riwayat</a>
                                    <a href="{{ route('weekly_reports.chart', $student->id) }}" class="btn btn-info btn-sm text-white"><i class="fas fa-chart-line"></i> Grafik</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection