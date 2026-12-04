# KS-05 Promo yang bertabrakan

**Peran:** kepala toko · **Sumbu:** logika, fleksibilitas · **Teknik:** tabel keputusan

| Diskon kode | Promo barang | Member | Gabung diizinkan | Periksa |
| --- | --- | --- | --- | --- |
| ya | tidak | tidak | - | potongan kode |
| tidak | ya | tidak | - | otomatis |
| ya | ya | tidak | tidak | harus ditolak |
| ya | ya | tidak | ya | urutan hitung bisa dijelaskan |
| ya | ya | ya | ya | total tidak negatif |

Batas: promo beli 2 gratis 1 dengan 2, 3, 5, 6 barang. Promo berakhir jam 23:59: jual 00:00. Refund sebagian transaksi promo: berapa uang kembali?

## Lulus kalau
Tidak ada gabungan yang membuat harga di bawah modal tanpa peringatan yang kamu ketahui.
