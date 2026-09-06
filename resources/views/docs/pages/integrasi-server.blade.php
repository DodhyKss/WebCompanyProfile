<h1>Integrasi Server & PostgreSQL</h1>
<p>
    Kinerja NusaMedika sangat dipengaruhi oleh kualitas infrastruktur server RME/SIMRS dan database. Bagian ini menjelaskan praktik terbaik serta integrasi dengan layanan pengadaan server yang disediakan MediTech.
</p>

<h2>PostgreSQL (Database Utama)</h2>
<ul>
    <li>NusaMedika memakai <strong>PostgreSQL eksternal</strong> sebagai satu-satunya database (server database tidak dibundel dalam Docker Compose).</li>
    <li>Perencanaan kapasitas (berkas, koneksi, WAL) dan HA/read-replica dilakukan pada sisi server database.</li>
    <li>Backup rutin via <code>pg_dump</code> / tooling lain; verifikasi restore secara berkala.</li>
</ul>

<h2>Mengapa Infrastruktur Server Penting?</h2>
<p>
    NusaMedika memproses data rekam medis secara real-time dari banyak loket, poliklinik, dan perangkat. Kegagalan server berhentikan layanan klinis. Infrastruktur server yang andal memastikan:
</p>
<ul>
    <li><em>Availability</em> tinggi (target 99,9% uptime untuk sistem inti).</li>
    <li>Latensi rendah untuk akses basis data dan aplikasi klinis.</li>
    <li>Keamanan data pasien dengan enkripsi dan akses terkontrol.</li>
</ul>

<h2>Praktik Terbaik Infrastruktur Server untuk SIMRS</h2>
<h3>1. Redundansi & High Availability</h3>
<ul>
    <li>Cluster server dengan <em>failover</em> otomatis (HA cluster).</li>
    <li>Storage terpusat (SAN/NAS) dengan RAID 10 untuk performa & ketahanan.</li>
    <li>UPS & backup daya (genset) untuk ruang server.</li>
    <li>Backup offsite / cloud sebagai cadangan darurat.</li>
</ul>

<h3>2. Virtualisasi</h3>
<ul>
    <li>Platform virtualisasi (Proxmox, VMware, atau KVM) untuk efisiensi hardware.</li>
    <li>Isolasi antar aplikasi (database, aplikasi web, backup) dalam VM terpisah.</li>
    <li>Snapshot & clone untuk pemulihan cepat saat insiden.</li>
</ul>

<h3>3. Keamanan</h3>
<ul>
    <li>Firewall & segmentation antara DMZ dan server internal.</li>
    <li>HTTPS/TLS untuk seluruh akses web NusaMedika.</li>
    <li>Access control ketat untuk server & database (hanya IP tertentu, SSH key-only).</li>
    <li>Backup terenkripsi & rotasi berkala.</li>
</ul>

<h3>4. Monitoring</h3>
<p>Terapkan server monitoring (mis. Zabbix, Prometheus/Grafana, atau PRTG) untuk memantau CPU, RAM, storage, layanan, dan proses kritis dengan alert dini.</p>

<h2>Gateway Integrasi Perangkat</h2>
<p>
    NusaMedika dapat menerima data vital sign dari perangkat terhubung (oximeter, tensimeter, smartbed) melalui <strong>Gateway Medis</strong> pada server lokal — data otomatis masuk ke rekam medis tanpa input manual.
</p>

<h2>Layanan dari MediTech</h2>
<table>
    <thead>
        <tr>
            <th>Layanan</th>
            <th>Deskripsi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Audit Server & Kebutuhan</td>
            <td>Asesmen beban kerja, rekomendasi spesifikasi & arsitektur server.</td>
        </tr>
        <tr>
            <td>Pengadaan & Instalasi</td>
            <td>Server fisik/virtualisasi, storage, backup, rack, server room.</td>
        </tr>
        <tr>
            <td>Managed Server Service</td>
            <td>Monitoring 24/7, patching, backup, dan laporan SLA.</td>
        </tr>
        <tr>
            <td>High Availability & DR</td>
            <td>Konfigurasi cluster, replikasi, & disaster recovery.</td>
        </tr>
    </tbody>
</table>

<blockquote>
    Untuk penerapan NusaMedika yang optimal, pastikan infrastruktur server RME/SIMRS memenuhi standar di atas. MediTech menyediakan layanan pengadaan server end-to-end dari audit hingga maintenance.
</blockquote>
