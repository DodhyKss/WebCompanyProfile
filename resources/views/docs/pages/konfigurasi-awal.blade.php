<h1>Konfigurasi Awal</h1>
<p>
    Setelah instalasi, lakukan konfigurasi berikut agar NusaMedika berjalan dengan benar dan data master siap digunakan.
</p>

<h2>1. Konfigurasi Environment</h2>
<p>Variabel penting selain standar Laravel (semua ada di <code>.env.example</code>):</p>
<table>
    <thead>
        <tr>
            <th>Variabel</th>
            <th>Contoh</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>DB_CONNECTION</code></td>
            <td><code>pgsql</code></td>
            <td>Hanya driver <code>pgsql</code> yang digunakan.</td>
        </tr>
        <tr>
            <td><code>DB_HOST</code> / <code>DB_PORT</code></td>
            <td><code>192.168.149.168</code> / <code>5432</code></td>
            <td>Host PostgreSQL eksternal.</td>
        </tr>
        <tr>
            <td><code>DB_DATABASE</code> / <code>DB_USERNAME</code> / <code>DB_PASSWORD</code></td>
            <td><code>meditech</code></td>
            <td>Kredensial database.</td>
        </tr>
        <tr>
            <td><code>JENIS_RAWAT_IGD</code> / <code>JENIS_RAWAT_RI</code> / <code>JENIS_RAWAT_RJ</code></td>
            <td><code>IGD</code> / <code>RI</code> / <code>RJ</code></td>
            <td>Kode jenis rawat untuk filter pendaftaran / EMR.</td>
        </tr>
        <tr>
            <td><code>FORM_ID_SOAP</code></td>
            <td><code>2</code></td>
            <td>ID form SOAP/CPPT di tabel <code>form</code>.</td>
        </tr>
        <tr>
            <td><code>FORM_ID_PENGKAJIAN_AWAL_KEPERAWATAN</code></td>
            <td><code>3</code></td>
            <td>ID form pengkajian awal keperawatan.</td>
        </tr>
        <tr>
            <td><code>FORM_ID_CATATAN_AWAL_MEDIS</code></td>
            <td><code>1</code></td>
            <td>ID form catatan awal medis.</td>
        </tr>
        <tr>
            <td><code>FORM_ID_PENGKAJIAN_HARIAN_KEPERAWATAN</code></td>
            <td><code>4</code></td>
            <td>ID form pengkajian harian keperawatan.</td>
        </tr>
        <tr>
            <td><code>OBJEK_ID_*</code></td>
            <td><code>6</code> (sistolik), dst.</td>
            <td>ID tiap field objek EMR di tabel <code>objek</code>.</td>
        </tr>
        <tr>
            <td><code>PROFESI_ID_DOKTER</code></td>
            <td><code>1</code></td>
            <td>ID profesi dokter di tabel <code>profesi</code>.</td>
        </tr>
        <tr>
            <td><code>REF_BAGIAN_RAJAL</code></td>
            <td><code>1</code></td>
            <td>ID referensi bagian rawat jalan.</td>
        </tr>
    </tbody>
</table>

<blockquote>
    <strong>Penting:</strong> konstanta SIMRS dibaca langsung via <code>env()</code> saat runtime. <strong>Jangan jalankan <code>config:cache</code></strong> ketika konstanta belum terisi. Setelah mengubah <code>.env</code> pada mode Docker, jalankan <code>docker compose up -d --force-recreate app vite</code>.
</blockquote>

<h2>2. Seeder & Data Awal</h2>
<p><code>php artisan db:seed</code> menjalankan seeder berurutan:</p>
<table>
    <thead>
        <tr>
            <th>Urutan</th>
            <th>Seeder</th>
            <th>Isi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td><code>ReferensiBagianSeeder</code></td>
            <td>RAWAT JALAN, RAWAT INAP, IGD.</td>
        </tr>
        <tr>
            <td>2</td>
            <td><code>BagianSeeder</code></td>
            <td>18 Poli (RJ), 19 Ruang Perawatan (RI), 2 IGD.</td>
        </tr>
        <tr>
            <td>3</td>
            <td><code>ModulMenuSubMenuSeeder</code></td>
            <td>Modul &rarr; menu &rarr; sub_menu.</td>
        </tr>
        <tr>
            <td>4</td>
            <td><code>MasterPegawaiSeeder</code></td>
            <td>Jabatan, status kepegawaian, pegawai (Administrator, Perawat, Dokter).</td>
        </tr>
        <tr>
            <td>5</td>
            <td><code>UserSeeder</code></td>
            <td>Users + <code>user_akses</code>.</td>
        </tr>
        <tr>
            <td>6</td>
            <td><code>WilayahSeeder</code></td>
            <td>Contoh master wilayah (provinsi &rarr; kelurahan).</td>
        </tr>
        <tr>
            <td>7</td>
            <td><code>KelasRuangSeeder</code></td>
            <td>Kelas 1/2/3 + VIP/VVIP.</td>
        </tr>
        <tr>
            <td>8</td>
            <td><code>IcdSeeder</code></td>
            <td>Contoh data ICD-10 / ICD-9.</td>
        </tr>
    </tbody>
</table>
<p>Semua seeder idempotent (aman dijalankan ulang). Di akhir, <code>GenerateHelper::resetSequence()</code> menyetel ulang sequence 15 tabel.</p>

<h2>3. Sync Seeder Master Menu</h2>
<p>Jika membuat modul/menu/sub_menu baru lewat aplikasi atau DB, file seeder tidak perlu diedit manual:</p>
<pre><code>docker compose exec app php artisan seeder:sync-master-menu</code></pre>
<p>Command ini menulis ulang <code>ModulMenuSubMenuSeeder.php</code> (updateOrInsert) dari record aktif, lalu jalankan <code>db:seed</code> bila perlu.</p>

<h2>4. Pengguna & Hak Akses</h2>
<ul>
    <li>Login default: <code>superadmin</code> / <code>admin</code>.</li>
    <li>Admin memiliki akses ke semua sub_menu.</li>
    <li>Setelah mengubah <code>user_akses</code>, sidebar perlu cache di-refresh (logout/login).</li>
</ul>

<blockquote>
    Untuk database berisi data, jangan jalankan <code>migrate:fresh</code> — proses ini men-drop seluruh tabel di database yang dikonfigurasi.
</blockquote>