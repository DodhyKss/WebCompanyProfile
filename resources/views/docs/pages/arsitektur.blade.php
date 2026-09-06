<h1>Arsitektur & Cara Kerja</h1>
<p>
    NusaMedika adalah aplikasi Laravel monolitik dengan arsitektur modular dan auto-route berbasis database. Bagian ini menjelaskan cara kerja inti aplikasi.
</p>

<h2>Stack Teknologi</h2>
<table>
    <thead>
        <tr>
            <th>Lapisan</th>
            <th>Teknologi</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Backend</td>
            <td>Laravel 13 (PHP 8.3)</td>
            <td>Routing, Eloquent, Blade, Queue, Session</td>
        </tr>
        <tr>
            <td>Database</td>
            <td>PostgreSQL</td>
            <td>Server eksternal; hanya driver <code>pgsql</code></td>
        </tr>
        <tr>
            <td>Frontend</td>
            <td>Blade + Tailwind CSS 4 + Vite</td>
            <td>Aset CSS/JS dibundel Vite</td>
        </tr>
        <tr>
            <td>Komponen UI</td>
            <td>jQuery + Select2 + FontAwesome</td>
            <td>Dropdown pencarian &amp; ikon modul</td>
        </tr>
        <tr>
            <td>Formatting</td>
            <td>Laravel Pint</td>
            <td>Preset <code>laravel</code> (lihat pint.json)</td>
        </tr>
    </tbody>
</table>

<h2>Auto-Route dari Tabel <code>sub_menu</code></h2>
<p>
    Route CRUD modul non-EMR tidak ditulis manual di <code>routes/web.php</code>. Saat aplikasi <code>booted()</code>, <code>SubMenuRouteServiceProvider</code> membaca semua sub_menu aktif (<code>status_batal != 1</code>) dan:
</p>
<ol>
    <li>Menurunkan <code>uri</code> = basename path (misal <code>daftar_pasien</code>).</li>
    <li>Menurunkan controller dari segmen folder, contoh <code>App\Http\Controllers\Registrasi\Pasien\DaftarPasien\DaftarPasienController</code>.</li>
    <li>Mendaftarkan route <code>.index/.create/.store/.edit/.update/.destroy</code> hanya untuk method yang benar-benar ada.</li>
    <li>Menolak URI yang sudah terdaftar, sehingga route manual di <code>routes/web.php</code> selalu menang.</li>
</ol>
<p>Konvensi folder modullar (penting):</p>
<pre><code>app/Http/Controllers/{Modul}/{Menu}/{SubMenu}/{SubMenu}Controller.php
resources/views/moduls/{Modul}/{Menu}/{SubMenu}/{basename}.blade.php

 Contoh:
Registrasi/Pasien/DaftarPasien/DaftarPasienController.php
resources/views/moduls/Registrasi/Pasien/DaftarPasien/daftar_pasien.blade.php
</code></pre>
<ul>
    <li>Folder leaf memakai PascalCase tanpa akronim.</li>
    <li>URI dan route <strong>identik dengan nama file blade</strong> (basename snake_case).</li>
    <li>Basename wajib unik di seluruh aplikasi.</li>
</ul>

<h2>Sidebar per User</h2>
<ul>
    <li><code>SidebarComposer</code> membangun menu modul &rarr; menu &rarr; sub_menu dari tabel <code>user_akses</code>.</li>
    <li>Hasilnya <strong>di-cache 24 jam</strong> per user (key <code>sidebar_moduls_user_{id}</code>).</li>
    <li>Setelah mengubah modul/menu/sub_menu/user_akses, cache sidebar perlu dibersihkan (logout otomatis menghapusnya).</li>
</ul>

<h2>Autentikasi</h2>
<ul>
    <li>Login memakai <code>user_name</code> + <code>user_password</code> (kolom <code>varchar(30)</code>).</li>
    <li>Password dibandingkan langsung (bukan bcrypt).</li>
    <li>Jangan gunakan UserFactory default Laravel (menunjuk kolom <code>name</code>/<code>email</code>/<code>password</code> yang tidak ada).</li>
</ul>

<h2>EMR Dinamis</h2>
<ul>
    <li>Route <code>/emr/form/{form_name}/{registrasi_detail_id}/{emr_id?}</code> menangani semua form EMR.</li>
    <li><code>DynamicFormController</code> mencari controller pasangan; bila tidak ada, menampilkan view; bila belum ada view, menampilkan "under construction".</li>
    <li>ID form/objek dibaca <strong>runtime dari <code>.env</code></strong> (<code>FORM_ID_SOAP</code>, <code>OBJEK_ID_SISTOLIK</code>, dll), bukan dari <code>config()</code> — jangan jalankan <code>config:cache</code> tanpa konstanta terisi.</li>
</ul>

<h2>Soft Delete & Timestamp</h2>
<ul>
    <li>Soft delete memakai kolom <code>status_batal</code>: <code>null</code>/<code>0</code> = aktif, <code>1+</code> = batal.</li>
    <li>Semua query GET difilter <code>where(fn($q) =&gt; $q-&gt;whereNull('status_batal')-&gt;orWhere('status_batal', 0))</code>.</li>
    <li>Tidak ada timestamps Laravel — tabel memakai <code>input_time</code> / <code>mod_time</code> + <code>input_user_id</code> / <code>mod_user_id</code>.</li>
</ul>

<h2>Helper</h2>
<table>
    <thead>
        <tr>
            <th>Helper</th>
            <th>Fungsi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>GenerateHelper::generateNoMr()</code></td>
            <td>Membuat No. MR baru (MAX+1, 7 digit).</td>
        </tr>
        <tr>
            <td><code>GenerateHelper::generateNoUrut()</code></td>
            <td>Nomor urut antrian per dokter+poli+tanggal.</td>
        </tr>
        <tr>
            <td><code>GenerateHelper::hitungEstimasi()</code></td>
            <td>Estimasi waktu layanan.</td>
        </tr>
        <tr>
            <td><code>GenerateHelper::resetSequence()</code></td>
            <td>Setel ulang sequence Postgres mengikuti MAX(id).</td>
        </tr>
        <tr>
            <td><code>SelectOption</code></td>
            <td>Opsi dropdown tanpa tabel DB (19 key: jenis kelamin, golongan darah, triase, dll).</td>
        </tr>
    </tbody>
</table>

<blockquote>
    Sebelum mengubah kode, baca file <code>AGENTS.md</code> di repositori untuk konvensi pengembangan terkini.
</blockquote>