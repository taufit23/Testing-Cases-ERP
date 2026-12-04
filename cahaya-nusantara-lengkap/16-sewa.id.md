# Bab 16. Rudi menyewakan genset

## Cerita
Genset disewa tujuh hari dengan jaminan, kembali terlambat dua hari dan lecet.

## Target
- [ ] Unit tidak dijanjikan dua kali.
- [ ] Jaminan habis dengan benar.

## Langkah

### 1. Pengaturan dan armada
- **Kerjakan:** `rental/rental-configs`, `rental/assets` (satu unit, dan satu kelompok 50 kursi).

### 2. Penawaran dan pesanan
- **Kerjakan:** `rental/quotations`, `rental/orders`, `rental/order-items`. 500.000 x 7 = 3.500.000; jaminan 1.000.000.

### 3. Tagih dan bayar
- **Kerjakan:** `rental/invoices`, `rental/payment-bills`.
- **Harus:** jaminan tercatat sebagai utang.

### 4. Pemakaian dan kembali
- **Kerjakan:** `rental/usage-entries`, `rental/returns` dengan kerusakan 300.000. [SW-01](../skenario-profesi/kasus-uji/sewa/SW-01-siklus-sewa.id.md)

### 5. Bentrok
- **Kerjakan:** pesan unit yang sama untuk minggu depan saat sedang keluar.
- **Catat:** ketersediaan dihitung dari pesanan aktif, bukan per tanggal. [SW-02](../skenario-profesi/kasus-uji/sewa/SW-02-bentrok-jadwal.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Sewa 51 kursi dari 50 | ditolak |
| Kembalikan lebih dari disewa | ditolak |
| Hapus aset yang pernah disewa | ditolak |

## Sapu halaman
`dashboard/rental`, `reports/rental-utilization`, `reports/rental-due-returns`, `reports/rental-deposits`, `reports/rental-damages`.

## Bukti selesai
Saldo jaminan pelanggan nol dan tiap potongannya berdokumen.
