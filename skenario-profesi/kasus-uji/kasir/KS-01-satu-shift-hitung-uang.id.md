# KS-01 Satu shift dan hitungan laci

**Peran:** kasir · **Sumbu:** akurasi · **Teknik:** alur

## Data
Modal 200.000; jual tunai 350.000; jual QRIS 150.000; kas keluar beli galon 20.000; setor brankas 300.000.

| # | Periksa | Harus |
| --- | --- | --- |
| 1 | Uang laci seharusnya | 200 + 350 - 20 - 300 = 230.000 |
| 2 | QRIS | tidak masuk laci |
| 3 | Hitung 225.000 saat tutup | selisih -5.000 tercatat |
| 4 | `reports/pos-daily-closing` | angka sama |
| 5 | Jual setelah sesi ditutup | ditolak |

## Lulus kalau
Selisih punya nama kasir dan jam.
