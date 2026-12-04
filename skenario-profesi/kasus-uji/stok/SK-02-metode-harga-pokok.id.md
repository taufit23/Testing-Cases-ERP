# SK-02 Harga pokok menurut metode

**Peran:** akuntan, gudang · **Sumbu:** akurasi, fleksibilitas · **Teknik:** tabel keputusan

## Kenapa ini ada
Dua pembelian beda harga, satu penjualan: berapa modalnya? Jawabannya menentukan laba.

## Sebelum mulai
Terima 10 @1.000, lalu 10 @1.500. Jual 12. Ulangi pada SKU baru untuk tiap metode di `inventory/config`.

| Metode | Harga pokok 12 unit | Sisa nilai 8 unit |
| --- | --- | --- |
| Masuk pertama keluar pertama (FIFO) | 13.000 | 12.000 |
| Rata-rata bergerak | 15.000 | 10.000 |
| Standar (misal 1.200) | 14.400 | 9.600, selisih ke akun varians |

## Kalau tidak ideal
- Ganti metode di tengah jalan: catat apa yang terjadi pada stok lama.
- Metode yang tidak diizinkan standar akuntansi: harus ditolak.
- Biaya standar kosong: harus ditolak.

## Lulus kalau
Angkamu sama dengan `reports/stock-valuation` untuk tiap metode, dan totalnya selalu 25.000 sebelum varians.
