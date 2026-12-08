# Bab 10. Intan di meja kasir

## Cerita
Toko buka pukul delapan. Antrean datang, internet sempat mati, seorang pelanggan minta uang kembali.

## Target
- [ ] Uang laci cocok.
- [ ] Tetap berjualan saat jaringan putus.
- [ ] Pembatalan selalu berizin dan berjejak.

## Langkah

### 1. Wizard mulai berjualan (**BARU**)
- **Kerjakan:** `pos/pos-setup`: kasir sederhana, impor dari aplikasi kasir lain. Lalu `pos/pos-configs`.
- **Harus:** bisa menjual dalam beberapa menit tanpa membaca manual.

### 2. Perangkat (**BARU**)
- **Kerjakan:** `pos/pos-devices`, `pos/customer-display`: printer USB, Bluetooth, atau serial; laci; pemindai.
- **Harus:** pindai barcode masuk tanpa fokus di kolom; antrean cetak terlihat bila printer mati.

### 3. Buka sesi
- **Kerjakan:** `pos/cash-sessions` modal 200.000.
- **Harus:** gudang terkunci dijelaskan di formulir.

### 4. Berjualan
- **Kerjakan:** `pos/pos-transactions`: tunai, QRIS, campur; member dengan kartu (**BARU**); diskon kode; promo bertumpuk (**BARU**); produk jasa tanpa stok.
- **Harus:** stok turun; poin atau cashback benar. [KS-04](../skenario-profesi/kasus-uji/kasir/KS-04-bayar-campur-dan-gateway.id.md) [KS-05](../skenario-profesi/kasus-uji/kasir/KS-05-promo-bertumpuk.id.md)

### 5. Struk
- **Kerjakan:** cetak; kirim struk digital lewat QR, WhatsApp, email (**BARU**) di `pos/receipt-deliveries`; isi penilaian, lihat `pos/receipt-feedback`.
- **Harus:** tautan hanya menampilkan struk itu; bisa dicabut. [AM-11](../skenario-profesi/kasus-uji/keamanan/AM-11-tautan-publik.id.md)

### 6. Kas masuk keluar dan setoran
- **Kerjakan:** keluar 20.000; `client-master/cashier-deposits`.

### 7. Void dan refund (**BARU**: persetujuan supervisor)
- **Harus:** kasir tidak bisa sendiri; atasan tidak bisa menyetujui tindakannya sendiri. [KS-02](../skenario-profesi/kasus-uji/kasir/KS-02-void-dan-refund.id.md)

### 8. Internet mati
- **Kerjakan:** nyalakan mode offline; jual 3 transaksi; muat ulang; sambungkan.
- **Harus:** terkirim sekali. [KS-03](../skenario-profesi/kasus-uji/kasir/KS-03-offline-lalu-tersambung.id.md)

### 9. Dua kasir, satu barang
- **Harus:** stok tidak pernah minus. [KS-06](../skenario-profesi/kasus-uji/kasir/KS-06-dua-kasir-satu-barang.id.md)

### 10. Tutup sesi
- **Data:** 200.000 + tunai 350.000 - keluar 20.000 - setor 300.000 = 230.000. Hitung 225.000.
- **Harus:** selisih -5.000 bernama. [KS-01](../skenario-profesi/kasus-uji/kasir/KS-01-satu-shift-hitung-uang.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Ambil kas melebihi isi laci | ditolak |
| Jual setelah sesi ditutup | ditolak |
| Dua sesi untuk satu mesin | ditolak |
| Kode promo habis kuota | ditolak |
| Kasir membuka laporan keuntungan | ditolak |

## Sapu halaman
`dashboard/pos`, `reports/pos-daily-closing`, `reports/pos-sales-summary`, `reports/pos-sales-by-store`, `reports/pos-sales-by-time`, `reports/pos-product-performance`, `reports/pos-cashier-performance`, `reports/pos-cash-movements`, `reports/pos-cash-variance`, `reports/pos-payment-reconciliation`, `reports/pos-tax`, `reports/pos-void-refund-audit`, `reports/pos-void-review`, `reports/pos-override-audit`, `reports/pos-event-audit`, `reports/held-orders`, `reports/basket-kpis`, `reports/day-book`, `reports/cashier-deposits`.

## Bukti selesai
Penjualan = uang laci + nontunai + setoran, dan jurnal penjualannya ada.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`pos/pos-configs` pemetaan jurnal kasir): kas kasir, 1427 Kliring Pembayaran Online (QRIS), 4001 Penjualan, 2190 Utang Pajak (PPN Keluaran), 5010 Beban Pokok Penjualan, 1410 Persediaan Barang Dagang, 5541 Selisih Kas (Lebih/Kurang), 2113 Utang Deposit Kasir. **Periksa pemetaan dulu**; bila akun kas kasir memakai `1101 Kas dan Setara Kas` (induk) catat sebagai temuan. Angka memakai harga eceran yang **sudah termasuk PPN 11%** (atur di `pos/pos-configs`); bila harga belum termasuk pajak, tambahkan 11% dan hitung ulang kolom jurnal.

### Satu shift Intan (ikuti persis agar kunci jawaban bab 24 cocok)
| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 3 Buka sesi | Modal awal 200.000 | |
| 4 Penjualan tunai | Air mineral 20 botol @2.500 = 50.000; Keripik 25 bungkus @8.000 = 200.000; Jasa pasang 0,5 jam @200.000 = 100.000 | **350.000** tunai |
| 4 Penjualan QRIS | Air mineral 60 botol @2.500 | **150.000** QRIS |
| 4 Member | Satu transaksi atas nama member Silver (bab 3) | Poin atau cashback sesuai aturan yang diisi di bab 3 |
| 6 Kas keluar | Beli es batu | 20.000 |
| 6 Setoran | Setor ke pemilik | 300.000 |
| 10 Tutup | Uang di laci dihitung 225.000 | Seharusnya 200.000 + 350.000 - 20.000 - 300.000 = **230.000**; selisih **-5.000** |

### Jurnal yang harus terbentuk (saat sesi ditutup atau per transaksi sesuai mode)
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Penjualan 500.000 (tunai 350.000 + QRIS 150.000), dasar 450.450 + PPN 49.550 | Kas kasir 350.000; 1427: 150.000 | 4001: 450.450; 2190: 49.550 |
| Harga pokok: air 80 x 2.000 + keripik 25 x 1.920 = 208.000 (jasa tanpa stok) | 5010: 208.000 | 1410: 208.000 |
| Kas keluar 20.000 | Beban sesuai alasan (mis. 5322 Beban Umum dan Administrasi) | Kas kasir |
| Setoran 300.000 | Bank atau kas besar | Kas kasir |
| Selisih -5.000 | 5541 Selisih Kas: 5.000 | Kas kasir: 5.000 |

### Cek silang
`reports/pos-daily-closing`: penjualan 500.000 = tunai 350.000 + nontunai 150.000; laci seharusnya 230.000; selisih -5.000. Stok air turun 80, keripik turun 25. Pada langkah 8, tiga transaksi offline senilai bebas masuk **sekali** (ID transaksi unik).
