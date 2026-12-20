@extends('layouts.frontend')

@section('title', $package->name . ' — ' . ($appSetting?->brand_name ?? 'Lensa Studio'))

@section('content')
<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-muted">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('packages.index') }}" class="text-decoration-none text-muted">Paket</a></li>
                <li class="breadcrumb-item active text-dark">{{ $package->name }}</li>
            </ol>
        </nav>

        <div class="row g-5 align-items-start">
            <div class="col-lg-6">
                <div class="rounded-4 overflow-hidden border bg-light">
                    @if ($package->image)
                        <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}"
                             class="img-fluid w-100 object-fit-cover" style="max-height: 460px;">
                    @else
                        <div class="d-flex align-items-center justify-content-center text-muted" style="height: 360px;">
                            <i class="bi bi-camera fs-1"></i>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-6">
                <span class="section-eyebrow">Detail Paket Fotografi</span>
                <h1 class="h2 fw-bold mt-2 mb-3">{{ $package->name }}</h1>

                <div class="surface-card p-3 mb-4 d-flex flex-wrap gap-4 align-items-center">
                    <div>
                        <small class="text-muted d-block">Investasi Paket</small>
                        <span class="h4 fw-bold mb-0" style="color: var(--ls-accent);">
                            Rp {{ number_format($package->price, 0, ',', '.') }}
                        </span>
                    </div>
                    <div class="vr d-none d-sm-block"></div>
                    <div>
                        <small class="text-muted d-block">Durasi Sesi</small>
                        <span class="fw-semibold"><i class="bi bi-clock me-1"></i>{{ $package->duration }}</span>
                    </div>
                </div>

                <h2 class="h6 fw-semibold mb-2">Deskripsi &amp; Fasilitas</h2>
                <p class="text-muted mb-4" style="white-space: pre-line;">
                    {{ $package->description ?: 'Hubungi kami untuk informasi detail mengenai fasilitas paket ini.' }}
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('booking.create', ['package_id' => $package->id]) }}" class="btn btn-studio px-4">
                        <i class="bi bi-calendar2-check me-2"></i>Booking Paket Ini
                    </a>
                    <a href="{{ route('packages.index') }}" class="btn btn-studio-outline">
                        Kembali ke Daftar Paket
                    </a>
                </div>
            </div>
        </div>

        @if ($otherPackages->isNotEmpty())
            <hr class="my-5">
            <h2 class="h4 fw-bold mb-4">Paket Lainnya</h2>
            <div class="row g-4">
                @foreach ($otherPackages as $other)
                    <div class="col-md-4">
                        <div class="package-card bg-white h-100 p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light border">{{ $other->duration }}</span>
                                <span class="fw-bold" style="color:var(--ls-accent);">Rp {{ number_format($other->price, 0, ',', '.') }}</span>
                            </div>
                            <h3 class="h6 fw-semibold mb-2">{{ $other->name }}</h3>
                            <p class="small text-muted flex-grow-1 mb-3">{{ Str::limit($other->description, 90) }}</p>
                            <a href="{{ route('packages.show', $other) }}" class="btn btn-studio-outline btn-sm">Lihat Paket</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
