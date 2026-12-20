<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Gallery;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(SettingSeeder::class);

        // 1. Akun Admin default
        User::updateOrCreate(
            ['email' => 'admin@lensastudio.com'],
            [
                'name' => 'Admin Lensa Studio',
                'password' => Hash::make('password'),
            ]
        );

        // 2. 4 Contoh Paket Fotografi
        $packagesData = [
            [
                'name' => 'Paket Wisuda',
                'description' => 'Sesi foto kelulusan bersama keluarga atau sahabat di studio maupun area kampus. Termasuk 25 foto edit tone natural, 1 cetak ukuran 12R berbingkai, dan seluruh file resolusi tinggi.',
                'price' => 750000.00,
                'duration' => '2 jam',
                'image' => 'packages/wisuda.jpg',
            ],
            [
                'name' => 'Paket Keluarga',
                'description' => 'Abadikan momen hangat keluarga hingga 8 orang di studio ber-AC dengan pilihan backdrop minimalis. Termasuk 35 foto retouch profesional dan 2 cetak kanvas ukuran 16R.',
                'price' => 1250000.00,
                'duration' => '2 jam',
                'image' => 'packages/keluarga.jpg',
            ],
            [
                'name' => 'Paket Produk',
                'description' => 'Foto katalog komersial dan editorial untuk UMKM maupun brand (fashion, F&B, skincare). Termasuk styling properti dasar, pencahayaan studio presisi, dan 30 foto siap unggah marketplace/sosmed.',
                'price' => 1500000.00,
                'duration' => '3 jam',
                'image' => 'packages/produk.jpg',
            ],
            [
                'name' => 'Paket Prewedding',
                'description' => 'Sesi foto pasangan indoor atau outdoor dengan konsep editorial romantis yang timeless. Termasuk arahan gaya, 60 foto tone sinematik, dan album eksklusif.',
                'price' => 3500000.00,
                'duration' => '4 jam',
                'image' => 'packages/prewedding.jpg',
            ],
        ];

        $packages = [];
        foreach ($packagesData as $pkg) {
            $packages[$pkg['name']] = Package::updateOrCreate(
                ['name' => $pkg['name']],
                $pkg
            );
        }

        // 3. Data Dummy Galeri
        $galleriesData = [
            [
                'title' => 'Golden Hour Romance',
                'category' => 'Prewedding',
                'image' => 'galleries/prewedding-1.jpg',
                'description' => 'Sesi prewedding outdoor saat matahari terbenam dengan nuansa hangat dan intim.',
            ],
            [
                'title' => 'Minimalist White Studio',
                'category' => 'Prewedding',
                'image' => 'galleries/prewedding-2.jpg',
                'description' => 'Konsep prewedding indoor bersih dan elegan dengan pencahayaan lembut.',
            ],
            [
                'title' => 'Momen Kelulusan',
                'category' => 'Wisuda',
                'image' => 'galleries/wisuda-1.jpg',
                'description' => 'Perayaan kelulusan di studio bersama orang-orang terdekat.',
            ],
            [
                'title' => 'Potret Toga Elegan',
                'category' => 'Wisuda',
                'image' => 'galleries/wisuda-2.jpg',
                'description' => 'Potret formal wisuda dengan komposisi klasik dan tajam.',
            ],
            [
                'title' => 'Kehangatan Keluarga',
                'category' => 'Keluarga',
                'image' => 'galleries/keluarga-1.jpg',
                'description' => 'Sesi foto keluarga besar dengan latar bernuansa beige hangat.',
            ],
            [
                'title' => 'Generasi Bersama',
                'category' => 'Keluarga',
                'image' => 'galleries/keluarga-2.jpg',
                'description' => 'Abadikan momen kebersamaan lintas generasi dalam bingkai minimalis.',
            ],
            [
                'title' => 'Skincare Editorial',
                'category' => 'Produk',
                'image' => 'galleries/produk-1.jpg',
                'description' => 'Foto komersial produk kecantikan dengan tata cahaya dramatis.',
            ],
            [
                'title' => 'Artisan Coffee Brew',
                'category' => 'Produk',
                'image' => 'galleries/produk-2.jpg',
                'description' => 'Foto katalog minuman artisan untuk kebutuhan menu dan media sosial.',
            ],
        ];

        foreach ($galleriesData as $item) {
            Gallery::updateOrCreate(
                ['title' => $item['title']],
                $item
            );
        }

        // 4. Contoh Data Pelanggan, Booking, dan Pembayaran
        if (Booking::count() === 0) {
            $customer1 = Customer::create([
                'name' => 'Alya Putri Pratiwi',
                'phone' => '081234567890',
                'email' => 'alya.putri@example.com',
                'address' => 'Jl. Kemang Raya No. 18, Jakarta Selatan',
            ]);

            $customer2 = Customer::create([
                'name' => 'Rizky Ramadhan',
                'phone' => '085678901234',
                'email' => 'rizky.r@example.com',
                'address' => 'Jl. Sudirman Kav. 45, Jakarta Pusat',
            ]);

            $booking1 = Booking::create([
                'customer_id' => $customer1->id,
                'package_id' => $packages['Paket Prewedding']->id,
                'booking_date' => now()->addDays(7)->toDateString(),
                'booking_time' => '09:00:00',
                'location' => 'Lensa Studio - Ruang Utama & Taman Belakang',
                'notes' => 'Mohon siapkan properti buket bunga kering bernuansa earth tone.',
                'status' => 'confirmed',
            ]);

            Payment::create([
                'booking_id' => $booking1->id,
                'amount' => 1500000.00,
                'payment_date' => now()->toDateString(),
                'payment_method' => 'Transfer',
                'status' => 'dp',
            ]);

            $booking2 = Booking::create([
                'customer_id' => $customer2->id,
                'package_id' => $packages['Paket Wisuda']->id,
                'booking_date' => now()->addDays(10)->toDateString(),
                'booking_time' => '13:30:00',
                'location' => 'Studio Lensa (Indoor)',
                'notes' => 'Foto bersama orang tua dan 2 adik.',
                'status' => 'pending',
            ]);

            Payment::create([
                'booking_id' => $booking2->id,
                'amount' => 0.00,
                'payment_date' => null,
                'payment_method' => null,
                'status' => 'unpaid',
            ]);
        }
    }
}
