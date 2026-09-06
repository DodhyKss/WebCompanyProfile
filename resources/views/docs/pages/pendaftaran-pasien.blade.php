<h1>Registrasi Pasien (RJ / RI / IGD)</h1>
<p>
    Modul pendaftaran pasien pada NusaMedika menangani alur registrasi rawat jalan, rawat inap, dan instalasi gawat darurat. Seluruh proses berjalan di bawah folder controller <code>Registrasi</code> dengan route otomatis dari tabel <code>sub_menu</code>.
</p>

<h2>Struktur Modul</h2>
<pre><code>app/Http/Controllers/Registrasi/
├── Pasien/DaftarPasien/           # Daftar & data pasien
├── DaftarRajal/                   # Pendaftaran rawat jalan
├── DaftarRanap/                   # Pendaftaran rawat inap
├── DaftarGawatDarurat/            # Pendaftaran IGD
└── ListPasienRajal/               # Daftar pasien rawat jalan aktif</code></pre>

<h2>Nomor Rekam Medis Otomatis</h2>
<p>
    Setiap pasien baru mendapat nomor rekam medis (<code>no_mr</code>) otomatis melalui helper <code>GenerateHelper::generateNoMr()</code> — nilai <code>MAX(no_mr) + 1</code> atas <em>seluruh</em> baris pasien, diformat 7 digit. Jangan membuat nomor rekam medis manual untuk menghindari duplikat.
</p>
<pre><code>$noMr = GenerateHelper::generateNoMr();
// contoh hasil: "0001001"</code></pre>

<h2>Pendaftaran Rawat Jalan</h2>
<ol>
    <li>Buka <code>DaftarRajal</code> pada menu Registrasi.</li>
    <li>Cari pasien (pencarian Select2) atau buat pasien baru.</li>
    <li>Pilih poliklinik, dokter, dan tanggal kunjungan.</li>
    <li>Sistem membuat <code>registrasi</code> + <code>registrasi_detail</code> dengan <code>JENIS_RAWAT_RJ</code>.</li>
    <li>Nomor urut antrian dibuat otomatis per dokter + poliklinik + tanggal (<code>GenerateHelper::generateNoUrut()</code>).</li>
    <li>Estimasi waktu layanan dihitung <code>GenerateHelper::hitungEstimasi()</code> (jam mulai + rentang 60 menit × (urutan − 1)).</li>
</ol>

<h2>Pendaftaran Rawat Inap</h2>
<ol>
    <li>Buka <code>DaftarRanap</code>.</li>
    <li>Pilih pasien dan tentukan ruang perawatan beserta <strong>kelas kamar</strong> (dropdown dari tabel <code>kelas_ruang</code>).</li>
    <li>Isi disposisi (dari poli / IGD) bila diperlukan.</li>
    <li>Record tersimpan dengan <code>JENIS_RAWAT_RI</code>.</li>
</ol>

<h2>Pendaftaran IGD</h2>
<ol>
    <li>Buka <code>DaftarGawatDarurat</code>.</li>
    <li>Daftarkan pasien dengan <code>JENIS_RAWAT_IGD</code>.</li>
    <li>Gunakan opsi triase (dapat dipilih dari <code>SelectOption</code>: hijau/kuning/merah).</li>
</ol>

<h2>List Pasien</h2>
<ul>
    <li><code>ListPasienRajal</code> — pasien rawat jalan yang sudah diperiksa / sedang antri.</li>
    <li><code>ListPasienRanap</code> — pasien rawat inap aktif dengan filter tempat tidur (<code>bed</code>).</li>
    <li><code>ListPasienGawatDarurat</code> — pasien IGD.</li>
</ul>

<blockquote>
    Jenis rawat dikontrol konstanta <code>JENIS_RAWAT_*</code> di <code>.env</code>. Pastikan nilainya sesuai kode di database Anda.
</blockquote>