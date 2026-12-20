@php
    $studioBrandName = $appSetting?->brand_name ?? 'Lensa Studio';
@endphp
@extends('layouts.frontend')

@section('title', 'Galeri Portofolio — ' . $studioBrandName)

@section('content')
<section class="py-5 border-bottom" style="background-color: var(--ls-surface);">
    <div class="container text-center">
        <span class="section-eyebrow">Portofolio</span>
        <h1 class="h2 fw-bold mt-2 mb-2">Galeri Karya {{ $studioBrandName }}</h1>
        <p class="text-muted mx-auto mb-0" style="max-width: 600px;">
            Eksplorasi hasil pemotretan studio dan outdoor kami di berbagai kategori.
        </p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Filter Kategori -->
        <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
            <a href="{{ route('gallery') }}"
               class="btn btn-sm {{ $activeCategory === '' ? 'btn-studio' : 'btn-studio-outline' }}">
                Semua Kategori
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('gallery', ['category' => $cat]) }}"
                   class="btn btn-sm {{ $activeCategory === $cat ? 'btn-studio' : 'btn-studio-outline' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <div class="row g-4">
            @forelse ($galleries as $photo)
                <div class="col-sm-6 col-lg-4">
                    <div class="gallery-tile shadow-sm" role="button"
                         data-bs-toggle="modal" data-bs-target="#galleryModal"
                         data-title="{{ $photo->title }}"
                         data-category="{{ $photo->category }}"
                         data-description="{{ $photo->description }}"
                         data-image="{{ asset('storage/' . $photo->image) }}">
                        <img src="{{ asset('storage/' . $photo->image) }}" alt="{{ $photo->title }}">
                        <div class="gallery-overlay">
                            <span class="small text-uppercase" style="color:var(--ls-accent);letter-spacing:0.08em;">
                                {{ $photo->category }}
                            </span>
                            <div class="fw-semibold">{{ $photo->title }}</div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">Belum ada foto dalam kategori ini.</div>
            @endforelse
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="galleryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span id="modalCategory" class="section-eyebrow d-block"></span>
                    <h5 id="modalTitle" class="modal-title fw-bold"></h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="" class="img-fluid rounded-3 w-100 mb-3 object-fit-cover" style="max-height: 520px;">
                <p id="modalDescription" class="text-muted small mb-0"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const galleryModal = document.getElementById('galleryModal');
    if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            document.getElementById('modalTitle').textContent = trigger.getAttribute('data-title') || '';
            document.getElementById('modalCategory').textContent = trigger.getAttribute('data-category') || '';
            document.getElementById('modalDescription').textContent = trigger.getAttribute('data-description') || '';
            document.getElementById('modalImage').src = trigger.getAttribute('data-image') || '';
        });
    }
</script>
@endpush
