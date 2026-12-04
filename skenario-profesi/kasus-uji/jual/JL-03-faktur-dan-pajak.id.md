# JL-03 Faktur, pajak keluaran, dan piutang

**Peran:** admin penjualan, akuntan · **Sumbu:** akurasi · **Teknik:** alur

## Cerita
Barang sudah sampai, waktunya menagih.

## Kenapa ini ada
Faktur adalah saat uang menjadi hak perusahaan. Dari sini lahir pendapatan, PPN keluaran, dan piutang.

## Sebelum mulai
JL-02 selesai. Termin pelanggan 30 hari.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `sales/sales-invoices` dari pesanan | Harus: nilai 4.440.000; subtotal tidak bisa diubah |
| 2 | Setujui | Harus: jurnal terbentuk atau tertahan sesuai mode |
| 3 | `reports/ar-aging` | Harus: 4.440.000 belum jatuh tempo |
| 4 | `reports/vat-detail` | Harus: PPN keluaran 440.000 |
| 5 | Cetak PDF | Harus: memakai kop dari pengaturan, angka sama |

## Cocokkan angka
Debit piutang 4.440.000; kredit pendapatan 4.000.000; kredit PPN keluaran 440.000.

## Kalau tidak ideal
- Faktur kedua melebihi nilai pesanan: **Harus** ditolak.
- Diskon melebihi subtotal atau total nol: **Harus** ditolak.
- Alur cabang mewajibkan kirim dulu, faktur dibuat sebelum kirim: **Harus** ditolak.
- Mode jurnal manual dan lupa mengekspor: **Harus** laporan keuangan memberi peringatan dokumen belum berjurnal.

## Lulus kalau
Piutang, pendapatan, dan PPN sama di faktur, umur piutang, laporan pajak, dan buku besar.
