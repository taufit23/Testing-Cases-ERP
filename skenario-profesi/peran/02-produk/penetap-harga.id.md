# Penetap harga

> Seperti pengatur tarif parkir: terlalu mahal sepi, terlalu murah rugi.

**Bagian tubuh:** DNA: kalau datanya salah, semua yang dibuat darinya ikut salah.

## Siapa lu
Menetapkan harga, diskon, promo, tingkat member.

**Yang menilai lu:** Penjualan (volume) dan keuangan (margin).

**Serah terima:** Menerima harga beli; menyerahkan daftar harga ke kasir dan sales.

**Irama kerja:** Mingguan: promo. Bulanan: tinjau margin.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Harga benar per pelanggan dan jumlah | rugi diam-diam | Ada | `client-master/price-lists` | [JL-08](../../kasus-uji/jual/JL-08-harga-dan-daftar-harga.id.md) |
| 2 | Promo tidak bertumpuk sampai di bawah modal | celah yang dicari pelanggan | Ada | `client-master/promotions`<br>`client-master/discounts` | [KS-05](../../kasus-uji/kasir/KS-05-promo-bertumpuk.id.md) |
| 3 | Tahu saat harga beli naik | margin menyusut tanpa terasa | Ada | `reports/purchase-price-history`<br>`reports/gross-margin` | - |
| 4 | Perubahan harga disetujui dan terjadwal | harga berubah tengah hari membingungkan | Sebagian | `client-master/price-lists` | [AM-09](../../kasus-uji/keamanan/AM-09-jejak-audit.id.md) |

## Godaan dan risiko
Memberi diskon pribadi lewat pelanggan khusus. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap harga di struk bisa ditelusuri ke satu aturan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
