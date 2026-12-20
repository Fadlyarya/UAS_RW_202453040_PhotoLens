@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan operasional dan aktivitas booking ' . ($appSetting?->brand_name ?? 'Lensa Studio'))

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-studio p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small mb-1">Total Pelanggan</div>
                    <div class="h3 fw-bold mb-0">{{ $totalCustomers }}</div>
                </div>
                <span class="rounded-3 p-2" style="background-color:var(--ls-surface);color:var(--ls-accent);">
                    <i class="bi bi-people fs-4"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-studio p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small mb-1">Paket Fotografi</div>
                    <div class="h3 fw-bold mb-0">{{ $totalPackages }}</div>
                </div>
                <span class="rounded-3 p-2" style="background-color:var(--ls-surface);color:var(--ls-accent);">
                    <i class="bi bi-camera fs-4"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-studio p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small mb-1">Total Booking</div>
                    <div class="h3 fw-bold mb-0">{{ $totalBookings }}</div>
                </div>
                <span class="rounded-3 p-2" style="background-color:var(--ls-surface);color:var(--ls-accent);">
                    <i class="bi bi-calendar2-check fs-4"></i>
                </span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-studio p-3 h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small mb-1">Total Pembayaran Masuk</div>
                    <div class="h4 fw-bold mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                </div>
                <span class="rounded-3 p-2" style="background-color:var(--ls-surface);color:var(--ls-accent);">
                    <i class="bi bi-wallet2 fs-4"></i>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Rincian Status Booking -->
<div class="card-studio p-3 mb-4">
    <h2 class="h6 fw-semibold mb-3">Rincian Status Booking</h2>
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3" style="background-color:var(--ls-surface);">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="badge text-bg-warning">Pending</span>
                    <span class="h5 fw-bold mb-0">{{ $statusSummary['pending'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3" style="background-color:var(--ls-surface);">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="badge text-bg-primary">Confirmed</span>
                    <span class="h5 fw-bold mb-0">{{ $statusSummary['confirmed'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3" style="background-color:var(--ls-surface);">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="badge text-bg-success">Completed</span>
                    <span class="h5 fw-bold mb-0">{{ $statusSummary['completed'] }}</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="p-3 rounded-3" style="background-color:var(--ls-surface);">
                <div class="d-flex align-items-center justify-content-between">
                    <span class="badge text-bg-danger">Cancelled</span>
                    <span class="h5 fw-bold mb-0">{{ $statusSummary['cancelled'] }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Booking Terbaru -->
<div class="card-studio">
    <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-semibold mb-0">Booking Terbaru</h2>
        <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-studio-outline">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Paket</th>
                    <th>Jadwal Sesi</th>
                    <th>Status Booking</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentBookings as $booking)
                    <tr>
                        <td>#{{ $booking->id }}</td>
                        <td>
                            <div class="fw-medium">{{ $booking->customer->name }}</div>
                            <small class="text-muted">{{ $booking->customer->phone }}</small>
                        </td>
                        <td>{{ $booking->package->name }}</td>
                        <td>
                            <div>{{ $booking->booking_date->format('d M Y') }}</div>
                            <small class="text-muted">{{ substr($booking->booking_time, 0, 5) }} WIB</small>
                        </td>
                        <td>
                            @php
                                $bBadge = match($booking->status) {
                                    'confirmed' => 'primary',
                                    'completed' => 'success',
                                    'cancelled' => 'danger',
                                    default => 'warning',
                                };
                            @endphp
                            <span class="badge text-bg-{{ $bBadge }} text-capitalize">{{ $booking->status }}</span>
                        </td>
                        <td>
                            @if ($booking->payment)
                                @php
                                    $pBadge = match($booking->payment->status) {
                                        'paid' => 'success',
                                        'dp' => 'info',
                                        default => 'secondary',
                                    };
                                @endphp
                                <span class="badge text-bg-{{ $pBadge }} text-uppercase">{{ $booking->payment->status }}</span>
                            @else
                                <span class="badge text-bg-secondary">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-studio-outline">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
