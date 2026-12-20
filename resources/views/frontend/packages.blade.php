@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
@endphp
@extends('layouts.frontend')

@section('title', 'Paket Fotografi — ' . $studioBrandName)

@section('content')
<section class="py-5 border-bottom" style="background-color: var(--ls-surface);">
    <div class="container text-center">
        <span class="section-eyebrow">Layanan Kami</span>
        <h1 class="h2 fw-bold mt-2 mb-2">Paket Fotografi {{ $studioBrandName }}</h1>
        <p class="text-muted mx-auto mb-0" style="max-width: 620px;">
            Temukan paket sesi foto yang dirancang untuk kebutuhan wisuda, keluarga, produk komersial, hingga prewedding.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            @forelse ($packages as $package)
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
                                <span class="badge rounded-pill text-bg-light border">
                                    <i class="bi bi-clock me-1"></i>{{ $package->duration }}
                                </span>
                                <span class="fw-bold fs-6" style="color: var(--ls-accent);">
                                    Rp {{ number_format($package->price, 0, ',', '.') }}
                                </span>
                            </div>
                            <h2 class="h5 fw-semibold mb-2">{{ $package->name }}</h2>
                            <p class="text-muted small flex-grow-1 mb-4">{{ Str::limit($package->description, 130) }}</p>
                            <div class="d-flex gap-2">
                                <a href="{{ route('packages.show', $package) }}" class="btn btn-studio-outline btn-sm flex-grow-1">
                                    Lihat Detail
                                </a>
                                <a href="{{ route('booking.create', ['package_id' => $package->id]) }}" class="btn btn-studio btn-sm flex-grow-1">
                                    Booking Paket
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">Belum ada paket fotografi yang tersedia saat ini.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection
