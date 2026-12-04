# JL-05 Batas kredit pelanggan

**Peran:** admin penjualan, penyetuju · **Sumbu:** logika, fleksibilitas · **Teknik:** nilai batas

## Cerita
Toko Berkah boleh berutang paling banyak 5.000.000.

## Kenapa ini ada
Barang keluar tanpa dibayar adalah uang perusahaan yang dipinjamkan. Batas kredit membatasi kerugian bila pelanggan gagal bayar.

## Sebelum mulai
Batas kredit 5.000.000; piutang berjalan nol; alur persetujuan penjualan aktif.

| Piutang berjalan | Pesanan baru | Total | Harus |
| --- | --- | --- | --- |
| 0 | 4.999.999 | 4.999.999 | lolos |
| 0 | 5.000.000 | 5.000.000 | catat: lolos atau tertahan |
| 0 | 5.000.001 | 5.000.001 | tersimpan, perlu persetujuan tambahan |
| 4.000.000 | 1.500.000 | 5.500.000 | perlu persetujuan tambahan |

## Kalau tidak ideal
- Pelanggan tanpa batas: **Harus** tidak diperiksa.
- Dua pesanan 3.000.000 dibuat sebelum satu pun difakturkan: **Idealnya** pesanan kedua memperhitungkan pesanan pertama yang belum ditagih. Catat hasilnya.
- Batas diturunkan setelah pesanan disetujui: catat apakah pengiriman ikut ditahan.
- Pembuat pesanan menyetujui sendiri: **Idealnya** ditolak (nyalakan pemisahan tugas).

## Lulus kalau
Kamu bisa menjelaskan kapan tepatnya pesanan tertahan dan siapa yang bisa melepas.
