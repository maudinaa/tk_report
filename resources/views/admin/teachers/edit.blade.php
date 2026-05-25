@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('admin.teachers.index') }}" class="text-decoration-none text-muted small fw-bold">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Guru
        </a>
        <h1 class="h3 mb-0 text-gray-800 fw-bold mt-2">Edit Profil Guru</h1>
    </div>

    <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Form Data Profil -->
            <div class="col-lg-8">
                <div class="card shadow border-0 rounded-3 mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary fw-bold">Informasi Akun & Pribadi</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $teacher->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">NIP / ID Guru</label>
                                <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror" value="{{ old('nip', $teacher->nip) }}">
                                @error('nip') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $teacher->username) }}" required>
                                @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $teacher->email) }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $teacher->tempat_lahir) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $teacher->tanggal_lahir) }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">No. HP / WhatsApp</label>
                                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $teacher->no_hp) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-bold">Agama</label>
                                <select name="agama" class="form-select">
                                    <option value="">Pilih Agama</option>
                                    @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Budha', 'Konghucu'] as $agama)
                                        <option value="{{ $agama }}" {{ old('agama', $teacher->agama) == $agama ? 'selected' : '' }}>{{ $agama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Alamat Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $teacher->alamat) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upload Foto Profil -->
            <div class="col-lg-4">
                <div class="card shadow border-0 rounded-3 mb-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="m-0 font-weight-bold text-primary fw-bold">Foto Profil</h6>
                    </div>
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            @if($teacher->foto_profil)
                                <img src="{{ asset('storage/' . $teacher->foto_profil) }}" class="rounded-circle border shadow-sm mb-3" width="150" height="150" style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($teacher->name) }}&background=0D8ABC&color=fff&size=256" class="rounded-circle border shadow-sm mb-3" width="150" height="150">
                            @endif
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold d-block text-start">Ganti Foto Profil</label>
                            <input type="file" name="foto_profil" class="form-control @error('foto_profil') is-invalid @enderror">
                            <small class="text-muted mt-1 d-block text-start">Format: JPG, PNG, Max 2MB.</small>
                            @error('foto_profil') <div class="invalid-feedback text-start">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="d-grid shadow-sm">
                    <button type="submit" class="btn btn-primary fw-bold py-2 mb-2">
                        <i class="fas fa-save me-2"></i> Simpan Perubahan Profil
                    </button>
                    <a href="{{ route('admin.teachers.index') }}" class="btn btn-light fw-bold py-2">Batal</a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
