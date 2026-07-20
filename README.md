# Aplikasi Bimbingan & Konseling

Aplikasi manajemen layanan Bimbingan & Konseling (BK) sekolah, dibangun dengan Laravel 12 dan admin panel Filament 4. Mencakup pencatatan data siswa, sesi konseling, buku kasus/pelanggaran, bimbingan klasikal & kelompok, home visit, alih tangan kasus, prestasi, rencana studi lanjut, serta halaman publik untuk pengajuan konseling.

## Requirement

- PHP 8.2+
- MySQL (atau database lain yang didukung Laravel)
- Node.js & npm (untuk build asset frontend)
- Composer

## Instalasi

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu:

```bash
php artisan migrate --seed
npm install
npm run build
```

Seeder akan membuat 2 role (`Admin`, `Guru BK`) dan 1 akun admin default:

- Email: `admin@sekolah.test`
- Password: `password`

**Segera ganti password ini setelah deploy ke server produksi.**

### Data Contoh untuk Testing (khusus `APP_ENV=local`)

Saat `APP_ENV=local`, seeder juga membuat data contoh lengkap (`DemoDataSeeder`) supaya admin panel & frontend bisa langsung dicoba tanpa isi data manual: 2 tahun ajaran, 6 kelas, 2 konselor, 30 siswa, serta sesi konseling, buku kasus, bimbingan klasikal, konseling kelompok, home visit, alih tangan kasus, prestasi, rencana studi lanjut, dan pengajuan konseling contoh.

Akun tambahan yang ikut dibuat (password sama untuk semua: `password`):

| Email | Role | Terhubung ke Konselor |
|---|---|---|
| `admin@sekolah.test` | Admin | - (lihat semua data) |
| `guru1@sekolah.test` | Guru BK | Siti Aminah, S.Pd |
| `guru2@sekolah.test` | Guru BK | Budi Santoso, S.Pd |

Login sebagai `guru1@sekolah.test`/`guru2@sekolah.test` untuk membandingkan bahwa menu **Sesi Konseling** dan **Buku Kasus** masing-masing hanya menampilkan data milik konselor yang bersangkutan, sementara `admin@sekolah.test` melihat semuanya.

## Menjalankan Secara Lokal

```bash
composer dev
```

Perintah di atas menjalankan server, queue listener, log viewer (`pail`), dan Vite secara bersamaan.

## Struktur Aplikasi

- **Admin panel** (`/admin`) — dikelola Filament, untuk Admin & Guru BK. Akses tiap resource diatur lewat role (`Admin`/`Guru BK`) dan `konselor_id` pada akun user:
  - Akun tanpa `konselor_id` (biasanya Admin) melihat seluruh data.
  - Akun dengan `konselor_id` terisi (Guru BK) hanya melihat data Sesi Konseling & Buku Kasus miliknya sendiri.
- **Frontend publik** (`/`) — beranda, profil BK, halaman kontak/FAQ, dan form pengajuan konseling (`/layanan`) yang bisa diisi siswa tanpa login. Pengajuan masuk ke menu **Pengajuan Konseling** di admin panel untuk ditindaklanjuti.

## Testing

```bash
php artisan test
```
