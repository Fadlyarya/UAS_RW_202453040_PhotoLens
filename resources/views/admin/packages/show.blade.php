@extends('layouts.admin')

@section('title', 'Detail Paket')
@section('page_title', 'Detail Paket Fotografi')

@section('content')
<div class="card-studio p-4">
    <div class="row g-4">
        <div class="col-md-5">
            @if ($package->image)
                <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}"
                     class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height:340px;">
            @else
                <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-muted" style="height:260px;">
                    Tidak ada foto
                </div>
            @endif
        </div>
        <div class="col-md-7">
            <h2 class="h4 fw-bold mb-2">{{ $package->name }}</h2>
            <div class="d-flex gap-3 mb-3">
                <span class="badge text-bg-dark px-3 py-2">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                <span class="badge text-bg-light border px-3 py-2"><i class="bi bi-clock me-1"></i>{{ $package->duration }}</span>
                <span class="badge text-bg-light border px-3 py-2">{{ $package->bookings_count }} Booking</span>
            </div>
            <p class="text-muted" style="white-space: pre-line;">{{ $package->description ?: 'Tidak ada deskripsi tambahan.' }}</p>
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-studio">Edit Paket</a>
                <a href="{{ route('admin.packages.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
