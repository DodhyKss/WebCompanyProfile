# Panduan Kontribusi NusaMedika

Repositori: `git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika`

Terima kasih atas minat Anda untuk berkontribusi! Semua kontributor — developer, klinisi, maupun dokumentator — kami hargai.

## Alur Kontribusi

1. **Fork & clone** repositori.
2. **Baca `AGENTS.md`** di repositori sebelum coding — berisi konvensi schema, naming, auto-route, dan seeder.
3. **Standar kode**:
   - Format memakai **Laravel Pint** (preset `laravel`, lihat `pint.json`).
   - Ikuti pola folder modullar: controller dan view di jalur identik.
   - Folder leaf PascalCase tanpa akronim; basename wajib unik.
   - Soft delete memakai `status_batal`; tidak ada timestamps Laravel (`$timestamps = false`).
4. **Buat branch**: `git checkout -b feature/nama-fitur`.
5. **Commit** dengan konvensi:
   ```
   feat(modul): tambah fitur baru
   fix(modul): perbaikan bug
   docs(modul): perbarui dokumentasi
   ```
6. **Push & buat Pull Request** dengan deskripsi, tangkapan layar bila relevan, dan referensi isu.

## Format Kode

```bash
docker compose exec app vendor/bin/pint        # format otomatis
docker compose exec app vendor/bin/pint --test # cek saja
```

## Menjalankan Test

```bash
docker compose exec app php artisan test
```

> `phpunit.xml` memaksa driver `sqlite :memory:` — kode yang bergantung PostgreSQL tidak akan berjalan apa adanya di bawah test.

## Catatan untuk Maintainer

- Menambah modul/menu/sub_menu? Gunakan `php artisan seeder:sync-master-menu`.
- Perubahan struktur menu memerlukan clear cache sidebar (logout/login, key `sidebar_moduls_user_{id}`).
- Jika memakai `route:cache`, jalankan `route:clear` lalu `route:cache` lagi setelah mengubah sub_menu.

## Melaporkan Bug / Menyarankan Fitur

Buka tab **Issues** di GitHub. Sertakan versi NusaMedika, langkah reproduksi, dan log error.

## Komunikasi Komunitas

Pertanyaan implementasi juga dapat dikonsultasikan ke tim MediTech melalui layanan support dan implementasi.