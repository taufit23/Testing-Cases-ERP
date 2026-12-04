# JL-06 Retur sebagian setelah lunas

**Peran:** admin penjualan, gudang, keuangan · **Sumbu:** akurasi, ketahanan · **Teknik:** alur alternatif

## Cerita
5 dus penyok dikembalikan, padahal faktur sudah lunas.

## Kenapa ini ada
Retur membalik tiga hal: barang, tagihan, dan pajak. Bila hanya salah satu dibalik, buku tidak lagi cocok.

## Sebelum mulai
JL-04 selesai; stok 50.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `sales/sales-returns`: 5 dus, alasan rusak | Harus: tidak bisa lebih dari yang terkirim |
| 2 | Selesaikan | Harus: stok 55, atau masuk gudang rusak sesuai pilihan |
| 3 | Cek piutang pelanggan | Idealnya: ada saldo kredit 222.000 atau pengembalian uang |
| 4 | `reports/vat-detail` | Idealnya: PPN berkurang 22.000 |
| 5 | `reports/sales-return-analysis` | Harus: tercatat dengan alasan |

## Cocokkan angka
Nilai retur 200.000 + PPN 22.000 = 222.000. Harga pokok kembali 150.000.

## Kalau tidak ideal
- Retur 101 dus: **Harus** ditolak.
- Retur 60 lalu 41: **Harus** retur kedua ditolak.
- Barang rusak tidak boleh dijual lagi: **Idealnya** masuk gudang tolak, bukan stok jual.

## Lulus kalau
Stok, uang yang terutang ke pelanggan, harga pokok, dan PPN semuanya terbalik sebesar 5 dus.
