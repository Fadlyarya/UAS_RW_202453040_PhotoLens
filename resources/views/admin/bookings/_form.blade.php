<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="customer_id" class="form-label fw-medium">Pelanggan <span class="text-danger">*</span></label>
        <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
            <option value="">-- Pilih Pelanggan --</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" {{ (string) old('customer_id', $booking->customer_id ?? '') === (string) $customer->id ? 'selected' : '' }}>
                    {{ $customer->name }} ({{ $customer->phone }})
                </option>
            @endforeach
        </select>
        @error('customer_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="package_id" class="form-label fw-medium">Paket Fotografi <span class="text-danger">*</span></label>
        <select name="package_id" id="package_id" class="form-select @error('package_id') is-invalid @enderror" required>
            <option value="">-- Pilih Paket --</option>
            @foreach ($packages as $package)
                <option value="{{ $package->id }}" {{ (string) old('package_id', $booking->package_id ?? '') === (string) $package->id ? 'selected' : '' }}>
                    {{ $package->name }} — Rp {{ number_format($package->price, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
        @error('package_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-4">
        <label for="booking_date" class="form-label fw-medium">Tanggal Sesi <span class="text-danger">*</span></label>
        <input type="date" name="booking_date" id="booking_date"
               value="{{ old('booking_date', isset($booking) ? $booking->booking_date->format('Y-m-d') : '') }}"
               class="form-control @error('booking_date') is-invalid @enderror" required>
        @error('booking_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="booking_time" class="form-label fw-medium">Jam Sesi <span class="text-danger">*</span></label>
        <input type="time" name="booking_time" id="booking_time"
               value="{{ old('booking_time', isset($booking) ? substr($booking->booking_time, 0, 5) : '09:00') }}"
               class="form-control @error('booking_time') is-invalid @enderror" required>
        @error('booking_time') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label for="status" class="form-label fw-medium">Status Booking <span class="text-danger">*</span></label>
        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach (['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $val => $label)
                <option value="{{ $val }}" {{ old('status', $booking->status ?? 'pending') === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="location" class="form-label fw-medium">Lokasi Pemotretan <span class="text-danger">*</span></label>
    <textarea name="location" id="location" rows="2"
              class="form-control @error('location') is-invalid @enderror" required>{{ old('location', $booking->location ?? '') }}</textarea>
    @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-4">
    <label for="notes" class="form-label fw-medium">Catatan Tambahan <small class="text-muted">(opsional)</small></label>
    <textarea name="notes" id="notes" rows="3"
              class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $booking->notes ?? '') }}</textarea>
    @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
