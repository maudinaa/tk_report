@extends('layouts.app')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-3">Ubah kata sandi</h3>
                    <p class="text-muted mb-4 small">
                        Kata sandi Anda harus paling tidak 6 karakter dan harus menyertakan kombinasi angka, huruf, dan karakter khusus (!S@%).
                    </p>

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <div class="input-group">
                                <input type="password" id="current_password" name="current_password" class="form-control form-control-lg @error('current_password') is-invalid @enderror" placeholder="Kata sandi saat ini" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <input type="password" id="new_password" name="new_password" class="form-control form-control-lg @error('new_password') is-invalid @enderror" placeholder="Kata sandi baru" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="input-group">
                                <input type="password" id="new_password_confirmation" name="new_password_confirmation" class="form-control form-control-lg" placeholder="Tulis ulang kata sandi baru" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password_confirmation">
                                    <i class="fas fa-eye-slash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <a href="#" class="text-decoration-none fw-bold text-primary small">Lupa kata sandi Anda?</a>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="logout_others" id="logoutOthers" value="1" checked>
                            <label class="form-check-label text-dark small fw-medium" for="logoutOthers">
                                Logout dari perangkat lain. Pilih ini jika orang lain menggunakan akun Anda.
                            </label>
                        </div>

                        <div class="d-grid mt-2">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold rounded-pill">
                                Ubah kata sandi
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Mengambil semua tombol toggle password
        const toggleButtons = document.querySelectorAll('.toggle-password');

        toggleButtons.forEach(button => {
            button.addEventListener('click', function () {
                // Mendapatkan ID target input dari atribut data-target
                const targetId = this.getAttribute('data-target');
                const inputElement = document.getElementById(targetId);
                const iconElement = this.querySelector('i');

                // Toggle logic
                if (inputElement.type === 'password') {
                    inputElement.type = 'text';
                    iconElement.classList.remove('fa-eye-slash');
                    iconElement.classList.add('fa-eye'); // Ganti ikon menjadi mata terbuka
                } else {
                    inputElement.type = 'password';
                    iconElement.classList.remove('fa-eye');
                    iconElement.classList.add('fa-eye-slash'); // Ganti ikon menjadi mata dicoret
                }
            });
        });
    });
</script>
@endsection