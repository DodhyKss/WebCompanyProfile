<h1>Instalasi</h1>
<p>
    NusaMedika dapat diinstal dengan <strong>Docker</strong> (direkomendasikan) atau <strong>manual</strong>. Kedua metode membutuhkan database <strong>PostgreSQL eksternal</strong> yang dapat diakses.
</p>

<h2>Metode Docker (Direkomendasikan)</h2>

<h3>1. Clone repositori</h3>
<pre><code>git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika
cd NusaMedika</code></pre>

<h3>2. Siapkan file .env</h3>
<pre><code>cp .env.example .env</code></pre>
<p>Sesuaikan dengan PostgreSQL yang dimiliki. Contoh untuk server sama dengan host:</p>
<pre><code>DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=meditech
DB_USERNAME=postgres
DB_PASSWORD=********</code></pre>
<p>Pastikan konstanta SIMRS terisi (bagian <code>JENIS_RAWAT_*</code>, <code>FORM_ID_*</code>, <code>OBJEK_ID_*</code>, <code>PROFESI_ID_DOKTER</code>, <code>REF_BAGIAN_RAJAL</code>). File <code>.env</code> berisi password dan tidak boleh di-commit.</p>

<h3>3. Build & jalankan</h3>
<pre><code>docker compose up -d --build</code></pre>
<ul>
    <li>Service <code>app</code> — PHP 8.3 CLI + ekstensi Postgres + Composer, menjalankan <code>php artisan serve</code> di port 8000.</li>
    <li>Service <code>vite</code> — Node 22, menjalankan Vite dev server di port 5173.</li>
    <li>Tidak ada service <code>db</code>/<code>redis</code>/<code>queue</code> — PostgreSQL bersifat eksternal.</li>
</ul>

<h3>4. Migrasi & seeder (hanya database baru)</h3>
<pre><code>docker compose exec app php artisan migrate --seed</code></pre>
<p>Jika memakai database legacy yang sudah berisi data, <strong>lewati</strong> langkah migrasi — jangan jalankan <code>migrate:fresh</code>.</p>

<h3>5. Akses aplikasi</h3>
<pre><code>http://localhost:8000</code></pre>
<table>
    <thead>
        <tr>
            <th>User</th>
            <th>Password</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>superadmin</code></td>
            <td><code>admin</code></td>
        </tr>
        <tr>
            <td><code>perawat</code></td>
            <td><code>perawat</code></td>
        </tr>
        <tr>
            <td><code>dokter</code></td>
            <td><code>dokter</code></td>
        </tr>
    </tbody>
</table>

<h2>Metode Manual</h2>
<pre><code># 1. Clone & masuk direktori
git clone https://github.com/DodhyKss/NusaMedika.git NusaMedika
cd NusaMedika

# 2. Install dependensi PHP
composer install

# 3. Siapkan .env
cp .env.example .env
php artisan key:generate

# 4. Install dependensi frontend
npm install

# 5. Migrasi + seeder (HANYA database baru)
php artisan migrate --seed

# 6. Jalankan backend & frontend
php artisan serve --port=8000   # terminal 1
npm run dev -- --host 0.0.0.0   # terminal 2</code></pre>
<p>Atau jalankan semuanya sekaligus dengan <code>composer run dev</code> (server + queue worker + pail + vite).</p>

<h3>Production build</h3>
<pre><code>composer install --no-dev --optimize-autoloader
npm run build
php artisan migrate --force
php artisan db:seed --force
php artisan serve --port=8000</code></pre>

<h2>Verifikasi Instalasi</h2>
<ul>
    <li>Buka <code>http://localhost:8000</code> dan login dengan akun bawaan.</li>
    <li>Periksa status migrasi: <code>docker compose exec app php artisan migrate:status</code>.</li>
    <li>Jika aset tidak termuat, pastikan container <code>vite</code> berjalan atau jalankan <code>npm run build</code>.</li>
</ul>

<blockquote>
    Ubah kata sandi bawaan segera setelah login pertama.
</blockquote>