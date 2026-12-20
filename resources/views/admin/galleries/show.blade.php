@extends('layouts.admin')

@section('title', 'Detail Foto Galeri')
@section('page_title', 'Detail Foto Galeri')

@section('content')
<div class="card-studio p-4">
    <div class="row g-4">
        <div class="col-md-6">
            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}"
                 class="img-fluid rounded-3 w-100 object-fit-cover" style="max-height:420px;">
        </div>
        <div class="col-md-6">
            <span class="badge text-bg-dark mb-2">{{ $gallery->category }}</span>
            <h2 class="h4 fw-bold mb-3">{{ $gallery->title }}</h2>
            <p class="text-muted">{{ $gallery->description ?: 'Tidak ada deskripsi.' }}</p>
            <p class="small text-muted">Diunggah pada: {{ $gallery->created_at->format('d M Y H:i') }}</p>
            <div class="d-flex gap-2 mt-4">
                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-studio">Edit</a>
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection
