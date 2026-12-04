# JL-10 Menagih yang menunggak

**Peran:** keuangan · **Sumbu:** logika, integrasi · **Teknik:** nilai batas

## Kenapa ini ada
Piutang tua makin sulit ditagih.

## Sebelum mulai
Tiga faktur jatuh tempo: besok, kemarin, 91 hari lalu.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `reports/ar-aging` | Harus: masuk kelompok umur yang berbeda |
| 2 | `today` dan `dashboard/sales` | Harus: yang lewat tempo disorot |
| 3 | Kirim tautan bayar faktur tertunggak | Harus: hanya untuk faktur disetujui belum lunas |
| 4 | Cari pengingat otomatis ke pelanggan | Idealnya: ada pengingat bertahap (ERPNext: Dunning) |
| 5 | Cari penghapusan piutang tak tertagih | Idealnya: ada, dengan izin dan alasan |

## Kalau tidak ideal
- Pelanggan menunggak memesan lagi: catat apakah ada peringatan.

## Lulus kalau
Kamu bisa menyebut siapa menunggak, berapa, dan berapa lama, dalam satu menit.
