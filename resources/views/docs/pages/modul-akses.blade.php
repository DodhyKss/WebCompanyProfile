<h1>Modul, Hak Akses & Sidebar</h1>
<p>
    Struktur menu NusaMedika disusun secara hierarki <code>modul</code> &rarr; <code>menu</code> &rarr; <code>sub_menu</code>, dan setiap user mendapat hak akses per sub-menu melalui tabel <code>user_akses</code>. Sidebar dibangun otomatis sesuai hak tersebut.
</p>

<h2>Hierarki Menu</h2>
<pre><code>modul     → menu      → sub_menu      → route / URI
Administrator → ManajemenMaster → Pegawai  → /pegawai
Registrasi    → Pasien          → DaftarPasien → /daftar_pasien</code></pre>
<ul>
    <li>Nama file blade = basename sub_menu (snake_case) sekaligus URI &amp; route.</li>
    <li>Basename wajib unik di seluruh aplikasi.</li>
    <li>Record dengan <code>status_batal=1</code> tidak diregistrasi sebagai route.</li>
</ul>

<h2>Hak Akses User</h2>
<ul>
    <li>Tabel <code>users</code> menyimpan akun (<code>user_name</code>, <code>user_password</code>).</li>
    <li>Tabel <code>user_akses</code> menghubungkan user dengan sub-menu yang boleh diakses.</li>
    <li>User admin (seeder) memiliki akses ke <em>semua</em> sub-menu.</li>
    <li>Login memakai <code>user_name</code> + <code>user_password</code> (bukan email).</li>
</ul>

<h2>Sidebar</h2>
<ul>
    <li><code>SidebarComposer</code> membangun menu hanya dari sub-menu milik user, lalu <strong>di-cache 24 jam</strong> dengan key <code>sidebar_moduls_user_{user_id}</code>.</li>
    <li>Setelah mengubah <code>modul/menu/sub_menu/user_akses</code>, cache wajib dibersihkan:
        <ul>
            <li>Logout otomatis melakukan <code>Cache::forget</code>, atau</li>
            <li><code>ModulController</code> / <code>MenuController</code> / <code>SubMenuController</code> meng-clear cache sidebar semua user saat terjadi perubahan.</li>
        </ul>
    </li>
    <li>URL sidebar dihitung lewat <code>SubMenuRouteServiceProvider::url($file_sub_menu)</code>.</li>
</ul>

<h2>Auto-Route CRUD</h2>
<p>
    Route <code>.index/.create/.store/.edit/.update/.destroy</code> dibangkitkan dari <code>sub_menu</code> hanya untuk method yang benar-benar ada di controller. Route manual di <code>routes/web.php</code> selalu menang atas route otomatis yang bentrok.
</p>

<h2>Menambah Modul / Menu Baru</h2>
<ol>
    <li>Buat controller mengikuti pola folder <code>{Modul}/{Menu}/{SubMenu}/{SubMenu}Controller.php</code>.</li>
    <li>Buat view <code>moduls/{Modul}/{Menu}/{SubMenu}/{basename}.blade.php</code>.</li>
    <li>Isi data modul &rarr; menu &rarr; sub_menu, dan beri hak akses untuk user (tabel <code>user_akses</code>).</li>
    <li>Route aktif di request berikutnya (auto-route).</li>
    <li>Sync seeder: <code>php artisan seeder:sync-master-menu</code>.</li>
</ol>

<h2>Jika Sidebar / Route Tidak Muncul</h2>
<ul>
    <li>Pastikan <code>file_sub_menu</code> terisi dan basename unik.</li>
    <li>Jika memakai <code>route:cache</code>, lakukan <code>route:clear</code> lalu <code>route:cache</code> lagi.</li>
    <li>Clear cache sidebar (logout/login).</li>
</ul>

<blockquote>
    Route EMR dan dashboard tidak ikut auto-route — keduanya ditulis manual di <code>routes/web.php</code>.
</blockquote>