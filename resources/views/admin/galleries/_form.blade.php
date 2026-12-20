<div class="row g-4">
    <div class="col-md-7">
        <div class="mb-3">
            <label for="title" class="form-label fw-medium">Judul Foto <span class="text-danger">*</span></label>
            <input type="text" name="title" id="title" value="{{ old('title', $gallery->title ?? '') }}"
                   class="form-control @error('title') is-invalid @enderror" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label fw-medium">Kategori <span class="text-danger">*</span></label>
            <input type="text" name="category" id="category" list="gallery-categories"
                   value="{{ old('category', $gallery->category ?? '') }}"
                   class="form-control @error('category') is-invalid @enderror"
                   placeholder="Prewedding, Wisuda, Produk, Keluarga" required>
            <datalist id="gallery-categories">
                <option value="Prewedding">
                <option value="Wisuda">
                <option value="Keluarga">
                <option value="Produk">
            </datalist>
            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-medium">Deskripsi <small class="text-muted">(opsional)</small></label>
            <textarea name="description" id="description" rows="4"
                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="col-md-5">
        <label for="image" class="form-label fw-medium">
            File Foto @if (!isset($gallery)) <span class="text-danger">*</span> @else <small class="text-muted">(opsional)</small> @endif
        </label>
        <input type="file" name="image" id="image" accept=".jpg,.jpeg,.png,.webp"
               data-image-preview-input="#gallery-preview"
               class="form-control mb-3 @error('image') is-invalid @enderror"
               {{ isset($gallery) ? '' : 'required' }}>
        @error('image') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror

        <div class="img-preview-box">
            @if (isset($gallery) && $gallery->image)
                <img id="gallery-preview" src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}">
            @else
                <img id="gallery-preview" src="" alt="Preview" class="d-none">
                <div data-preview-placeholder class="text-center text-muted p-3">
                    <i class="bi bi-image fs-2 d-block mb-1"></i>
                    <small>Pratinjau foto akan muncul di sini</small>
                </div>
            @endif
        </div>
    </div>
</div>
