# BL-01 Permintaan pembelian dan batas anggaran

**Peran:** pemohon, penyetuju · **Sumbu:** logika, fleksibilitas · **Teknik:** tabel keputusan

## Cerita
Bagian toko butuh 200 dus, anggaran permintaan 6.000.000.

## Kenapa ini ada
Permintaan memisahkan orang yang butuh dari orang yang membeli, supaya tidak ada yang belanja sendiri lalu mengesahkan sendiri.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | `purchasing/purchase-requests`: 200 dus | menunggu persetujuan |
| 2 | Buat penawaran sebelum disetujui | ditolak |
| 3 | Setujui, buat pesanan 6.000.000 | lolos |

Lalu ubah mode penegakan anggaran di `purchasing/purchase-configs` dan buat pesanan 6.000.001:

| Mode | Harus |
| --- | --- |
| mati | lolos tanpa pesan |
| peringatan | lolos dengan peringatan |
| blokir | ditolak |

## Kalau tidak ideal
- Dua pesanan 4.000.000 dari satu permintaan: total 8.000.000, **Harus** mengikuti mode yang sama.
- Barang permintaan dipesan dua kali: **Harus** ditolak.

## Lulus kalau
Ketiga mode berperilaku berbeda sesuai namanya.
