# Panduan Instalasi NusaMedika

Repositori: `git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika`

## Kebutuhan Sistem

- **PHP 8.3** dengan ekstensi: `pdo_pgsql`, `pgsql`, `mbstring`, `exif`, `pcntl`, `bcmath`, `gd`, `zip`, `intl`, `opcache`, `curl`.
- **Composer 2.x** dan **Node.js 22+** (untuk instalasi manual).
- **PostgreSQL eksternal** (server database TIDAK dibundel di dalam Docker Compose).
- Tambahan yang disarankan: domain + SSL (HTTPS), backup offsite, NTP.

## Metode 1 — Docker (Direkomendasikan)

```bash
# 1. Clone repositori
git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika
cd NusaMedika

# 2. Salin konfigurasi
cp .env.example .env

# 3. Sesuaikan database PostgreSQL eksternal
#    DB_CONNECTION=pgsql
#    DB_HOST=127.0.0.1
#    DB_PORT=5432
#    DB_DATABASE=meditech
#    DB_USERNAME=postgres
#    DB_PASSWORD=********
#    (pastikan konstanta JENIS_RAWAT_*, FORM_ID_*, OBJEK_ID_*, PROFESI_ID_DOKTER, REF_BAGIAN_RAJAL terisi)

# 4. Build & jalankan
docker compose up -d --build

# 5. Migrasi + seeder (HANYA untuk database baru)
docker compose exec app php artisan migrate --seed
```

- Service `app` (PHP 8.3 CLI + ekstensi Postgres) menjalankan `php artisan serve` di port 8000.
- Service `vite` (Node 22) menjalankan Vite di port 5173.
- `network_mode: host` — akses `http://localhost:8000`.
- Setelah mengubah `.env`, jalankan `docker compose up -d --force-recreate app vite`.

> Jika memakai database legacy berisi data, LEWATI migrasi — jangan jalankan `migrate:fresh`.

## Metode 2 — Manual

```bash
# 1. Clone & masuki direktori
git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika
cd NusaMedika

# 2. Install dependensi PHP
composer install

# 3. Siapkan .env
cp .env.example .env
php artisan key:generate

# 4. Install dependensi frontend
npm install

# 5. Migrasi + seeder (HANYA database baru)
php artisan migrate --seed

# 6. Jalankan backend & frontend
php artisan serve --port=8000   # terminal 1
npm run dev -- --host 0.0.0.0   # terminal 2
```

Atau sekaligus: `composer run dev` (server + queue worker + pail + vite).

### Production build

```bash
composer install --no-dev --optimize-autoloader
npm run build
php artisan migrate --force
php artisan db:seed --force
php artisan serve --port=8000
```

## Login Bawaan (Seeder)

| User | Password |
| :--- | :--- |
| `superadmin` | `admin` |
| `perawat` | `perawat` |
| `dokter` | `dokter` |

> Ubah kata sandi bawaan segera setelah login pertama.