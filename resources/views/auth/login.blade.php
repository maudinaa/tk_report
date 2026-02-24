<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TK Pusoro Rini</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .login-container { max-width: 400px; margin: 50px auto; }
        .logo-img { width: 150px; margin-bottom: 15px; }
        
        /* Styling Tombol Google */
        .btn-google { background-color: #fff; color: #3c4043; border: 1px solid #dadce0; font-weight: 500; }
        .btn-google:hover { background-color: #f8f9fa; border-color: #d2e3fc; }
        .btn-google img { width: 20px; margin-right: 10px; }
        
        /* Styling Garis Pemisah (ATAU) */
        .divider { display: flex; align-items: center; text-align: center; margin: 20px 0; color: #6c757d; font-size: 0.875rem; }
        .divider::before, .divider::after { content: ''; flex: 1; border-bottom: 1px solid #ddd; }
        .divider:not(:empty)::before { margin-right: .5em; }
        .divider:not(:empty)::after { margin-left: .5em; }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-body p-4">
                
                <div class="text-center mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo-img">
                    <h4 class="fw-bold mb-1">Login</h4>
                    <h6 class="text-muted">TK Pusoro Rini & TPA-KB Puri Mentari</h6>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger p-2 small text-center">{{ session('error') }}</div>
                @endif

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Username</label>
                        <input type="text" name="username" class="form-control" required autofocus>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label text-muted small" for="remember">
                            Simpan info login (Keep me signed in)
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold mb-2">Login</button>
                </form>

                <div class="divider">ATAU</div>

                <a href="{{ url('/auth/google') }}" class="btn btn-google w-100 d-flex justify-content-center align-items-center mb-3">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" alt="Google">
                    Lanjutkan dengan Google
                </a>

                <div class="text-center mt-3">
                    <small class="text-muted">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Registrasi dulu</a></small>
                </div>
                
            </div>
        </div>
        
        <div class="text-center mt-4 text-muted small">
            Copyright &copy; TK Pusoro Rini & TPA-KB Puri Mentari 2026
        </div>
    </div>
</body>
</html>