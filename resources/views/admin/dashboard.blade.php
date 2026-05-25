@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">Beranda Admin</h1>
    </div>

    <!-- Statistik Ringkas -->
    <div class="row">
        <!-- Total Guru -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2 border-0 border-start border-primary border-5 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1 small fw-bold">Total Guru</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 fw-bold">{{ $totalTeachers }} Orang</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chalkboard-teacher fa-2x text-gray-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2 border-0 border-start border-success border-5 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1 small fw-bold">Total Siswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 fw-bold">{{ $totalStudents }} Orang</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-2x text-gray-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Hari Ini -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2 border-0 border-start border-info border-5 rounded-3">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1 small fw-bold">Laporan Hari Ini</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800 fw-bold">{{ $dailyReportsToday }} Laporan</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-day fa-2x text-gray-300 opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Guru Terdaftar Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary fw-bold"><i class="fas fa-user-plus me-2"></i> Guru Terdaftar Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light small">
                                <tr>
                                    <th class="px-4">Nama</th>
                                    <th>Username</th>
                                    <th>Terdaftar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTeachers as $teacher)
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            @if($teacher->foto_profil)
                                                <img src="{{ asset('storage/' . $teacher->foto_profil) }}" class="rounded-circle me-2" width="30" height="30" style="object-fit: cover;">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=0D8ABC&color=fff" class="rounded-circle me-2" width="30" height="30">
                                            @endif
                                            <span>{{ $teacher->name }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $teacher->username }}</td>
                                    <td class="small text-muted">{{ $teacher->created_at->diffForHumans() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center py-2">
                    <a href="{{ route('admin.teachers.index') }}" class="small text-primary text-decoration-none fw-bold">Lihat Semua Guru <i class="fas fa-chevron-right ms-1"></i></a>
                </div>
            </div>
        </div>

        <!-- Siswa Terdaftar Terbaru -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4 border-0 rounded-3">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-success fw-bold"><i class="fas fa-child me-2"></i> Siswa Terdaftar Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light small">
                                <tr>
                                    <th class="px-4">Nama Siswa</th>
                                    <th>Guru</th>
                                    <th>Kelas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentStudents as $student)
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center">
                                            @if($student->foto_path)
                                                <img src="{{ asset('storage/' . $student->foto_path) }}" class="rounded-circle me-2" width="30" height="30" style="object-fit: cover;">
                                            @else
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($student->nama) }}&background=1cc88a&color=fff" class="rounded-circle me-2" width="30" height="30">
                                            @endif
                                            <span>{{ $student->nama }}</span>
                                        </div>
                                    </td>
                                    <td class="small">{{ $student->user->name ?? '-' }}</td>
                                    <td><span class="badge bg-light text-dark shadow-sm border">{{ $student->kelas }}</span></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white text-center py-2">
                    <a href="{{ route('admin.students.index') }}" class="small text-success text-decoration-none fw-bold">Lihat Semua Siswa <i class="fas fa-chevron-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
