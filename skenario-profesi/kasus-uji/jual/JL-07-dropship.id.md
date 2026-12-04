# JL-07 Pemasok mengirim langsung ke pelanggan

**Peran:** penjualan, pembelian · **Sumbu:** integrasi · **Teknik:** alur

## Cerita
Pelanggan memesan barang besar yang tidak kamu simpan.

## Kenapa ini ada
Menghemat gudang dan ongkir. Risikonya: stok ikut dikurangi padahal barang tidak pernah masuk, atau pembelian lupa dibuat.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | Pesanan penjualan dengan baris dropship | Harus: muncul di `sales/dropships` |
| 2 | Buat pesanan pembelian dari baris itu | Harus: tersambung dua arah |
| 3 | Coba terima barang itu ke gudang | Harus: ditolak |
| 4 | Selesaikan lewat dropship | Harus: stok gudang tidak berubah |
| 5 | Faktur jual dan faktur beli | Idealnya: margin transaksi bisa dilihat |

## Kalau tidak ideal
- Pemasok gagal kirim: batalkan sisi beli dan lihat apakah pesanan jual kembali terbuka.
- Ubah barang di pesanan jual yang sudah punya pesanan beli: **Harus** ditolak.

## Lulus kalau
Dua faktur ada, stok tidak bergerak, keduanya saling bisa ditelusuri.
