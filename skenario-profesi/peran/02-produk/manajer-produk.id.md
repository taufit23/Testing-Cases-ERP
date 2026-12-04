# Manajer produk atau merchandiser

> Seperti penyusun menu warung: memutuskan apa yang dijual dan apa yang dihapus.

**Bagian tubuh:** DNA: kalau datanya salah, semua yang dibuat darinya ikut salah.

## Siapa lu
Memilih barang yang dijual, mengelompokkan, menilai yang laku.

**Yang menilai lu:** Penjualan dan keuangan.

**Serah terima:** Menerima data penjualan; menyerahkan daftar barang dan rencana promo.

**Irama kerja:** Mingguan: laku dan tidak. Bulanan: tambah dan hapus barang.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Tahu barang penyumbang untung | rak dan modal terbatas | Ada | `reports/abc-analysis`<br>`reports/gross-margin` | [LP-01](../../kasus-uji/laporan/LP-01-angka-sama-di-semua-tempat.id.md) |
| 2 | Menyingkirkan barang mati | modal tidur | Ada | `reports/stock-aging` | - |
| 3 | Menambah barang massal tanpa salah | ribuan SKU tidak bisa satu per satu | Ada | `client-master/products/import`<br>`client-master/products/create-bulk` | [AM-07](../../kasus-uji/keamanan/AM-07-ekspor-dan-impor.id.md) |
| 4 | Menghentikan barang tanpa merusak sejarah | laporan lama harus tetap | Sebagian | `client-master/products` | [KT-08](../../kasus-uji/ketahanan/KT-08-hapus-master-terpakai.id.md) |

## Godaan dan risiko
Membuat barang kembar karena tidak mencari dulu. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Satu barang fisik hanya punya satu SKU.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
