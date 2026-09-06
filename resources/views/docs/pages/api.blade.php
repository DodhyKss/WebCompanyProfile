<h1>API & Komponen Frontend</h1>
<p>
    NusaMedika menyediakan endpoint API dan komponen frontend yang dipakai untuk pencarian data lintas modul. Seluruh route API terdaftar di bawah prefix <code>/api</code> dan ditulis manual di <code>routes/web.php</code> via grup <code>App\Http\Controllers\API</code>.
</p>

<h2>Endpoint API</h2>
<table>
    <thead>
        <tr>
            <th>Controller</th>
            <th>Fungsi</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><code>ApiPasien</code></td>
            <td>Pencarian data pasien (untuk Select2 <code>.select2-pasien</code>).</td>
        </tr>
        <tr>
            <td><code>ApiWilayah</code></td>
            <td>Data wilayah berjenjang (provinsi / kabupaten / kecamatan / kelurahan) untuk cascade.</td>
        </tr>
        <tr>
            <td><code>ApiIcd</code></td>
            <td>Pencarian diagnosa ICD-10 / ICD-9.</td>
        </tr>
        <tr>
            <td><code>ApiNasabah</code></td>
            <td>Pencarian penjamin / nasabah.</td>
        </tr>
        <tr>
            <td><code>ApiPegawai</code></td>
            <td>Pencarian pegawai (misal dokter untuk dropdown).</td>
        </tr>
    </tbody>
</table>

<h2>Pemakaian di Frontend</h2>
<h3>Select2 Pasien (statis + matcher klien)</h3>
<p>
    Data pasien di-preload sekali dari API (<code>limit:1000</code>) lalu dijadikan <code>&lt;option&gt;</code> asli dan Select2 dalam mode <strong>statis + matcher klien</strong>. <em>Jangan</em> ganti ke modul ajax — dropdown akan kosong saat dibuka.
</p>
<pre><code>$(".select2-pasien").select2({
    placeholder: "Cari pasien...",
    matcher: function (params, data) {
        // pencarian dilakukan di sisi klien
    }
});</code></pre>

<h3>Select2 ICD & AJAX</h3>
<pre><code>$(".select2-icd, .select2-ajax").select2({
    ajax: {
        url: "/api/icd",        // contoh endpoint
        dataType: "json",
        processResults: function (data) {
            return { results: data };
        }
    }
});</code></pre>

<h3>Cascade Wilayah</h3>
<p>
    <code>initWilayahCascade()</code> pada <code>resources/js/select.js</code> menangani cascade provinsi &rarr; kabupaten &rarr; kecamatan &rarr; kelurahan memakai <em>ajax Select2</em>, mendukung <code>data-prefill</code>, dan mengosongkan turunan saat parent berubah.
</p>

<h2>Utility JS</h2>
<ul>
    <li><code>pasangSelect2()</code> — menghancurkan instance lama (<code>select2('destroy')</code>) sebelum init ulang agar opsi baru diterapkan.</li>
    <li>Form reset menyinkronkan seluruh Select2 kembali ke <code>null</code>.</li>
    <li>Toggle aktif di <code>select.js</code> mencakup <code>.select2</code>, <code>.select2-poliklinik</code>, <code>.select2-ruangan</code>, <code>.select2-dokter</code>.</li>
</ul>

<blockquote>
    Route CRUD modul lain bersifat otomatis dari <code>sub_menu</code>; endpoint API inilah yang ditulis manual.
</blockquote>