# KS-03 Internet mati saat antrean panjang

**Peran:** kasir · **Sumbu:** ketahanan · **Teknik:** tebak salah

## Sebelum mulai
Mode offline diizinkan di `pos/pos-configs`.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | Putus jaringan, jual 3 transaksi | tersimpan di antrean, struk keluar |
| 2 | Muat ulang halaman | antrean tidak hilang |
| 3 | Sambungkan | terkirim sekali saja, bukan dobel |
| 4 | Putus di tengah pengiriman, sambungkan lagi | tetap tidak dobel |
| 5 | Salah satu barang habis di server | ditandai gagal dan bisa ditangani, tidak hilang diam-diam |
| 6 | Void saat offline | kode antrean menyebut idempotensi void belum dipastikan: uji dobel kirim |
| 7 | Tutup sesi dengan antrean belum terkirim | idealnya dicegah |

## Lulus kalau
Jumlah struk fisik = jumlah transaksi di server.
