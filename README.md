# PhotoLens — Sistem Informasi Booking Jasa Fotografi Berbasis Web

Aplikasi web sistem informasi pemesanan (*booking*) dan manajemen operasional studio fotografi **PhotoLens** (Proyek UAS Mata Kuliah Rekayasa Web - **SIC 309**). Aplikasi ini dirancang dengan antarmuka bersih, minimalis, dan responsif untuk memudahkan pelanggan memesan sesi foto tanpa perlu registrasi akun, serta membantu admin mengelola jadwal, pelanggan, paket, pembayaran, galeri portofolio, dan identitas studio secara terpusat.

---

## Teknologi yang Digunakan (Tech Stack)

- **Framework:** Laravel (v13) / PHP 8.3+
- **Database:** MySQL / MariaDB (`lensa_studio` — 7 tabel inti dengan engine InnoDB)
- **Frontend:** Laravel Blade Template, HTML5, CSS3, Bootstrap 5, Bootstrap Icons, Google Fonts (*Poppins* & *Inter*)
- **Autentikasi:** Session-based authentication dengan middleware `auth` Laravel khusus Admin

---

## Fitur Utama

### 1. Halaman Publik (Tanpa Login)
- **Beranda (`/`):** Hero section editorial, profil singkat studio, 3 kartu paket fotografi unggulan, 6 foto portofolio terbaru, CTA reservasi, dan footer dinamis.
- **Katalog & Detail Paket (`/packages`, `/packages/{package}`):** Daftar seluruh paket fotografi lengkap dengan foto, durasi, harga, deskripsi fasilitas, serta tombol langsung menuju form booking dengan paket terpilih otomatis.
- **Galeri Portofolio (`/gallery`):** Grid portofolio foto dilengkapi filter kategori (*Prewedding, Wisuda, Keluarga, Produk*) dan modal pratinjau (*lightbox*).
- **Formulir Booking Online (`/booking`):** Pemesanan sesi foto tanpa akun dengan validasi tanggal (`after_or_equal:today`), pencocokan/pembaruan data pelanggan otomatis berdasarkan nomor HP/WhatsApp, serta pembuatan record booking (`pending`) dan pembayaran awal (`unpaid`) secara otomatis.
- **Halaman Konfirmasi Booking (`/booking/success`):** Menampilkan ringkasan pemesanan dan tombol **"Konfirmasi via WhatsApp"** yang otomatis terhubung ke `https://wa.me/{phone}` dengan draf pesan berisi detail booking.
- **Halaman Kontak (`/contact`):** Menampilkan profil studio, alamat, nomor WhatsApp (tautan langsung `wa.me`), email, dan jam operasional secara dinamis sesuai pengaturan admin.

### 2. Halaman Admin (Prefix `/admin`, Dilindungi Middleware `auth`)
- **Dashboard (`/admin/dashboard`):** Ringkasan total pelanggan, paket fotografi, total booking, total pembayaran masuk, rincian status booking (`pending`, `confirmed`, `completed`, `cancelled`), dan tabel booking terbaru.
- **Manajemen Data Lengkap (CRUD):**
  - **Data Admin (`users`):** Kelola akun administrator (dengan proteksi agar admin yang sedang login tidak dapat menghapus akunnya sendiri).
  - **Data Pelanggan (`customers`):** Kelola profil dan riwayat booking pelanggan (pelanggan yang terhubung ke data booking tidak dapat dihapus).
  - **Paket Fotografi (`packages`):** Kelola nama, harga, durasi, deskripsi, dan foto paket (paket yang terhubung ke data booking tidak dapat dihapus).
  - **Booking (`bookings`):** Kelola jadwal sesi, lokasi, catatan, dan status booking beserta filter & pencarian.
  - **Pembayaran (`payments`):** Relasi 1-to-1 dengan `bookings` untuk mencatat nominal pembayaran (`DECIMAL(12,2)`), tanggal bayar, metode pembayaran, dan status (`unpaid`, `dp`, `paid`).
  - **Galeri (`galleries`):** Kelola koleksi foto portofolio beserta filter kategori.
- **Upload & Pratinjau Gambar:** Validasi file (`jpg, jpeg, png, webp`, maks 2MB), *live image preview* sebelum disimpan, serta penghapusan otomatis file gambar lama saat diperbarui atau dihapus.
- **Pengaturan Studio (`/admin/settings`):** Pengelolaan dinamis **Nama Brand**, **Logo Brand**, **Nomor HP / WhatsApp**, **Email Studio**, **Alamat Studio**, dan **Jam Operasional** (*Senin*, *Selasa – Jumat*, *Sabtu – Minggu*) yang langsung diterapkan ke seluruh halaman publik maupun admin.

---

## Struktur Database (7 Tabel Inti)

Seluruh tabel menggunakan engine **InnoDB**, `BIGINT UNSIGNED` auto-increment sebagai primary key, dan `DECIMAL(12,2)` untuk nominal keuangan.

| No | Tabel | Fungsi & Relasi Utama |
| :-: | :--- | :--- |
| 1 | `users` | Menyimpan data akun administrator (`name`, `email` unik, `password` ter-hash) untuk login ke panel admin. |
| 2 | `customers` | Menyimpan data pelanggan (`name`, `phone`, `email`, `address`). Berelasi *one-to-many* ke `bookings`. |
| 3 | `packages` | Menyimpan layanan paket fotografi (`name`, `description`, `price`, `duration`, `image`). Berelasi *one-to-many* ke `bookings`. |
| 4 | `bookings` | Menyimpan jadwal pemesanan sesi foto (`customer_id`, `package_id`, `booking_date`, `booking_time`, `location`, `notes`, `status`) dengan `ON DELETE RESTRICT` ke `customers` dan `packages`. |
| 5 | `payments` | Menyimpan status pembayaran tiap booking (`booking_id` unik, `amount`, `payment_date`, `payment_method`, `status`) dengan relasi *one-to-one* ke `bookings` (`ON DELETE RESTRICT`). |
| 6 | `galleries` | Menyimpan koleksi foto portofolio studio (`title`, `category`, `image`, `description`). |
| 7 | `settings` | Menyimpan konfigurasi identitas & kontak studio secara dinamis (`brand_name`, `phone`, `logo`, `email`, `address`, `hours_monday`, `hours_weekday`, `hours_weekend`). |

---

## Akun Admin Default (Seeder)

Setelah menjalankan seeder (`DatabaseSeeder`), gunakan kredensial berikut untuk masuk ke halaman Admin:

- **Email:** `admin@lensastudio.com` atau `admin@PhotoLens.com`
- **Password:** `password`

---

## Panduan Instalasi Lokal (Step-by-Step)

1. **Clone repository dan masuk ke direktori proyek:**
   ```bash
   git clone https://github.com/Fadlyarya/UAS_RW_202453040_PhotoLens.git
   cd UAS_RW_202453040_PhotoLens
   ```

2. **Install dependensi PHP menggunakan Composer:**
   ```bash
   composer install
   ```

3. **Salin `.env.example` menjadi `.env` dan konfigurasi database MySQL:**
   ```bash
   cp .env.example .env
   ```
   Buat database baru di MySQL (misalnya bernama `lensa_studio`), lalu sesuaikan konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lensa_studio
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi dan seeder database:**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link storage agar gambar di `storage/app/public` dapat diakses publik:**
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server pengembangan lokal:**
   ```bash
   php artisan serve
   ```
   Akses aplikasi melalui browser:
   - **Halaman Publik:** `http://127.0.0.1:8000`
   - **Login Admin:** `http://127.0.0.1:8000/admin/login`

---

## Identitas Pembuat

- **Nama:** Fadly Arya Mahmud
- **NIM:** 202453040
- **Mata Kuliah:** Rekayasa Web (SIC 309B)
- **Kelas:** B
- **Program Studi:** Sistem Informasi
- **Institusi:** Universitas Muria Kudus
