@extends('layouts.app')

@section('content')
    <h2 class="mb-4">Dashboard</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-white bg-primary mb-3 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Jumlah Siswa</h5>
                            <p class="card-text fs-3 fw-bold">{{ $totalSiswa }} Orang</p> 
                        </div>
                        <i class="fas fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <a href="{{ route('students.index') }}" class="text-white text-decoration-none stretched-link">
                        <small>Lihat Daftar Siswa</small> <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="fas fa-chart-line me-1"></i> Grafik Rata-rata Perkembangan Kelas
                </div>
                <div class="card-body">
                    <canvas id="weeklyChart" width="100%" height="30"></canvas>
                    <p class="text-center text-muted mt-3 small">Grafik ini menampilkan rata-rata nilai perkembangan dari seluruh siswa Anda per minggunya.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Mengambil data dari controller PHP ke Javascript
    const chartLabels = {!! json_encode($labels) !!};
    const chartDataSkor = {!! json_encode($skor) !!};

    const ctx = document.getElementById('weeklyChart');
    new Chart(ctx, {
        type: 'line', 
        data: {
            labels: chartLabels,
            datasets: [{
                label: 'Rata-rata Skor (1-100)',
                data: chartDataSkor,
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 2,
                pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                pointRadius: 5,
                fill: true,
                tension: 0.3 
            }]
        },
        options: {
            responsive: true,
            scales: { 
                y: { 
                    beginAtZero: true, 
                    max: 100 
                } 
            }
        }
    });
</script>
@endsection