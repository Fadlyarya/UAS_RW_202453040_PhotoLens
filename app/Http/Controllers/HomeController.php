<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Package;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredPackages = Package::orderBy('id')->take(3)->get();
        $latestGalleries = Gallery::latest()->take(6)->get();

        return view('frontend.home', compact('featuredPackages', 'latestGalleries'));
    }

    public function packages(): View
    {
        $packages = Package::orderBy('price')->get();

        return view('frontend.packages', compact('packages'));
    }

    public function packageDetail(Package $package): View
    {
        $otherPackages = Package::where('id', '!=', $package->id)
            ->orderBy('price')
            ->take(3)
            ->get();

        return view('frontend.package-detail', compact('package', 'otherPackages'));
    }

    public function gallery(Request $request): View
    {
        $activeCategory = trim((string) $request->query('category', ''));
        $categories = Gallery::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $galleries = Gallery::when($activeCategory !== '', function ($query) use ($activeCategory) {
            $query->where('category', $activeCategory);
        })->latest()->get();

        return view('frontend.gallery', compact('galleries', 'categories', 'activeCategory'));
    }

    public function contact(): View
    {
        return view('frontend.contact');
    }
}
