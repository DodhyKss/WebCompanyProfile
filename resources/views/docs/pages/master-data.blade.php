<h1>Master Data</h1>
<p>
    NusaMedika menyediakan pengelolaan master data di bawah modul <code>Administrator</code> pada <code>ManajemenMaster</code>. Semua master data menerapkan pola <em>soft delete</em> via kolom <code>status_batal</code> dan kolom audit <code>input_time</code> / <code>mod_time</code>.
</p>

<h2>Bagian & Referensi Bagian</h2>
<ul>
    <li><code>referensi_bagian</code> — jenis bagian: RAWAT JALAN, RAWAT INAP, IGD.</li>
    <li><code>bagian</code> — 18 Poli (ref RAWAT JALAN), 19 Ruang Perawatan (ref RAWAT INAP), 2 IGD.</li>
    <li>Poliklinik untuk pendaftaran diambil dari <code>bagian</code> (komponen <code>x-select_poliklinik</code>).</li>
</ul>

<h2>Organisasi: Profesi, Jabatan, Status, Pegawai</h2>
<table>
    <thead>
        <tr>
            <th>Tabel</th>
            <th>Isi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>profesi</code></td>
            <td>Profesi pengguna (dokter, perawat, admin). <code>PROFESI_ID_DOKTER</code> di <code>.env</code>.</td>
        </tr>
        <tr>
            <td><code>jabatan</code></td>
            <td>Jabatan (1–8 pada seeder).</td>
        </tr>
        <tr>
            <td><code>status_kepegawaian</code></td>
            <td>Status kepegawaian (1–4 pada seeder).</td>
        </tr>
        <tr>
            <td><code>pegawai</code></td>
            <td>Pegawai (Administrator Sistem, Perawat Jaga, Dokter Jaga).</td>
        </tr>
    </tbody>
</table>

<h2>Wilayah</h2>
<ul>
    <li>4 tabel: <code>provinsi</code> &rarr; <code>kabupaten</code> &rarr; <code>kecamatan</code> &rarr; <code>kelurahan</code>.</li>
    <li>CRUD dalam satu halaman <code>/wilayah</code> dengan tab <code>?tab=provinsi|kabupaten|kecamatan|kelurahan</code>.</li>
    <li>Soft-delete berjenjang memakai <code>whereIn('col', $ids)</code>.</li>
    <li>Dropdown cascade di frontend via <code>initWilayahCascade()</code> (ajax Select2).</li>
</ul>

<h2>Kelas Ruang</h2>
<ul>
    <li>Tabel <code>kelas_ruang</code>: Kelas 1/2/3 dengan <code>kelas_bpjs</code>, plus VIP/VVIP dengan <code>kelas_khusus='KHUSUS'</code>.</li>
    <li>Semua dropdown kelas memakai <code>KelasRuang::aktif()</code>.</li>
</ul>

<h2>ICD</h2>
<ul>
    <li>Tabel <code>icd</code> — kode/nama diagnosa + kategori ICD-10 / ICD-9.</li>
    <li>Pencarian diagnosa memakai Select2 (<code>.select2-icd</code>) dengan data di-preload.</li>
    <li>Kolom <code>jenis_diagnosa</code> / <code>penyakit_id</code> di-null-kan (belum dipakai).</li>
</ul>

<h2>Jadwal Dokter & Lain-lain</h2>
<ul>
    <li><code>jadwal_dokter</code> — jadwal praktik dokter per bagian/poli.</li>
    <li><code>nasabah</code> — penjamin / perusahaan asuransi.</li>
    <li><code>bed</code> — tempat tidur (filter rawat inap).</li>
</ul>

<h2>Pola CRUD Master</h2>
<ul>
    <li>Controller berada di <code>Administrator/ManajemenMaster/...</code>.</li>
    <li>Setiap query GET memfilter <code>status_batal</code> dengan pola `where(fn($q) => $q->whereNull('status_batal')->orWhere('status_batal', 0))`.</li>
    <li>Jangan set PK manual — biarkan auto-increment; seeder memakai <code>resetSequence()</code>.</li>
</ul>

<blockquote>
    Setelah menambah master baru lewat aplikasi, gunakan <code>seeder:sync-master-menu</code> bila perlu merekam struktur menu.
</blockquote>