<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TK Tri Pusoro Rini dan TPA-KB Puri Mentari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            background-color: #e9ecef; 
        }
        .divider:after,
        .divider:before {
            content: "";
            flex: 1;
            height: 1px;
            background: #dee2e6;
        }
        .btn-google {
            background-color: #1877f2;
            color: white;
            border: none;
        }
        .btn-google:hover {
            background-color: #166fe5;
            color: white;
        }
        .google-icon-wrapper {
            background-color: white;
            color: #1877f2;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');

            if (togglePassword && password) {
                togglePassword.addEventListener('click', function (e) {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
</head>
{{-- Padding vertikal dikurangi (py-3) agar kotak lebih naik ke atas --}}
<body class="d-flex align-items-center min-vh-100 py-3">
    
    <div class="container">
        <div class="row justify-content-center">
            
            {{-- KOLOM DILEBARKAN: Dari col-md-6 col-lg-5 diubah ke col-md-8 col-lg-6 col-xl-5 --}}
            <div class="col-md-8 col-lg-6 col-xl-5">
                
                <div class="card shadow-lg rounded-4" style="border: 3px solid #495057;">
                    
                    {{-- PADDING KARTU: p-4 px-md-5 membuat jarak kiri-kanan lega, tapi atas-bawah tetap proporsional --}}
                    <div class="card-body p-4 px-md-5">
                        
                        <div class="text-center mb-4">
                            {{-- Logo tetap dengan margin negatif agar ruang kosong transparannya tertutup --}}
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="width: 220px; height: auto; margin-top: -20px; margin-bottom: -40px;" class="d-block mx-auto">
                            
                            <div style="position: relative; z-index: 2;">
                                <h4 class="fw-bold text-dark">Login</h4>
                                <p class="text-muted small mb-0">TK Tri Pusoro Rini dan <br> TPA-KB Puri Mentari</p>
                            </div>
                        </div>

                        @if(session('error'))
                            <div class="alert alert-danger small fw-bold rounded-3">{{ session('error') }}</div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success small fw-bold rounded-3">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('login.process') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark">Email atau Username</label>
                                <input type="text" name="username" class="form-control form-control-lg bg-light border-secondary fs-6" required autofocus>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label small fw-bold text-dark">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control form-control-lg bg-light border-secondary fs-6" required>
                                    <button class="btn btn-outline-secondary border-secondary bg-light" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input border-secondary" id="remember" name="remember">
                                <label class="form-check-label small text-muted fw-bold" for="remember">Simpan info login</label>
                            </div>

                            {{-- Tinggi tombol dikurangi dari py-3 menjadi py-2 agar hemat tempat --}}
                            <button type="submit" class="btn btn-dark btn-lg w-100 fw-bold fs-6 py-2">Login Masuk</button>
                        </form>

                        <div class="d-flex align-items-center my-4 divider">
                            <span class="mx-3 text-secondary small fw-bold">ATAU</span>
                        </div>

                        {{-- Tinggi tombol dikurangi dari py-3 menjadi py-2 --}}
                        <a href="/auth/google" class="btn btn-google btn-lg w-100 fw-bold fs-6 d-flex align-items-center justify-content-center py-2">
                            <div class="google-icon-wrapper">
                                <i class="fab fa-google"></i>
                            </div>
                            Lanjutkan dengan Google
                        </a>

                        <div class="text-center mt-4 small">
                            Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold text-primary">Registrasi dulu</a>
                        </div>
                        
                    </div>
                </div>
                
                <div class="text-center mt-4 text-muted fw-bold" style="font-size: 0.8rem;">
                    Copyright &copy; TK Tri Pusoro Rini dan TPA-KB Puri Mentari 2026
                </div>
            </div>
        </div>
    </div>

</body>
</html>