@extends('layouts.admin')

@section('title', 'Pengaturan Studio')
@section('page_title', 'Pengaturan Studio')
@section('page_subtitle', 'Kelola identitas brand, informasi kontak, jam operasional, dan logo website')

@section('content')
<div class="card-studio p-4">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h2 class="h6 fw-semibold mb-3">Identitas Brand &amp; Logo</h2>
        <div class="row g-4 mb-4">
            <div class="col-md-7">
                <div class="mb-3">
                    <label for="brand_name" class="form-label fw-medium">
                        Nama Brand <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="brand_name" id="brand_name"
                           value="{{ old('brand_name', $setting->brand_name) }}"
                           class="form-control @error('brand_name') is-invalid @enderror"
                           placeholder="Contoh: Lensa Studio" required>
                    @error('brand_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label fw-medium">
                        Nomor HP / WhatsApp <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="phone" id="phone" maxlength="20"
                           value="{{ old('phone', $setting->phone) }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           placeholder="6281234567890" required>
                    <div class="form-text">
                        Gunakan format kode negara tanpa tanda <code>+</code> atau spasi, contoh: <code>6281234567890</code> agar otomatis terhubung ke tautan <code>https://wa.me/...</code>.
                    </div>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-md-5">
                <label for="logo" class="form-label fw-medium">
                    Logo Brand <small class="text-muted">(JPG, PNG, WEBP, maks 2MB)</small>
                </label>
                <input type="file" name="logo" id="logo" accept=".jpg,.jpeg,.png,.webp"
                       data-image-preview-input="#logo-preview"
                       class="form-control mb-3 @error('logo') is-invalid @enderror">
                @error('logo')
                    <div class="invalid-feedback d-block mb-2">{{ $message }}</div>
                @enderror

                <div class="img-preview-box p-3">
                    @if ($setting->logo)
                        <img id="logo-preview" src="{{ asset('storage/' . $setting->logo) }}"
                             alt="{{ $setting->brand_name }}" style="object-fit: contain;">
                    @else
                        <img id="logo-preview" src="" alt="Preview Logo" class="d-none" style="object-fit: contain;">
                        <div data-preview-placeholder class="text-center text-muted p-3">
                            <i class="bi bi-image fs-2 d-block mb-1"></i>
                            <small>Belum ada logo. Pratinjau logo baru akan muncul di sini.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <hr class="my-4">

        <h2 class="h6 fw-semibold mb-3">Informasi Kontak</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-5">
                <label for="email" class="form-label fw-medium">Email Studio</label>
                <input type="email" name="email" id="email"
                       value="{{ old('email', $setting->email) }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="halo@lensastudio.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-7">
                <label for="address" class="form-label fw-medium">Alamat Studio</label>
                <textarea name="address" id="address" rows="3"
                          class="form-control @error('address') is-invalid @enderror"
                          placeholder="Alamat lengkap studio">{{ old('address', $setting->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <hr class="my-4">

        <h2 class="h6 fw-semibold mb-3">Jam Operasional</h2>
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label for="hours_monday" class="form-label fw-medium">Senin</label>
                <input type="text" name="hours_monday" id="hours_monday" maxlength="100"
                       value="{{ old('hours_monday', $setting->hours_monday) }}"
                       class="form-control @error('hours_monday') is-invalid @enderror"
                       placeholder="Tutup (Maintenance Studio)">
                @error('hours_monday')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="hours_weekday" class="form-label fw-medium">Selasa – Jumat</label>
                <input type="text" name="hours_weekday" id="hours_weekday" maxlength="100"
                       value="{{ old('hours_weekday', $setting->hours_weekday) }}"
                       class="form-control @error('hours_weekday') is-invalid @enderror"
                       placeholder="09.00 – 18.00 WIB">
                @error('hours_weekday')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="hours_weekend" class="form-label fw-medium">Sabtu – Minggu</label>
                <input type="text" name="hours_weekend" id="hours_weekend" maxlength="100"
                       value="{{ old('hours_weekend', $setting->hours_weekend) }}"
                       class="form-control @error('hours_weekend') is-invalid @enderror"
                       placeholder="08.00 – 19.00 WIB">
                @error('hours_weekend')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-studio">
                <i class="bi bi-check2-circle me-1"></i> Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
