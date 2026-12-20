@extends('layouts.admin')

@section('title', 'Data Booking')
@section('page_title', 'Data Booking')
@section('page_subtitle', 'Kelola jadwal pemesanan sesi fotografi pelanggan')

@section('content')
<div class="card-studio">
    <div class="p-3 border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm"
                   placeholder="Cari pelanggan, paket, lokasi..." style="min-width: 210px;">
            <select name="status" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Status</option>
                @foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                    <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-studio-outline">Filter</button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.bookings.create') }}" class="btn btn-studio btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Booking
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Jadwal & Lokasi</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    @php
                        $bBadge = match($booking->status) {
                            'confirmed' => 'primary',
                            'completed' => 'success',
                            'cancelled' => 'danger',
                            default => 'warning',
                        };
                        $pStatus = $booking->payment->status ?? 'unpaid';
                        $pBadge = match($pStatus) {
                            'paid' => 'success',
                            'dp' => 'info',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td>#{{ $booking->id }}</td>
                        <td>
                            <div class="fw-medium">{{ $booking->customer->name }}</div>
                            <small class="text-muted">{{ $booking->customer->phone }}</small>
                        </td>
                        <td>
                            <div>{{ $booking->package->name }}</div>
                            <small class="text-muted">Rp {{ number_format($booking->package->price, 0, ',', '.') }}</small>
                        </td>
                        <td>
                            <div>{{ $booking->booking_date->format('d M Y') }} • {{ substr($booking->booking_time, 0, 5) }}</div>
                            <small class="text-muted">{{ Str::limit($booking->location, 35) }}</small>
                        </td>
                        <td><span class="badge text-bg-{{ $bBadge }} text-capitalize">{{ $booking->status }}</span></td>
                        <td>
                            <span class="badge text-bg-{{ $pBadge }} text-uppercase">{{ $pStatus }}</span>
                            @if ($booking->payment && $booking->payment->amount > 0)
                                <div class="small text-muted">Rp {{ number_format($booking->payment->amount, 0, ',', '.') }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.bookings.edit', $booking) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus booking #{{ $booking->id }}?')">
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
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($bookings->hasPages())
        <div class="p-3 border-top">{{ $bookings->links() }}</div>
    @endif
</div>
@endsection
