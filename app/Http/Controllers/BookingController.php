<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Request $request): View
    {
        $packages = Package::orderBy('price')->get();
        $selectedPackageId = $request->query('package_id');

        return view('frontend.booking', compact('packages', 'selectedPackageId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'package_id' => ['required', 'exists:packages,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required'],
            'location' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'phone.max' => 'Nomor HP / WhatsApp maksimal 20 karakter.',
            'email.email' => 'Format email tidak valid.',
            'package_id.required' => 'Silakan pilih paket fotografi.',
            'package_id.exists' => 'Paket fotografi yang dipilih tidak valid.',
            'booking_date.required' => 'Tanggal sesi wajib diisi.',
            'booking_date.date' => 'Format tanggal sesi tidak valid.',
            'booking_date.after_or_equal' => 'Tanggal pemotretan tidak boleh tanggal di masa lalu.',
            'booking_time.required' => 'Jam sesi wajib dipilih.',
            'location.required' => 'Lokasi pemotretan wajib diisi.',
        ]);

        $booking = DB::transaction(function () use ($validated) {
            $phone = trim($validated['phone']);
            $customer = Customer::where('phone', $phone)->first();

            if ($customer) {
                $updateData = ['name' => $validated['name']];
                if (! empty($validated['email'])) {
                    $updateData['email'] = $validated['email'];
                }
                if (! empty($validated['address'])) {
                    $updateData['address'] = $validated['address'];
                }
                $customer->update($updateData);
            } else {
                $customer = Customer::create([
                    'name' => $validated['name'],
                    'phone' => $phone,
                    'email' => $validated['email'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]);
            }

            $booking = Booking::create([
                'customer_id' => $customer->id,
                'package_id' => $validated['package_id'],
                'booking_date' => $validated['booking_date'],
                'booking_time' => $validated['booking_time'],
                'location' => $validated['location'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
            ]);

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => 0,
                'payment_date' => null,
                'payment_method' => null,
                'status' => 'unpaid',
            ]);

            return $booking;
        });

        return redirect()
            ->route('booking.success')
            ->with('booking_id', $booking->id)
            ->with('success', 'Pemesanan sesi fotografi Anda berhasil dikirim! Tim kami akan segera menghubungi Anda.');
    }

    public function success(): View
    {
        $booking = null;
        if (session()->has('booking_id')) {
            $booking = Booking::with(['customer', 'package', 'payment'])
                ->find(session('booking_id'));
        }

        return view('frontend.booking-success', compact('booking'));
    }
}
