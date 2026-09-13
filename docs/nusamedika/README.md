# NusaMedika

Aplikasi **Sistem Informasi Manajemen Rumah Sakit (SIMRS)** berbasis web untuk mendukung pelayanan rumah sakit di Indonesia, mencakup manajemen pasien, pendaftaran rawat jalan / rawat inap / IGD, EMR (Electronic Medical Record) dinamis, serta master data (bagian, pegawai, user, wilayah, kelas, jadwal dokter, ICD, dan lain-lain).

Dibangun dengan **Laravel 13 (PHP 8.3)**, **PostgreSQL**, dan **Vite + Tailwind CSS 4** untuk aset frontend.

- **Repositori:** <https://github.com/DodhyKss/NusaMedika>
- **Clone:** `git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika`

## Fitur Utama

- Manajemen pasien (nomor rekam medis otomatis `MAX+1`, 7 digit)
- Pendaftaran rawat jalan / rawat inap / IGD (dikontrol `JENIS_RAWAT_*`)
- EMR dinamis berbasis database (tabel `form`, `objek`, `objek_form_control`)
- Modul SOAP/CPPT, pengkajian awal & harian keperawatan, catatan awal medis
- Master data: bagian, pegawai, user, wilayah (provinsi → kelurahan), kelas, jadwal dokter, ICD
- Auto-route CRUD dari tabel `sub_menu` (`SubMenuRouteServiceProvider`)
- Sidebar per user dari `user_akses` (di-cache 24 jam)
- Dropdown Select2 (pasien, ICD, nasabah, ajax) & cascade wilayah

## Teknologi

| Komponen | Teknologi |
| :--- | :--- |
| Backend | Laravel 13 (PHP 8.3) |
| Database | PostgreSQL (server eksternal, hanya driver `pgsql`) |
| Frontend | Blade + Tailwind CSS 4 + Vite |
| Komponen UI | jQuery, Select2, FontAwesome |
| Formatting | Laravel Pint (preset `laravel`) |

## Instalasi Cepat (Docker)

```bash
git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika
cd NusaMedika
cp .env.example .env
# sesuaikan DB_* dengan PostgreSQL eksternal Anda
docker compose up -d --build
docker compose exec app php artisan migrate --seed
```

Akses aplikasi di `http://localhost:8000`.

Login bawaan (dari seeder):

| User | Password |
| :--- | :--- |
| `superadmin` | `admin` |
| `perawat` | `perawat` |
| `dokter` | `dokter` |

Baca selengkapnya di [Dokumentasi Instalasi](INSTALLATION.md).

## Dokumentasi

- [README](README.md)
- [Instalasi](INSTALLATION.md)
- [Panduan Penggunaan](USAGE.md)
- [API & Komponen Frontend](API.md)
- [Panduan Kontribusi](CONTRIBUTING.md)
- [Lisensi](LICENSE.md)

## Model Lisensi

- **Kode inti (Community Edition)**: open source (file `LICENSE` di repositori).
- **Modul Enterprise / SaaS**: lisensi komersial dari MediTech.

## Membutuhkan Bantuan?

Komunitas [MediTech](https://meditech.id) siap membantu implementasi dan penggunaan NusaMedika.

- Email: halo@meditech.id
- Telepon: +62 21 1234 5678