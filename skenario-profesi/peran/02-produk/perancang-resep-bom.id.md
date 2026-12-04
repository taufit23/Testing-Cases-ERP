# Perancang resep atau struktur produk

> Seperti penulis resep: satu angka salah, semua masakan salah.

**Bagian tubuh:** DNA: kalau datanya salah, semua yang dibuat darinya ikut salah.

## Siapa lu
Menentukan bahan dan langkah membuat produk.

**Yang menilai lu:** Produksi, dapur, akuntan biaya.

**Serah terima:** Menerima spesifikasi; menyerahkan resep ke produksi dan dapur.

**Irama kerja:** Saat produk baru atau bahan berubah.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Bahan dan takaran benar | menentukan stok dan biaya | Ada | `manufacturing/boms`<br>`client-master/product-recipes` | [PR-01](../../kasus-uji/produksi/PR-01-bom-sampai-barang-jadi.id.md) [RS-02](../../kasus-uji/restoran/RS-02-resep-dan-biaya-bahan.id.md) |
| 2 | Perubahan resep berversi dan disetujui | produksi lama harus bisa dijelaskan | Ada | `manufacturing/bom-changes` | - |
| 3 | Biaya per produk sebelum diproduksi | dasar harga | Ada | `manufacturing/boms/report` | [PR-01](../../kasus-uji/produksi/PR-01-bom-sampai-barang-jadi.id.md) |
| 4 | Bahan pengganti | pasokan tidak selalu ada | Ada | `manufacturing/boms` | [PR-02](../../kasus-uji/produksi/PR-02-bahan-kurang-di-tengah.id.md) |
| 5 | Gambar dan dokumen produk tersimpan berversi | operator harus melihat versi terbaru | Belum | - | - |

## Godaan dan risiko
Menyetel takaran supaya selisih dapur tidak terlihat. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Biaya hitung tangan sama dengan laporan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
