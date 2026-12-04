# Bab 6. Bimo menjaga gudang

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
| Dua pesanan memperebutkan stok sama | catat: tidak ada reservasi [SK-11](../skenario-profesi/kasus-uji/stok/SK-11-pemenuhan-pesanan-ramai.id.md) |

## Sapu halaman
`inventory/stock-history`, `dashboard/inventory`, `reports/stock-card`, `reports/stock-summary`, `reports/stock-movement-summary`, `reports/stock-aging`, `reports/abc-analysis`, `reports/stock-integrity`, `reports/stock-take-variance`, `reports/inventory-reconciliation`, `reports/reorder-suggestions`, `reports/consignment-status`, `reports/quality-defects`, `reports/quality-pass-rate`, `reports/controlled-drug-mutation`, `reports/prescription-sales` (dua terakhir hanya untuk usaha obat).

## Bukti selesai
`reports/stock-integrity` bersih dan `reports/inventory-reconciliation` selisih nol.
