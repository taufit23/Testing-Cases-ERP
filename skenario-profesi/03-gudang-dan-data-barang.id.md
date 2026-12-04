# 03. Kepala gudang dan pengelola data barang

**Kamu adalah** penjaga barang. **Yang dikejar:** angka di sistem sama dengan isi rak, barang tidak habis tanpa terduga, dan tiap perubahan stok punya alasan.

**Bekal:** berkas 02 selesai.

## T1. Barang punya identitas

- **Apa:** produk adalah induk, SKU adalah varian yang benar-benar disimpan dan dijual.
- **Kenapa:** kasir, pembelian, dan stok mengenali barang dari SKU dan barcode.
- **Akibat:** SKU yang salah satuan membuat semua stok dan harga ikut salah.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/product-categories`, `client-master/product-units` | Kategori Sembako; satuan pcs dan dus (isi 24) | Konversi dipakai saat beli per dus |
| `client-master/warehouses` | Gudang Pusat dan Gudang Toko | Bisa dipilih di dokumen stok |
| `client-master/products`, `client-master/product-skus` | Buat "Air Mineral 600ml" dengan barcode | Muncul di pencarian SKU |
| `client-master/products/create-bulk`, `client-master/products/import` | Tambah 5 barang massal; impor 20 dari Excel | Baris salah ditunjuk, yang benar masuk |
| `client-master/products/bulk-images`, `client-master/products/suggest-images`, `client-master/products/print-labels` | Pasang gambar, cetak label | Label terbaca pemindai |
| `client-master/price-lists`, `client-master/taxes` | Harga eceran; pajak keluaran | Dipakai POS dan penjualan |
| `client-master/product-recipes`, `client-master/product-modifiers`, `client-master/product-modifier-groups` | Resep "Es Kopi" dan pilihan gula | Dipakai restoran |

## T2. Stok awal benar

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `inventory/config` | Pilih metode nilai stok; wajibkan persetujuan penyesuaian | Menentukan harga pokok |
| `inventory/stock-adjustment-reasons`, `inventory/stock-adjustments` | Masukkan stok awal 100 pcs | Stok naik hanya setelah final |
| `client-master/inventory`, `inventory/stock-history` | Telusuri | Pergerakan tercatat dengan alasan |
| `reports/stock-summary`, `reports/stock-valuation`, `reports/stock-card` | Cocokkan 100 pcs dan nilainya | Ketiganya sepakat |

## T3. Barang dipindah dan dihitung

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `inventory/stock-transfers` | Kirim 30 pcs ke Gudang Toko, terima 29 | 1 pcs terlihat sebagai selisih atau masih di jalan |
| `reports/transfers-in-transit`, `reports/stock-movement-summary` | Periksa sebelum dan sesudah diterima | Barang di jalan tidak terhitung ganda |
| `inventory/stock-takes`, `reports/stock-take-variance` | Hitung fisik, sengaja kurang 2 | Selisih tampil lalu stok disesuaikan |
| `inventory/warehouse-supply-sources` | Gudang Toko dipasok Gudang Pusat | Dipakai saran pengisian ulang |

## T4. Tidak kehabisan dan tidak menumpuk

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `inventory/buffer-stock`, `inventory/buffer-stock/bulk-edit` | Batas minimum 50 | Barang di bawah batas ditandai |
| `client-master/product-skus/low-stock`, `reports/reorder-suggestions`, `dashboard/inventory` | Periksa | Daftarnya konsisten |
| `reports/stock-aging`, `reports/abc-analysis`, `reports/expiring-stock` | Cari barang lambat dan hampir kedaluwarsa | Sesuai data lot |

## T5. Barang yang perlu dilacak satu per satu

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `inventory/stock-lots`, `inventory/stock-serials`, `reports/lot-trace` | Terima barang berlot, jual sebagian, telusuri | Terlihat ke mana lot itu pergi |
| `reports/controlled-drug-mutation`, `reports/prescription-sales` | Untuk usaha farmasi | Mutasi obat terkontrol lengkap |
| `inventory/consignment-settlements`, `reports/consignment-status` | Barang titipan terjual lalu dibayar | Utang timbul hanya untuk yang terjual |

## T6. Nilai persediaan bisa dipercaya

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `inventory/valuation/retail-method`, `inventory/valuation/close-purchase-variance` | Hitung metode ritel; tutup selisih harga beli | Sekali saja per periode |
| `reports/inventory-reconciliation`, `reports/stock-integrity` | Bandingkan stok dengan buku besar | Tidak ada stok negatif; selisih bisa dijelaskan |

## Coba salah

1. Barcode yang sama untuk dua SKU. **Harus** ditolak.
2. Transfer 500 pcs saat stok 70. **Harus** ditolak.
3. Buka opname kedua pada gudang yang masih punya opname terbuka. **Harus** ditolak.
4. Hapus penyesuaian yang sudah final. **Harus** ditolak.
5. Selesaikan opname dengan barang belum dihitung. **Harus** diminta memilih.

## Lulus kalau

Hitung manual stok "Air Mineral" dari semua transaksimu sama persis dengan `reports/stock-card`.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Lokasi rak atau bin di dalam gudang, dan daftar ambil barang (picking) untuk petugas.
