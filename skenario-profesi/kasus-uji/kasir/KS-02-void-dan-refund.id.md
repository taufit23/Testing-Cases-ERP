# KS-02 Pembatalan dan pengembalian uang

**Peran:** kasir, atasan · **Sumbu:** ketahanan, peran · **Teknik:** perpindahan status

## Kenapa ini ada
Kecurangan kasir paling umum: terima uang, lalu batalkan transaksinya.

| Coba | Harus |
| --- | --- |
| Kasir membatalkan tanpa izin | butuh atasan |
| Atasan menyetujui tindakannya sendiri | ditolak |
| Persetujuan dipakai lewat masa berlakunya | ditolak |
| Batalkan dua kali | ditolak |
| Refund 2 dari 3 barang lalu refund 2 lagi | yang kedua ditolak |
| Refund transaksi sesi kemarin | catat: uang keluar dari sesi mana |
| Setelah void | stok kembali, jurnal terbalik, cashback ditarik |

Periksa `reports/pos-void-refund-audit` dan `reports/pos-override-audit`.

## Lulus kalau
Tidak ada pembatalan tanpa jejak siapa meminta dan siapa mengizinkan.
