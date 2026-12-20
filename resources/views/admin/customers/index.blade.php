@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')
@section('page_subtitle', 'Daftar pelanggan dan riwayat pemesanan sesi foto')

@section('content')
<div class="card-studio">
    <div class="p-3 border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form action="{{ route('admin.customers.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                   placeholder="Cari nama, no. HP, atau email..." style="min-width: 240px;">
            <button type="submit" class="btn btn-sm btn-studio-outline">Cari</button>
            @if ($search !== '')
                <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.customers.create') }}" class="btn btn-studio btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pelanggan
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Pelanggan</th>
                    <th>No. HP / WhatsApp</th>
                    <th>Email</th>
                    <th>Total Booking</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $customers->firstItem() + $loop->index }}</td>
                        <td class="fw-medium">{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->email ?: '-' }}</td>
                        <td>
                            <span class="badge text-bg-light border">{{ $customer->bookings_count }} booking</span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pelanggan {{ $customer->name }}?')">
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($customers->hasPages())
        <div class="p-3 border-top">{{ $customers->links() }}</div>
    @endif
</div>
@endsection
