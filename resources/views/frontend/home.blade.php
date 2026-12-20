@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
@endphp
@extends('layouts.frontend')

@section('title', $studioBrandName . ' — Jasa Fotografi Minimalis & Elegan')

@section('content')
<!-- Hero Section -->
<section class="py-5 border-bottom" style="background-color: var(--ls-surface);">
    <div class="container py-lg-4">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="section-eyebrow d-inline-block mb-2">Studio Fotografi Profesional</span>
                <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.02em;">
                    Abadikan Momen Berharga dengan Sentuhan <span style="color: var(--ls-accent);">Timeless</span>
                </h1>
                <p class="lead fs-6 text-muted mb-4">
                    {{ $studioBrandName }} menghadirkan layanan fotografi wisuda, keluarga, prewedding, hingga katalog produk dengan pencahayaan presisi dan arahan gaya yang hangat serta natural.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('booking.create') }}" class="btn btn-studio">
                        Jadwalkan Sesi Anda
                    </a>
                    <a href="{{ route('packages.index') }}" class="btn btn-studio-outline">
                        Lihat Paket Foto
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="position-relative rounded-4 overflow-hidden shadow-sm">
                    @php
                        $heroPhoto = $latestGalleries->first();
                    @endphp
                    @if ($heroPhoto)
                        <img src="{{ asset('storage/' . $heroPhoto->image) }}" alt="{{ $heroPhoto->title }}"
                             class="img-fluid w-100 object-fit-cover" style="height: 430px;">
                    @else
                        <div class="d-flex align-items-center justify-content-center bg-dark text-white" style="height: 430px;">
                            <i class="bi bi-camera fs-1"></i>
                        </div>
                    @endif
                    <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white"
                         style="background: linear-gradient(to top, rgba(34,34,34,0.8), transparent);">
                        <small class="text-uppercase" style="color:var(--ls-accent);letter-spacing:0.1em;">Editorial &amp; Studio</small>
                        <div class="fw-semibold">{{ $studioBrandName }} Kudus</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pengenalan Studio -->
<section class="py-5">
    <div class="container py-3">
        <div class="row align-items-center g-4">
            <div class="col-lg-5">
                <span class="section-eyebrow">Tentang Kami</span>
                <h2 class="h2 fw-bold mt-2 mb-0">Minimalis, Nyaman, dan Fokus pada Cerita Anda</h2>
            </div>
            <div class="col-lg-7">
                <p class="text-muted mb-3">
                    Di {{ $studioBrandName }}, kami percaya foto terbaik lahir dari suasana yang santai dan perencanaan yang matang. Didukung ruang studio berdesain bersih, peralatan pencahayaan modern, serta tim fotografer berpengalaman, setiap sesi dirancang agar Anda tampil percaya diri.
                </p>
                <div class="row g-3 pt-2">
                    <div class="col-4">
                        <div class="fw-bold h4 mb-0">500+</div>
                        <small class="text-muted">Sesi Terabadikan</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold h4 mb-0">4+ Tahun</div>
                        <small class="text-muted">Pengalaman Studio</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold h4 mb-0">48 Jam</div>
                        <small class="text-muted">Preview Cepat</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Kartu Paket Unggulan -->
<section class="py-5" style="background-color: var(--ls-surface);">
    <div class="container py-2">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Pilihan Layanan</span>
                <h2 class="h3 fw-bold mt-1 mb-0">Paket Fotografi Unggulan</h2>
            </div>
            <a href="{{ route('packages.index') }}" class="btn btn-studio-outline btn-sm">
                Semua Paket <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($featuredPackages as $package)
                <div class="col-md-6 col-lg-4">
                    <div class="package-card bg-white h-100 d-flex flex-column">
                        @if ($package->image)
                            <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="height:230px;">
                                <i class="bi bi-camera fs-1"></i>
                            </div>
                        @endif
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill text-bg-light border">{{ $package->duration }}</span>
                                <span class="fw-bold" style="color: var(--ls-accent);">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </span>
                            </div>
                            <h3 class="h5 fw-semibold mb-2">{{ $package->name }}</h3>
                            <p class="text-muted small flex-grow-1 mb-4">
                                {{ Str::limit($package->description, 110) }}
                            </p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('packages.show', $package) }}" class="btn btn-studio-outline btn-sm flex-grow-1">
                                    Detail
                                </a>
                                <a href="{{ route('booking.create', ['package_id' => $package->id]) }}" class="btn btn-studio btn-sm flex-grow-1">
                                    Booking
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">Belum ada paket fotografi tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Grid 6 Foto Portofolio Terbaru -->
<section class="py-5">
    <div class="container py-2">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="section-eyebrow">Portofolio Terbaru</span>
                <h2 class="h3 fw-bold mt-1 mb-0">Karya Pilihan {{ $studioBrandName }}</h2>
            </div>
            <a href="{{ route('gallery') }}" class="btn btn-studio-outline btn-sm">
                Jelajahi Galeri <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            @forelse ($latestGalleries as $photo)
                <div class="col-sm-6 col-lg-4">
                    <div class="gallery-tile">
                        <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}">
                        <div class="gallery-overlay">
                            <span class="small text-uppercase" style="color:var(--ls-accent);letter-spacing:0.08em;">{{ $photo->category }}</span>
                            <div class="fw-semibold">{{ $photo->title }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-4">Portofolio galeri belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5">
    <div class="container">
        <div class="surface-card p-4 p-lg-5 text-center">
            <span class="section-eyebrow">Reservasi Mudah Tanpa Akun</span>
            <h2 class="h2 fw-bold mt-2 mb-3">Jadwalkan Sesi Fotografi Anda</h2>
            <p class="text-muted mx-auto mb-4" style="max-width: 600px;">
                Pilih paket yang sesuai, tentukan tanggal dan lokasi favorit Anda, dan tim kami akan segera mengonfirmasi jadwal sesi Anda.
            </p>
            <a href="{{ route('booking.create') }}" class="btn btn-studio px-4 py-2">
                <i class="bi bi-calendar2-check me-2"></i>Booking Sekarang
            </a>
        </div>
    </div>
</section>
@endsection
