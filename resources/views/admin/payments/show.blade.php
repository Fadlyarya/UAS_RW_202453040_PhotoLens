@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('page_title', 'Detail Pembayaran #' . $payment->id)

@section('content')
<div class="card-studio p-4" style="max-width: 720px;">
    <dl class="row mb-4">
        <dt class="col-sm-4 text-muted">Booking ID</dt>
        <dd class="col-sm-8">
            <a href="{{ route('admin.bookings.show', $payment->booking) }}" class="fw-semibold text-decoration-none">
                #{{ $payment->booking_id }} — {{ $payment->booking->package->name }}
            </a>
        </dd>

        <dt class="col-sm-4 text-muted">Pelanggan</dt>
        <dd class="col-sm-8">{{ $payment->booking->customer->name }} ({{ $payment->booking->customer->phone }})</dd>

        <dt class="col-sm-4 text-muted">Harga Paket</dt>
        <dd class="col-sm-8">Rp {{ number_format($payment->booking->package->price, 0, ',', '.') }}</dd>

        <dt class="col-sm-4 text-muted">Nominal Dibayar</dt>
        <dd class="col-sm-8 fw-bold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</dd>

        <dt class="col-sm-4 text-muted">Status</dt>
        <dd class="col-sm-8"><span class="badge text-bg-dark text-uppercase">{{ $payment->status }}</span></dd>

        <dt class="col-sm-4 text-muted">Tanggal Bayar</dt>
        <dd class="col-sm-8">{{ $payment->payment_date?->format('d M Y') ?? '-' }}</dd>

        <dt class="col-sm-4 text-muted">Metode Pembayaran</dt>
        <dd class="col-sm-8">{{ $payment->payment_method ?: '-' }}</dd>
    </dl>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.payments.edit', $payment) }}" class="btn btn-studio">Update Pembayaran</a>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>
@endsection
