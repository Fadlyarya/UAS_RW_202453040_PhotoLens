@extends('layouts.admin')

@section('title', 'Update Pembayaran')
@section('page_title', 'Update Pembayaran Booking #' . $payment->booking_id)

@section('content')
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-studio p-4">
            <form action="{{ route('admin.payments.update', $payment) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="amount" class="form-label fw-medium">Nominal Dibayar (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="amount" id="amount" min="0" step="0.01"
                               value="{{ old('amount', (float) $payment->amount) }}"
                               class="form-control @error('amount') is-invalid @enderror" required>
                        @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label fw-medium">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (['unpaid' => 'Unpaid', 'dp' => 'DP', 'paid' => 'Paid (Lunas)'] as $val => $label)
                                <option value="{{ $val }}" {{ old('status', $payment->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="payment_date" class="form-label fw-medium">Tanggal Pembayaran</label>
                        <input type="date" name="payment_date" id="payment_date"
                               value="{{ old('payment_date', $payment->payment_date?->format('Y-m-d')) }}"
                               class="form-control @error('payment_date') is-invalid @enderror">
                        @error('payment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="payment_method" class="form-label fw-medium">Metode Pembayaran</label>
                        <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                            <option value="">-- Pilih Metode --</option>
                            @foreach (['Transfer', 'Tunai', 'QRIS', 'Lainnya'] as $method)
                                <option value="{{ $method }}" {{ old('payment_method', $payment->payment_method) === $method ? 'selected' : '' }}>{{ $method }}</option>
                            @endforeach
                        </select>
                        @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-studio">Simpan Perubahan</button>
                    <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-studio p-4">
            <h2 class="h6 fw-semibold mb-3">Ringkasan Tagihan Booking</h2>
            <dl class="row mb-0">
                <dt class="col-sm-5 text-muted">No. Booking</dt>
                <dd class="col-sm-7">#{{ $payment->booking_id }}</dd>

                <dt class="col-sm-5 text-muted">Pelanggan</dt>
                <dd class="col-sm-7 fw-medium">{{ $payment->booking->customer->name }}</dd>

                <dt class="col-sm-5 text-muted">Paket</dt>
                <dd class="col-sm-7">{{ $payment->booking->package->name }}</dd>

                <dt class="col-sm-5 text-muted">Total Harga Paket</dt>
                <dd class="col-sm-7 fw-bold text-dark">Rp {{ number_format($payment->booking->package->price, 0, ',', '.') }}</dd>

                <dt class="col-sm-5 text-muted">Jadwal Sesi</dt>
                <dd class="col-sm-7">{{ $payment->booking->booking_date->format('d M Y') }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
