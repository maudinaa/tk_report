@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold"><i class="fas fa-user-graduate me-2 text-success"></i> Master Data Siswa</h1>
        <a href="{{ route('admin.students.create') }}" class="btn btn-success shadow-sm fw-bold">
            <i class="fas fa-plus fa-sm text-white-50 me-1"></i> Tambah Siswa Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow border-0 rounded-3">
        <div class="card-header py-3 bg-white border-0">
            <form action="{{ route('admin.students.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-secondary" placeholder="Cari nama, NIS, kelas..." value="{{ request('search') }}">
                        <button class="btn btn-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Nama Siswa</th>
                            <th class="py-3">NIS</th>
                            <th class="py-3">Kelas</th>
                            <th class="py-3">Guru Pembimbing</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    @if($student->foto_path)
                                        <img src="{{ asset('storage/' . $student->foto_path) }}" class="rounded-circle me-3 border shadow-sm" width="45" height="45" style="object-fit:cover;">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($student->nama) }}&background=1cc88a&color=fff" class="rounded-circle me-3 border shadow-sm" width="45" height="45">
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.students.show', $student->id) }}" class="text-decoration-none">
                                            <div class="fw-bold text-dark">{{ $student->nama }}</div>
                                        </a>
                                        <small class="text-muted d-block">{{ $student->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border shadow-sm px-2">{{ $student->nis ?? '-' }}</span></td>
                            <td><span class="fw-bold">{{ $student->kelas }}</span></td>
                            <td>
                                <div class="small fw-bold text-primary">{{ $student->user->name ?? 'Belum Ditentukan' }}</div>
                                <small class="text-muted">ID Guru: {{ $student->user_id }}</small>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.students.edit', $student->id) }}" class="btn btn-sm btn-white border px-3" title="Edit Biodata">
                                        <i class="fas fa-edit text-info"></i> Edit
                                    </a>
                                    <button class="btn btn-sm btn-white border px-3" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $student->id }}" title="Hapus Siswa">
                                        <i class="fas fa-trash text-danger"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Hapus -->
                        <div class="modal fade" id="deleteModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-danger text-white border-0">
                                        <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus data siswa <b>{{ $student->nama }}</b>? 
                                        <p class="text-danger small mt-2 fw-bold">Peringatan: Seluruh data laporan harian dan mingguan siswa ini juga akan ikut terhapus selamanya.</p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <form action="{{ route('admin.students.destroy', $student->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger fw-bold">Ya, Hapus Data</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/3580/3580139.png" width="100" class="opacity-25 mb-3">
                                <p class="text-muted">Tidak ada data siswa yang ditemukan.</p>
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
