<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Menjalankan dengan Docker Compose

Dari direktori proyek, jalankan:

```bash
docker compose up -d --build --wait --wait-timeout 180
```

Buka [http://localhost:8000](http://localhost:8000). Setelah image dibangun,
gunakan `docker compose up -d` untuk menjalankannya kembali. Tambahkan `--build`
setelah mengubah kode atau konfigurasi image.

Compose memakai layanan MySQL `mysql:3306` dan volume persisten `mysql_data`.
Konfigurasi `DB_*` di `.env` untuk menjalankan Laravel di host atau hosting tidak
dipakai oleh container. Untuk mengatur database Docker, gunakan
`DOCKER_DB_DATABASE`, `DOCKER_DB_USERNAME`, `DOCKER_DB_PASSWORD`, dan
`DOCKER_DB_ROOT_PASSWORD` (contoh ada di `.env.example`). Pada volume yang sudah
berisi data, gunakan kredensial yang sama dengan saat database dibuat; mengubah
variabel tersebut tidak mengubah akun MySQL yang sudah ada.

Startup menunggu koneksi database, menjalankan migrasi, lalu membuka web server.
Jika database tidak dapat diakses dalam 120 detik atau migrasi gagal, startup
berhenti dan error muncul pada log. Migrasi profil Lontara mengisi konten baru dan
menonaktifkan contoh konten lama yang dikenali, tanpa menghapus akun atau pesan
kontak. Seeder tidak dijalankan otomatis saat startup.

Konten profil dikelola melalui [admin](http://localhost:8000/admin):

- **Teks Halaman Profil**: judul bagian, pengantar, tombol, langkah kerja, dan teks footer.
- **Beranda**: judul utama, deskripsi, tombol utama, urutan, dan status tampil.
- **Tentang Kami**: judul pengantar dan deskripsi perusahaan yang aktif.
- **Layanan / Produk**: nama, deskripsi, ikon layanan, gambar produk, tautan, urutan, dan status tampil.
- **Struktur Organisasi**: nama, jabatan CEO/CTO/COO/CFO, deskripsi tugas, dan status tampil. Jabatan dan nama tampil rata tengah tanpa foto.
- **Navigasi / Footer**: menu dan kolom footer, termasuk perubahan pada kolom yang sudah ada. Daftar produk di footer mengikuti produk aktif.
- **Informasi Kontak / Media Sosial**: kontak dan tautan perusahaan.
- **Pengaturan Website**: identitas, logo, favicon, warna, judul/deskripsi pencarian, WhatsApp, dan tombol navigasi.
- **Pesan Masuk**: pesan yang dikirim melalui formulir konsultasi.

Nilai awal profil berada di `config/company.php`. Teks bagian memakai nilai awal
`config/profile.php` sampai diubah melalui admin. Menyimpan satu bagian tidak
mengubah bagian lainnya. Upload gambar produk dan logo disimpan di
`storage/app/public` sehingga tetap tersedia saat container dibuat ulang.

Untuk memeriksa status dan error:

```bash
docker compose ps
docker compose logs --tail=100 app mysql
```

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
