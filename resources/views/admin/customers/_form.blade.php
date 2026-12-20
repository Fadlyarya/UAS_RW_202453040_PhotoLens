<div class="mb-3">
    <label for="name" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" name="name" id="name" value="{{ old('name', $customer->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="phone" class="form-label fw-medium">No. HP / WhatsApp <span class="text-danger">*</span></label>
        <input type="text" name="phone" id="phone" maxlength="20" value="{{ old('phone', $customer->phone ?? '') }}"
               class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="email" class="form-label fw-medium">Email <small class="text-muted">(opsional)</small></label>
        <input type="email" name="email" id="email" value="{{ old('email', $customer->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-4">
    <label for="address" class="form-label fw-medium">Alamat <small class="text-muted">(opsional)</small></label>
    <textarea name="address" id="address" rows="3"
              class="form-control @error('address') is-invalid @enderror">{{ old('address', $customer->address ?? '') }}</textarea>
    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
