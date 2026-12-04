# SK-04 Barang di jalan antar gudang

**Peran:** gudang pusat, gudang toko · **Sumbu:** integrasi · **Teknik:** perpindahan status

## Kenapa ini ada
Barang di truk bukan milik gudang asal untuk dijual, dan belum ada di tujuan.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Transfer 30, kirim | asal -30, tujuan belum berubah |
| 2 | `reports/transfers-in-transit` | 30 di jalan |
| 3 | Total persediaan perusahaan | tidak berubah |
| 4 | Terima 29 | tujuan +29, 1 tersisa |
| 5 | Terima 2 lagi | ditolak |

## Kalau tidak ideal
- Satu dus hilang di jalan: bagaimana ditutup, dan ke akun apa?
- Kirim 30 dalam dua pengiriman: tiap pengiriman diterima sendiri.
- Batalkan setelah dikirim: stok harus kembali tepat.
- Penerima adalah pengirim yang sama: idealnya bisa dicegah.

## Lulus kalau
Stok asal + jalan + tujuan selalu sama dengan jumlah semula dikurangi kehilangan yang tercatat.
