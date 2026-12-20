@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
    $studioPhone = $appSetting?->phone ?? '6281234567890';
    $studioWaPhone = preg_replace('/[^0-9]/', '', $studioPhone) ?: '6281234567890';

    if ($booking) {
        $waMessage = "Halo {$studioBrandName}, saya ingin konfirmasi pemesanan saya:\n\n"
            . "No. Booking: #{$booking->id}\n"
            . "Nama: {$booking->customer->name} ({$booking->customer->phone})\n"
            . "Paket: {$booking->package->name} - Rp " . number_format($booking->package->price, 0, ',', '.') . "\n"
            . "Tanggal & Jam: {$booking->booking_date->format('d M Y')} pukul " . substr($booking->booking_time, 0, 5) . " WIB\n"
            . "Lokasi: {$booking->location}\n\n"
            . "Mohon info ketersediaan jadwal dan instruksi DP. Terima kasih.";
    } else {
        $waMessage = "Halo {$studioBrandName}, saya ingin mengonfirmasi pemesanan sesi fotografi saya. Mohon info ketersediaan jadwal dan instruksi DP. Terima kasih.";
    }

    $waUrl = 'https://wa.me/' . $studioWaPhone . '?text=' . urlencode($waMessage);
@endphp
@extends('layouts.frontend')

@section('title', 'Booking Berhasil — ' . $studioBrandName)

@section('content')
<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="surface-card bg-white p-4 p-md-5 text-center shadow-sm">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                         style="width:68px;height:68px;background-color:var(--ls-surface);color:var(--ls-accent);">
                        <i class="bi bi-check2-circle fs-1"></i>
                    </div>
                    <h1 class="h3 fw-bold mb-2">Booking Anda Telah Diterima!</h1>
                    <p class="text-muted mb-4">
                        Terima kasih telah memilih {{ $studioBrandName }}. Permintaan pemesanan Anda saat ini berstatus <strong>Pending</strong> dan tim kami akan segera menghubungi Anda melalui WhatsApp untuk konfirmasi jadwal serta informasi DP.
                    </p>

                    @if ($booking)
                        <div class="surface-card p-3 p-md-4 text-start mb-4">
                            <div class="fw-semibold mb-3 border-bottom pb-2">Ringkasan Pemesanan #{{ $booking->id }}</div>
                            <dl class="row mb-0 small">
                                <dt class="col-sm-4 text-muted">Pemesan</dt>
                                <dd class="col-sm-8 fw-medium">{{ $booking->customer->name }} ({{ $booking->customer->phone }})</dd>

                                <dt class="col-sm-4 text-muted">Paket</dt>
                                <dd class="col-sm-8">{{ $booking->package->name }} — Rp {{ number_format($booking->package->price, 0, ',', '.') }}</dd>

                                <dt class="col-sm-4 text-muted">Tanggal &amp; Jam</dt>
                                <dd class="col-sm-8">{{ $booking->booking_date->format('d M Y') }} pukul {{ substr($booking->booking_time, 0, 5) }} WIB</dd>

                                <dt class="col-sm-4 text-muted">Lokasi</dt>
                                <dd class="col-sm-8 mb-0">{{ $booking->location }}</dd>
                            </dl>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="{{ route('home') }}" class="btn btn-studio">Kembali ke Beranda</a>
                        <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-studio-outline">
                            <i class="bi bi-whatsapp me-1"></i> Konfirmasi via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
