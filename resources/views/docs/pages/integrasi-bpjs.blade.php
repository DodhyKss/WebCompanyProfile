<h1>Integrasi BPJS & SEP</h1>
<p>
    NusaMedika menyediakan struktur data untuk mendukung layanan peserta JKN, termasuk pencatatan <em>Surat Eligibilitas Peserta</em> (SEP) dan rujukan melalui tabel <code>rujukan_sep</code> (model <code>RujukanSep</code>).
</p>

<h2>Struktur Data Terkait BPJS</h2>
<table>
    <thead>
        <tr>
            <th>Tabel / Model</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>rujukan_sep</code> / <code>RujukanSep</code></td>
            <td>Pencatatan rujukan dan SEP peserta JKN.</td>
        </tr>
        <tr>
            <td><code>pasien_nasabah</code> / <code>PasienNasabah</code></td>
            <td>Penjamin pasien (termasuk asuransi/nasabah).</td>
        </tr>
        <tr>
            <td><code>nasabah</code> / <code>Nasabah</code></td>
            <td>Master penjamin / perusahaan.</td>
        </tr>
        <tr>
            <td><code>diagnosa_rawat</code> / <code>DiagnosaRawat</code></td>
            <td>Diagnosa per kunjungan (referensi klaim).</td>
        </tr>
    </tbody>
</table>

<h2>Alur Data Rujukan & SEP</h2>
<ol>
    <li>Pasien JKN datang dengan nomor SEP / rujukan.</li>
    <li>Data rujukan &amp; SEP dicatat pada <code>rujukan_sep</code> terkait <code>registrasi_detail</code>.</li>
    <li>Proses rawat jalan / rawat inap berjalan normal dengan <code>JENIS_RAWAT_*</code>.</li>
    <li>Diagnosa kunjungan dicatat pada <code>diagnosa_rawat</code> (ICD-10 / ICD-9).</li>
</ol>

<h2>Integrasi Eksternal</h2>
<p>
    Integrasi penuh verso aplikasi BPJS (VClaim / INA-CBG) dapat diaktifkan melalui layanan <strong>enterprise / SaaS {{ $settings['company_name'] ?? config('company.name') }}</strong>. Pada inti open source, NusaMedika menyediakan struktur data yang dibutuhkan; kredensial dan mekanisme pengiriman klaim dikelola pada modul berbayar.
</p>
<ul>
    <li>Konfigurasi sandbox dan pengurusan kredensial didampingi tim {{ $settings['company_name'] ?? config('company.name') }}.</li>
    <li>Uji pada environment sandbox sebelum produksi.</li>
</ul>

<blockquote>
    Untuk kebutuhan klaim INA-CBG otomatis, hubungi {{ $settings['company_name'] ?? config('company.name') }} melalui layanan implementasi &amp; maintenance SIMRS.
</blockquote>