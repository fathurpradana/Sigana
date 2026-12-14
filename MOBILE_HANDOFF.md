# Handoff Backend SIGANA untuk Aplikasi Mobile

Dokumen ini merangkum keadaan project Laravel untuk tim yang mengerjakan aplikasi mobile. Dokumen ini tidak menyertakan `.env`, password, token, atau data pengguna.

## Ringkasan status sekarang

- Repository: https://github.com/fathurpradana/Sigana
- Branch: `main`
- Versi project: PHP `^8.3`, Laravel Framework `^13.17` (`composer.lock`).
- Database aktif: **Supabase (PostgreSQL)** (`DB_CONNECTION=pgsql`).
- Route web ada di `routes/web.php`. File `routes/api.php` saat ini baru menyediakan `GET /api/health` dan `GET /api/user` (mengembalikan HTTP `501` karena Laravel Sanctum dan endpoint `/api/v1` belum dipasang). Jadi aplikasi mobile belum dapat memakai login sesi web sebagai autentikasi API.
- Seeder data demo SIGANA tersedia di `database/seeders/SiganaDemoSeeder.php` dan dijalankan dengan `php artisan db:seed --class=SiganaDemoSeeder` (hanya untuk database development).

## Skema database (Supabase / PostgreSQL)

Struktur tabel dikelola melalui migration Laravel di `database/migrations/*.php` dan skrip SQL pendukung untuk Supabase SQL Editor di `database/migrations/*.sql`:

- `create_evacuation_points.sql` & `add_disaster_id_to_evacuation_points.sql`
- `create_family_safe_checks.sql` & `add_share_expiry_to_family_safe_checks.sql`
- `create_water_level_reports.sql`, `add_water_level_report_photos.sql`, & `make_water_level_report_location_optional.sql`
- `fix_sigana_schema_issues.sql` (menambah `notifications.disaster_id`, tabel `notification_reads`, dan menyeragamkan default `users.role` ke `'user'`)

Catatan skema penting:
- `users.update_at` digunakan sebagai kolom timestamp update pada tabel `users` (berbeda dari `updated_at` pada tabel lain).
- `users.profile_photo` bertipe `BYTEA` di PostgreSQL dengan MIME di `users.profile_photo_mime`. API sebaiknya mengembalikan URL foto yang dapat diakses perangkat, bukan isi blob mentah.
- `disasters.photo` disimpan sebagai file di disk `public` (path relatif), sedangkan foto `water_level_reports.photo_path` disimpan di disk `local` (privat) dan disajikan lewat route terkontrol.
- Jangan jalankan `php artisan migrate:fresh` pada database Supabase yang berisi data karena perintah tersebut akan menghapus seluruh tabel.

## Tabel yang digunakan aplikasi

| Tabel | Kolom penting yang dipakai aplikasi | Aturan publik |
|---|---|---|
| `disaster_categories` | `id`, `name`, `description` | Bisa dibaca publik (web saat ini memfokuskan kategori Banjir & Gempa). |
| `disasters` | `id`, `category_id`, `title`, `location`, `latitude`, `longitude`, `occurred_at`, `status`, `description`, `photo`, `created_at`, `updated_at`, `verification_status`, `approved_at` | Publik hanya boleh menerima laporan dengan `verification_status = Disetujui`. Marker peta aktif 7 hari sejak disetujui. |
| `mitigations` | `id`, `category_id`, `title`, `phase`, `content`, `image` | Bisa dibaca publik. |
| `emergency_contacts` | `id`, `name`, `agency`, `phone`, `address`, `description` | Bisa dibaca publik. |
| `general_information` | `id`, `title`, `content`, `image`, `published_at` | Publik hanya yang sudah dipublikasikan (`published_at` null atau `<= now()`). |
| `users` | `id`, `name`, `email`, `password`, `role` (`user`/`admin`), `phone`, `city`, `address`, `birth_date`, `gender`, `notifications_enabled`, `profile_photo`, `profile_photo_mime`, `created_at`, `update_at` | Hanya untuk pemilik akun/admin berwenang. Jangan kirim `password`, hash, atau blob mentah di JSON umum. |
| `notifications` | `id`, `user_id`, `disaster_id`, `title`, `message`, `type`, `is_read`, `created_at`, `updated_at` | Pengumuman global (`user_id` null) dan notifikasi milik user terkait. |
| `notification_reads` | `id`, `notification_id`, `user_id`, `read_at` | Mencatat status dibaca per user untuk notifikasi global agar tidak saling memengaruhi antar pengguna. |
| `evacuation_points` | `id`, `disaster_id`, `name`, `address`, `latitude`, `longitude`, `capacity`, `hazard_type`, `source`, `is_active`, `verified_at` | Titik evakuasi aktif yang sudah dikonfirmasi admin. |
| `family_safe_checks` | `id`, `user_id`, `disaster_id`, `status`, `message`, `latitude`, `longitude`, `share_token_hash`, `checked_at`, `share_expires_at` | Hanya dapat dilihat lewat token berbagi aktif (kedaluwarsa 24 jam). |
| `water_level_reports` | `id`, `user_id`, `disaster_id`, `location_name`, `water_level_cm`, `latitude`, `longitude`, `notes`, `photo_path`, `photo_mime_type`, `measurement_confidence`, `measurement_reference`, `verification_status`, `reviewed_by`, `measured_at`, `reviewed_at` | Publik hanya melihat laporan berstatus `Disetujui` dalam 24 jam terakhir. |

## Setup development lokal

1. Clone repository:
   ```bash
   git clone https://github.com/fathurpradana/Sigana.git
   cd Sigana
   ```
2. Pastikan PHP 8.3+ (dengan ekstensi `pdo_pgsql` & `pgsql`), Composer, dan Node.js tersedia.
3. Install dependency dan buat `.env` lokal:
   ```bash
   composer install
   copy .env.example .env
   php artisan key:generate
   ```
4. Konfigurasikan koneksi **Supabase (PostgreSQL)** dan `GEMINI_API_KEY` di `.env` lokal (jangan commit `.env`):
   ```dotenv
   DB_CONNECTION=pgsql
   DB_HOST=<supabase-pooler-or-db-host>
   DB_PORT=5432
   DB_DATABASE=postgres
   DB_USERNAME=<supabase-user>
   DB_PASSWORD=<supabase-password>
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   GEMINI_API_KEY=<api-key-gemini>
   GEMINI_MODEL=gemini-3.8-flash
   ```
5. Pastikan seluruh skrip SQL di `database/migrations/*.sql` (termasuk `fix_sigana_schema_issues.sql`) sudah dijalankan di **Supabase SQL Editor** pada project development.
6. Jalankan:
   ```bash
   php artisan storage:link
   php artisan serve --host=0.0.0.0 --port=8000
   ```

Jangan membagikan `.env` atau kredensial database production.

## Alamat backend saat pengembangan mobile

- Android Emulator resmi: `http://10.0.2.2:8000` untuk mengakses server Laravel pada laptop yang sama.
- Ponsel fisik: jalankan server dengan `--host=0.0.0.0`, lalu gunakan IP LAN laptop (misalnya `http://192.168.x.x:8000`) pada jaringan Wi-Fi yang sama.
- Untuk uji di luar jaringan lokal, gunakan server staging HTTPS.

## API mobile

Kontrak integrasi ada di `MOBILE_API_CONTRACT.md`. Endpoint `/api/v1` dan autentikasi token (Laravel Sanctum) belum diimplementasikan. Perhatikan bahwa tabel `disasters` belum memiliki kolom `reporter_id` bila nantinya aplikasi mobile membutuhkan riwayat laporan per pengguna.

## Checklist sebelum tim mobile mulai integrasi

- [ ] Commit/push perubahan terbaru ke GitHub.
- [x] Skema PostgreSQL/Supabase dan skrip SQL pendukung tersedia di `database/migrations/`.
- [x] Kolom `notifications.disaster_id` dan tabel `notification_reads` sudah disiapkan.
- [x] Kontrak API, format tanggal ISO 8601 UTC, URL foto, dan aturan publik ada di `MOBILE_API_CONTRACT.md`.
- [ ] Pasang Laravel Sanctum dan implementasikan endpoint `/api/v1` sesuai kontrak.
- [ ] Sediakan server staging HTTPS atau instruksi IP lokal untuk pengujian.
