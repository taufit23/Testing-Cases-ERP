# Petugas penerimaan

> Seperti penjaga pintu: apa pun yang lewat dianggap sah.

**Bagian tubuh:** Mulut, lambung, dan kaki: memasukkan, menyimpan, mengantar.

## Siapa lu
Menghitung dan memeriksa barang datang.

**Yang menilai lu:** Gudang dan keuangan.

**Serah terima:** Menerima kiriman; menyerahkan bukti terima.

**Irama kerja:** Harian.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Menerima hanya yang dipesan | barang tak dipesan jadi tagihan | Ada | `purchasing/purchase-receipts` | [BL-03](../../kasus-uji/beli/BL-03-terima-sebagian-tolak.id.md) |
| 2 | Mencatat rusak dan kurang saat itu juga | klaim terlambat ditolak | Ada | `purchasing/purchase-receipts`<br>`purchasing/purchase-returns` | [BL-03](../../kasus-uji/beli/BL-03-terima-sebagian-tolak.id.md) [BL-06](../../kasus-uji/beli/BL-06-retur-pembelian.id.md) |
| 3 | Menahan sampai lolos periksa | barang cacat tidak boleh terjual | Ada | `inventory/quality-inspections` | [PR-03](../../kasus-uji/produksi/PR-03-mutu-dan-karantina.id.md) |
| 4 | Mencatat lot dan kedaluwarsa | penarikan butuh jejak | Ada | `inventory/stock-lots`<br>`inventory/stock-serials` | [SK-07](../../kasus-uji/stok/SK-07-lot-dan-kedaluwarsa.id.md) [SK-08](../../kasus-uji/stok/SK-08-nomor-seri.id.md) |

## Godaan dan risiko
Menandatangani tanpa menghitung. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Bukti terima sama dengan isi rak.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
