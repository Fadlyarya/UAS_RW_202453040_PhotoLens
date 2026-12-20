<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Gallery;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LensaStudioTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_successfully(): void
    {
        $package = Package::firstOrFail();

        $this->get('/')->assertOk()->assertSee('LENSA STUDIO');
        $this->get('/packages')->assertOk()->assertSee($package->name);
        $this->get('/packages/' . $package->id)->assertOk()->assertSee($package->name);
        $this->get('/gallery')->assertOk()->assertSee('Galeri Karya Lensa Studio');
        $this->get('/gallery?category=Prewedding')->assertOk()->assertSee('Golden Hour Romance');
        $this->get('/booking?package_id=' . $package->id)->assertOk()->assertSee('Form Booking Sesi Fotografi');
        $this->get('/booking/success')->assertOk()->assertSee('Booking Anda Telah Diterima');
        $this->get('/contact')->assertOk()->assertSee('Kontak & Lokasi Lensa Studio');
    }

    public function test_public_booking_rejects_past_date(): void
    {
        $package = Package::firstOrFail();

        $response = $this->from('/booking')->post('/booking', [
            'name' => 'Budi Santoso',
            'phone' => '081122334455',
            'package_id' => $package->id,
            'booking_date' => now()->subDay()->toDateString(),
            'booking_time' => '10:00',
            'location' => 'Studio Lensa',
        ]);

        $response->assertRedirect('/booking');
        $response->assertSessionHasErrors('booking_date');
    }

    public function test_public_booking_creates_customer_booking_and_unpaid_payment_and_reuses_existing_phone(): void
    {
        $package = Package::firstOrFail();
        $phone = '089911223344';

        $response = $this->post('/booking', [
            'name' => 'Dewi Lestari',
            'phone' => $phone,
            'email' => 'dewi@example.com',
            'address' => 'Jakarta Selatan',
            'package_id' => $package->id,
            'booking_date' => now()->addDays(5)->toDateString(),
            'booking_time' => '11:00',
            'location' => 'Studio Lensa',
            'notes' => 'Bawa 2 kostum',
        ]);

        $response->assertRedirect('/booking/success');

        $customer = Customer::where('phone', $phone)->firstOrFail();
        $this->assertSame('Dewi Lestari', $customer->name);

        $booking = Booking::where('customer_id', $customer->id)->firstOrFail();
        $this->assertSame('pending', $booking->status);

        $payment = Payment::where('booking_id', $booking->id)->firstOrFail();
        $this->assertSame('unpaid', $payment->status);
        $this->assertSame('0.00', $payment->amount);

        // Verify booking success page builds WhatsApp confirmation draft URL
        Setting::first()->update([
            'brand_name' => 'Lensa Studio Pro',
            'phone' => '+62 851-6194-1008',
        ]);

        $expectedMessage = "Halo Lensa Studio Pro, saya ingin konfirmasi pemesanan saya:\n\n"
            . "No. Booking: #{$booking->id}\n"
            . "Nama: {$customer->name} ({$customer->phone})\n"
            . "Paket: {$package->name} - Rp " . number_format($package->price, 0, ',', '.') . "\n"
            . "Tanggal & Jam: {$booking->booking_date->format('d M Y')} pukul 11:00 WIB\n"
            . "Lokasi: Studio Lensa\n\n"
            . "Mohon info ketersediaan jadwal dan instruksi DP. Terima kasih.";

        $this->withSession(['booking_id' => $booking->id])
            ->get('/booking/success')
            ->assertOk()
            ->assertSee('https://wa.me/6285161941008?text=' . urlencode($expectedMessage), false);

        // Second booking with same phone reuses customer_id and updates name
        $this->post('/booking', [
            'name' => 'Dewi Lestari Updated',
            'phone' => $phone,
            'package_id' => $package->id,
            'booking_date' => now()->addDays(12)->toDateString(),
            'booking_time' => '14:00',
            'location' => 'Outdoor Taman',
        ])->assertRedirect('/booking/success');

        $this->assertSame(1, Customer::where('phone', $phone)->count());
        $this->assertSame(2, Booking::where('customer_id', $customer->id)->count());
        $this->assertSame('Dewi Lestari Updated', $customer->fresh()->name);
    }

    public function test_admin_routes_require_authentication_and_login_works(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'email' => 'admin@lensastudio.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'admin@lensastudio.com',
            'password' => 'password',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertOk()->assertSee('Rincian Status Booking');

        $this->post('/admin/logout')->assertRedirect('/admin/login');
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_admin_cannot_delete_self_or_linked_customer_or_linked_package(): void
    {
        $admin = User::where('email', 'admin@lensastudio.com')->firstOrFail();
        $this->actingAs($admin);

        // Cannot delete self
        $this->delete('/admin/users/' . $admin->id)
            ->assertRedirect('/admin/users')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Linked customer cannot be deleted
        $linkedBooking = Booking::firstOrFail();
        $this->delete('/admin/customers/' . $linkedBooking->customer_id)
            ->assertRedirect('/admin/customers')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('customers', ['id' => $linkedBooking->customer_id]);

        // Linked package cannot be deleted
        $this->delete('/admin/packages/' . $linkedBooking->package_id)
            ->assertRedirect('/admin/packages')
            ->assertSessionHas('error');
        $this->assertDatabaseHas('packages', ['id' => $linkedBooking->package_id]);

        // Unlinked package CAN be deleted
        $unlinkedPackage = Package::whereDoesntHave('bookings')->firstOrFail();
        $this->delete('/admin/packages/' . $unlinkedPackage->id)
            ->assertRedirect('/admin/packages')
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('packages', ['id' => $unlinkedPackage->id]);
    }

    public function test_admin_can_manage_payments_and_upload_replace_delete_gallery_images(): void
    {
        Storage::fake('public');

        $admin = User::where('email', 'admin@lensastudio.com')->firstOrFail();
        $this->actingAs($admin);

        // Update payment
        $payment = Payment::where('status', 'unpaid')->firstOrFail();
        $this->put('/admin/payments/' . $payment->id, [
            'amount' => 750000,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'Transfer',
            'status' => 'paid',
        ])->assertRedirect('/admin/payments');

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'paid',
            'payment_method' => 'Transfer',
        ]);

        // Upload gallery image
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO7Z0WQAAAAASUVORK5CYII=');
        $file1 = UploadedFile::fake()->createWithContent('photo1.png', $pngBytes);

        $this->post('/admin/galleries', [
            'title' => 'Test Upload Foto',
            'category' => 'Wisuda',
            'image' => $file1,
            'description' => 'Deskripsi uji coba',
        ])->assertRedirect('/admin/galleries');

        $gallery = Gallery::where('title', 'Test Upload Foto')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->image);
        $oldPath = $gallery->image;

        // Replace gallery image deletes old one
        $file2 = UploadedFile::fake()->createWithContent('photo2.png', $pngBytes);
        $this->put('/admin/galleries/' . $gallery->id, [
            'title' => 'Test Upload Foto Updated',
            'category' => 'Wisuda',
            'image' => $file2,
        ])->assertRedirect('/admin/galleries');

        $gallery->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($gallery->image);

        // Delete gallery deletes image file
        $newPath = $gallery->image;
        $this->delete('/admin/galleries/' . $gallery->id)->assertRedirect('/admin/galleries');
        Storage::disk('public')->assertMissing($newPath);
        $this->assertDatabaseMissing('galleries', ['id' => $gallery->id]);
    }

    public function test_admin_settings_requires_auth_validates_and_updates_public_and_admin_views(): void
    {
        Storage::fake('public');

        $this->get('/admin/settings')->assertRedirect('/admin/login');

        $admin = User::where('email', 'admin@lensastudio.com')->firstOrFail();
        $this->actingAs($admin);

        $this->get('/admin/settings')
            ->assertOk()
            ->assertSee('Pengaturan Studio')
            ->assertSee('Lensa Studio')
            ->assertSee('6281234567890');

        // Validation rejects non-numeric phone, invalid email, and missing brand_name
        $this->from('/admin/settings')
            ->put('/admin/settings', [
                'brand_name' => '',
                'phone' => 'invalid-phone',
                'email' => 'not-an-email',
            ])
            ->assertRedirect('/admin/settings')
            ->assertSessionHasErrors(['brand_name', 'phone', 'email']);

        // Upload initial logo and update brand_name, phone, contact & operational hours
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO7Z0WQAAAAASUVORK5CYII=');
        $logo1 = UploadedFile::fake()->createWithContent('logo1.png', $pngBytes);

        $this->put('/admin/settings', [
            'brand_name' => 'Karya Cahaya Studio',
            'phone' => '6289988776655',
            'logo' => $logo1,
            'email' => 'kontak@karyacahaya.id',
            'address' => 'Jl. Senopati No. 10, Jakarta Selatan',
            'hours_monday' => '10.00 – 17.00 WIB (By Appointment)',
            'hours_weekday' => '09.30 – 19.00 WIB',
            'hours_weekend' => '08.00 – 20.00 WIB',
        ])->assertRedirect('/admin/settings')
            ->assertSessionHas('success');

        $setting = Setting::firstOrFail();
        $this->assertSame('Karya Cahaya Studio', $setting->brand_name);
        $this->assertSame('6289988776655', $setting->phone);
        $this->assertSame('kontak@karyacahaya.id', $setting->email);
        $this->assertSame('Jl. Senopati No. 10, Jakarta Selatan', $setting->address);
        $this->assertSame('10.00 – 17.00 WIB (By Appointment)', $setting->hours_monday);
        $this->assertSame('09.30 – 19.00 WIB', $setting->hours_weekday);
        $this->assertSame('08.00 – 20.00 WIB', $setting->hours_weekend);
        $this->assertNotNull($setting->logo);
        Storage::disk('public')->assertExists($setting->logo);

        // Replace logo deletes old logo file
        $oldLogo = $setting->logo;
        $logo2 = UploadedFile::fake()->createWithContent('logo2.png', $pngBytes);

        $this->put('/admin/settings', [
            'brand_name' => 'Karya Cahaya Studio',
            'phone' => '6289988776655',
            'logo' => $logo2,
            'email' => 'kontak@karyacahaya.id',
            'address' => 'Jl. Senopati No. 10, Jakarta Selatan',
            'hours_monday' => '10.00 – 17.00 WIB (By Appointment)',
            'hours_weekday' => '09.30 – 19.00 WIB',
            'hours_weekend' => '08.00 – 20.00 WIB',
        ])->assertRedirect('/admin/settings');

        $setting->refresh();
        Storage::disk('public')->assertMissing($oldLogo);
        Storage::disk('public')->assertExists($setting->logo);

        // Dynamic propagation to public and admin views
        $this->get('/')
            ->assertOk()
            ->assertSee('Karya Cahaya Studio — Jasa Fotografi Minimalis & Elegan')
            ->assertSee('KARYA CAHAYA STUDIO')
            ->assertSee('https://wa.me/6289988776655', false)
            ->assertSee('storage/' . $setting->logo, false)
            ->assertSee('kontak@karyacahaya.id')
            ->assertSee('Jl. Senopati No. 10, Jakarta Selatan');

        $this->get('/contact')
            ->assertOk()
            ->assertSee('Kontak & Lokasi Karya Cahaya Studio')
            ->assertSee('+6289988776655')
            ->assertSee('https://wa.me/6289988776655', false)
            ->assertSee('kontak@karyacahaya.id')
            ->assertSee('Jl. Senopati No. 10, Jakarta Selatan')
            ->assertSee('10.00 – 17.00 WIB (By Appointment)')
            ->assertSee('09.30 – 19.00 WIB')
            ->assertSee('08.00 – 20.00 WIB');

        $this->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard — Karya Cahaya Studio', false)
            ->assertSee('KARYA CAHAYA STUDIO');
    }
}
