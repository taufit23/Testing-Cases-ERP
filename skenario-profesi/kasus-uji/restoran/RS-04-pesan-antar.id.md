# RS-04 Pesanan platform dan pencairannya

**Peran:** kasir, keuangan · **Sumbu:** akurasi · **Teknik:** alur

## Data
Penjualan 100.000, komisi 20%, dicairkan 80.000.

| # | Periksa | Harus |
| --- | --- | --- |
| 1 | Menu belum dipetakan | ditolak |
| 2 | Catat pesanan | stok bahan turun |
| 3 | Pendapatan | 100.000, komisi sebagai beban 20.000 |
| 4 | Pencairan 80.000 | piutang platform nol |
| 5 | Pencairan 78.000 | selisih 2.000 terlihat |
| 6 | Pesanan sama masuk dua kali | ditolak |
| 7 | Void dari POS | ditolak; batalkan di pesanan platform |

## Lulus kalau
Uang di bank + komisi = penjualan.
