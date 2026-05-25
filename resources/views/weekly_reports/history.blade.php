@extends('layouts.app')
@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Riwayat Laporan Mingguan</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-4 shadow-sm mt-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div class="fw-bold">Siswa: <span class="text-primary">{{ $student->nama }}</span></div>
            <a href="{{ route('weekly_reports.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="15%">Periode Tanggal</th>
                        <th width="10%">Skor</th>
                        <th width="25%">Masukan Guru</th>
                        <th width="15%">Komentar</th>
                        <th width="15%">TTD Digital</th>
                        <th width="20%">Aksi</th> </tr>
                </thead>
                <tbody>
                    @foreach($reports as $report)
                    @php
                        $unreadCount = $report->comments->where('user_id', null)->where('is_read', false)->count();
                    @endphp
                    <tr>
                        <td class="fw-bold">
                            {{ \Carbon\Carbon::parse($report->tanggal_awal_minggu)->format('d M') }} - 
                            {{ \Carbon\Carbon::parse($report->tanggal_akhir_minggu)->format('d M Y') }}
                        </td>
                        <td><h4><span class="badge bg-success">{{ $report->progress_score }}</span></h4></td>
                        <td class="text-start">{{ Str::limit($report->masukan_guru, 40) }}</td>
                        <td>
                            <button type="button" class="btn btn-outline-info btn-sm px-3 rounded-pill position-relative" data-bs-toggle="modal" data-bs-target="#commentModal{{ $report->id }}" onclick="markAsRead({{ $report->id }})">
                                <i class="fas fa-comments me-1"></i> Chat
                                @if($unreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </button>
                        </td>
                        <td>
                            @if($report->ttd_digital_path)
                                <img src="{{ asset('storage/' . $report->ttd_digital_path) }}" width="60" class="border">
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('weekly_reports.print', $report->id) }}" target="_blank" class="btn btn-primary btn-sm" title="Cetak">
                                    <i class="fas fa-print"></i>
                                </a>
                                <a href="{{ route('weekly_reports.edit', $report->id) }}" class="btn btn-warning btn-sm text-white" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('weekly_reports.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Komentar --}}
                    <div class="modal fade" id="commentModal{{ $report->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header bg-info text-white">
                                    <h5 class="modal-title fw-bold"><i class="fas fa-comments me-2"></i> Komentar Orang Tua</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-0">
                                    <div class="chat-box p-3" style="max-height: 400px; overflow-y: auto; background-color: #f8f9fa;">
                                        @forelse($report->comments as $comment)
                                            <div class="mb-3 d-flex {{ $comment->user_id ? 'justify-content-end' : 'justify-content-start' }}">
                                                <div class="p-3 rounded-3 shadow-sm" style="max-width: 85%; {{ $comment->user_id ? 'background-color: #e3f2fd; border-right: 4px solid #007bff;' : 'background-color: #ffffff; border-left: 4px solid #17a2b8;' }}">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <span class="fw-bold small {{ $comment->user_id ? 'text-primary' : 'text-info' }}">
                                                            {{ $comment->user_id ? 'Guru (Anda)' : 'Orang Tua' }}
                                                        </span>
                                                        <span class="text-muted" style="font-size: 0.7rem;">{{ $comment->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="mb-0" style="font-size: 0.9rem;">{{ $comment->message }}</p>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center text-muted py-5">
                                                <i class="fas fa-comment-slash fa-3x mb-3 d-block"></i>
                                                <p>Belum ada komentar dari orang tua.</p>
                                            </div>
                                        @endforelse
                                    </div>
                                </div>
                                <div class="modal-footer bg-white border-top-0 d-block">
                                    <form action="{{ route('weekly_reports.comment', $report->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <div class="form-group position-relative mb-2">
                                            <textarea name="message" class="form-control border-light bg-light mb-1" rows="2" placeholder="Balas komentar... (Maks 200 karakter)" maxlength="200" required oninput="updateCounter(this, {{ $report->id }})"></textarea>
                                            <div class="text-end small text-muted">
                                                <span id="charCount{{ $report->id }}">0</span>/200 karakter
                                            </div>
                                        </div>
                                        <button class="btn btn-primary w-100 py-2 shadow-sm" type="submit">
                                            <i class="fas fa-paper-plane me-1"></i> Kirim Balasan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function markAsRead(reportId) {
    fetch(`/weekly-reports/${reportId}/mark-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json',
        }
    }).then(response => {
        if (response.ok) {
            const badge = document.querySelector(`button[data-bs-target="#commentModal${reportId}"] .badge`);
            if (badge) badge.remove();
        }
    });
}
function updateCounter(element, id) {
    const count = element.value.length;
    document.getElementById('charCount' + id).innerText = count;
    
    // Beri warna merah jika hampir penuh
    if (count >= 190) {
        document.getElementById('charCount' + id).classList.add('text-danger');
    } else {
        document.getElementById('charCount' + id).classList.remove('text-danger');
    }
}
</script>
@endpush
