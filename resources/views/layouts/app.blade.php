<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Dashboard - TK Tri Pusoro Rini dan TPA-KB Puri Mentari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            overflow-x: hidden; /* Mencegah layar bergeser ke kanan-kiri */
            background-color: #f8f9fa; 
        }
        
        #wrapper {
            display: flex;
            align-items: stretch;
            width: 100%;
            min-height: 100vh;
        }
        
        /* SIDEBAR: Mode HP (Mobile First) - Sembunyikan ke kiri (-15rem) */
        #sidebar-wrapper {
            min-width: 15rem;
            max-width: 15rem;
            background-color: #212529; 
            transition: margin .3s ease-in-out;
            display: flex;
            flex-direction: column;
            margin-left: -15rem; 
            z-index: 1040; /* Pastikan selalu di atas elemen lain saat muncul */
            position: relative;
        }
        
        /* KONTEN: Mode HP - Ambil lebar penuh (100vw) */
        #page-content-wrapper {
            min-width: 100vw;
            width: 100vw;
            transition: min-width .3s ease-in-out;
        }

        /* JIKA TOMBOL MENU DITEKAN DI HP (Sidebar Muncul) */
        body.sb-sidenav-toggled #sidebar-wrapper { margin-left: 0; }

        /* TAMPILAN LAYAR BESAR (Tablet & Laptop) */
        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; position: static; } /* Muncul otomatis */
            #page-content-wrapper { min-width: 0; width: 100%; } /* Konten menyesuaikan sisa layar */
            body.sb-sidenav-toggled #sidebar-wrapper { margin-left: -15rem; } /* Sembunyikan saat ditoggle */
        }

        #sidebar-wrapper .sidebar-heading { padding: 0.875rem 1.25rem; font-size: 1.2rem; }
        .list-group-item { border: none; padding: 12px 20px; }
        .list-group-item.active { background-color: #0d6efd; color: white; font-weight: bold; }
        .list-group-item-action { color: #d1d1d1; }
        .list-group-item-action:hover { background-color: #495057; color: white; }

        /* Responsivitas Nama Sekolah di Sidebar */
        @media (max-width: 767px) {
            .sidebar-heading span { font-size: 0.85rem !important; }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="sidebar-heading border-bottom bg-dark text-white d-flex align-items-center justify-content-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" class="me-2 bg-white rounded-circle p-1">
                <span class="fw-bold fs-6">TK Tri Pusoro Rini dan <br> TPA-KB Puri Mentari</span>
            </div>
            
            <div class="list-group list-group-flush bg-dark flex-grow-1 overflow-auto">
                <div class="text-secondary small fw-bold px-3 py-2 mt-2 text-uppercase">Utama</div>
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action bg-dark {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home me-2"></i> @if(Auth::user()->role === 'admin') Beranda @else Dashboard @endif
                </a>

                {{-- MENU ADMIN --}}
                @if(Auth::user()->role === 'admin')
                    <div class="text-secondary small fw-bold px-3 py-2 mt-2 text-uppercase">Administrasi</div>
                    <a href="{{ route('admin.teachers.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher me-2 text-primary"></i> Master Guru
                    </a>
                    <a href="{{ route('admin.students.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('admin.students.*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate me-2 text-success"></i> Master Siswa
                    </a>

                    <div class="text-secondary small fw-bold px-3 py-2 mt-2 text-uppercase">Pemantauan Laporan</div>
                    <a href="{{ route('admin.monitoring.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}">
                        <i class="fas fa-desktop me-2 text-info"></i> Dashboard Monitoring
                    </a>
                    <a href="{{ route('daily_reports.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('daily_reports.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-day me-2 text-warning"></i> Seluruh Laporan Harian
                    </a>
                    <a href="{{ route('weekly_reports.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('weekly_reports.*') && !request()->routeIs('weekly_reports.chart') ? 'active' : '' }}">
                        <i class="fas fa-calendar-week me-2 text-danger"></i> Seluruh Laporan Mingguan
                    </a>

                    <div class="text-secondary small fw-bold px-3 py-2 mt-2 text-uppercase">Analitik & Fasilitas</div>
                    <a href="{{ route('charts.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('charts.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2 text-success"></i> Grafik Progres Global
                    </a>
                    <a href="{{ route('calendar.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt me-2 text-info"></i> Kalender Sekolah
                    </a>
                @endif

                {{-- MENU GURU --}}
                @if(Auth::user()->role !== 'admin')
                    <div class="text-secondary small fw-bold px-3 py-2 mt-2 text-uppercase">Data & Laporan</div>
                    <a href="{{ route('students.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('students.*') ? 'active' : '' }}">
                        <i class="fas fa-users me-2"></i> Siswa Saya
                    </a>

                    <a href="{{ route('daily_reports.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('daily_reports.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-day me-2"></i> Laporan Harian
                    </a>

                    <a href="{{ route('weekly_reports.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('weekly_reports.*') && !request()->routeIs('weekly_reports.chart') ? 'active' : '' }}">
                        <i class="fas fa-calendar-week me-2"></i> Laporan Mingguan
                    </a>

                    <a href="{{ route('charts.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('charts.*', 'weekly_reports.chart') ? 'active' : '' }}">
                        <i class="fas fa-chart-line me-2"></i> Grafik Perkembangan
                    </a>

                    <a href="{{ route('calendar.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt me-2"></i> Kalender
                    </a>
                @endif

                <div class="text-secondary small fw-bold px-3 py-2 mt-2 text-uppercase">Pengaturan</div>
                <a href="{{ route('profile.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user-circle me-2"></i> Profil Saya
                </a>
                <a href="{{ route('password.change') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('password.change') ? 'active' : '' }}">
                    <i class="fas fa-key me-2"></i> Ganti Password
                </a>
            </div>

            <div class="px-3 mb-4 mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100 btn-sm fw-bold">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </div>
            
        </div>

        <div id="page-content-wrapper">
            
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
                <div class="container-fluid d-flex justify-content-between align-items-center">
                    <button class="btn btn-primary btn-sm" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                    
                    <div class="d-flex align-items-center">
                        <span class="me-3 text-secondary small d-none d-md-block">Halo, <b>{{ Auth::user()->name ?? 'Guru' }}</b></span>
                        
                        @if(Auth::user()->foto_profil ?? false)
                            <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" class="rounded-circle shadow-sm" style="object-fit: cover;" width="35" height="35" alt="Avatar">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'G') }}&background=0D8ABC&color=fff" class="rounded-circle shadow-sm" width="35" height="35" alt="Avatar">
                        @endif
                    </div>
                </div>
            </nav>

            <div class="container-fluid px-2 px-md-4 py-4">
                @yield('content')
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("sidebarToggle").addEventListener("click", function (e) {
            e.preventDefault();
            document.body.classList.toggle("sb-sidenav-toggled");
        });
    </script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>