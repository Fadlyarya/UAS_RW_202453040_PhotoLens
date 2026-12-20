@extends('layouts.admin')

@section('title', 'Galeri Portofolio')
@section('page_title', 'Galeri Portofolio')
@section('page_subtitle', 'Kelola koleksi foto portofolio Lensa Studio')

@section('content')
<div class="card-studio">
    <div class="p-3 border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.galleries.index') }}"
               class="btn btn-sm {{ $category === '' ? 'btn-studio' : 'btn-outline-secondary' }}">Semua</a>
            @foreach ($categories as $cat)
                <a href="{{ route('admin.galleries.index', ['category' => $cat]) }}"
                   class="btn btn-sm {{ $category === $cat ? 'btn-studio' : 'btn-outline-secondary' }}">{{ $cat }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-studio btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Upload Foto
        </a>
    </div>

    <div class="p-3">
        <div class="row g-3">
            @forelse ($galleries as $gallery)
                <div class="col-sm-6 col-md-4 col-xl-3">
                    <div class="card h-100 border rounded-3 overflow-hidden">
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}"
                             class="card-img-top object-fit-cover" style="height:190px;">
                        <div class="card-body p-3">
                            <span class="badge text-bg-light border mb-2">{{ $gallery->category }}</span>
                            <h3 class="h6 fw-semibold mb-1">{{ $gallery->title }}</h3>
                            <p class="small text-muted mb-0">{{ Str::limit($gallery->description, 65) }}</p>
                        </div>
                        <div class="card-footer bg-white border-top-0 p-3 pt-0 d-flex justify-content-between">
                            <a href="{{ route('admin.galleries.show', $gallery) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus foto {{ $gallery->title }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">Belum ada foto di galeri.</div>
            @endforelse
        </div>
    </div>

    @if ($galleries->hasPages())
        <div class="p-3 border-top">{{ $galleries->links() }}</div>
    @endif
</div>
@endsection
