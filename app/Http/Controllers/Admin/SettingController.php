<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Traits\HandlesImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\View\View as BladeView;

class SettingController extends Controller
{
    use HandlesImageUpload;

    public function edit(): BladeView
    {
        $setting = $this->getOrCreateSetting();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'hours_monday' => ['nullable', 'string', 'max:100'],
            'hours_weekday' => ['nullable', 'string', 'max:100'],
            'hours_weekend' => ['nullable', 'string', 'max:100'],
        ], [
            'brand_name.required' => 'Nama brand wajib diisi.',
            'brand_name.max' => 'Nama brand maksimal 255 karakter.',
            'phone.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'phone.max' => 'Nomor HP / WhatsApp maksimal 20 digit.',
            'phone.regex' => 'Nomor HP / WhatsApp hanya boleh berisi angka (contoh: 6281234567890).',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WEBP.',
            'logo.max' => 'Ukuran file logo maksimal 2MB.',
            'email.email' => 'Format email studio tidak valid.',
            'email.max' => 'Email studio maksimal 255 karakter.',
            'hours_monday.max' => 'Jam operasional Senin maksimal 100 karakter.',
            'hours_weekday.max' => 'Jam operasional Selasa – Jumat maksimal 100 karakter.',
            'hours_weekend.max' => 'Jam operasional Sabtu – Minggu maksimal 100 karakter.',
        ]);

        $setting = $this->getOrCreateSetting();

        if ($request->hasFile('logo')) {
            $validated['logo'] = $this->replacePublicImage(
                $request->file('logo'),
                'settings',
                $setting->logo
            );
        } else {
            unset($validated['logo']);
        }

        $setting->update($validated);
        View::share('appSetting', $setting->fresh());

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan studio berhasil disimpan.');
    }

    private function getOrCreateSetting(): Setting
    {
        return Setting::firstOrCreate(
            [],
            [
                'brand_name' => 'Lensa Studio',
                'phone' => '6281234567890',
                'logo' => null,
                'email' => 'halo@lensastudio.com',
                'address' => 'Jl. Kemang Timur No. 28, Mampang Prapatan, Jakarta Selatan 12730',
                'hours_monday' => 'Tutup (Maintenance Studio)',
                'hours_weekday' => '09.00 – 18.00 WIB',
                'hours_weekend' => '08.00 – 19.00 WIB',
            ]
        );
    }
}
