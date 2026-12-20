<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('search', ''));

        $bookings = Booking::with(['customer', 'package', 'payment'])
            ->when(in_array($status, ['pending', 'confirmed', 'completed', 'cancelled'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
                        ->orWhereHas('package', fn ($p) => $p->where('name', 'like', "%{$search}%"))
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'search'));
    }

    public function create(): View
    {
        $customers = Customer::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();

        return view('admin.bookings.create', compact('customers', 'packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBooking($request);

        DB::transaction(function () use ($validated) {
            $booking = Booking::create($validated);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => 0,
                'payment_date' => null,
                'payment_method' => null,
                'status' => 'unpaid',
            ]);
        });

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Booking baru berhasil dibuat beserta catatan pembayaran awal.');
    }

    public function show(Booking $booking): View
    {
        $booking->load(['customer', 'package', 'payment']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function edit(Booking $booking): View
    {
        $customers = Customer::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();

        return view('admin.bookings.edit', compact('booking', 'customers', 'packages'));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $this->validateBooking($request);
        $booking->update($validated);

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Data booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $payment = $booking->payment;

        if ($payment && ($payment->status !== 'unpaid' || (float) $payment->amount > 0)) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Booking tidak dapat dihapus karena sudah memiliki pembayaran (DP/Lunas). Hapus data pembayaran terlebih dahulu jika ingin menghapus booking.');
        }

        try {
            DB::transaction(function () use ($booking, $payment) {
                if ($payment) {
                    $payment->delete();
                }
                $booking->delete();
            });
        } catch (QueryException) {
            return redirect()
                ->route('admin.bookings.index')
                ->with('error', 'Booking tidak dapat dihapus karena masih terkait dengan data pembayaran.');
        }

        return redirect()
            ->route('admin.bookings.index')
            ->with('success', 'Data booking berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateBooking(Request $request): array
    {
        return $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'package_id' => ['required', 'exists:packages,id'],
            'booking_date' => ['required', 'date'],
            'booking_time' => ['required'],
            'location' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ], [
            'customer_id.required' => 'Pelanggan wajib dipilih.',
            'customer_id.exists' => 'Pelanggan yang dipilih tidak ditemukan.',
            'package_id.required' => 'Paket fotografi wajib dipilih.',
            'package_id.exists' => 'Paket fotografi tidak ditemukan.',
            'booking_date.required' => 'Tanggal booking wajib diisi.',
            'booking_date.date' => 'Format tanggal booking tidak valid.',
            'booking_time.required' => 'Jam sesi wajib diisi.',
            'location.required' => 'Lokasi pemotretan wajib diisi.',
            'status.required' => 'Status booking wajib dipilih.',
            'status.in' => 'Status booking tidak valid.',
        ]);
    }
}
