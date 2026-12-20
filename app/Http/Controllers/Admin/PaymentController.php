<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');

        $payments = Payment::with(['booking.customer', 'booking.package'])
            ->when(in_array($status, ['unpaid', 'dp', 'paid'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'status'));
    }

    public function create(): View
    {
        $availableBookings = Booking::doesntHave('payment')
            ->with(['customer', 'package'])
            ->latest()
            ->get();

        return view('admin.payments.create', compact('availableBookings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['required', 'exists:bookings,id', 'unique:payments,booking_id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:unpaid,dp,paid'],
        ], [
            'booking_id.required' => 'Booking wajib dipilih.',
            'booking_id.exists' => 'Data booking tidak ditemukan.',
            'booking_id.unique' => 'Booking ini sudah memiliki catatan pembayaran.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.numeric' => 'Nominal pembayaran harus berupa angka.',
            'amount.min' => 'Nominal pembayaran minimal 0.',
            'payment_date.date' => 'Format tanggal pembayaran tidak valid.',
            'status.required' => 'Status pembayaran wajib dipilih.',
            'status.in' => 'Status pembayaran tidak valid.',
        ]);

        Payment::create($validated);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Data pembayaran berhasil dicatat.');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['booking.customer', 'booking.package']);

        return view('admin.payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        $payment->load(['booking.customer', 'booking.package']);

        return view('admin.payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'booking_id' => ['sometimes', 'exists:bookings,id', Rule::unique('payments', 'booking_id')->ignore($payment->id)],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['nullable', 'date'],
            'payment_method' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:unpaid,dp,paid'],
        ], [
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.numeric' => 'Nominal pembayaran harus berupa angka.',
            'amount.min' => 'Nominal pembayaran minimal 0.',
            'payment_date.date' => 'Format tanggal pembayaran tidak valid.',
            'status.required' => 'Status pembayaran wajib dipilih.',
            'status.in' => 'Status pembayaran tidak valid.',
        ]);

        unset($validated['booking_id']);
        $payment->update($validated);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()
            ->route('admin.payments.index')
            ->with('success', 'Data pembayaran berhasil dihapus.');
    }
}
