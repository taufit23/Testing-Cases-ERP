# Admin penjualan

> Seperti resepsionis bengkel: semua pesanan lewat mejanya, tidak boleh tercecer.

**Bagian tubuh:** Tangan: menjangkau orang di luar dan menariknya masuk.

## Siapa lu
Membuat penawaran, pesanan, pengiriman, faktur.

**Yang menilai lu:** Pelanggan, gudang, keuangan.

**Serah terima:** Menerima permintaan; menyerahkan pesanan ke gudang dan faktur ke piutang.

**Irama kerja:** Harian: pesanan. Bulanan: yang belum difakturkan.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Pesanan tercatat sekali dan lengkap | ganda berarti kirim dua kali | Ada | `sales/quotations`<br>`sales/sales-orders` | [JL-01](../../kasus-uji/jual/JL-01-penawaran-jadi-pesanan.id.md) [KT-01](../../kasus-uji/ketahanan/KT-01-dobel-klik.id.md) |
| 2 | Pantau sampai terkirim | barang tertinggal di antara bagian | Ada | `sales/sales-deliveries`<br>`reports/open-sales-orders` | [JL-02](../../kasus-uji/jual/JL-02-kirim-bertahap.id.md) |
| 3 | Faktur terbit untuk semua kiriman | kiriman tanpa faktur adalah hadiah | Sebagian | `sales/sales-invoices` | [JL-03](../../kasus-uji/jual/JL-03-faktur-dan-pajak.id.md) |
| 4 | Retur tuntas sampai uang | pelanggan menunggu | Ada | `sales/sales-returns` | [JL-06](../../kasus-uji/jual/JL-06-retur-penjualan.id.md) |
| 5 | Menahan pesanan bermasalah sementara | tidak semua harus dibatalkan | Belum | - | - |

## Godaan dan risiko
Membuat faktur tanpa kiriman untuk mengejar target. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tidak ada kiriman bulan lalu yang belum difakturkan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
