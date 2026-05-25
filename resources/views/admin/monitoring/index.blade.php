@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold"><i class="fas fa-desktop me-2 text-info"></i> Monitoring Laporan</h1>
    </div>

    <!-- Filter Section -->
    <div class="card shadow border-0 rounded-3 mb-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.monitoring.index') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Pilih Guru Pembimbing</label>
                    <select name="teacher_id" class="form-select border-secondary">
                        <option value="">Semua Guru</option>
                        @foreach($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Status Laporan (Hari Ini)</label>
                    <select name="status" class="form-select border-secondary">
                        <option value="">Semua Status</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai (Sudah Terisi)</option>
                        <option value="belum" {{ request('status') == 'belum' ? 'selected' : '' }}>Belum Diisi</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-bold">Cari Siswa</label>
                    <input type="text" name="search" class="form-control border-secondary" placeholder="Nama siswa..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-info text-white fw-bold w-100"><i class="fas fa-filter me-1"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Monitoring Table -->
    <div class="card shadow border-0 rounded-3">
        <div class="card-header bg-white py-3 border-0">
            <h6 class="m-0 font-weight-bold text-dark fw-bold">Data Progres Laporan Per Siswa</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Siswa</th>
                            <th class="py-3">Guru Pembimbing</th>
                            <th class="py-3">Status Harian</th>
                            <th class="py-3">Status Mingguan</th>
                            <th class="py-3 text-center">Update Terakhir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.students.show', $student->id) }}" class="text-decoration-none">
                                    <div class="fw-bold text-dark">{{ $student->nama }}</div>
                                </a>
                                <small class="text-muted">Kelas: {{ $student->kelas }}</small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="small fw-bold">{{ $student->user->name ?? '-' }}</div>
                                </div>
                            </td>
                            <td>
                                @if($student->status_harian == 'Selesai')
                                    <a href="{{ route('daily_reports.history', $student->id) }}" class="text-decoration-none">
                                        <span class="badge bg-success shadow-sm rounded-pill"><i class="fas fa-check-circle me-1"></i> Selesai</span>
                                    </a>
                                @else
                                    <a href="{{ route('daily_reports.create', $student->id) }}" class="text-decoration-none">
                                        <span class="badge bg-warning text-dark shadow-sm rounded-pill"><i class="fas fa-clock me-1"></i> Belum Diisi</span>
                                    </a>
                                @endif
                            </td>
                            <td>
                                @if($student->status_mingguan == 'Selesai')
                                    <a href="{{ route('weekly_reports.history', $student->id) }}" class="text-decoration-none">
                                        <span class="badge bg-success shadow-sm rounded-pill"><i class="fas fa-check-circle me-1"></i> Selesai</span>
                                    </a>
                                @else
                                    <a href="{{ route('weekly_reports.create', $student->id) }}" class="text-decoration-none">
                                        <span class="badge bg-warning text-dark shadow-sm rounded-pill"><i class="fas fa-clock me-1"></i> Belum Diisi</span>
                                    </a>
                                @endif
                            </td>
                            <td class="text-center small text-muted">
                                {{ $student->dailyReports->isNotEmpty() ? $student->dailyReports->last()->created_at->format('d/m/Y H:i') : '-' }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <p class="text-muted">Tidak ada data siswa yang sesuai dengan filter.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
