@extends('layouts.admin')

@section('title', 'Tambah Pembayaran')
@section('page_title', 'Catat Pembayaran Baru')

@section('content')
<div class="card-studio p-4" style="max-width: 720px;">
    @if ($availableBookings->isEmpty())
        <div class="alert alert-info mb-3">
            Semua booking saat ini sudah memiliki catatan pembayaran. Anda dapat mengedit pembayaran langsung dari halaman daftar pembayaran.
        </div>
        <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Kembali</a>
    @else
        <form action="{{ route('admin.payments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="booking_id" class="form-label fw-medium">Pilih Booking <span class="text-danger">*</span></label>
                <select name="booking_id" id="booking_id" class="form-select @error('booking_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Booking --</option>
                    @foreach ($availableBookings as $bk)
                        <option value="{{ $bk->id }}" {{ (string) old('booking_id') === (string) $bk->id ? 'selected' : '' }}>
                            #{{ $bk->id }} — {{ $bk->customer->name }} ({{ $bk->package->name }})
                        </option>
                    @endforeach
                </select>
                @error('booking_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="amount" class="form-label fw-medium">Nominal (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="amount" id="amount" min="0" step="0.01" value="{{ old('amount', 0) }}"
                           class="form-control @error('amount') is-invalid @enderror" required>
                    @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="status" class="form-label fw-medium">Status Pembayaran <span class="text-danger">*</span></label>
                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach (['unpaid' => 'Unpaid', 'dp' => 'DP', 'paid' => 'Paid (Lunas)'] as $val => $label)
                            <option value="{{ $val }}" {{ old('status', 'unpaid') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="payment_date" class="form-label fw-medium">Tanggal Pembayaran</label>
                    <input type="date" name="payment_date" id="payment_date" value="{{ old('payment_date') }}"
                           class="form-control @error('payment_date') is-invalid @enderror">
                    @error('payment_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="payment_method" class="form-label fw-medium">Metode Pembayaran</label>
                    <select name="payment_method" id="payment_method" class="form-select @error('payment_method') is-invalid @enderror">
                        <option value="">-- Pilih Metode --</option>
                        @foreach (['Transfer', 'Tunai', 'QRIS', 'Lainnya'] as $method)
                            <option value="{{ $method }}" {{ old('payment_method') === $method ? 'selected' : '' }}>{{ $method }}</option>
                        @endforeach
                    </select>
                    @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-studio">Simpan Pembayaran</button>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    @endif
</div>
@endsection
