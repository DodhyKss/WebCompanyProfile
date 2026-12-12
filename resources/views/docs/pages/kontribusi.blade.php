<h1>Panduan Kontribusi</h1>
<p>
    NusaMedika adalah proyek open source yang terbuka untuk seluruh kontributor. Repositori: <a href="https://github.com/DodhyKss/NusaMedika" target="_blank">https://github.com/DodhyKss/NusaMedika</a>.
</p>

<h2>Alur Kontribusi</h2>
<h3>1. Fork & Clone</h3>
<pre><code>git clone https://github.com/DodhyKss/NusaMedika.git
cd NusaMedika
git checkout -b feature/fitur-baru</code></pre>

<h3>2. Baca Konvensi</h3>
<ul>
    <li>Baca <strong><code>AGENTS.md</code></strong> di repositori sebelum coding — berisi konvensi schema, naming, auto-route, dan seeder.</li>
    <li>Format kode memakai <strong>Laravel Pint</strong> (preset <code>laravel</code>, lihat <code>pint.json</code>).</li>
    <li>Ikuti pola folder modullar: controller dan view di jalur yang identik.</li>
</ul>

<h3>3. Standar Kode</h3>
<ul>
    <li>Folder leaf memakai PascalCase tanpa akronim; basename wajib unik.</li>
    <li>URI dan route identik dengan nama file blade.</li>
    <li>Soft delete memakai <code>status_batal</code>; semua query GET wajib memfilter.</li>
    <li>Tidak ada timestamps Laravel — pakai <code>input_time</code> / <code>mod_time</code> dan <code>$timestamps = false</code>.</li>
</ul>

<h3>4. Jalankan Pint</h3>
<pre><code>docker compose exec app vendor/bin/pint        # format
docker compose exec app vendor/bin/pint --test # cek saja</code></pre>

<h3>5. Test</h3>
<pre><code>docker compose exec app php artisan test</code></pre>
<p>
    <code>phpunit.xml</code> memaksa driver <code>sqlite :memory:</code> — kode yang bergantung PostgreSQL tidak akan berjalan apa adanya di bawah test.
</p>

<h3>6. Komit & Pull Request</h3>
<pre><code>git add .
git commit -m "feat(modul): tambah fitur baru"
git push -u origin feature/fitur-baru</code></pre>
<ul>
    <li>Judul PR mengikuti konvensi <code>fix|feat|docs|refactor(scope): deskripsi</code>.</li>
    <li>Sertakan deskripsi, tangkapan layar (bila relevan), dan referensi isu.</li>
</ul>

<h2>Laporkan Bug / Ajukan Fitur</h2>
<ul>
    <li>Buka tab <strong>Issues</strong> di GitHub.</li>
    <li>Sertakan versi NusaMedika, langkah reproduksi, dan log error.</li>
</ul>

<h2>Catatan untuk Maintainer</h2>
<ul>
    <li>Menambah modul/menu/sub_menu? Gunakan <code>php artisan seeder:sync-master-menu</code>.</li>
    <li>Perubahan struktur menu memerlukan clear cache sidebar (logout/login).</li>
</ul>

<blockquote>
    Pertanyaan implementasi juga dapat dikonsultasikan ke tim {{ $settings['company_name'] ?? config('company.name') }} melalui layanan support dan implementasi.
</blockquote>