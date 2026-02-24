<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - TK Pusoro Rini & TPA-KB Puri Mentari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { overflow-x: hidden; background-color: #f8f9fa; }
        #sidebar-wrapper {
            min-height: 100vh;
            margin-left: -15rem;
            transition: margin .25s ease-out;
            background-color: #343a40;
            color: white;
        }
        #sidebar-wrapper .sidebar-heading { padding: 0.875rem 1.25rem; font-size: 1.2rem; }
        #sidebar-wrapper .list-group { width: 15rem; }
        #page-content-wrapper { min-width: 100vw; }
        body.sb-sidenav-toggled #sidebar-wrapper { margin-left: 0; }
        .list-group-item { border: none; padding: 12px 20px; }
        .list-group-item.active { background-color: #0d6efd; color: white; font-weight: bold; }
        .list-group-item-action { color: #d1d1d1; }
        .list-group-item-action:hover { background-color: #495057; color: white; }
        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; }
            #page-content-wrapper { min-width: 0; width: 100%; }
            body.sb-sidenav-toggled #sidebar-wrapper { margin-left: -15rem; }
        }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        <div class="bg-dark border-end" id="sidebar-wrapper">
            <div class="sidebar-heading border-bottom bg-dark text-white d-flex align-items-center justify-content-center">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" height="40" class="me-2 bg-white rounded-circle p-1">
                <span class="fw-bold">TK Pusoro Rini & TPA-KB Puri Mentari</span>
            </div>
            <div class="list-group list-group-flush bg-dark">
                
                <div class="text-secondary small fw-bold px-3 py-2 mt-2">HOME</div>
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action bg-dark {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>

                <div class="text-secondary small fw-bold px-3 py-2 mt-2">ADMIN</div>
                <a href="{{ route('profile.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="fas fa-user me-2"></i> Profil Saya
                </a>
                
                <a href="{{ route('password.change') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('password.change') ? 'active' : '' }}">
                    <i class="fas fa-key me-2"></i> Ganti Password
                </a>

                <div class="text-secondary small fw-bold px-3 py-2 mt-2">DATA</div>
                
                <a href="{{ route('students.index') }}" class="list-group-item list-group-item-action bg-dark {{ request()->routeIs('students.*') ? 'active' : '' }}">
                    <i class="fas fa-users me-2"></i> Siswa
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

                <div class="mt-4 px-3">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100 btn-sm">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
                <div class="container-fluid">
                    <button class="btn btn-primary" id="sidebarToggle"><i class="fas fa-bars"></i></button>
                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 text-secondary">Halo, <b>{{ Auth::user()->name ?? 'Guru' }}</b></span>
                        
                        @if(Auth::user()->foto_profil)
                            <img src="{{ asset('storage/' . Auth::user()->foto_profil) }}" class="rounded-circle object-fit-cover shadow-sm" width="40" height="40" alt="Avatar">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'G') }}&background=0D8ABC&color=fff" class="rounded-circle shadow-sm" width="40" height="40" alt="Avatar">
                        @endif
                        
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById("sidebarToggle").addEventListener("click", function () {
            document.body.classList.toggle("sb-sidenav-toggled");
        });
    </script>
    @yield('scripts')
</body>
</html>