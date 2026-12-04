# AK-07 PPN sebulan

**Peran:** staf pajak · **Sumbu:** akurasi · **Teknik:** alur

## Data
Penjualan 50.000.000 + PPN 5.500.000. Pembelian 30.000.000 + PPN 3.300.000. Retur jual 1.000.000. Retur beli 500.000.

| Hitungan | Nilai |
| --- | --- |
| PPN keluaran bersih | 5.390.000 |
| PPN masukan bersih | 3.245.000 |
| Kurang bayar | 2.145.000 |

Bandingkan dengan `reports/tax-summary`, `reports/vat-detail`, dan saldo akun PPN.

## Kalau tidak ideal
- Harga sudah termasuk pajak: dasar = harga / 1,11. Cek pembulatan pada 7 baris kecil.
- Faktur dibatalkan setelah masa pajak dilaporkan: masuk masa mana?
- Penjualan kasir dan restoran ikut terhitung?

## Lulus kalau
Laporan, buku besar, dan hitungan tangan sama sampai rupiah.
