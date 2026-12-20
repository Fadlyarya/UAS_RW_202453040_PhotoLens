<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    use HandlesImageUpload;

    public function index(Request $request): View
    {
        $category = (string) $request->query('category', '');
        $categories = Gallery::select('category')->distinct()->orderBy('category')->pluck('category');

        $galleries = Gallery::when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.galleries.index', compact('galleries', 'categories', 'category'));
    }

    public function create(): View
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGallery($request, isCreate: true);
        $validated['image'] = $this->uploadPublicImage($request->file('image'), 'galleries');

        Gallery::create($validated);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function show(Gallery $gallery): View
    {
        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery): View
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $validated = $this->validateGallery($request, isCreate: false);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->replacePublicImage(
                $request->file('image'),
                'galleries',
                $gallery->image
            );
        } else {
            unset($validated['image']);
        }

        $gallery->update($validated);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $imagePath = $gallery->image;
        $gallery->delete();
        $this->deletePublicImage($imagePath);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGallery(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'image' => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'description' => ['nullable', 'string'],
        ], [
            'title.required' => 'Judul foto wajib diisi.',
            'category.required' => 'Kategori foto wajib diisi.',
            'image.required' => 'Foto galeri wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);
    }
}
