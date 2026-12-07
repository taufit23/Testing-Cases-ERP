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
- **Harus:** bawaan ketersediaan dihitung dari pesanan aktif (catat). Nyalakan `rental_availability_by_date` di Setup Cabang: pesanan yang rentang tanggalnya beririsan dengan sewa yang sedang berjalan ditolak, sedangkan rentang yang dimulai sesudah tanggal kembali diterima. [SW-02](../skenario-profesi/kasus-uji/sewa/SW-02-bentrok-jadwal.id.md)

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

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`rental/rental-configs` pemetaan jurnal): 1121 Piutang Usaha, 4002 Pendapatan Sewa, 2190 Utang Pajak (PPN Keluaran), 2107 Utang Jaminan Sewa Pelanggan, kas atau bank. **Periksa pemetaan dulu**; bila kas mengarah ke induk `1101`, catat.

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 1 Armada | Genset 5 kVA (aset sewa, tarif 500.000 per hari); kelompok Kursi 50 unit (tarif 5.000 per hari per kursi) | |
| 2 Pesanan | Pelanggan CV Sumber Air menyewa Genset 7 hari mulai hari ini; jaminan 1.000.000; PPN 11% | 7 x 500.000 = **3.500.000**; PPN 385.000; total 3.885.000 |
| 3 Tagih dan bayar | Faktur sewa 3.885.000 dibayar penuh; jaminan 1.000.000 diterima terpisah | Jaminan **bukan pendapatan**: utang 2107 |
| 4 Kembali | Kembali **terlambat 2 hari** dengan lecet; kerusakan 300.000; denda keterlambatan diset 50% tarif harian per hari | Denda 2 x 250.000 = 500.000 |
| 5 Bentrok | Pesan Genset yang sama untuk hari ke-3 sampai ke-5 (beririsan) lalu untuk mulai hari ke-9 (setelah kembali) | Yang pertama ditolak (bila `rental_availability_by_date` menyala), yang kedua diterima |

### Jurnal yang harus terbentuk
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Faktur sewa | 1121: 3.885.000 | 4002: 3.500.000; 2190: 385.000 |
| Pembayaran faktur | Bank: 3.885.000 | 1121: 3.885.000 |
| Terima jaminan | Bank: 1.000.000 | 2107: 1.000.000 |
| Pengembalian: jaminan dipakai | 2107: 1.000.000 | Pendapatan kerusakan 300.000 (dan denda 500.000 bila dibukukan); kas/bank refund sisanya |

Jaminan kembali: bila hanya kerusakan dipotong, **1.000.000 - 300.000 = 700.000** (bab 24); bila denda 500.000 juga dipotong, **200.000**. Pilih satu skenario sesuai pengaturan dan catat. Setelah selesai, saldo 2107 untuk pelanggan = 0.

### Cek silang
`reports/rental-deposits` = saldo akun 2107 (bab 24); `reports/rental-damages` memuat 300.000; `reports/rental-utilization` Genset 7 hari terpakai.
