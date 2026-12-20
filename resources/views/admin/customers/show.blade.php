@extends('layouts.admin')

@section('title', 'Detail Pelanggan')
@section('page_title', 'Detail Pelanggan')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="card-studio p-4 h-100">
            <h2 class="h6 fw-semibold mb-3">Profil Pelanggan</h2>
            <dl class="mb-0">
                <dt class="small text-muted">Nama</dt>
                <dd class="fw-medium mb-3">{{ $customer->name }}</dd>

                <dt class="small text-muted">No. HP / WhatsApp</dt>
                <dd class="mb-3">{{ $customer->phone }}</dd>

                <dt class="small text-muted">Email</dt>
                <dd class="mb-3">{{ $customer->email ?: '-' }}</dd>

                <dt class="small text-muted">Alamat</dt>
                <dd class="mb-4">{{ $customer->address ?: '-' }}</dd>
            </dl>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-studio btn-sm">Edit</a>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-studio h-100">
            <div class="p-3 border-bottom fw-semibold">Riwayat Booking ({{ $customer->bookings->count() }})</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Paket</th>
                            <th>Tanggal & Jam</th>
                            <th>Status</th>
                            <th>Pembayaran</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($customer->bookings as $booking)
                            <tr>
                                <td>#{{ $booking->id }}</td>
                                <td>{{ $booking->package->name }}</td>
                                <td>{{ $booking->booking_date->format('d M Y') }} • {{ substr($booking->booking_time, 0, 5) }}</td>
                                <td><span class="badge text-bg-secondary text-capitalize">{{ $booking->status }}</span></td>
                                <td><span class="badge text-bg-light border text-uppercase">{{ $booking->payment->status ?? 'unpaid' }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Pelanggan ini belum memiliki riwayat booking.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
