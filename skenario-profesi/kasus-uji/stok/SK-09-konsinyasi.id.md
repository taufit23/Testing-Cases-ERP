# SK-09 Barang titipan pemasok

**Peran:** gudang, keuangan · **Sumbu:** akurasi · **Teknik:** alur

## Kenapa ini ada
Barang titipan ada di rakmu tapi bukan milikmu. Utang baru lahir saat terjual.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Terima 20 sebagai konsinyasi | stok fisik +20, utang tidak bertambah |
| 2 | Nilai persediaan | titipan tidak dihitung sebagai asetmu |
| 3 | Jual 8 | |
| 4 | `inventory/consignment-settlements` | utang untuk 8, bukan 20 |
| 5 | Selesaikan 9 | ditolak |
| 6 | Kembalikan 12 | stok titipan nol |

## Lulus kalau
`reports/consignment-status` selalu: diterima = terjual + sisa + kembali.
