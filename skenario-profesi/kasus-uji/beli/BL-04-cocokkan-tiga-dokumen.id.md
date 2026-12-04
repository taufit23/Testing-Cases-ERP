# BL-04 Cocokkan pesanan, penerimaan, dan faktur

**Peran:** staf utang · **Sumbu:** logika, akurasi · **Teknik:** tabel keputusan

## Kenapa ini ada
Inilah pagar utama terhadap tagihan palsu: yang dibayar harus pernah dipesan **dan** pernah diterima.

## Sebelum mulai
Pesan 100 @29.000, terima 90. Pengaturan pencocokan faktur dinyalakan di `purchasing/purchase-configs`.

| Faktur | Idealnya |
| --- | --- |
| 90 @29.000 | lolos |
| 100 @29.000 | ditahan: lebih dari yang diterima |
| 90 @30.000 | ditahan: harga beda |
| 90 @28.000 | lolos atau diperingatkan, menurut toleransi |
| 90 @29.001 | menurut toleransi |

Catat untuk tiap baris: lolos, diperingatkan, atau ditolak.

## Kalau tidak ideal
- Faktur datang sebelum barang: **Idealnya** disimpan tertahan sampai penerimaan ada.
- Faktur pemasok sama dimasukkan dua kali: **Harus** muncul di `reports/duplicate-invoices`; **Idealnya** dicegah saat disimpan.

## Lulus kalau
Tidak ada cara membayar 100 untuk barang 90 tanpa persetujuan yang tercatat.
