@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold"><i class="fas fa-chalkboard-teacher me-2 text-primary"></i> Master Data Guru</h1>
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary shadow-sm fw-bold">
            <i class="fas fa-plus fa-sm text-white-50 me-1"></i> Tambah Guru Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow border-0 rounded-3">
        <div class="card-header py-3 bg-white">
            <form action="{{ route('admin.teachers.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control border-secondary" placeholder="Cari nama, email, NIP..." value="{{ request('search') }}">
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
                            <th class="px-4 py-3">Guru</th>
                            <th class="py-3">Kontak / NIP</th>
                            <th class="py-3">Alamat</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $teacher)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <a href="{{ route('admin.teachers.show', $teacher->id) }}" class="text-decoration-none">
                                        @if($teacher->foto_profil)
                                            <img src="{{ asset('storage/' . $teacher->foto_profil) }}" class="rounded-circle me-3 border shadow-sm" width="45" height="45" style="object-fit:cover;">
                                        @else
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=0D8ABC&color=fff" class="rounded-circle me-3 border shadow-sm" width="45" height="45">
                                        @endif
                                    </a>
                                    <div>
                                        <a href="{{ route('admin.teachers.show', $teacher->id) }}" class="fw-bold text-dark text-decoration-none link-primary">
                                            {{ $teacher->name }}
                                        </a>
                                        <small class="text-muted d-block">{{ $teacher->email }}</small>
                                        <small class="text-muted">Username: {{ $teacher->username }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold"><i class="fas fa-id-card me-1 text-muted"></i> {{ $teacher->nip ?? '-' }}</div>
                                <div class="small"><i class="fas fa-phone me-1 text-muted"></i> {{ $teacher->no_hp ?? '-' }}</div>
                            </td>
                            <td class="small text-muted" style="max-width: 200px;">
                                {{ $teacher->alamat ?? '-' }}
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <a href="{{ route('admin.teachers.show', $teacher->id) }}" class="btn btn-sm btn-primary px-3" title="Buka Folder Guru">
                                        <i class="fas fa-folder-open"></i> Buka Folder
                                    </a>
                                    <a href="{{ route('admin.teachers.edit', $teacher->id) }}" class="btn btn-sm btn-white border px-3" title="Edit Profil">
                                        <i class="fas fa-edit text-info"></i> Edit
                                    </a>
                                    <button class="btn btn-sm btn-white border px-3" data-bs-toggle="modal" data-bs-target="#passwordModal{{ $teacher->id }}" title="Ganti Password">
                                        <i class="fas fa-key text-warning"></i> Pas.
                                    </button>
                                    <button class="btn btn-sm btn-white border px-3" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $teacher->id }}" title="Hapus Akun">
                                        <i class="fas fa-trash text-danger"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Ganti Password -->
                        <div class="modal fade" id="passwordModal{{ $teacher->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <form action="{{ route('admin.teachers.password.update', $teacher->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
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
                                            <button type="submit" class="btn btn-warning fw-bold">Ganti Password</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- Modal Hapus -->
                        <div class="modal fade" id="deleteModal{{ $teacher->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header bg-danger text-white border-0">
                                        <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Apakah Anda yakin ingin menghapus akun guru <b>{{ $teacher->name }}</b>? 
                                        <p class="text-danger small mt-2 fw-bold">Peringatan: Seluruh data siswa dan laporan yang dibuat guru ini akan menjadi yatim/terhapus jika ada relasi cascade.</p>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                        <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger fw-bold">Ya, Hapus Akun</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <img src="https://cdn-icons-png.flaticon.com/512/7486/7486744.png" width="100" class="opacity-25 mb-3">
                                <p class="text-muted">Tidak ada data guru yang ditemukan.</p>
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
