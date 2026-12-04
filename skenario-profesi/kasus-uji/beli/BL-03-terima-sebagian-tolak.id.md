# BL-03 Barang datang kurang dan ada yang rusak

**Peran:** gudang · **Sumbu:** akurasi, ketahanan · **Teknik:** nilai batas

## Cerita
Pesan 200, datang 180, rusak 5.

## Kenapa ini ada
Penerimaan adalah saksi fisik. Pembayaran harus bersandar padanya, bukan pada janji pemasok.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | `purchasing/purchase-receipts`: datang 180, tolak 5 | stok +175 |
| 2 | Lihat pesanan | masih terbuka, sisa 25 |
| 3 | Terima 26 | ditolak (melebihi sisa) |
| 4 | Terima 25 | pesanan tuntas |

## Cocokkan angka
Nilai masuk 200 x 29.000 = 5.800.000. Pola: debit persediaan, kredit utang belum ditagih.

## Kalau tidak ideal
- Tolak 181 dari 180: **Harus** ditolak.
- Pemasok memberi bonus 2 dus: **Idealnya** bisa diterima dengan harga nol atau toleransi lebih terima yang bisa diatur. ERPNext punya persentase toleransi.
- Penerimaan sebelum pesanan disetujui: **Harus** ditolak.

## Lulus kalau
`reports/stock-card` menunjukkan total masuk 200 dan nilainya benar.
