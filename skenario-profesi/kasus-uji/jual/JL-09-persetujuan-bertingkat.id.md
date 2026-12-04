# JL-09 Persetujuan pesanan menurut nilai

**Peran:** admin, supervisor, direktur · **Sumbu:** logika, peran · **Teknik:** nilai batas

## Kenapa ini ada
Nilai besar berisiko besar, jadi butuh mata kedua.

## Sebelum mulai
`client-master/approval-amount-thresholds`: di atas 10.000.000 dua tingkat.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Pesanan 9.999.999 | satu tingkat |
| 2 | Pesanan 10.000.000 | catat tingkatnya |
| 3 | Pesanan 10.000.001 | dua tingkat |
| 4 | Penyetuju tingkat 2 menyetujui sebelum tingkat 1 | ditolak |
| 5 | Tolak tanpa catatan | ditolak |
| 6 | Minta revisi, perbaiki, ajukan lagi | mulai dari awal; riwayat lama tetap ada |

## Kalau tidak ideal
- Nilai diperbesar setelah disetujui: **Idealnya** persetujuan gugur.
- Penyetuju sedang cuti: **Idealnya** bisa dialihkan. Catat caranya.
- Alur diubah saat ada dokumen menunggu: dokumen itu tidak boleh menggantung selamanya.

## Lulus kalau
Tidak ada jalan mengirim barang untuk pesanan yang belum disetujui penuh.
