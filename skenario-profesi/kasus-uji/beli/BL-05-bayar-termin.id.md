# BL-05 Membayar pemasok dua termin

**Peran:** keuangan · **Sumbu:** akurasi, peran · **Teknik:** alur

## Sebelum mulai
Faktur 5.800.000 + PPN 638.000 = 6.438.000.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | `purchasing/purchase-payment-bills`: pecah 3.000.000 dan 3.438.000 | jumlah pecahan sama dengan tagihan |
| 2 | Pecah 3.000.000 dan 3.000.000 | ditolak |
| 3 | Bayar sebelum disetujui | ditolak |
| 4 | Setujui, bayar termin 1 | utang sisa 3.438.000 |
| 5 | Ubah termin 1 | ditolak |
| 6 | Bayar termin 2 | utang nol |

## Cocokkan angka
Debit utang 6.438.000; kredit bank 6.438.000.

## Kalau tidak ideal
- Pembuat tagihan juga yang melepas transfer: **Harus** ditolak untuk transfer bank keluar.
- Nomor rekening pemasok diganti tepat sebelum bayar: **Idealnya** perubahan rekening butuh persetujuan dan tercatat. Ini modus penipuan umum.

## Lulus kalau
Kartu utang pemasok nol dan dua pengeluaran muncul di rekonsiliasi bank.
