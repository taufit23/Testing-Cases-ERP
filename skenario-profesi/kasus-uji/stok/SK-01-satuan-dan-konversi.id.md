# SK-01 Beli per dus, jual per botol

**Peran:** pengelola data barang · **Sumbu:** akurasi · **Teknik:** nilai batas

## Kenapa ini ada
Salah konversi membuat stok salah 24 kali lipat dan tetap terlihat wajar.

## Sebelum mulai
Satuan dasar botol; 1 dus = 24 botol (`client-master/product-units`).

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Terima 10 dus @48.000 | stok 240 botol, 2.000 per botol |
| 2 | Jual 1 botol | stok 239 |
| 3 | Jual 10 dus | ditolak (hanya 9 dus 23 botol) |
| 4 | Transfer 9 dus | sisa 23 botol |
| 5 | Ubah konversi menjadi 12 setelah ada transaksi | idealnya ditolak atau tidak mengubah sejarah |

## Kalau tidak ideal
- Jual 0,5 dus: catat apakah menjadi 12 botol tepat.
- Konversi 0 atau negatif: harus ditolak.

## Lulus kalau
Nilai persediaan = jumlah botol x 2.000 di semua laporan.
