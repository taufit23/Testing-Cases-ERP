# 16. Admin penyewaan

**Yang dikejar:** unit tidak disewakan dobel, tagihan sesuai pemakaian, unit kembali utuh.

**Bekal:** berkas 02, 07 (pelanggan).

## T1. Menyiapkan unit

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `rental/rental-configs`, `rental/assets` | Tarif, deposit, 2 genset | Ketersediaan terlihat |

## T2. Satu siklus sewa

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `rental/quotations` | Tawarkan 7 hari | Diterima lalu dikonversi sekali |
| `rental/orders`, `rental/order-items` | Aktifkan | Unit berstatus disewa |
| `rental/usage-entries` | Catat jam mesin | Dasar tagihan tambahan |
| `rental/invoices`, `rental/payment-bills` | Tagih dan terima | Piutang lunas |
| `rental/returns` | Kembali rusak | Biaya kerusakan, unit tersedia lagi |

## T3. Memantau

Buka `dashboard/rental`, `reports/rental-due-returns`, `reports/rental-utilization`, `reports/rental-deposits`, `reports/rental-damages`.

## Coba salah

1. Sewakan melebihi unit tersedia. **Harus** ditolak.
2. Konversi penawaran kedaluwarsa. **Harus** ditolak.
3. Hapus pemakaian yang sudah ditagih. **Harus** ditolak.
4. Ubah retur yang sudah disetujui. **Harus** ditolak.

## Lulus kalau

Deposit, tagihan, dan biaya kerusakan satu sewa bisa kamu jumlahkan dan cocok dengan jurnalnya.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Kalender ketersediaan per unit dan jadwal antar-jemput.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [SW-01 Sewa genset dengan deposit](kasus-uji/sewa/SW-01-siklus-sewa.id.md)
- [SW-02 Dua pelanggan, satu unit](kasus-uji/sewa/SW-02-bentrok-jadwal.id.md)
