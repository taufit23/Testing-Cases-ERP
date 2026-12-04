# Staf kas dan bank

> Seperti bendahara arisan: tiap lembar punya tujuan.

**Bagian tubuh:** Darah dan ingatan: uang mengalir, dan setiap aliran diingat.

## Siapa lu
Mencatat terima, keluar, rekonsiliasi.

**Yang menilai lu:** Manajer keuangan.

**Serah terima:** Menerima perintah bayar; menyerahkan bukti.

**Irama kerja:** Harian: mutasi.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Semua mutasi punya pasangan | uang tak dikenal | Ada | `finance/bank-reconciliations`<br>`finance/bank-statement-imports`<br>`finance/bank-rules` | [AK-05](../../kasus-uji/akuntansi/AK-05-rekonsiliasi-bank.id.md) |
| 2 | Pengeluaran operasional tercatat | uang keluar kecil rawan | Ada | `expense/expenses` | - |
| 3 | Pembayaran online dicairkan benar | potongan penyedia | Ada | `finance/payment-settlements`<br>`reports/gateway-reconciliation` | [KS-04](../../kasus-uji/kasir/KS-04-bayar-campur-dan-gateway.id.md) |
| 4 | Dana kas kecil dengan batas dan isi ulang | praktik umum | Belum | - | - |

## Godaan dan risiko
Memakai kas dulu, ganti belakangan. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Saldo buku sama dengan bank setelah pos terbuka.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
