# Bab 8. Fajar menjual ke Toko Berkah

## Cerita
Toko Berkah minta penawaran 20 dus air dan 200 bungkus keripik. Mereka juga ingin bisa melihat tagihan sendiri.

## Target
- [ ] Penawaran sampai lunas tanpa ketik ulang.
- [ ] Batas kredit bekerja.
- [ ] Portal hanya menampilkan milik sendiri.

## Langkah

### 1. Aturan dan pemetaan jurnal
- **Kerjakan:** `sales/sales-configs`, `sales/sales-journal-configuration`.

### 2. Penawaran
- **Kerjakan:** `sales/quotations`. 20 dus x 57.500 + 200 x 8.000 = 2.750.000; PPN 302.500; total 3.052.500.
- **Harus:** setelah disetujui menunggu jawaban pelanggan (perbaikan **BARU**). Formulir minta penawaran publik (`public/quotations/request`) tidak galat untuk pemohon baru. [JL-01](../skenario-profesi/kasus-uji/jual/JL-01-penawaran-jadi-pesanan.id.md)

### 3. Pesanan dan batas kredit
- **Kerjakan:** `sales/sales-orders`; lalu pesanan kedua sampai total melewati 5.000.000.
- **Harus:** tertahan untuk persetujuan. [JL-05](../skenario-profesi/kasus-uji/jual/JL-05-batas-kredit.id.md)

### 4. Kirim bertahap
- **Kerjakan:** `sales/sales-deliveries` 60% dulu.
- **Harus:** sisa terlihat di `reports/open-sales-orders`. [JL-02](../skenario-profesi/kasus-uji/jual/JL-02-kirim-bertahap.id.md)

### 5. Dikirim langsung pemasok (**BARU**)
- **Kerjakan:** `sales/dropships` untuk satu baris.
- **Harus:** stok gudang tidak bergerak. [JL-07](../skenario-profesi/kasus-uji/jual/JL-07-dropship.id.md)

### 6. Faktur dan bayar
- **Kerjakan:** `sales/sales-invoices`, `sales/sales-payment-bills` dua kali; satu lewat tautan bayar (`finance/online-payments`).
- **Harus:** status sebagian lalu lunas; faktur total nol tidak bisa diajukan. [JL-03](../skenario-profesi/kasus-uji/jual/JL-03-faktur-dan-pajak.id.md) [JL-04](../skenario-profesi/kasus-uji/jual/JL-04-bayar-sebagian-dan-lunas.id.md)

### 7. Retur
- **Kerjakan:** `sales/sales-returns` 5 bungkus.
- **Harus:** nilai retur memuat PPN dengan benar (perbaikan **BARU**). [JL-06](../skenario-profesi/kasus-uji/jual/JL-06-retur-penjualan.id.md)

### 8. Valuta asing
- **Kerjakan:** faktur 100 USD, kurs berubah saat dibayar. [JL-11](../skenario-profesi/kasus-uji/jual/JL-11-valuta-asing.id.md)

### 9. Portal pelanggan dan pemasok (**BARU**)
- **Kerjakan:** `client-master/portal-accounts`, `client-master/portal-settings`; dari jendela lain `portal/login` lalu `portal` sebagai Toko Berkah: lihat tagihan, terima penawaran, pesan ulang, ajukan retur. Sebagai pemasok: tanggapi pesanan, isi harga penawaran, kirim faktur. Tangani di `client-master/portal-requests`.
- **Harus:** hanya data sendiri; setiap permintaan sampai ke staf dengan pemberitahuan.

### 10. Komisi
- **Kerjakan:** `hrm/commission-rules`, `hrm/commissions`. [JL-12](../skenario-profesi/kasus-uji/jual/JL-12-komisi-sales.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Terima bayaran lebih dari tagihan | ditolak (uang muka belum didukung) |
| Pelanggan portal mengubah alamat ke tagihan pelanggan lain | tidak ditemukan |
| Tanggal sepakat sebelum tanggal penawaran | ditolak |
| Retur dua kali melebihi kiriman | ditolak |
| Dobel klik konversi penawaran | satu pesanan |

## Sapu halaman
`dashboard/sales`, `reports/sales-analysis`, `reports/gross-margin`, `reports/discount-analysis`, `reports/promo-effectiveness`, `reports/quotation-conversion`, `reports/salesperson-performance`, `reports/sales-target-realization`, `reports/sales-return-analysis`, `reports/customer-ledger`, `reports/ar-aging`, `reports/delivery-performance`, `reports/commission-payouts`, `reports/cashback-liability`.

## Bukti selesai
Saldo Toko Berkah di aplikasi sama dengan yang terlihat di portalnya.
