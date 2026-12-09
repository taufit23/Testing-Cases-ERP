# Panduan pola key terjemahan

Untuk siapa pun yang menulis teks di aplikasi ERP (frontend maupun backend) atau yang menguji dan memeriksa terjemahannya. Satu aturan besar: **tidak ada teks mentah di layar**. Semua teks yang dibaca pengguna diambil lewat sistem terjemahan.

## 1. Bentuk dasar

```
content.{kalimat_bahasa_inggris_dalam_snake_case}
```

- Frontend: `trans('content.save')`. Backend: `__('content.not_found_in_branch')`.
- Hanya namespace `content.*`. Tidak ada `error.xxx` atau namespace lain.
- Key adalah **kalimat Inggris yang sebenarnya**, bukan singkatan atau kode. Alat terjemahan membaca key itu sebagai frasa, jadi key yang jelas menghasilkan terjemahan yang benar.
- Tulis persis seperti teks yang ingin tampil: `content.save` menjadi "Save" lalu "Simpan"; `content.name_is_required` menjadi "Name is required" lalu "Nama wajib diisi".
- Panjang key tidak dibatasi. Penjelasan panjang boleh memakai key panjang.
- Teks yang sama dengan konteks berbeda dan terjemahan yang bisa berbeda memakai key berbeda, dengan kata yang menjelaskan konteksnya (misalnya `save_changes` untuk tombol dan `saved_records` untuk judul daftar).

## 2. Larangan

1. **Tidak ada key dinamis.** Dilarang menyambung: `trans('content.' + status)`, `` trans(`content.${x}`) ``, `__('content.' . $x)`. Alat pencari key hanya bisa menangkap key yang tertulis utuh. Untuk beberapa kemungkinan nilai, pakai peta eksplisit atau `match` yang tiap cabangnya key literal.
2. **Tidak ada teks mentah.** Termasuk header Excel, PDF, dan ekspor, serta teks yang disimpan ke database.
3. **Nilai yang berubah tidak boleh menjadi bagian key.** Pakai placeholder:
   ```
   __('content.leave_expires_in_days', ['days' => $n])
   ```
   Teksnya: `Leave expires in :days days`. Jangan menulis `leave_expires_in_30_days`.
4. **Tanpa singkatan istilah domain**: `po`, `pr`, `gr`, `so`, `qty`, `coa`, `doc`, `min`, `max`. Tulis utuh (`purchase_order`, `quantity`, `chart_of_account`). Pengecualian: istilah regulasi Indonesia (BPJS, PTKP, PPh21, NPWP, IDR) dan SKU, ID, PPN.
5. **Tanpa akhiran** `_desc`, `_label`, `_placeholder`. Akhiran itu hanya menambah noise pada hasil terjemahan. Tulis `_is_required`, bukan `_required`.
6. **Jangan mengganti nama key lama secara manual.** Perubahan massal dikerjakan developer lewat alat khusus supaya terjemahan lama tidak hilang.

## 3. Contoh benar dan salah

| Salah | Alasan | Benar |
| --- | --- | --- |
| `content.po_number` | singkatan | `content.purchase_order_number` |
| `content.name_required` | bentuk kalimat salah | `content.name_is_required` |
| `content.leave_in_30_days` | angka di dalam key | `content.leave_in_days` + placeholder |
| `content.confirm_save_desc` | akhiran `_desc` | `content.are_you_sure_you_want_to_save` |
| `trans('content.' + type)` | key dinamis | `match` dengan key literal per cabang |
| `error.invalid_data` | namespace salah | `content.invalid_data` |
| `content.save_btn` | singkatan | `content.save` |

## 4. Alur kerja

1. Tulis key literal di kode (`trans()` atau `__()`).
2. Developer menjalankan pencarian key. Key baru masuk ke tabel terjemahan dan diterjemahkan otomatis ke bahasa lain.
3. Terjemahan yang keliru diperbaiki developer lewat daftar koreksi, bukan dengan mengedit berkas kamus. Contoh: "Adalah Bermalam" diganti "Lintas Hari".
4. Penguji meninjau hasil: di halaman terkait, ganti bahasa dan baca teksnya.

## 5. Daftar periksa penguji terjemahan

- Tidak ada teks berbentuk key mentah di layar (misalnya `content.xxx`).
- Tombol terdengar sebagai perintah, judul sebagai kata benda, pesan galat sebagai kalimat utuh.
- Istilah bisnis konsisten antarhalaman (misalnya satu istilah untuk "shift", bukan campur "geser" dan "shift").
- Istilah yang bisa bermakna ganda tetap masuk akal dalam konteksnya (contoh: "overnight" pada shift berarti **lintas hari**).
- Pesan yang mengandung angka atau nama menampilkan nilainya, bukan `:days` atau `:name`.
- Header Excel, PDF, dan email ikut berganti bahasa.

Catat temuan dengan: halaman, bahasa, teks yang tampil, dan teks yang seharusnya. Cukup itu; perbaikan key ditangani developer.

## 6. Struktur penyimpanan di database

Terjemahan disimpan sebagai **satu baris per bahasa per key**. Ada dua tabel.

```mermaid
erDiagram
    languages ||--o{ translations : "punya banyak"
    languages {
        bigint id PK
        varchar code UK "en, id, ..."
        varchar name UK "English, Indonesia"
        boolean is_active "bahasa tersedia untuk dipilih"
        boolean is_default "bahasa cadangan"
    }
    translations {
        bigint id PK
        bigint language_id FK
        varchar source "frontend atau backend"
        varchar key "content.save"
        text value "Simpan"
        char source_hash "md5 teks Inggris saat diterjemahkan"
    }
```

| Tabel | Fungsi |
| --- | --- |
| `languages` | daftar bahasa. `code` unik. Satu bahasa bertanda bawaan (`is_default`). |
| `translations` | isi terjemahan. Satu baris = satu key dalam satu bahasa. |

Kolom `translations`:

| Kolom | Isi |
| --- | --- |
| `language_id` | bahasa baris ini (kunci asing ke `languages`) |
| `source` | asal key: `frontend` (dipakai `trans()`) atau `backend` (dipakai `__()`) |
| `key` | key lengkap, misalnya `content.save` |
| `value` | teks hasil terjemahan; boleh memuat placeholder seperti `:days` |
| `source_hash` | sidik jari (md5) teks Inggris yang menjadi dasar terjemahan baris ini |

Aturan penyimpanan:

- **Keunikan:** gabungan `(language_id, source, key)` unik. Satu key tidak pernah punya dua nilai untuk bahasa yang sama dan sumber yang sama.
- **Bahasa Inggris adalah sumber.** Baris `en` berisi teks Inggris yang dibentuk dari key. Baris bahasa lain diterjemahkan dari baris `en`.
- **Deteksi terjemahan usang:** bila teks Inggris berubah, md5-nya tidak lagi sama dengan `source_hash` di baris bahasa lain, sehingga baris itu ditandai perlu diterjemahkan ulang. Baris yang belum ada ditandai kurang.
- **Bahasa baru:** cukup satu baris di `languages`, lalu seluruh key disalin dan diterjemahkan ke bahasa itu.
- **Tidak ada penghapusan sembarangan:** key yang tak terpakai lagi dibersihkan oleh developer, bukan oleh pengguna.

Contoh isi:

| language | source | key | value |
| --- | --- | --- | --- |
| en | frontend | content.save | Save |
| id | frontend | content.save | Simpan |
| en | backend | content.not_found_in_branch | Not found in this branch |
| id | backend | content.not_found_in_branch | Tidak ditemukan di cabang ini |
| id | frontend | content.leave_expires_in_days | Cuti berakhir dalam :days hari |

Alur baca:

```
pengguna memilih bahasa
        |
        v
permintaan membawa bahasa  ->  ambil semua baris bahasa itu (satu query)
        |                              |
        |                              v
        |                  disimpan di cache beberapa menit
        v
trans('content.save')  /  __('content.save')  ->  cari key di peta bahasa itu
        |
        +-- ada     -> tampilkan value
        +-- belum ada -> tampilkan teks Inggris (cadangan), bukan key mentah
```

Catatan:

- Peta terjemahan satu bahasa dimuat sekaligus (puluhan ribu baris), jadi dibaca dari cache. Cache dibuang otomatis setiap ada nilai yang berubah.
- Perubahan nilai lewat daftar koreksi developer langsung menghapus cache bahasa itu, jadi hasilnya terlihat di layar tanpa menunggu.

## 7. Tampilan pengelolaan terjemahan

Terjemahan dikelola lewat satu halaman. Setiap baris di layar adalah satu baris tabel `translations`.

![Halaman pengelolaan terjemahan](gambar/halaman-pengelolaan-terjemahan.png)

| Bagian layar | Fungsi |
| --- | --- |
| Kotak pencarian + tombol **Search** | mencari menurut key atau teks (contoh: `POS`) |
| Tombol **All / English / Indonesia** | menyaring menurut bahasa |
| Kolom **Source** | asal key: `FRONTEND` atau `BACKEND` |
| Kolom **Key** | key lengkap, selalu berawalan `content.` |
| Kolom **Value** | teks terjemahan, bisa langsung diedit di tempat |
| Kolom **Language** | bahasa baris itu |
| **Save** / **Discard Changes** | menyimpan atau membatalkan semua suntingan sekaligus (angka di tombol = jumlah baris yang berubah) |
| **Sync Translation Keys** | menarik key baru dari kode ke tabel |

Alur penguji: cari kata, periksa kolom Value, perbaiki teks yang janggal, lalu tekan **Save**.
