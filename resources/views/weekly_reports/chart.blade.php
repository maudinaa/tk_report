@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Grafik Perkembangan Siswa</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('charts.index') }}">Pilih Siswa</a></li>
        <li class="breadcrumb-item active">Grafik Detail</li>
    </ol>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div class="fw-bold">
                <i class="fas fa-chart-area me-1"></i> Grafik Skor: <span class="text-primary">{{ $student->nama }}</span> ({{ $student->kelas }})
            </div>
            <a href="{{ route('charts.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
        <div class="card-body">
            
            @if(count($labels) > 0 && $labels[0] != 'Belum ada data')
                <canvas id="studentProgressChart" width="100%" height="40"></canvas>
                <p class="text-center text-muted mt-3 small">
                    Grafik ini menampilkan skor perkembangan siswa <strong>{{ $student->nama }}</strong> dari minggu ke minggu.
                </p>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada data laporan mingguan untuk siswa ini.</p>
                    <a href="{{ route('weekly_reports.create', $student->id) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i> Buat Laporan Sekarang
                    </a>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartLabels = {!! json_encode($labels) !!};
    const chartDataSkor = {!! json_encode($skor) !!};

    // Hanya render grafik jika data valid
    if(chartLabels.length > 0 && chartLabels[0] !== 'Belum ada data') {
        const ctx = document.getElementById('studentProgressChart');
        new Chart(ctx, {
            type: 'line', 
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Skor Perkembangan (1-100)',
                    data: chartDataSkor,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 2,
                    pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                    pointRadius: 6,
                    pointHoverRadius: 8,
                    fill: true,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                scales: { 
                    y: { 
                        beginAtZero: true, 
                        max: 100,
                        ticks: { stepSize: 10 }
                    } 
                },
                plugins: {
                    legend: { display: true, position: 'top' }
                }
            }
        });
    }
</script>
@endsection