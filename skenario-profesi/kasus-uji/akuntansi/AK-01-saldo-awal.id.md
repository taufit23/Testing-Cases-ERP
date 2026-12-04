# AK-01 Pindah dari pembukuan lama

**Peran:** akuntan · **Sumbu:** akurasi · **Teknik:** alur

## Kenapa ini ada
Saldo awal salah membuat semua laporan sesudahnya salah, dan sering baru ketahuan di akhir tahun.

## Data
Kas 5.000.000; bank 20.000.000; persediaan 15.000.000; piutang 4.000.000; utang 9.000.000; modal 35.000.000.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Isi di `client-master/chart-of-accounts-balances` | selisih dengan akun ekuitas saldo awal terlihat |
| 2 | Isi saldo bank juga di rekening bank | salah satu ditolak (tidak boleh dobel) |
| 3 | `reports/balance-sheet` | aset 44.000.000 = utang 9.000.000 + modal 35.000.000 |
| 4 | Persediaan awal per barang | sama dengan 15.000.000 |
| 5 | Piutang per pelanggan | jumlahnya 4.000.000 dan bisa ditagih |

## Kalau tidak ideal
- Saldo awal diubah setelah ada transaksi: siapa boleh, dan tercatat?
- Dua akun ditandai laba ditahan: harus ditolak.

## Lulus kalau
Rincian (barang, pelanggan, pemasok, rekening) sama dengan saldo akun induknya.
