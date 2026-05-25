@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div>
            <a href="{{ route('admin.students.index') }}" class="text-decoration-none text-muted small fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Siswa
            </a>
            <h1 class="h3 mb-0 text-gray-800 fw-bold mt-2">Buku Induk Siswa: {{ $student->nama }}</h1>
        </div>
        <div class="btn-group shadow-sm">
            <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-white border fw-bold text-info">
                <i class="fas fa-edit me-1"></i> Edit Biodata
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Profil -->
        <div class="col-lg-4">
            <div class="card shadow border-0 rounded-3 mb-4 overflow-hidden">
                <div class="card-body text-center p-4">
                    @if($student->foto_path)
                        <img src="{{ asset('storage/' . $student->foto_path) }}" class="rounded-circle border shadow mb-3" width="180" height="180" style="object-fit: cover;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($student->nama) }}&background=1cc88a&color=fff&size=512" class="rounded-circle border shadow mb-3" width="180" height="180">
                    @endif
                    <h4 class="fw-bold mb-1 text-dark">{{ $student->nama }}</h4>
                    <p class="text-muted small mb-3">NIS: {{ $student->nis ?? '-' }} | Kelas: {{ $student->kelas }}</p>
                    <span class="badge bg-light text-success border border-success px-3 py-2 rounded-pill mb-4 shadow-sm">
                        <i class="fas fa-user-check me-1"></i> Siswa Aktif
                    </span>

                    <div class="text-start mt-4">
                        <h6 class="fw-bold small border-bottom pb-2 mb-3 mt-4 text-uppercase">Informasi Personal</h6>
                        <div class="mb-2">
                            <label class="small text-muted d-block">Jenis Kelamin</label>
                            <span class="fw-bold">{{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted d-block">Tanggal Lahir</label>
                            <span class="fw-bold">{{ \Carbon\Carbon::parse($student->tanggal_lahir)->format('d F Y') }}</span>
                        </div>
                        <div class="mb-2">
                            <label class="small text-muted d-block">Alamat</label>
                            <span class="fw-bold small">{{ $student->alamat ?? '-' }}</span>
                        </div>

                        <h6 class="fw-bold small border-bottom pb-2 mb-3 mt-4 text-uppercase">Guru Pembimbing</h6>
                        <div class="d-flex align-items-center bg-light p-2 rounded-3 border">
                            @if($student->user->foto_profil)
                                <img src="{{ asset('storage/' . $student->user->foto_profil) }}" class="rounded-circle me-2" width="30" height="30" style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->user->name ?? 'G') }}&background=0D8ABC&color=fff" class="rounded-circle me-2" width="30" height="30">
                            @endif
                            <div>
                                <div class="small fw-bold">{{ $student->user->name ?? 'Belum Ditentukan' }}</div>
                                <div class="text-muted" style="font-size: 0.7rem;">Email: {{ $student->user->email ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content (Reports) -->
        <div class="col-lg-8">
            <div class="row mb-4">
                <div class="col-md-6 mb-3">
                    <div class="card shadow border-0 rounded-3 bg-primary text-white p-3 h-100">
                        <div class="small opacity-75 fw-bold">Rata-rata Skor Progres</div>
                        <div class="h3 fw-bold mb-0">
                            {{ $student->weeklyReports->isNotEmpty() ? round($student->weeklyReports->avg('progress_score'), 1) : '0' }} / 100
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card shadow border-0 rounded-3 bg-info text-white p-3 h-100">
                        <div class="small opacity-75 fw-bold">Total Laporan Harian</div>
                        <div class="h3 fw-bold mb-0">{{ $student->dailyReports->count() }}</div>
                    </div>
                </div>
            </div>

            <div class="card shadow border-0 rounded-3 mb-4">
                <div class="card-header bg-white p-0">
                    <ul class="nav nav-tabs border-bottom-0" id="reportTabs" role="tablist">
                        <li class="nav-item flex-fill" role="presentation">
                            <button class="nav-link active fw-bold py-3 w-100 border-0" id="daily-tab" data-bs-toggle="tab" data-bs-target="#daily" type="button" role="tab" aria-selected="true">
                                <i class="fas fa-calendar-day me-1"></i> Laporan Harian (Terbaru)
                            </button>
                        </li>
                        <li class="nav-item flex-fill" role="presentation">
                            <button class="nav-link fw-bold py-3 w-100 border-0" id="weekly-tab" data-bs-toggle="tab" data-bs-target="#weekly" type="button" role="tab" aria-selected="false">
                                <i class="fas fa-calendar-week me-1"></i> Laporan Mingguan
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content">
                        <!-- Laporan Harian -->
                        <div class="tab-pane fade show active p-4" id="daily" role="tabpanel">
                            @forelse($dailyReports as $report)
                            <div class="d-flex border-bottom pb-4 mb-4 timeline-item">
                                <div class="me-4 text-center" style="min-width: 60px;">
                                    <div class="fw-bold text-primary">{{ \Carbon\Carbon::parse($report->tanggal)->format('d') }}</div>
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($report->tanggal)->format('M' ) }}</div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="fw-bold text-dark mb-0">Kegiatan Rutin</h6>
                                        <a href="{{ route('daily_reports.edit', $report->id) }}" class="btn btn-sm btn-light border text-info px-2 py-0"><i class="fas fa-edit fa-xs"></i> Edit</a>
                                    </div>
                                    <p class="mb-2 text-muted small lh-base">{{ $report->kegiatan }}</p>
                                    @if($report->menu_makan)
                                        <div class="small mb-2"><i class="fas fa-utensils me-1 text-orange"></i> Makan: {{ $report->menu_makan }}</div>
                                    @endif
                                    @if($report->foto_kegiatan_path)
                                        <a href="{{ asset('storage/' . $report->foto_kegiatan_path) }}" target="_blank">
                                            <img src="{{ asset('storage/' . $report->foto_kegiatan_path) }}" class="rounded shadow-sm" height="80" style="object-fit: cover;">
                                        </a>
                                    @endif
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-ghost fa-2x mb-2 opacity-25"></i>
                                <p>Belum ada rekaman laporan harian.</p>
                            </div>
                            @endforelse
                            <div class="text-center">
                                <a href="{{ route('daily_reports.history', $student->id) }}" class="btn btn-sm btn-outline-primary fw-bold">Lihat Semua Riwayat Harian</a>
                            </div>
                        </div>

                        <!-- Laporan Mingguan -->
                        <div class="tab-pane fade p-4" id="weekly" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light small">
                                        <tr>
                                            <th>Minggu</th>
                                            <th>Tema</th>
                                            <th>Skor</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($weeklyReports as $w)
                                        <tr>
                                            <td class="small fw-bold">Mgg-{{ $w->minggu_ke }}</td>
                                            <td class="small"><b>{{ $w->tema }}</b><br><span class="text-muted">{{ $w->subtema }}</span></td>
                                            <td><span class="badge bg-light text-primary border">{{ $w->progress_score }}</span></td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('weekly_reports.print', $w->id) }}" class="btn btn-white border px-2" target="_blank"><i class="fas fa-print"></i></a>
                                                    <a href="{{ route('weekly_reports.edit', $w->id) }}" class="btn btn-white border px-2"><i class="fas fa-edit text-info"></i></a>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5">Belum ada laporan mingguan.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <div class="text-center mt-3">
                                <a href="{{ route('weekly_reports.history', $student->id) }}" class="btn btn-sm btn-outline-secondary fw-bold">Riwayat Mingguan Lengkap</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.nav-tabs .nav-link { border-radius: 0; color: #6c757d; }
.nav-tabs .nav-link.active { color: #000; background: #fff; border-bottom: 3px solid #0d6efd !important; }
.timeline-item:last-child { border-bottom: 0 !important; }
.text-orange { color: #fd7e14; }
</style>
@endsection
