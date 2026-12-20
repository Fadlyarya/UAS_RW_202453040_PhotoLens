<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Gallery;
use App\Models\Package;
use App\Models\Payment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCustomers = Customer::count();
        $totalPackages = Package::count();
        $totalBookings = Booking::count();
        $totalGalleries = Gallery::count();

        $bookingCounts = Booking::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusSummary = [
            'pending' => (int) ($bookingCounts['pending'] ?? 0),
            'confirmed' => (int) ($bookingCounts['confirmed'] ?? 0),
            'completed' => (int) ($bookingCounts['completed'] ?? 0),
            'cancelled' => (int) ($bookingCounts['cancelled'] ?? 0),
        ];

        $totalRevenue = Payment::whereIn('status', ['dp', 'paid'])->sum('amount');

        $recentBookings = Booking::with(['customer', 'package', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalPackages',
            'totalBookings',
            'totalGalleries',
            'statusSummary',
            'totalRevenue',
            'recentBookings'
        ));
    }
}
