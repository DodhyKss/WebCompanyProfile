<h1>Kebutuhan Sistem</h1>
<p>
    Sebelum instalasi, pastikan server dan lingkungan memenuhi kebutuhan berikut agar NusaMedika berjalan optimal.
</p>

<h2>Prasyarat Docker</h2>
<ul>
    <li>Docker Engine (Docker Desktop / daemon Docker di Linux).</li>
    <li>Plugin <strong>Docker Compose v2</strong>.</li>
    <li>Server <strong>PostgreSQL</strong> yang dapat diakses (host yang sama atau server lain).</li>
</ul>

<h2>Prasyarat Instalasi Manual</h2>
<ul>
    <li><strong>PHP 8.3</strong> dengan ekstensi: <code>pdo_pgsql</code>, <code>pgsql</code>, <code>mbstring</code>, <code>exif</code>, <code>pcntl</code>, <code>bcmath</code>, <code>gd</code>, <code>zip</code>, <code>intl</code>, <code>opcache</code>, <code>curl</code>.</li>
    <li><strong>Composer 2.x</strong>.</li>
    <li><strong>Node.js 22+</strong> dan npm.</li>
    <li>Server <strong>PostgreSQL</strong> yang dapat diakses.</li>
</ul>

<h2>Referensi Spesifikasi Server</h2>
<table>
    <thead>
        <tr>
            <th>Komponen</th>
            <th>Minimum</th>
            <th>Rekomendasi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>CPU</td>
            <td>2 core</td>
            <td>4 core atau lebih</td>
        </tr>
        <tr>
            <td>RAM</td>
            <td>4 GB</td>
            <td>8–16 GB</td>
        </tr>
        <tr>
            <td>Penyimpanan</td>
            <td>50 GB</td>
            <td>200 GB+ (SSD)</td>
        </tr>
        <tr>
            <td>PostgreSQL</td>
            <td>versi 14+</td>
            <td>versi 16+</td>
        </tr>
    </tbody>
</table>

<h2>Server Tambahan</h2>
<ul>
    <li><strong>Backup</strong> — penyimpanan cadangan terpisah (lokal + offsite).</li>
    <li><strong>Time Synchronization</strong> — gunakan NTP agar log dan klaim konsisten.</li>
    <li><strong>Koneksi jaringan</strong> — stabil dan bandwidth cukup antara server aplikasi dan PostgreSQL.</li>
</ul>

<h2>Kebutuhan Client</h2>
<ul>
    <li>Browser modern (Chrome, Edge, Firefox) versi terbaru.</li>
    <li>Resolusi minimal 1280×720 untuk kenyamanan input rekam medis.</li>
</ul>

<blockquote>
    NusaMedika memakai PostgreSQL sebagai satu-satunya driver database. Perencanaan kapasitas server (HA cluster, backup, DR) dapat didiskusikan dengan tim {{ $settings['company_name'] ?? config('company.name') }}.
</blockquote>