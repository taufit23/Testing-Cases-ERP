# SK-11 Dua pesanan memperebutkan stok yang sama

**Peran:** penjualan, gudang · **Sumbu:** logika · **Teknik:** tebak salah

## Cerita
Stok 10. Pelanggan A memesan 8 hari Senin, pelanggan B 8 hari Selasa.

| # | Lakukan | Catat |
| --- | --- | --- |
| 1 | Setujui pesanan A | stok tersedia berkurang? |
| 2 | Setujui pesanan B | diperingatkan? |
| 3 | Kirim B lebih dulu | boleh? |
| 4 | Kirim A | gagal karena stok habis? |

**Idealnya** ada reservasi stok untuk pesanan (ERPNext: Reserve Stock). Reservasi tidak ditemukan di aplikasi ini, jadi janji ke pelanggan A bisa terambil B. Ukur dampaknya pada usahamu.

## Lulus kalau
Kamu bisa memutuskan apakah ini perlu dibangun, berdasarkan seberapa sering terjadi.
