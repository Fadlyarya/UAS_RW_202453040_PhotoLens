@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
    $studioLogo = $appSetting?->logo;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — {{ $studioBrandName }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F5F5F3;
            color: #222222;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        h1, h2, h3, .brand-font {
            font-family: 'Poppins', sans-serif;
        }
        .btn-studio {
            background-color: #222222;
            color: #FFFFFF;
            border: 1px solid #222222;
            transition: all 0.2s ease;
        }
        .btn-studio:hover {
            background-color: #B59B76;
            border-color: #B59B76;
            color: #FFFFFF;
        }
    </style>
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="text-center mb-4">
                @if ($studioLogo)
                    <img src="{{ asset('storage/' . $studioLogo) }}" alt="{{ $studioBrandName }}"
                         class="mb-3 rounded-3" style="max-height:54px;width:auto;object-fit:contain;">
                @else
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                         style="width:54px;height:54px;background-color:#222222;color:#B59B76;">
                        <i class="bi bi-aperture fs-3"></i>
                    </div>
                @endif
                <h1 class="h4 fw-bold brand-font mb-1">{{ strtoupper($studioBrandName) }}</h1>
                <p class="text-muted small mb-0">Masuk ke Panel Manajemen Admin</p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    @include('partials.alerts')

                    <form action="{{ route('admin.login.attempt') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-medium">Email Admin</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   placeholder="admin@lensastudio.com" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-medium">Kata Sandi</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="••••••••" required>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-studio w-100 py-2">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                        </button>
                    </form>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('home') }}" class="text-decoration-none small text-muted">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda {{ $studioBrandName }}
                </a>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
