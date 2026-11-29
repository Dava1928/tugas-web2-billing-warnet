<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistem Billing Warnet</title>

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Bootstrap Icons 1.11.3 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top right, #1e293b 0%, #0f172a 55%, #020617 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 1rem;
            background-color: #ffffff;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.55);
            overflow: hidden;
        }

        .login-header {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            padding: 2rem 1.75rem 1.5rem;
            text-align: center;
        }

        .brand-badge {
            width: 64px;
            height: 64px;
            margin: 0 auto 1rem;
            border-radius: 16px;
            background: linear-gradient(135deg, #06b6d4, #3b82f6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #ffffff;
            box-shadow: 0 0 25px rgba(6, 182, 212, 0.45);
        }

        .demo-account-box {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 0.75rem;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <div class="brand-badge">
                <i class="bi bi-pc-display-horizontal"></i>
            </div>
            <h1 class="h4 fw-bold mb-1">NETZONE BILLING</h1>
            <p class="text-info small mb-0">Sistem Manajemen &amp; Billing Warnet</p>
        </div>

        <div class="p-4">
            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center gap-2 small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2 small" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-envelope text-secondary"></i>
                        </span>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="nama@warnet.test"
                            required
                            autofocus
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-lock text-secondary"></i>
                        </span>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-in-right"></i>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>

            <div class="text-center small text-muted mt-3">
                Belum punya akun member?
                <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">
                    Daftar Akun Baru
                </a>
            </div>

            <div class="demo-account-box p-3 mt-3">
                <div class="d-flex align-items-center gap-2 fw-semibold small text-dark mb-2">
                    <i class="bi bi-info-circle-fill text-primary"></i>
                    <span>Informasi Akun Demo</span>
                </div>
                <div class="small text-muted mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span><strong>Admin:</strong> <code>admin@warnet.test</code></span>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="fillDemo('admin@warnet.test')">Isi</button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span><strong>Operator:</strong> <code>operator@warnet.test</code></span>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" onclick="fillDemo('operator@warnet.test')">Isi</button>
                    </div>
                </div>
                <div class="small text-secondary border-top pt-2">
                    Password semua akun: <code>password</code>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5.3.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        function fillDemo(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</body>
</html>
