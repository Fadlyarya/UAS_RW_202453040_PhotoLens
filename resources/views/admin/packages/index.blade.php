@extends('layouts.admin')

@section('title', 'Paket Fotografi')
@section('page_title', 'Paket Fotografi')
@section('page_subtitle', 'Kelola layanan paket foto, durasi, harga, dan foto sampul')

@section('content')
<div class="card-studio">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <span class="fw-semibold">Daftar Paket ({{ $packages->total() }})</span>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-studio btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Paket
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Paket</th>
                    <th>Durasi</th>
                    <th>Harga</th>
                    <th>Digunakan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($packages as $package)
                    <tr>
                        <td style="width:92px;">
                            @if ($package->image)
                                <img src="{{ asset('storage/' . $package->image) }}" alt="{{ $package->name }}"
                                     class="rounded-2 object-fit-cover" style="width:76px;height:56px;">
                            @else
                                <div class="rounded-2 d-flex align-items-center justify-content-center bg-light text-muted" style="width:76px;height:56px;">
                                    <i class="bi bi-camera"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $package->name }}</div>
                            <small class="text-muted">{{ Str::limit($package->description, 60) }}</small>
                        </td>
                        <td>{{ $package->duration }}</td>
                        <td class="fw-medium">Rp {{ number_format($package->price, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge text-bg-light border">{{ $package->bookings_count }} booking</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.packages.show', $package) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.packages.edit', $package) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.packages.destroy', $package) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus paket {{ $package->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada paket fotografi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($packages->hasPages())
        <div class="p-3 border-top">{{ $packages->links() }}</div>
    @endif
</div>
@endsection
