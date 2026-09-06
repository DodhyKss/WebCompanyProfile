# Panduan Penggunaan NusaMedika

## 1. Autentikasi

- Login memakai `user_name` + `user_password` (bukan email).
- Akun bawaan: `superadmin/admin`, `perawat/perawat`, `dokter/dokter`.
- Sidebar dibangun sesuai hak akses di tabel `user_akses`.

## 2. Pendaftaran Pasien (RJ / RI / IGD)

1. Buka menu **Registrasi** → `DaftarPasien` / `DaftarRajal` / `DaftarRanap` / `DaftarGawatDarurat`.
2. Cari pasien (pencarian Select2) atau buat pasien baru — nomor rekam medis dibuat otomatis 7 digit (`MAX+1`).
3. Pilih tipe kunjungan; jenis rawat dikontrol konstanta `JENIS_RAWAT_RJ` / `JENIS_RAWAT_RI` / `JENIS_RAWAT_IGD`.
4. Rawat jalan: pilih poliklinik + dokter → nomor urut antrian & estimasi otomatis per dokter+poli+tanggal.
5. Rawat inap: pilih ruang & kelas kamar (dari `kelas_ruang`).
6. IGD: gunakan opsi triase (SelectOption).

## 3. EMR Dinamis & Pemeriksaan

1. Buka **Dashboard Pasien** (`/dashboard_pasien/{registrasi_detail_id}`).
2. Menu klinis yang tampil ditentukan `header_ehr` dan `akses_ehr` (berdasarkan profesi).
3. Pilih form: SOAP/CPPT, Catatan Awal Medis, Pengkajian Awal/Harian Keperawatan.
4. Route form EMR: `/emr/form/{form_name}/{registrasi_detail_id}/{emr_id?}`.
5. Isi SOAP: **S**ubjective, **O**bjective, **A**ssessment (ICD-10), **P**lan.
6. Vital sign dan field lain direfer dari `OBJEK_ID_*` (`.env`), nilai tersimpan di `emr_detail`.

## 4. Master Data

- **Bagian**: 18 poli (RJ), 19 ruang perawatan (RI), 2 IGD (dari `referensi_bagian`).
- **Pegawai**: profesi, jabatan, status kepegawaian, pegawai.
- **Wilayah**: tab tunggal di `/wilayah` (provinsi → kabupaten → kecamatan → kelurahan, cascade).
- **Kelas ruang**: Kelas 1/2/3 + VIP/VVIP.
- **ICD**: ICD-10 / ICD-9 dengan pencarian Select2.

## 5. Modul & Hak Akses

- Struktur menu: `modul` → `menu` → `sub_menu`; akses per user di `user_akses`.
- Route CRUD otomatis dari `sub_menu` (URI = basename file blade).
- Tambah menu baru: buat controller + view sesuai pola folder, isi `sub_menu`, beri akses, lalu `php artisan seeder:sync-master-menu`.
- Sidebar di-cache 24 jam → setelah perubahan menu, lakukan logout/login.

## 6. Command yang Sering Dipakai

```bash
docker compose exec app php artisan migrate:status
docker compose exec app php artisan db:seed
docker compose exec app php artisan seeder:sync-master-menu
docker compose exec app php artisan route:list
docker compose exec app php artisan tinker
docker compose exec app vendor/bin/pint --test
```

## 7. Catatan Penting

- Jangan jalankan `migrate:fresh` pada database berisi data (DROP SEMUA tabel).
- Jangan jalankan `config:cache` tanpa konstanta SIMRS terisi di `.env`.
- Jangan ganti komponen Select2 pasien ke mode ajax (drop-down akan kosong).