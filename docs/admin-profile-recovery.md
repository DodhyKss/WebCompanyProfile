# Pemulihan setelah pengujian admin, 12 Desember 2026

Pengujian awal mengikuti variabel MySQL dari Docker karena nilai pengujian belum
menimpa variabel server PHP. `RefreshDatabase` menjalankan reset tabel pada
database aplikasi. Pengujian dihentikan setelah kondisi ini diketahui.

Konten sebelum reset diekstrak dari `binlog.000009` dan bagian `binlog.000011`
sebelum posisi 40756. Sebanyak 69 snapshot baris berhasil dibaca dan diverifikasi
di database terpisah `company_profile_recovery_20261212`. Konten yang tersedia
diterapkan kembali ke 11 tabel: hero, tentang perusahaan, layanan, produk, tim,
footer, artikel, navigasi, pengaturan, kontak, dan media sosial. Nilai bawaan yang
tidak tercatat dilengkapi dari konfigurasi proyek.

Akun pengguna tidak tercatat dalam log yang tersedia. Akun admin awal dibuat
ulang mengikuti konfigurasi `DatabaseSeeder` proyek. Data lain yang tidak
tercatat dalam log tidak dapat dipastikan pulih; tidak ditemukan cadangan SQL
lain di workspace. Database pemulihan disimpan untuk pemeriksaan lebih lanjut.

Pemeriksaan akhir menunjukkan 3 produk aktif, 4 pimpinan aktif, 6 menu aktif, dan
1 akun admin. Login admin dan semua editor profil berhasil dibuka.

`phpunit.xml` sekarang menimpa variabel lingkungan serta server PHP. `TestCase`
menolak menjalankan pengujian fitur kecuali lingkungan adalah `testing` dan
database adalah SQLite `:memory:`. Seluruh 19 tes lolos dengan 153 assertion;
jumlah data aplikasi tetap sama setelah tes yang sudah diisolasi.
