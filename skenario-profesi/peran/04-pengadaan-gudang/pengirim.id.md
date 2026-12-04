# Petugas kirim dan pengemudi

> Seperti kurir: belum selesai sebelum ada tanda terima.

**Bagian tubuh:** Mulut, lambung, dan kaki: memasukkan, menyimpan, mengantar.

## Siapa lu
Mengantar dan membawa bukti serah.

**Yang menilai lu:** Pelanggan.

**Serah terima:** Menerima paket; menyerahkan barang dan bukti.

**Irama kerja:** Harian.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Urutan antar tersusun | menghemat biaya | Belum | - | - |
| 2 | Bukti terima dengan foto atau tanda tangan | menutup sengketa | Sebagian | `sales/sales-deliveries` | - |
| 3 | Gagal kirim atau ditolak tercatat | barang harus kembali ke stok | Sebagian | `sales/sales-returns` | [JL-06](../../kasus-uji/jual/JL-06-retur-penjualan.id.md) |
| 4 | Biaya ekspedisi tercatat | memengaruhi margin | Ada | `purchasing/purchase-charge-invoices`<br>`reports/logistics-payables` | [BL-07](../../kasus-uji/beli/BL-07-biaya-mendarat.id.md) |

## Godaan dan risiko
Menyerahkan sebagian dan mencatat penuh. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap kiriman berstatus akhir jelas.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
