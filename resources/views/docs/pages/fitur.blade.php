<h1>Fitur Utama NusaMedika</h1>
<p>
    NusaMedika adalah SIMRS berbasis web untuk pelayanan rumah sakit di Indonesia. Berikut fitur utama yang tersedia pada rilis saat ini.
</p>

<h2>Manajemen Pasien</h2>
<ul>
    <li>Data pasien lengkap dengan kolom audit (<code>input_time</code> / <code>mod_time</code>).</li>
    <li>Nomor rekam medis (<code>no_mr</code>) dibuat otomatis 7 digit tanpa duplikat.</li>
    <li>Master wilayah bertingkat: provinsi &rarr; kabupaten &rarr; kecamatan &rarr; kelurahan.</li>
    <li>Data penjamin (umum / nasabah) pada tabel <code>pasien_nasabah</code>.</li>
</ul>

<h2>Pendaftaran Rawat Jalan, Rawat Inap & IGD</h2>
<ul>
    <li>Modul <code>Registrasi</code>: <code>DaftarPasien</code>, <code>DaftarRajal</code>, <code>DaftarRanap</code>, <code>DaftarGawatDarurat</code>.</li>
    <li>Jenis rawat dikontrol konstanta <code>JENIS_RAWAT_RJ</code> / <code>JENIS_RAWAT_RI</code> / <code>JENIS_RAWAT_IGD</code> di <code>.env</code>.</li>
    <li>Nomor urut antrian rawat jalan otomatis per dokter + poliklinik + tanggal.</li>
    <li>Estimasi waktu layanan dihitung otomatis oleh helper <code>GenerateHelper::hitungEstimasi()</code>.</li>
</ul>

<h2>EMR Dinamis</h2>
<ul>
    <li>Form rekam medis digerakkan database: tabel <code>form</code>, <code>objek</code>, dan <code>objek_form_control</code>.</li>
    <li>Dashboard pasien dibangun dari view <code>header_ehr</code> (label kunjungan &amp; menu EMR).</li>
    <li>Modul SOAP, Pengkajian Awal &amp; Harian Keperawatan, dan Catatan Awal Medis.</li>
    <li>Menu EMR disesuaikan dengan profesi pengguna via <code>akses_ehr</code>.</li>
</ul>

<h2>Master Data</h2>
<ul>
    <li>Referensi bagian, bagian (18 poli RJ, 19 ruang perawatan RI, 2 IGD), dan profesi.</li>
    <li>Pegawai, jabatan, dan status kepegawaian.</li>
    <li>User &amp; hak akses (<code>user_akses</code>) ke setiap sub-menu.</li>
    <li>Kelas ruang (Kelas 1/2/3 + VIP/VVIP) dan ICD-10 / ICD-9.</li>
    <li>Jadwal dokter dan master wilayah.</li>
</ul>

<h2>Auto-Route Modul</h2>
<ul>
    <li>Route CRUD dibangkitkan otomatis dari tabel <code>sub_menu</code> oleh <code>SubMenuRouteServiceProvider</code>.</li>
    <li>Penamaan route, URI, dan file blade mengikuti pola folder yang konsisten.</li>
    <li>Sidebar per user dibangun <code>SidebarComposer</code> dan di-cache 24 jam.</li>
</ul>

<h2>Frontend</h2>
<ul>
    <li>Dropdown pencarian Select2 (pasien, ICD, nasabah, ajax).</li>
    <li>Cascade wilayah provinsi &rarr; kabupaten &rarr; kecamatan &rarr; kelurahan.</li>
    <li>Komponen blade reusable: <code>x-select_poliklinik</code>, <code>x-select_dokter</code>, <code>x-informasi_pasien</code>, <code>x-pagination</code>.</li>
</ul>

<blockquote>
    Fitur lengkap terus berkembang. Lihat struktur proyek dan daftar migrasi pada repositori GitHub untuk detail terbaru.
</blockquote>