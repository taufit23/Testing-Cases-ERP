# BL-07 Ongkir menjadi bagian harga barang

**Peran:** pembelian, akuntan · **Sumbu:** akurasi · **Teknik:** alur

## Kenapa ini ada
Barang seharga 29.000 yang diantar dengan ongkir 1.000 sebenarnya bernilai 30.000. Kalau ongkir dianggap biaya biasa, margin tampak lebih bagus daripada kenyataan.

## Sebelum mulai
Terima 100 dus @29.000. Tagihan forwarder 100.000.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | `purchasing/purchase-charge-invoices`: 100.000, alokasikan | per dus naik 1.000 |
| 2 | Posting, lalu bayar | bayar sebelum posting ditolak |
| 3 | `reports/landed-cost` | 30.000 per dus |
| 4 | Jual 10 dus | harga pokok 300.000 |

## Kalau tidak ideal
- Tagihan ongkir datang setelah separuh barang terjual: catat ke mana bagian barang terjual dibebankan.
- Dua jenis barang berbeda nilai dan berat: coba tiap metode alokasi dan hitung tangan.

## Lulus kalau
Nilai persediaan + harga pokok = nilai barang + ongkir, tanpa sisa.
