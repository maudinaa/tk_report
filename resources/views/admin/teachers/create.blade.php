@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('admin.teachers.index') }}" class="text-decoration-none text-muted small fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Guru
        </a>
        <h1 class="h3 mb-0 text-gray-800 fw-bold mt-2">Tambah Guru Baru</h1>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow border-0 rounded-3">
                <div class="card-body p-4">
                    <form action="{{ route('admin.teachers.store') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap Guru</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso, S.Pd" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="buddy_123" required>
                                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Email</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="budi@example.com" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold">Password Awal</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 6 karakter" required minlength="6">
                            <small class="text-muted">Guru bisa mengganti password ini nanti di halaman profil mereka.</small>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-grid shadow-sm">
                            <button type="submit" class="btn btn-primary fw-bold py-2">
                                <i class="fas fa-save me-2"></i> Simpan & Daftarkan Guru
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 bg-light rounded-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3"><i class="fas fa-info-circle me-2"></i> Ketentuan Data</h6>
                    <ul class="small ps-3 text-muted">
                        <li>Akun yang dibuat otomatis memiliki peran sebagai <b>Guru</b>.</li>
                        <li>Username dan Email harus bersifat unik (belum pernah dipakai).</li>
                        <li>Pastikan memberikan password awal yang aman kepada guru yang bersangkutan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
