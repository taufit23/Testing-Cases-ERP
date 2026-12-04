# Staf pembelian

> Seperti orang disuruh ke pasar: bawa daftar, tawar, pulang bawa struk.

**Bagian tubuh:** Mulut, lambung, dan kaki: memasukkan, menyimpan, mengantar.

## Siapa lu
Mengubah permintaan menjadi pesanan dan mengejarnya.

**Yang menilai lu:** Pemohon dan gudang.

**Serah terima:** Menerima permintaan; menyerahkan pesanan ke pemasok dan jadwal ke gudang.

**Irama kerja:** Harian: pesanan terlambat.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Semua permintaan tertangani | permintaan hilang berarti stok kosong | Ada | `purchasing/purchase-requests`<br>`reports/procurement-tracker` | [BL-01](../../kasus-uji/beli/BL-01-permintaan-dan-anggaran.id.md) |
| 2 | Membandingkan harga | menghemat langsung | Ada | `purchasing/rfq-batches`<br>`purchasing/purchase-quotations` | [BL-02](../../kasus-uji/beli/BL-02-rfq-dan-pemenang.id.md) |
| 3 | Mengejar yang belum datang | janji pemasok perlu ditagih | Ada | `reports/open-purchase-orders` | - |
| 4 | Perubahan pesanan tercatat | sengketa lahir dari versi berbeda | Sebagian | `purchasing/purchase-orders` | [BL-11](../../kasus-uji/beli/BL-11-pesanan-berubah.id.md) |
| 5 | Uang muka ke pemasok | banyak pemasok memintanya | Belum | - | - |

## Godaan dan risiko
Memesan tanpa permintaan. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap pesanan punya asal dan status terkini.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
