@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div>
            <a href="{{ route('admin.teachers.index') }}" class="text-decoration-none text-muted small fw-bold">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Guru
            </a>
            <h1 class="h3 mb-0 text-gray-800 fw-bold mt-2">Portal Guru: {{ $teacher->name }}</h1>
        </div>
        <div class="badge bg-primary text-white p-2 px-3 rounded-pill shadow-sm">
            <i class="fas fa-user-shield me-1"></i> Mode Super Admin
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Profil Ringkas -->
        <div class="col-lg-3">
            <div class="card shadow border-0 rounded-3 mb-4 overflow-hidden">
                <div class="card-body text-center p-4">
                    @if($teacher->foto_profil)
                        <img src="{{ asset('storage/' . $teacher->foto_profil) }}" class="rounded-circle border shadow mb-3" width="120" height="120" style="object-fit: cover;">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=4e73df&color=fff&size=256" class="rounded-circle border shadow mb-3" width="120" height="120">
                    @endif
                    <h5 class="fw-bold mb-1 text-dark">{{ $teacher->name }}</h5>
                    <p class="text-muted small mb-0">{{ $teacher->nip ?? 'NIP: -' }}</p>
                    <hr>
                    <div class="text-start">
                        <div class="small mb-2"><i class="fas fa-envelope me-2 text-muted"></i> {{ $teacher->email }}</div>
                        <div class="small mb-2"><i class="fas fa-phone me-2 text-muted"></i> {{ $teacher->no_hp ?? '-' }}</div>
                        <div class="small mb-2"><i class="fas fa-users me-2 text-muted"></i> <b>{{ $students->count() }}</b> Siswa diampu</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Workspace -->
        <div class="col-lg-9">
            <div class="card shadow border-0 rounded-3 mb-4">
                <div class="card-header bg-white p-0 overflow-hidden">
                    <ul class="nav nav-pills nav-fill bg-light p-1" id="teacherTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold py-3" id="siswa-tab" data-bs-toggle="tab" data-bs-target="#siswa" type="button" role="tab" aria-selected="true">
                                <i class="fas fa-user-graduate me-2"></i> Siswa Saya
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-3" id="grafik-tab" data-bs-toggle="tab" data-bs-target="#grafik" type="button" role="tab" aria-selected="false">
                                <i class="fas fa-chart-line me-2"></i> Grafik Perkembangan
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-3" id="kalender-tab" data-bs-toggle="tab" data-bs-target="#kalender" type="button" role="tab" aria-selected="false">
                                <i class="fas fa-calendar-alt me-2"></i> Kalender Guru
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold py-3" id="profil-tab" data-bs-toggle="tab" data-bs-target="#profil" type="button" role="tab" aria-selected="false">
                                <i class="fas fa-cog me-2"></i> Pengaturan Akun
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content" id="teacherTabContent">
                        
                        <!-- TAB SISWA -->
                        <div class="tab-pane fade show active p-4" id="siswa" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold m-0"><i class="fas fa-list me-1 text-primary"></i> Daftar Siswa Asuhan</h6>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border-top">
                                    <thead class="bg-light small">
                                        <tr>
                                            <th>Siswa</th>
                                            <th>Kelas</th>
                                            <th>Laporan Terbaru</th>
                                            <th class="text-center">Aksi Cepat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($students as $s)
                                        <tr>
                                            <td>
                                                <a href="{{ route('admin.students.show', $s->id) }}" class="fw-bold text-dark text-decoration-none">
                                                    {{ $s->nama }}
                                                </a>
                                                <div class="small text-muted">NIS: {{ $s->nis }}</div>
                                            </td>
                                            <td>{{ $s->kelas }}</td>
                                            <td>
                                                @php $last = $s->dailyReports()->latest()->first(); @endphp
                                                @if($last)
                                                    <span class="badge bg-success small py-1 px-2">{{ $last->tanggal }}</span>
                                                @else
                                                    <span class="badge bg-warning text-dark px-2">Belum ada</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group btn-group-sm rounded shadow-sm border overflow-hidden">
                                                    <a href="{{ route('daily_reports.create', $s->id) }}" class="btn btn-white text-info px-3" title="Isi Harian"><i class="fas fa-plus"></i> Harian</a>
                                                    <a href="{{ route('weekly_reports.create', $s->id) }}" class="btn btn-white text-primary px-3" title="Isi Mingguan"><i class="fas fa-edit"></i> Minggu</a>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr><td colspan="4" class="text-center py-5">Guru belum mengampu siswa.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB GRAFIK -->
                        <div class="tab-pane fade p-4" id="grafik" role="tabpanel">
                            <h6 class="fw-bold mb-4"><i class="fas fa-chart-area me-1 text-success"></i> Rata-rata Skor Progres Kelas</h6>
                            <div style="height: 350px;">
                                <canvas id="teacherTrendChart"></canvas>
                            </div>
                        </div>

                        <!-- TAB KALENDER -->
                        <div class="tab-pane fade p-4" id="kalender" role="tabpanel">
                            <h6 class="fw-bold mb-4"><i class="fas fa-calendar-check me-1 text-info"></i> Catatan Kalender Milik {{ $teacher->name }}</h6>
                            <div class="list-group list-group-flush border shadow-sm rounded-3">
                                @forelse($events as $event)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge" style="background-color: {{ $event->color }}; width: 12px; height: 12px; border-radius: 50%; display: inline-block;"></span>
                                        <b class="ms-2">{{ $event->title }}</b>
                                        <div class="small text-muted ms-4"><i class="fas fa-clock me-1"></i> {{ $event->date }}</div>
                                    </div>
                                    <form action="{{ route('calendar.destroy', $event->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-link text-danger p-0" onclick="return confirm('Hapus catatan ini?')"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                                @empty
                                <div class="p-5 text-center text-muted">Belum ada catatan kalender khusus guru ini.</div>
                                @endforelse
                            </div>
                            <div class="mt-4 text-center">
                                <a href="{{ route('calendar.index') }}" class="btn btn-info text-white fw-bold"><i class="fas fa-plus me-1"></i> Buat Catatan Global / Personal</a>
                            </div>
                        </div>

                        <!-- TAB PROFIL -->
                        <div class="tab-pane fade p-4" id="profil" role="tabpanel">
                            <h6 class="fw-bold mb-4"><i class="fas fa-id-card me-1 text-warning"></i> Pengaturan Data & Akun Guru</h6>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="card bg-light border-0 p-3 h-100">
                                        <label class="small fw-bold text-muted">Biodata & Profile</label>
                                        <p class="small mb-4">Ubah informasi NIP, No HP, Alamat, dan lainnya.</p>
                                        <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-primary w-100 fw-bold">Edit Biodata</a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light border-0 p-3 h-100">
                                        <label class="small fw-bold text-muted">Keamanan Akun</label>
                                        <p class="small mb-4">Reset password guru jika mereka lupa atau ingin diganti.</p>
                                        <button class="btn btn-warning w-100 fw-bold" data-bs-toggle="modal" data-bs-target="#passwordModal{{ $teacher->id }}">Lakukan Reset Password</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ganti Password (Pindah sini agar bisa diakses dari Tab) -->
<div class="modal fade" id="passwordModal{{ $teacher->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.teachers.password.update', $teacher->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-warning text-dark border-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-key me-2"></i> Reset Password Guru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">Password untuk <b>{{ $teacher->name }}</b> akan diganti secara manual.</p>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password Baru</label>
                        <input type="text" name="new_password" class="form-control" placeholder="Min. 6 karakter" required minlength="6">
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold">Ganti Password Sekarang</button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
#teacherTab .nav-link { border-radius: 0; color: #4e73df; background: transparent; border-bottom: 2px solid transparent; }
#teacherTab .nav-link.active { color: #2e59d9; background: #fff; border-bottom: 3px solid #4e73df !important; }
.nav-pills .nav-link.active, .nav-pills .show>.nav-link { background-color: #fff; }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('teacherTrendChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Rata-rata Progres Kelas (%)',
                data: {!! json_encode($chartData) !!},
                borderColor: '#1cc88a',
                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 5,
                pointBackgroundColor: '#1cc88a'
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true, max: 100 }
            },
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            }
        }
    });
});
</script>
@endsection
