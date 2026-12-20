@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
    $studioPhone = $appSetting?->phone ?? '6281234567890';
    $studioWaPhone = preg_replace('/[^0-9]/', '', $studioPhone) ?: '6281234567890';
    $studioEmail = $appSetting?->email ?: 'halo@lensastudio.com';
    $studioAddress = $appSetting?->address ?: 'Jl. Kemang Timur No. 28, Mampang Prapatan, Jakarta Selatan 12730';
    $studioHoursMonday = $appSetting?->hours_monday ?: 'Tutup (Maintenance Studio)';
    $studioHoursWeekday = $appSetting?->hours_weekday ?: '09.00 – 18.00 WIB';
    $studioHoursWeekend = $appSetting?->hours_weekend ?: '08.00 – 19.00 WIB';
@endphp
@extends('layouts.frontend')

@section('title', 'Kontak & Studio — ' . $studioBrandName)

@section('content')
<section class="py-5 border-bottom" style="background-color: var(--ls-surface);">
    <div class="container text-center">
        <span class="section-eyebrow">Hubungi Kami</span>
        <h1 class="h2 fw-bold mt-2 mb-2">Kontak &amp; Lokasi {{ $studioBrandName }}</h1>
        <p class="text-muted mx-auto mb-0" style="max-width: 600px;">
            Kunjungi studio kami atau konsultasikan konsep pemotretan Anda langsung dengan tim {{ $studioBrandName }}.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="surface-card bg-white p-4 p-md-5 h-100 shadow-sm">
                    <h2 class="h4 fw-bold mb-3">Profil {{ $studioBrandName }}</h2>
                    <p class="text-muted mb-4">
                        {{ $studioBrandName }} adalah ruang kreatif fotografi dengan pendekatan minimalis dan hangat. Kami melayani pemotretan indoor di studio ber-AC dengan berbagai pilihan latar serta pemotretan outdoor sesuai kebutuhan Anda.
                    </p>

                    <div class="d-grid gap-3 mb-4">
                        <div class="d-flex gap-3">
                            <span class="rounded-3 p-2 align-self-start" style="background-color:var(--ls-surface);color:var(--ls-accent);">
                                <i class="bi bi-geo-alt fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Alamat Studio</div>
                                <div class="text-muted small">{{ $studioAddress }}</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="rounded-3 p-2 align-self-start" style="background-color:var(--ls-surface);color:var(--ls-accent);">
                                <i class="bi bi-whatsapp fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">WhatsApp Admin</div>
                                <div class="text-muted small">+{{ $studioPhone }}</div>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <span class="rounded-3 p-2 align-self-start" style="background-color:var(--ls-surface);color:var(--ls-accent);">
                                <i class="bi bi-envelope fs-5"></i>
                            </span>
                            <div>
                                <div class="fw-semibold">Email</div>
                                <div class="text-muted small">{{ $studioEmail }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://wa.me/{{ $studioWaPhone }}?text={{ rawurlencode('Halo ' . $studioBrandName . ', saya ingin bertanya mengenai sesi foto.') }}"
                           target="_blank" rel="noopener" class="btn btn-studio">
                            <i class="bi bi-whatsapp me-2"></i>Chat via WhatsApp
                        </a>
                        <a href="{{ route('booking.create') }}" class="btn btn-studio-outline">
                            Booking Online
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="surface-card p-4 p-md-5 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="section-eyebrow">Jam Operasional</span>
                        <h2 class="h4 fw-bold mt-2 mb-4">Waktu Layanan Studio</h2>
                        <ul class="list-group list-group-flush bg-transparent mb-4">
                            <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                                <span>Senin</span>
                                <span class="text-muted">{{ $studioHoursMonday }}</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                                <span>Selasa – Jumat</span>
                                <span class="fw-medium">{{ $studioHoursWeekday }}</span>
                            </li>
                            <li class="list-group-item bg-transparent px-0 d-flex justify-content-between">
                                <span>Sabtu – Minggu</span>
                                <span class="fw-medium">{{ $studioHoursWeekend }}</span>
                            </li>
                        </ul>
                    </div>

                    <div class="p-3 rounded-3 bg-white border">
                        <div class="fw-semibold small mb-1"><i class="bi bi-info-circle me-1" style="color:var(--ls-accent);"></i> Catatan Kunjungan</div>
                        <p class="text-muted small mb-0">
                            Seluruh sesi pemotretan dilayani berdasarkan reservasi terjadwal untuk memastikan kenyamanan dan privasi Anda di dalam studio.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
