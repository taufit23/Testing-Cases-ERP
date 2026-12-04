# SW-02 Dua pelanggan, satu unit

**Peran:** admin sewa · **Sumbu:** logika · **Teknik:** nilai batas

## Data
1 unit. Sewa A tanggal 1 sampai 5.

| Sewa B | Idealnya |
| --- | --- |
| 6 sampai 8 | boleh |
| 5 sampai 7 | tergantung jam serah terima; catat |
| 3 sampai 4 | ditolak |
| minggu depan, saat unit sekarang sedang keluar | boleh |
| 1 sampai 5 dibuat bersamaan di dua tab | satu saja |

Dari kode (`RentalAvailability`): ketersediaan dihitung dari pesanan yang **sedang aktif**, bukan per rentang tanggal. Jadi sewa minggu depan untuk unit yang sedang keluar kemungkinan ditolak, dan dua draf untuk tanggal sama bisa lolos sampai salah satunya diaktifkan. Buktikan.

## Lulus kalau
Tidak bisa menjanjikan unit yang sama untuk waktu beririsan.
