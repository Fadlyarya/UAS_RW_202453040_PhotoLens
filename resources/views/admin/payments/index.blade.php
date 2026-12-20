@extends('layouts.admin')

@section('title', 'Data Pembayaran')
@section('page_title', 'Data Pembayaran')
@section('page_subtitle', 'Kelola pencatatan pembayaran (Unpaid, DP, Paid) untuk setiap booking')

@section('content')
<div class="card-studio">
    <div class="p-3 border-bottom d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.payments.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-studio' : 'btn-outline-secondary' }}">Semua</a>
            @foreach (['unpaid' => 'Unpaid', 'dp' => 'DP', 'paid' => 'Paid'] as $val => $label)
                <a href="{{ route('admin.payments.index', ['status' => $val]) }}"
                   class="btn btn-sm {{ $status === $val ? 'btn-studio' : 'btn-outline-secondary' }}">{{ $label }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.payments.create') }}" class="btn btn-studio btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pembayaran
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Pelanggan & Paket</th>
                    <th>Nominal</th>
                    <th>Tanggal Bayar</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    @php
                        $pBadge = match($payment->status) {
                            'paid' => 'success',
                            'dp' => 'info',
                            default => 'secondary',
                        };
                    @endphp
                    <tr>
                        <td>
                            <a href="{{ route('admin.bookings.show', $payment->booking) }}" class="fw-semibold text-decoration-none text-dark">
                                #{{ $payment->booking_id }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $payment->booking->customer->name }}</div>
                            <small class="text-muted">
                                {{ $payment->booking->package->name }} (Rp {{ number_format($payment->booking->package->price, 0, ',', '.') }})
                            </small>
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                        <td>{{ $payment->payment_date?->format('d M Y') ?? '-' }}</td>
                        <td>{{ $payment->payment_method ?: '-' }}</td>
                        <td><span class="badge text-bg-{{ $pBadge }} text-uppercase">{{ $payment->status }}</span></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-sm btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.payments.edit', $payment) }}" class="btn btn-sm btn-outline-primary" title="Edit / Catat">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?')">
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
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($payments->hasPages())
        <div class="p-3 border-top">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
