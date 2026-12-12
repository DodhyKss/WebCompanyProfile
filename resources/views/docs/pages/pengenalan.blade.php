<h1>Tentang NusaMedika</h1>
<p>
    <strong>NusaMedika</strong> adalah aplikasi <strong>Sistem Informasi Manajemen Rumah Sakit (SIMRS)</strong> berbasis web untuk mendukung pelayanan rumah sakit di Indonesia. Aplikasi ini dikembangkan secara <em>open source</em> oleh <strong>{{ $settings['company_name'] ?? config('company.name') }}</strong> dan tersedia di GitHub.
</p>
<p>
    NusaMedika mencakup manajemen pasien, pendaftaran rawat jalan / rawat inap / IGD, <strong>EMR (Electronic Medical Record)</strong> yang dinamis, serta master data (bagian, pegawai, user, wilayah, kelas, jadwal dokter, ICD, dan lain-lain).
</p>
<p>
    Aplikasi dibangun dengan <strong>Laravel 13 (PHP 8.3)</strong>, <strong>PostgreSQL</strong>, dan <strong>Vite + Tailwind CSS 4</strong> untuk aset frontend.
</p>
<p>
    Repositori: <a href="https://github.com/DodhyKss/NusaMedika" target="_blank">https://github.com/DodhyKss/NusaMedika</a>
</p>

<h2>Fitur Inti</h2>
<ul>
    <li><strong>Manajemen pasien</strong> — data pasien dengan nomor rekam medis otomatis.</li>
    <li><strong>Pendaftaran rawat jalan, rawat inap, dan IGD</strong> — alur registrasi per jenis rawat.</li>
    <li><strong>EMR dinamis</strong> — form rekam medis yang digerakkan oleh database (form, objek, dan objek_form_control).</li>
    <li><strong>Master data</strong> — bagian, pegawai, user, wilayah (provinsi &rarr; kelurahan), kelas, jadwal dokter, dan ICD.</li>
    <li><strong>Modul SOAP/CPPT</strong>, pengkajian awal keperawatan, dan catatan medis.</li>
    <li><strong>Hak akses per user</strong> — sidebar dibangun sesuai tabel <code>user_akses</code>.</li>
</ul>

<h2>Teknologi</h2>
<table>
    <thead>
        <tr>
            <th>Komponen</th>
            <th>Teknologi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Backend</td>
            <td>Laravel 13 (PHP 8.3)</td>
        </tr>
        <tr>
            <td>Database</td>
            <td>PostgreSQL (server eksternal)</td>
        </tr>
        <tr>
            <td>Frontend</td>
            <td>Blade + Tailwind CSS 4 + Vite</td>
        </tr>
        <tr>
            <td>Komponen UI</td>
            <td>jQuery, Select2, FontAwesome</td>
        </tr>
        <tr>
            <td>Lingkungan dev</td>
            <td>Docker (service <code>app</code> + <code>vite</code>)</td>
        </tr>
    </tbody>
</table>

<h2>Mulai Menggunakan</h2>
<p>Langkah cepat untuk mulai menggunakan NusaMedika:</p>
<ol>
    <li>Periksa <a href="{{ route('docs.show', 'kebutuhan-sistem') }}">kebutuhan sistem</a>.</li>
    <li>Ikuti panduan <a href="{{ route('docs.show', 'instalasi') }}">instalasi</a>.</li>
    <li>Lakukan <a href="{{ route('docs.show', 'konfigurasi-awal') }}">konfigurasi awal</a>.</li>
    <li>Pelajari <a href="{{ route('docs.show', 'pendaftaran-pasien') }}">panduan penggunaan</a>.</li>
</ol>

<blockquote>
    NusaMedika dikembangkan secara terbuka. Temukan kode sumber, laporan bug, dan ajukan fitur melalui GitHub.
</blockquote>