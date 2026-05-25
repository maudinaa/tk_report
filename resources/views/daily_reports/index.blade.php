@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Laporan Harian</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
            <li class="breadcrumb-item active">Laporan Harian</li>
        </ol>
    </nav>

    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-white py-3 fw-bold">
            <i class="fas fa-list me-1 text-primary"></i> Pilih Siswa untuk Mengisi Laporan
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Foto</th>
                            <th width="15%">NIS</th>
                            <th>Nama</th>
                            <th width="15%">Kelas</th>
                            @if(Auth::user()->role === 'admin')
                            <th width="15%">Guru</th>
                            @endif
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $s)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                {{-- PERBAIKAN: Memanggil foto agar sama dengan Data Siswa --}}
                                @if($s->foto_path)
                                    <img src="{{ asset('storage/' . $s->foto_path) }}" class="rounded-circle shadow-sm" style="width: 45px; height: 45px; object-fit: cover;">
                                @else
                                    <div class="bg-light text-muted rounded-circle d-flex align-items-center justify-content-center mx-auto shadow-sm border" style="width: 45px; height: 45px; font-weight: bold; font-size: 0.8rem;">
                                        {{ strtoupper(substr($s->nama, 0, 2)) }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $s->nis }}</td>
                            {{-- PERBAIKAN: Memanggil Nama Siswa --}}
                            <td class="text-start fw-bold text-dark">
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.students.show', $s->id) }}" class="text-decoration-none text-dark">
                                        {{ $s->nama }}
                                    </a>
                                @else
                                    {{ $s->nama }}
                                @endif
                            </td>
                            <td>{{ $s->kelas ?? '-' }}</td>
                            @if(Auth::user()->role === 'admin')
                            <td class="small">{{ $s->user->name ?? '-' }}</td>
                            @endif
                            <td>
                                <a href="{{ route('daily_reports.create', $s->id) }}" class="btn btn-primary btn-sm rounded-3 px-3 shadow-sm mb-1">
                                    <i class="fas fa-edit"></i> Isi
                                </a>
                                <a href="{{ route('daily_reports.history', $s->id) }}" class="btn btn-info btn-sm text-white rounded-3 px-3 shadow-sm mb-1">
                                    <i class="fas fa-history"></i> Riwayat
                                </a>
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