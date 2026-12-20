@extends('layouts.admin')

@section('title', 'Detail Booking')
@section('page_title', 'Detail Booking #' . $booking->id)

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-studio p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-semibold mb-0">Informasi Pemesanan</h2>
                <span class="badge text-bg-dark text-capitalize px-3 py-2">{{ $booking->status }}</span>
            </div>
            <dl class="row mb-4">
                <dt class="col-sm-4 text-muted">Pelanggan</dt>
                <dd class="col-sm-8 fw-medium">
                    {{ $booking->customer->name }}<br>
                    <small class="text-muted">{{ $booking->customer->phone }} {{ $booking->customer->email ? '• ' . $booking->customer->email : '' }}</small>
                </dd>

                <dt class="col-sm-4 text-muted">Paket Fotografi</dt>
                <dd class="col-sm-8">
                    {{ $booking->package->name }} ({{ $booking->package->duration }})<br>
                    <span class="fw-semibold">Rp {{ number_format($booking->package->price, 0, ',', '.') }}</span>
                </dd>

                <dt class="col-sm-4 text-muted">Tanggal & Jam</dt>
                <dd class="col-sm-8">{{ $booking->booking_date->format('d M Y') }} pukul {{ substr($booking->booking_time, 0, 5) }} WIB</dd>

                <dt class="col-sm-4 text-muted">Lokasi Sesi</dt>
                <dd class="col-sm-8">{{ $booking->location }}</dd>

                <dt class="col-sm-4 text-muted">Catatan</dt>
                <dd class="col-sm-8">{{ $booking->notes ?: '-' }}</dd>
            </dl>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-studio btn-sm">Edit Booking</a>
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-studio p-4 h-100">
            <h2 class="h6 fw-semibold mb-3">Status Pembayaran (1-to-1)</h2>
            @if ($booking->payment)
                <dl class="row mb-4">
                    <dt class="col-sm-5 text-muted">Status</dt>
                    <dd class="col-sm-7">
                        <span class="badge text-bg-dark text-uppercase">{{ $booking->payment->status }}</span>
                    </dd>

                    <dt class="col-sm-5 text-muted">Nominal Dibayar</dt>
                    <dd class="col-sm-7 fw-semibold">Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</dd>

                    <dt class="col-sm-5 text-muted">Tanggal Bayar</dt>
                    <dd class="col-sm-7">{{ $booking->payment->payment_date?->format('d M Y') ?? '-' }}</dd>

                    <dt class="col-sm-5 text-muted">Metode</dt>
                    <dd class="col-sm-7">{{ $booking->payment->payment_method ?: '-' }}</dd>
                </dl>
                <a href="{{ route('admin.payments.edit', $booking->payment) }}" class="btn btn-studio btn-sm w-100">
                    <i class="bi bi-pencil-square me-1"></i> Catat / Update Pembayaran
                </a>
            @else
                <p class="text-muted small">Belum ada record pembayaran untuk booking ini.</p>
                <a href="{{ route('admin.payments.create') }}" class="btn btn-studio btn-sm">Buat Catatan Pembayaran</a>
            @endif
        </div>
    </div>
</div>
@endsection
