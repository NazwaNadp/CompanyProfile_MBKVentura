<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Login Admin – MBK Ventura</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body{background:linear-gradient(135deg,#003399 0%,#001a66 100%);min-height:100vh;display:flex;align-items:center;}
        .login-card{border-radius:16px;box-shadow:0 10px 40px rgba(0,0,0,.25);}
        .brand-logo{font-weight:800;font-size:2rem;color:#003399;}.brand-logo span{color:#FFB800;}
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card border-0 p-4">
                <div class="text-center mb-4">
                    <div class="brand-logo">MBK<span>Admin</span></div>
                    <p class="text-muted small mt-1">Panel Administrasi MBK Ventura</p>
                </div>

                @if(session('error'))
                    <div class="alert alert-danger py-2 small"><i class="fas fa-exclamation-circle me-1"></i>{{ session('error') }}</div>
                @endif
                @if(session('success'))
                    <div class="alert alert-success py-2 small"><i class="fas fa-check-circle me-1"></i>{{ session('success') }}</div>
                @endif

                <form method="POST" action="{{ route('login.post') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope text-secondary"></i></span>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="admin@mbk-ventura.com" required autofocus>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock text-secondary"></i></span>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                   placeholder="••••••••" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button type="submit" class="btn w-100 text-white fw-bold" style="background:#003399;">
                        <i class="fas fa-sign-in-alt me-2"></i> Login
                    </button>
                </form>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="text-muted small"><i class="fas fa-arrow-left me-1"></i>Kembali ke Website</a>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
</body>
</html>
