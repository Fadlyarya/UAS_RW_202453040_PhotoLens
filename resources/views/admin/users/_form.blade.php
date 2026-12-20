<div class="mb-3">
    <label for="name" class="form-label fw-medium">Nama Lengkap <span class="text-danger">*</span></label>
    <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? '') }}"
           class="form-control @error('name') is-invalid @enderror" required>
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label fw-medium">Alamat Email <span class="text-danger">*</span></label>
    <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}"
           class="form-control @error('email') is-invalid @enderror" required>
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="password" class="form-label fw-medium">
            Kata Sandi @if (!isset($user)) <span class="text-danger">*</span> @else <small class="text-muted">(opsional)</small> @endif
        </label>
        <input type="password" name="password" id="password"
               class="form-control @error('password') is-invalid @enderror"
               {{ isset($user) ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label for="password_confirmation" class="form-label fw-medium">Konfirmasi Kata Sandi</label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               class="form-control" {{ isset($user) ? '' : 'required' }}>
    </div>
</div>
