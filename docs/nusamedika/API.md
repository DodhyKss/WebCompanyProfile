# API & Komponen Frontend NusaMedika

NusaMedika menyediakan endpoint API internal untuk pencarian data lintas modul dan komponen frontend (Select2) yang dipakai di seluruh aplikasi. Route API ditulis manual di `routes/web.php` pada grup `App\Http\Controllers\API`.

## Endpoint API

| Controller | Fungsi |
| :--- | :--- |
| `ApiPasien` | Pencarian data pasien (dipakai `select2-pasien`). |
| `ApiWilayah` | Data wilayah bertingkat (provinsi → kabupaten → kecamatan → kelurahan). |
| `ApiIcd` | Pencarian diagnosa ICD-10 / ICD-9. |
| `ApiNasabah` | Pencarian penjamin / nasabah. |
| `ApiPegawai` | Pencarian pegawai (misal dokter). |

## Pemakaian di Frontend

### Select2 Pasien (statis + matcher klien)

Data pasien di-preload sekali dari API (`limit:1000`) lalu dijadikan `<option>` asli. Select2 memakai mode **statis + matcher klien** — jangan ganti ke modul ajax (dropdown akan kosong).

### Select2 ICD / AJAX

```js
$(".select2-icd, .select2-ajax").select2({
    ajax: {
        url: "/api/icd",
        dataType: "json",
        processResults: function (data) {
            return { results: data };
        }
    }
});
```

### Cascade Wilayah

`initWilayahCascade()` pada `resources/js/select.js` menangani cascade provinsi → kabupaten → kecamatan → kelurahan memakai **ajax Select2**, mendukung `data-prefill`, dan mengosongkan turunan saat parent berubah.

## Utility JS

- `pasangSelect2()` — `select2('destroy')` sebelum init ulang agar opsi baru diterapkan.
- Form reset menyinkronkan seluruh Select2 kembali ke `null`.
- Toggle aktif: `.select2`, `.select2-poliklinik`, `.select2-ruangan`, `.select2-dokter`.

## Catatan

- Route CRUD non-EMR bersifat otomatis dari tabel `sub_menu` (`SubMenuRouteServiceProvider`).
- Route API, auth, dashboard, EMR, dan SOAP ditulis manual di `routes/web.php`.