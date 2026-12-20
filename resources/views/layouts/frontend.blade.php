@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
    $studioPhone = $appSetting?->phone ?? '6281234567890';
    $studioWaPhone = preg_replace('/[^0-9]/', '', $studioPhone) ?: '6281234567890';
    $studioLogo = $appSetting?->logo;
    $studioEmail = $appSetting?->email ?: 'halo@lensastudio.com';
    $studioAddress = $appSetting?->address ?: 'Jl. Kemang Timur No. 28, Mampang Prapatan, Jakarta Selatan 12730';
    $studioHoursWeekday = $appSetting?->hours_weekday ?: '09.00 – 18.00 WIB';
    $studioHoursWeekend = $appSetting?->hours_weekend ?: '08.00 – 19.00 WIB';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $studioBrandName . ' — Fotografi Profesional & Minimalis')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --ls-bg: #FFFFFF;
            --ls-surface: #F5F5F3;
            --ls-text: #222222;
            --ls-accent: #B59B76;
            --ls-muted: #66635E;
            --ls-border: #EAE8E3;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--ls-bg);
            color: var(--ls-text);
            line-height: 1.65;
        }
        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Poppins', sans-serif;
        }
        .navbar-studio {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--ls-border);
        }
        .navbar-studio .nav-link {
            color: var(--ls-text);
            font-weight: 500;
            font-size: 0.94rem;
            padding: 0.5rem 0.9rem;
            transition: color 0.2s ease;
        }
        .navbar-studio .nav-link:hover,
        .navbar-studio .nav-link.active {
            color: var(--ls-accent);
        }
        .btn-studio {
            background-color: var(--ls-text);
            color: #FFFFFF;
            border: 1px solid var(--ls-text);
            font-weight: 500;
            padding: 0.62rem 1.35rem;
            border-radius: 0.35rem;
            transition: all 0.22s ease;
        }
        .btn-studio:hover,
        .btn-studio:focus {
            background-color: var(--ls-accent);
            border-color: var(--ls-accent);
            color: #FFFFFF;
        }
        .btn-studio-outline {
            background-color: transparent;
            color: var(--ls-text);
            border: 1px solid var(--ls-text);
            font-weight: 500;
            padding: 0.62rem 1.35rem;
            border-radius: 0.35rem;
            transition: all 0.22s ease;
        }
        .btn-studio-outline:hover {
            background-color: var(--ls-text);
            color: #FFFFFF;
        }
        .surface-card {
            background-color: var(--ls-surface);
            border: 1px solid var(--ls-border);
            border-radius: 0.75rem;
        }
        .section-eyebrow {
            color: var(--ls-accent);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
        }
        .package-card {
            background-color: var(--ls-surface);
            border: 1px solid var(--ls-border);
            border-radius: 0.75rem;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .package-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(34, 34, 34, 0.08);
        }
        .package-card img {
            height: 230px;
            width: 100%;
            object-fit: cover;
        }
        .gallery-tile {
            position: relative;
            border-radius: 0.65rem;
            overflow: hidden;
            background-color: var(--ls-surface);
            aspect-ratio: 4 / 3;
        }
        .gallery-tile img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .gallery-tile:hover img {
            transform: scale(1.04);
        }
        .gallery-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(34, 34, 34, 0.78) 0%, rgba(34, 34, 34, 0) 55%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1rem;
            color: #FFFFFF;
        }
        .footer-studio {
            background-color: var(--ls-text);
            color: rgba(255, 255, 255, 0.8);
        }
        .footer-studio a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }
        .footer-studio a:hover {
            color: var(--ls-accent);
        }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-studio sticky-top py-2">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold brand-font text-dark" href="{{ route('home') }}">
            @if ($studioLogo)
                <img src="{{ asset('storage/' . $studioLogo) }}" alt="{{ $studioBrandName }}"
                     style="height:36px;width:auto;max-width:140px;object-fit:contain;">
            @else
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                      style="width:34px;height:34px;background-color:var(--ls-text);color:var(--ls-accent);">
                    <i class="bi bi-aperture"></i>
                </span>
            @endif
            <span>{{ strtoupper($studioBrandName) }}</span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('packages.*') ? 'active' : '' }}" href="{{ route('packages.index') }}">Paket</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                </li>
            </ul>
            <div class="d-flex gap-2">
                <a href="{{ route('booking.create') }}" class="btn btn-studio btn-sm px-3 py-2">
                    Booking Sesi
                </a>
            </div>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="footer-studio pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    @if ($studioLogo)
                        <img src="{{ asset('storage/' . $studioLogo) }}" alt="{{ $studioBrandName }}"
                             class="rounded-2 bg-white p-1" style="height:36px;width:auto;max-width:140px;object-fit:contain;">
                    @else
                        <i class="bi bi-aperture fs-4" style="color:var(--ls-accent);"></i>
                    @endif
                    <span class="brand-font fw-bold text-white fs-5">{{ strtoupper($studioBrandName) }}</span>
                </div>
                <p class="small mb-3">
                    Studio fotografi editorial &amp; komersial yang mengabadikan setiap momen berharga dengan estetika bersih, hangat, dan timeless.
                </p>
                <div class="d-flex gap-3 fs-5">
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="https://wa.me/{{ $studioWaPhone }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3 offset-lg-1">
                <h6 class="text-white fw-semibold mb-3">Navigasi</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('packages.index') }}">Paket Fotografi</a></li>
                    <li><a href="{{ route('gallery') }}">Galeri Portofolio</a></li>
                    <li><a href="{{ route('booking.create') }}">Form Booking</a></li>
                    <li><a href="{{ route('contact') }}">Kontak &amp; Lokasi</a></li>
                </ul>
            </div>

            <div class="col-sm-6 col-lg-4">
                <h6 class="text-white fw-semibold mb-3">Studio &amp; Kontak</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><i class="bi bi-geo-alt me-2" style="color:var(--ls-accent);"></i>{{ $studioAddress }}</li>
                    <li>
                        <a href="https://wa.me/{{ $studioWaPhone }}" target="_blank" rel="noopener">
                            <i class="bi bi-whatsapp me-2" style="color:var(--ls-accent);"></i>+{{ $studioPhone }}
                        </a>
                    </li>
                    <li>
                        <a href="mailto:{{ $studioEmail }}">
                            <i class="bi bi-envelope me-2" style="color:var(--ls-accent);"></i>{{ $studioEmail }}
                        </a>
                    </li>
                    <li><i class="bi bi-clock me-2" style="color:var(--ls-accent);"></i>Selasa – Jumat: {{ $studioHoursWeekday }} | Sabtu – Minggu: {{ $studioHoursWeekend }}</li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 small">
            <span>&copy; {{ date('Y') }} {{ $studioBrandName }}. Seluruh hak cipta dilindungi.</span>
            <a href="{{ route('admin.login') }}" class="text-white-50">Portal Admin</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
