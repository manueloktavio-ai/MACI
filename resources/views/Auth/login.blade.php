<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — MACI</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        body {
            background: radial-gradient(circle at top right, #fee2e2 0%, #fdf2f2 45%, #e2e8f0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .login-card {
            border: 1px solid rgba(248, 113, 113, 0.28);
            border-radius: 18px;
            box-shadow: 0 20px 40px -15px rgba(185, 28, 28, 0.28);
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(125deg, #1f0606 0%, #991b1b 55%, #e11d48 100%);
            color: #fff;
        }
        .btn-red-glow {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: #fff;
            border: none;
            font-weight: 700;
            box-shadow: 0 8px 20px -4px rgba(220, 38, 38, 0.5);
            transition: all 0.2s ease;
        }
        .btn-red-glow:hover {
            color: #fff;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
    <div class="container py-4" style="max-width: 440px;">
        <div class="card login-card bg-white">
            <div class="login-header p-4 text-center">
                <div class="avatar avatar-md bg-white text-red fw-bold mx-auto mb-2 rounded-3">M</div>
                <h2 class="text-white fw-bold mb-1">MACI Secure Login</h2>
                <p class="text-white-75 small mb-0">Masuk ke ruang kerja manajemen proyek korporat</p>
            </div>

            <div class="card-body p-4">
                @if (session('success'))
                    <div class="alert alert-success py-2 small" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST" autocomplete="off">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat Email</label>
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="admin@maci.local"
                            required
                            autofocus
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group input-group-flat">
                            <input
                                type="password"
                                id="loginPasswordInput"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="••••••••"
                                required
                            >
                            <span class="input-group-text p-0">
                                <button
                                    type="button"
                                    class="btn btn-link link-secondary px-3 text-decoration-none toggle-password-btn"
                                    data-target="loginPasswordInput"
                                    aria-label="Tampilkan atau sembunyikan password"
                                >
                                    <i class="ti ti-eye"></i>
                                </button>
                            </span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" {{ old('remember') ? 'checked' : '' }}>
                            <span class="form-check-label small text-secondary">Ingat sesi di perangkat ini</span>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-red-glow w-100 py-2">
                        <i class="ti ti-lock-open me-1"></i> Masuk ke MACI
                    </button>

                    <div class="text-center small text-secondary mt-4 pt-3 border-top">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-red fw-bold text-decoration-underline ms-1">
                            Daftar akun baru
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-password-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const inputId = this.getAttribute('data-target');
                const input = document.getElementById(inputId);
                const icon = this.querySelector('i');
                if (!input) return;

                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');

                if (icon) {
                    icon.classList.toggle('ti-eye', !isPassword);
                    icon.classList.toggle('ti-eye-off', isPassword);
                }
            });
        });
    </script>
</body>
</html>