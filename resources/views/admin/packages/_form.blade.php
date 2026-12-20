<div class="row g-4">
    <div class="col-md-7">
        <div class="mb-3">
            <label for="name" class="form-label fw-medium">Nama Paket <span class="text-danger">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $package->name ?? '') }}"
                   class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Paket Wisuda" required>
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-sm-6">
                <label for="price" class="form-label fw-medium">Harga (Rp) <span class="text-danger">*</span></label>
                <input type="number" name="price" id="price" min="0" step="0.01"
                       value="{{ old('price', isset($package) ? (float) $package->price : '') }}"
                       class="form-control @error('price') is-invalid @enderror" placeholder="750000" required>
                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-sm-6">
                <label for="duration" class="form-label fw-medium">Durasi Sesi <span class="text-danger">*</span></label>
                <input type="text" name="duration" id="duration" value="{{ old('duration', $package->duration ?? '') }}"
                       class="form-control @error('duration') is-invalid @enderror" placeholder="Contoh: 2 jam" required>
                @error('duration') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-medium">Deskripsi Paket</label>
            <textarea name="description" id="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Rincian fasilitas, jumlah foto edit, cetak, dll...">{{ old('description', $package->description ?? '') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-md-5">
        <label for="image" class="form-label fw-medium">Foto Paket <small class="text-muted">(JPG, PNG, WEBP, maks 2MB)</small></label>
        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
               data-image-preview-input="#package-preview"
               class="form-control mb-3 @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror

        <div class="img-preview-box">
            @if (isset($package) && $package->image)
                <img id="package-preview" src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}">
            @else
                <img id="package-preview" src="" alt="Preview" class="d-none">
                <div data-preview-placeholder class="text-center text-muted p-3">
                    <i class="bi bi-image fs-2 d-block mb-1"></i>
                    <small>Pratinjau foto akan muncul di sini</small>
                </div>
            @endif
        </div>
    </div>
</div>
