# Bab 6. Bayu menjaga gudang

## Cerita
Barang sudah masuk. Sekarang ia berpindah, rusak, hilang, dititipkan, dan harus tetap terhitung.

## Target
- [ ] Stok sistem sama dengan fisik.
- [ ] Barang belum lulus periksa tidak bisa keluar.
- [ ] Setiap selisih punya nama dan sebab.

## Langkah

### 1. Pindah antar gudang
- **Kerjakan:** `inventory/stock-transfers` 5 dus Pusat ke Toko; kirim, terima 4 dulu. `inventory/warehouse-supply-sources`.
- **Harus:** barang di jalan terlihat di `reports/transfers-in-transit`; total perusahaan tetap. [SK-04](../skenario-profesi/kasus-uji/stok/SK-04-transfer-dalam-perjalanan.id.md)

### 2. Penyesuaian
- **Kerjakan:** `inventory/stock-adjustment-reasons`, `inventory/stock-adjustments` (pecah 4 botol).
- **Harus:** stok berubah setelah disetujui; terjurnal ke beban susut. [SK-06](../skenario-profesi/kasus-uji/stok/SK-06-penyesuaian-dan-persetujuan.id.md)

### 3. Opname
- **Kerjakan:** `inventory/stock-takes`, sambil kasir menjual.
- **Harus:** satu gudang satu opname aktif; item belum dihitung harus diputuskan (**BARU**). [SK-05](../skenario-profesi/kasus-uji/stok/SK-05-opname-sambil-berjualan.id.md)

### 4. Lot, kedaluwarsa, nomor seri
- **Kerjakan:** `inventory/stock-lots`, `inventory/stock-serials`.
- **Harus:** `reports/expiring-stock`, `reports/lot-trace` benar. [SK-07](../skenario-profesi/kasus-uji/stok/SK-07-lot-dan-kedaluwarsa.id.md) [SK-08](../skenario-profesi/kasus-uji/stok/SK-08-nomor-seri.id.md)

### 5. Pemeriksaan mutu dan karantina (**BARU**)
- **Kerjakan:** `inventory/quality-configs`, `inventory/quality-templates`, `inventory/quality-inspections`, `inventory/non-conformance-reports`.
- **Harus:** barang karantina tidak bisa dijual atau dipindah; parameter kritis gagal tidak bisa diluluskan. [PR-03](../skenario-profesi/kasus-uji/produksi/PR-03-mutu-dan-karantina.id.md)

### 6. Konsinyasi
- **Kerjakan:** terima titipan, jual sebagian, `inventory/consignment-settlements`.
- **Harus:** utang timbul hanya untuk yang terjual. [SK-09](../skenario-profesi/kasus-uji/stok/SK-09-konsinyasi.id.md)

### 7. Stok penyangga
- **Kerjakan:** `inventory/buffer-stock`, `inventory/buffer-stock/bulk-edit`.

### 8. Harga pokok dan penilaian
- **Kerjakan:** hitung tangan satu barang menurut metodenya; `inventory/valuation/retail-method`, `inventory/valuation/close-purchase-variance`.
- **Harus:** angka sama dengan `reports/stock-valuation`. [SK-02](../skenario-profesi/kasus-uji/stok/SK-02-metode-harga-pokok.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Keluarkan lebih dari stok dari tiap pintu | semua ditolak [SK-03](../skenario-profesi/kasus-uji/stok/SK-03-stok-tidak-boleh-minus.id.md) |
| Opname kedua di gudang sama | ditolak |
| Terima transfer lebih dari dikirim | minta konfirmasi tegas atau ditolak |
| Dua perangkat mengambil barang terakhir bersamaan | hanya satu berhasil |
| Dua pesanan memperebutkan stok sama | bawaan: tidak ada reservasi (catat). Nyalakan `stock_reservation_enabled` di Setup Cabang: pesanan kedua yang melebihi stok tersisa ditolak (`stock_reservation_shortage_policy` = block) atau diperingatkan (warn) [SK-11](../skenario-profesi/kasus-uji/stok/SK-11-pemenuhan-pesanan-ramai.id.md) |

## Sapu halaman
`inventory/stock-history`, `dashboard/inventory`, `reports/stock-card`, `reports/stock-summary`, `reports/stock-movement-summary`, `reports/stock-aging`, `reports/abc-analysis`, `reports/stock-integrity`, `reports/stock-take-variance`, `reports/inventory-reconciliation`, `reports/reorder-suggestions`, `reports/consignment-status`, `reports/quality-defects`, `reports/quality-pass-rate`, `reports/controlled-drug-mutation`, `reports/prescription-sales` (dua terakhir hanya untuk usaha obat).

## Bukti selesai
`reports/stock-integrity` bersih dan `reports/inventory-reconciliation` selisih nol.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (periksa di `inventory/inventory-configs` dan pemetaan jurnal persediaan): 1410 Persediaan Barang Dagang, 1415 Persediaan Dalam Perjalanan, 5911 Kerugian Persediaan, 4502 Pendapatan Selisih Persediaan. Stok awal toko diasumsikan hasil bab 3 (Air mineral di Gudang Pusat) ditambah bab 5.

| Langkah | Isi | Hasil dan jurnal |
| --- | --- | --- |
| 1 Pindah | Air mineral 5 dus (= 120 botol) Pusat ke Toko; kirim 120, terima 96 (4 dus) dulu | Di perjalanan 24 botol senilai 24 x 2.000 = 48.000 (Dr 1415 / Cr 1410 saat kirim; saat terima Dr 1410 / Cr 1415). Setelah sisa diterima, 1415 bersaldo 0 |
| 2 Penyesuaian | Pecah 4 botol (selisih -4) alasan "Pecah" | Dr 5911 Kerugian Persediaan 8.000 / Cr 1410 8.000 setelah disetujui |
| 3 Opname | Gudang Toko, hitung air mineral fisik 4 botol kurang dari sistem | Selisih -4 botol = -8.000, jurnal seperti penyesuaian |
| 4 Lot | Obat batuk lot OB-001 kedaluwarsa 3 bulan lagi (30 botol) dan lot OB-002 kedaluwarsa bulan lalu (10 botol) | `reports/expiring-stock` menandai OB-002 sudah lewat |
| 5 Mutu | Templat periksa "Singkong masuk": parameter berat bersih, kadar air (kritis, maks 14%) | Penerimaan singkong kadar air 16% gagal; barang karantina, tidak bisa dijual atau dipindah |
| 6 Konsinyasi | Titipan 50 bungkus keripik dari mitra; terjual 20 | Utang hanya atas 20 terjual (20 x harga titip) |
| 7 Penyangga | Air mineral minimum 100, maksimum 480 botol | Muncul usulan saat stok di bawah 100 |
| 8 Harga pokok | Hitung tangan harga pokok air mineral dari pembelian bab 5 (2.000) menurut metode barang (rata-rata atau FIFO) | Sama dengan `reports/stock-valuation` |

Catatan akun: **selisih lebih** pada penyesuaian atau opname masuk ke **4502 Pendapatan Selisih Persediaan**; hanya penyesuaian dengan alasan "Stok Awal" (`initial_stock`) yang dilawankan ke 3103 Ekuitas Saldo Awal.

### Cek silang
`reports/stock-valuation` total = saldo akun 1410 + 1415 (tidak ada barang di jalan bila semua sudah diterima). `reports/inventory-reconciliation` selisih 0.
