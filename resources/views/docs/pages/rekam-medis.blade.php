<h1>EMR Dinamis & Pemeriksaan</h1>
<p>
    Rekam medis NusaMedika bersifat <strong>dinamis</strong> — form, field, dan kontrolnya digerakkan oleh database (tabel <code>form</code>, <code>objek</code>, <code>objek_form_control</code>) sehingga dapat diperluas tanpa mengubah kode untuk setiap form baru.
</p>

<h2>Alur EMR</h2>
<ol>
    <li>Pasien terdaftar (lihat <a href="{{ route('docs.show', 'pendaftaran-pasien') }}">Registrasi Pasien</a>).</li>
    <li>Buka <strong>Dashboard Pasien</strong> dari menu pasien (<code>/dashboard_pasien/{registrasi_detail_id}</code>).</li>
    <li>Menu klinis yang tersedia ditentukan oleh view <code>header_ehr</code> dan tabel <code>akses_ehr</code> berdasarkan profesi pengguna.</li>
    <li>Pilih form (SOAP, pengkajian keperawatan, catatan medis, dll) untuk mengisi rekam medis.</li>
</ol>

<h2>Routing Form Dinamis</h2>
<p>Semua form EMR memakai satu route:</p>
<pre><code>GET /emr/form/{form_name}/{registrasi_detail_id}/{emr_id?}</code></pre>
<p>Controller <code>DynamicFormController</code> bekerja sebagai berikut:</p>
<ol>
    <li>Mencari controller <code>App\Http\Controllers\EMR\{Studly}\{Studly}Controller</code> — jika ada, dipakai untuk logika form.</li>
    <li>Bila tidak ada, menampilkan view <code>moduls.EMR.{slug}.index</code>.</li>
    <li>Bila view juga belum ada, menampilkan halaman "under construction".</li>
</ol>

<h2>Form Standar</h2>
<table>
    <thead>
        <tr>
            <th>ID (env)</th>
            <th>Form</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>FORM_ID_CATATAN_AWAL_MEDIS</code></td>
            <td>Catatan Awal Medis</td>
        </tr>
        <tr>
            <td><code>FORM_ID_SOAP</code></td>
            <td>SOAP / CPPT</td>
        </tr>
        <tr>
            <td><code>FORM_ID_PENGKAJIAN_AWAL_KEPERAWATAN</code></td>
            <td>Pengkajian Awal Keperawatan</td>
        </tr>
        <tr>
            <td><code>FORM_ID_PENGKAJIAN_HARIAN_KEPERAWATAN</code></td>
            <td>Pengkajian Harian Keperawatan</td>
        </tr>
    </tbody>
</table>
<p>ID form diambil runtime dari <code>env()</code>, contoh untuk mengecek form SOAP: <code>FORM_ID_SOAP=2</code>.</p>

<h2>SOAP / CPPT</h2>
<pre><code>S : Nyeri ulu hati 2 hari, rasa panas
O : TD 130/80, abdomen supel nyeri tekan epigastrium
A : K29.7 - Gastroenteritis
P : Ranitidin 150mg bid, diet lunak, kontrol 3 hari
</code></pre>

<h2>Vital Sign & Objek EMR</h2>
<ul>
    <li>Field vital sign (sistolik, diastolik, nadi, suhu, SpO2) merupakan <code>objek</code> yang di-refer dari <code>OBJEK_ID_*</code> di <code>.env</code>.</li>
    <li>Nilai tiap field tersimpan di tabel <code>emr_detail</code>.</li>
    <li>Jangan mengubah struktur tabel <code>emr</code> / <code>emr_detail</code> tanpa memahami alur penyimpanan EMR dinamis.</li>
</ul>

<h2>Komponen Blade EMR</h2>
<ul>
    <li><code>x-informasi_pasien</code> — pasang informasi pasien di halaman EMR (via <code>InformasiPasienComposer</code>).</li>
    <li><code>x-emr-split-layout</code> — tata letak split EMR.</li>
    <li><code>x-emr-accordion</code> — akordeon untuk form panjang.</li>
    <li>Sub-folder partial EMR berada di <code>moduls/EMR/PartialForm/</code>.</li>
</ul>

<blockquote>
    Jangan menjalankan <code>config:cache</code> tanpa konstanta <code>FORM_ID_*</code> / <code>OBJEK_ID_*</code> terisi di <code>.env</code>.
</blockquote>