@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
    $studioLogo = $appSetting?->logo;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — {{ $studioBrandName }}</title>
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
            --ls-muted: #6C6A66;
            --ls-border: #E7E5E0;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--ls-surface);
            color: var(--ls-text);
        }
        h1, h2, h3, h4, h5, h6, .brand-font {
            font-family: 'Poppins', sans-serif;
        }
        .admin-wrapper {
            min-height: 100vh;
            display: flex;
        }
        .admin-sidebar {
            width: 260px;
            background-color: var(--ls-text);
            color: #FFFFFF;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-sidebar .brand {
            padding: 1.5rem 1.5rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            padding: 0.72rem 1.25rem;
            border-radius: 0.5rem;
            margin: 0.15rem 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .admin-sidebar .nav-link:hover {
            background-color: rgba(181, 155, 118, 0.18);
            color: #FFFFFF;
        }
        .admin-sidebar .nav-link.active {
            background-color: var(--ls-accent);
            color: #FFFFFF;
        }
        .admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background-color: var(--ls-bg);
            border-bottom: 1px solid var(--ls-border);
            padding: 0.95rem 1.5rem;
        }
        .admin-content {
            padding: 1.5rem;
            flex: 1;
        }
        .card-studio {
            background-color: var(--ls-bg);
            border: 1px solid var(--ls-border);
            border-radius: 0.75rem;
            box-shadow: 0 2px 10px rgba(34, 34, 34, 0.03);
        }
        .btn-studio {
            background-color: var(--ls-text);
            color: #FFFFFF;
            border: 1px solid var(--ls-text);
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-studio:hover, .btn-studio:focus {
            background-color: var(--ls-accent);
            border-color: var(--ls-accent);
            color: #FFFFFF;
        }
        .btn-studio-outline {
            background-color: transparent;
            color: var(--ls-text);
            border: 1px solid var(--ls-text);
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .btn-studio-outline:hover {
            background-color: var(--ls-text);
            color: #FFFFFF;
        }
        .text-accent {
            color: var(--ls-accent) !important;
        }
        .table thead th {
            background-color: var(--ls-surface);
            color: var(--ls-text);
            font-weight: 600;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 1px solid var(--ls-border);
        }
        .img-preview-box {
            width: 100%;
            max-width: 320px;
            aspect-ratio: 4 / 3;
            background-color: var(--ls-surface);
            border: 1px dashed var(--ls-accent);
            border-radius: 0.65rem;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .img-preview-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        @media (max-width: 991.98px) {
            .admin-sidebar {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
@php
    $navItems = [
        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'bi-grid-1x2', 'label' => 'Dashboard'],
        ['route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'bi-person-badge', 'label' => 'Data Admin'],
        ['route' => 'admin.customers.index', 'pattern' => 'admin.customers.*', 'icon' => 'bi-people', 'label' => 'Data Pelanggan'],
        ['route' => 'admin.packages.index', 'pattern' => 'admin.packages.*', 'icon' => 'bi-camera', 'label' => 'Paket Fotografi'],
        ['route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*', 'icon' => 'bi-calendar2-check', 'label' => 'Booking'],
        ['route' => 'admin.payments.index', 'pattern' => 'admin.payments.*', 'icon' => 'bi-credit-card', 'label' => 'Pembayaran'],
        ['route' => 'admin.galleries.index', 'pattern' => 'admin.galleries.*', 'icon' => 'bi-images', 'label' => 'Galeri'],
        ['route' => 'admin.settings.edit', 'pattern' => 'admin.settings.*', 'icon' => 'bi-gear', 'label' => 'Pengaturan'],
    ];
@endphp

<div class="admin-wrapper">
    <aside class="admin-sidebar d-none d-lg-flex">
        <div class="brand">
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2">
                @if ($studioLogo)
                    <img src="{{ asset('storage/' . $studioLogo) }}" alt="{{ $studioBrandName }}"
                         class="rounded-2 bg-white p-1" style="width:36px;height:36px;object-fit:contain;">
                @else
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:36px;height:36px;background:var(--ls-accent);">
                        <i class="bi bi-aperture text-white"></i>
                    </span>
                @endif
                <div>
                    <div class="brand-font fw-semibold lh-sm">{{ strtoupper($studioBrandName) }}</div>
                    <small class="text-white-50" style="font-size:0.72rem;">Admin Management</small>
                </div>
            </a>
        </div>

        <nav class="nav flex-column py-3 flex-grow-1">
            @foreach ($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="nav-link {{ request()->routeIs($item['pattern']) ? 'active' : '' }}">
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <a href="{{ route('home') }}" target="_blank" class="nav-link mx-0 mb-2">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Lihat Website</span>
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Mobile Offcanvas Sidebar -->
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
            <h5 class="offcanvas-title brand-font">{{ strtoupper($studioBrandName) }}</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column p-2">
            <nav class="nav flex-column flex-grow-1">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="nav-link text-white {{ request()->routeIs($item['pattern']) ? 'bg-secondary rounded' : '' }}">
                        <i class="bi {{ $item['icon'] }} me-2"></i>{{ $item['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="p-2 border-top border-secondary border-opacity-25">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="admin-main">
        <header class="admin-topbar d-flex align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-studio-outline d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h5 mb-0 fw-semibold">@yield('page_title', 'Dashboard')</h1>
                    @hasSection('page_subtitle')
                        <small class="text-muted">@yield('page_subtitle')</small>
                    @endif
                </div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none sm:block d-sm-block">
                    <div class="fw-medium small">{{ auth()->user()->name }}</div>
                    <div class="text-muted" style="font-size:0.75rem;">{{ auth()->user()->email }}</div>
                </div>
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-semibold"
                      style="width:38px;height:38px;background-color:var(--ls-accent);">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>
        </header>

        <main class="admin-content">
            @include('partials.alerts')
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-image-preview-input]').forEach(function (input) {
        input.addEventListener('change', function (e) {
            const targetSelector = input.getAttribute('data-image-preview-input');
            const previewImg = document.querySelector(targetSelector);
            const file = e.target.files && e.target.files[0];
            if (file && previewImg) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewImg.src = ev.target.result;
                    previewImg.classList.remove('d-none');
                    const placeholder = previewImg.parentElement.querySelector('[data-preview-placeholder]');
                    if (placeholder) placeholder.classList.add('d-none');
                };
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@stack('scripts')
</body>
</html>
