# Bab 8. Farhan menjual ke Toko Makmur

## Cerita
Toko Makmur minta penawaran 20 dus air dan 200 bungkus keripik. Mereka juga ingin bisa melihat tagihan sendiri.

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
- **Kerjakan:** `client-master/portal-accounts`, `client-master/portal-settings`; dari jendela lain `portal/login` lalu `portal` sebagai Toko Makmur: lihat tagihan, terima penawaran, pesan ulang, ajukan retur. Sebagai pemasok: tanggapi pesanan, isi harga penawaran, kirim faktur. Tangani di `client-master/portal-requests`.
- **Harus:** hanya data sendiri; setiap permintaan sampai ke staf dengan pemberitahuan.

### 10. Komisi
- **Kerjakan:** `hrm/commission-rules`, `hrm/commissions`. [JL-12](../skenario-profesi/kasus-uji/jual/JL-12-komisi-sales.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Terima bayaran lebih dari tagihan | bawaan ditolak (`overpayment_policy` = reject); bila diubah ke "uang muka", kelebihan tercatat sebagai uang muka pelanggan di `finance/party-advances` |
| Pelanggan portal mengubah alamat ke tagihan pelanggan lain | tidak ditemukan |
| Tanggal sepakat sebelum tanggal penawaran | ditolak |
| Retur dua kali melebihi kiriman | ditolak |
| Dobel klik konversi penawaran | satu pesanan |

## Sapu halaman
`dashboard/sales`, `reports/sales-analysis`, `reports/gross-margin`, `reports/discount-analysis`, `reports/promo-effectiveness`, `reports/quotation-conversion`, `reports/salesperson-performance`, `reports/sales-target-realization`, `reports/sales-return-analysis`, `reports/customer-ledger`, `reports/ar-aging`, `reports/delivery-performance`, `reports/commission-payouts`, `reports/cashback-liability`.

## Bukti selesai
Saldo Toko Makmur di aplikasi sama dengan yang terlihat di portalnya.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`sales/sales-journal-configuration`): 1121 Piutang Usaha, 4001 Penjualan, 4012 Retur Penjualan, 2190 Utang Pajak (PPN Keluaran), 5010 Beban Pokok Penjualan, 1410 Persediaan Barang Dagang, selisih kurs ke akun yang dipetakan. **Periksa pemetaan klien dulu**; bila akun kas pemetaan penjualan mengarah ke `1101 Kas dan Setara Kas` (induk), catat sebagai temuan karena bab 3 melarang akun induk.

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 2 Penawaran | Toko Makmur; Air mineral 20 dus @57.500 (harga khusus yang diketik, sengaja beda dari daftar harga Grosir 2.300 x 24 = 55.200); Keripik 200 @8.000; PPN 11% | 1.150.000 + 1.600.000 = 2.750.000; PPN 302.500; **3.052.500** |
| 3 Batas kredit | Pesanan kedua 2.500.000 | 3.052.500 + 2.500.000 melewati batas 5.000.000: tertahan persetujuan |
| 4 Kirim | Pengiriman 1: 12 dus air + 120 bungkus (60%); pengiriman 2: sisanya | Dr 5010 / Cr 1410 sebesar harga pokok: air 480 x 2.000 = 960.000 + keripik 200 x 1.920 = 384.000 = **1.344.000** untuk seluruh pesanan |
| 6 Faktur | Faktur penuh atas yang terkirim | Dr 1121: 3.052.500; Cr 4001: 2.750.000; Cr 2190: 302.500 |
| 6 Bayar | Bayar 1: 1.526.250 tunai/transfer; Bayar 2 lewat tautan bayar: 1.526.250 | Dr 1103 Bank (atau kas); Cr 1121. Status sebagian lalu lunas |
| 7 Retur | 5 bungkus | 5 x 8.000 = 40.000 + PPN 4.400 = **44.400**: Dr 4012: 40.000; Dr 2190: 4.400; Cr 1121: 44.400; stok kembali Dr 1410 / Cr 5010: 9.600 |
| 8 Valuta | Faktur 100 USD kurs 16.000 (= 1.600.000); dibayar saat kurs 16.200 | Dibayar 1.620.000; selisih 20.000 ke akun keuntungan selisih kurs; piutang USD nol |

Tagihan bersih Toko Makmur setelah retur: 3.052.500 - 44.400 = **3.008.100** (bab 24). Jangan lupa: **stok keripik harus 215 sebelum langkah ini** (lihat catatan bab 7).

### Cek silang
`reports/ar-aging` Toko Makmur dan saldo piutang pelanggan = akun 1121 dikurangi saldo awal (bab 3: 4.000.000 piutang pelanggan lama). `reports/customer-ledger` sama dengan portal Toko Makmur.
