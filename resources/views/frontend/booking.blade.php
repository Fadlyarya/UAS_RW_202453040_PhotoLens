@extends('layouts.frontend')

@section('title', 'Booking Sesi Foto — ' . ($appSetting?->brand_name ?? 'Lensa Studio'))

@section('content')
<section class="py-5 border-bottom" style="background-color: var(--ls-surface);">
    <div class="container text-center">
        <span class="section-eyebrow">Reservasi Online</span>
        <h1 class="h2 fw-bold mt-2 mb-2">Form Booking Sesi Fotografi</h1>
        <p class="text-muted mx-auto mb-0" style="max-width: 620px;">
            Isi formulir di bawah ini tanpa perlu membuat akun. Tim kami akan menghubungi Anda melalui WhatsApp untuk konfirmasi jadwal.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @include('partials.alerts')

                <div class="surface-card p-4 p-md-5 bg-white shadow-sm">
                    <form action="{{ route('booking.store') }}" method="POST">
                        @csrf

                        <h2 class="h5 fw-bold mb-3">1. Data Pemesan</h2>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Nama Anda" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-medium">No. HP / WhatsApp <span class="text-danger">*</span></label>
                                <input type="text" name="phone" id="phone" maxlength="20" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="0812xxxxxxxx" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-medium">Email <small class="text-muted">(opsional)</small></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="nama@email.com">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="address" class="form-label fw-medium">Alamat <small class="text-muted">(opsional)</small></label>
                                <input type="text" name="address" id="address" value="{{ old('address') }}"
                                       class="form-control @error('address') is-invalid @enderror"
                                       placeholder="Domisili / alamat singkat">
                                @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <hr class="my-4">

                        <h2 class="h5 fw-bold mb-3">2. Detail Sesi Fotografi</h2>
                        <div class="mb-3">
                            <label for="package_id" class="form-label fw-medium">Pilih Paket Fotografi <span class="text-danger">*</span></label>
                            <select name="package_id" id="package_id" class="form-select @error('package_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Paket --</option>
                                @foreach ($packages as $package)
                                    <option value="{{ $package->id }}"
                                        {{ (string) old('package_id', $selectedPackageId) === (string) $package->id ? 'selected' : '' }}>
                                        {{ $package->name }} ({{ $package->duration }}) — Rp {{ number_format($package->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            @error('package_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="booking_date" class="form-label fw-medium">Tanggal Pemotretan <span class="text-danger">*</span></label>
                                <input type="date" name="booking_date" id="booking_date"
                                       min="{{ now()->toDateString() }}"
                                       value="{{ old('booking_date') }}"
                                       class="form-control @error('booking_date') is-invalid @enderror" required>
                                @error('booking_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="booking_time" class="form-label fw-medium">Jam Sesi <span class="text-danger">*</span></label>
                                <input type="time" name="booking_time" id="booking_time"
                                       value="{{ old('booking_time', '10:00') }}"
                                       class="form-control @error('booking_time') is-invalid @enderror" required>
                                @error('booking_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label fw-medium">Lokasi Pemotretan <span class="text-danger">*</span></label>
                            <textarea name="location" id="location" rows="2"
                                      class="form-control @error('location') is-invalid @enderror"
                                      placeholder="Contoh: Studio Lensa (Indoor) atau lokasi outdoor pilihan Anda" required>{{ old('location') }}</textarea>
                            @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="notes" class="form-label fw-medium">Catatan Khusus <small class="text-muted">(opsional)</small></label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="form-control @error('notes') is-invalid @enderror"
                                      placeholder="Jumlah peserta, tema warna, atau permintaan khusus lainnya...">{{ old('notes') }}</textarea>
                            @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-studio w-100 py-2 fs-6">
                            <i class="bi bi-send me-2"></i>Kirim Permintaan Booking
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
