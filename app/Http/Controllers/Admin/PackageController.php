<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Traits\HandlesImageUpload;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    use HandlesImageUpload;

    public function index(): View
    {
        $packages = Package::withCount('bookings')->latest()->paginate(10);

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePackage($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadPublicImage($request->file('image'), 'packages');
        }

        Package::create($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket fotografi berhasil ditambahkan.');
    }

    public function show(Package $package): View
    {
        $package->loadCount('bookings');

        return view('admin.packages.show', compact('package'));
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $this->validatePackage($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->replacePublicImage(
                $request->file('image'),
                'packages',
                $package->image
            );
        } else {
            unset($validated['image']);
        }

        $package->update($validated);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket fotografi berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->bookings()->exists()) {
            return redirect()
                ->route('admin.packages.index')
                ->with('error', 'Paket tidak dapat dihapus karena sudah terhubung dengan data booking.');
        }

        $imagePath = $package->image;

        try {
            $package->delete();
        } catch (QueryException) {
            return redirect()
                ->route('admin.packages.index')
                ->with('error', 'Paket tidak dapat dihapus karena masih terkait dengan data lain.');
        }

        $this->deletePublicImage($imagePath);

        return redirect()
            ->route('admin.packages.index')
            ->with('success', 'Paket fotografi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePackage(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'duration' => ['required', 'string', 'max:100'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama paket wajib diisi.',
            'price.required' => 'Harga paket wajib diisi.',
            'price.numeric' => 'Harga paket harus berupa angka.',
            'price.min' => 'Harga paket tidak boleh bernilai negatif.',
            'duration.required' => 'Durasi sesi wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);
    }
}
