# Bab 3. Bimo mengisi rak data

## Cerita
Sebelum menjual satu botol pun, aplikasi harus tahu: barang apa, satuan apa, harga berapa, siapa pelanggan dan pemasok, akun mana.

## Target
- [ ] 20 barang, 5 pelanggan, 3 pemasok, 3 gudang.
- [ ] Saldo awal seimbang.
- [ ] Harga benar per pelanggan.

## Data cerita

| Barang | Satuan dasar | Beli | Jual | Catatan |
| --- | --- | --- | --- | --- |
| Air mineral | botol (1 dus = 24) | 2.000 | 2.500 | stok toko |
| Singkong | kg | 5.000 | - | bahan |
| Minyak goreng | liter | 18.000 | - | bahan |
| Keripik 100 g | bungkus | - | 8.000 | hasil produksi |
| Kopi bubuk | gram | 200 | - | bahan dapur |
| Es kopi susu | porsi | - | 22.000 | menu |
| Obat batuk | botol | 12.000 | 17.000 | berlot dan kedaluwarsa |
| Genset 5 kVA | unit | 12.000.000 | sewa 500.000/hari | aset sewa |
| Laptop | unit | 9.000.000 | - | barang kantor |
| Jasa pasang | jam | - | 200.000 | jasa tanpa stok |

## Langkah

### 1. Satuan, kategori, gudang
- **Kerjakan:** `client-master/product-units`, `client-master/product-categories`, `client-master/warehouses`.
- **Harus:** satuan punya jenis barang atau waktu (**BARU**).

### 2. Barang: satu per satu, massal, dan impor
- **Kerjakan:** `client-master/products`, `client-master/product-skus`, `client-master/products/create-bulk`, `client-master/products/import` (unduh templat; ada lembar petunjuk, **BARU**), `client-master/products/bulk-images`, `client-master/products/suggest-images`, `client-master/products/print-labels`.
- **Harus:** 20 barang masuk; impor ulang tidak menggandakan; label tercetak dan bisa dipindai.

### 3. Pilihan menu dan resep
- **Kerjakan:** `client-master/product-modifier-groups`, `client-master/product-modifiers` (level pedas, tambah shot), `client-master/product-recipes` (resep es kopi: 18 g kopi, 150 ml susu, 20 g gula).
- **Harus:** pilihan tersambung ke kasir dan dapur (**BARU**).

### 4. Harga, diskon, promo, member
- **Kerjakan:** `client-master/price-lists` (eceran 2.500, grosir 2.300), `client-master/discounts`, `client-master/promotions`, `client-master/product-sku-promotions`, `client-master/member-tiers`, `client-master/cashback-rules`.
- **Harus:** harga tidak tertukar antar daftar harga (perbaikan **BARU**).

### 5. Mitra
- **Kerjakan:** `client-master/contacts`, `client-master/contact-addresses`, `client-master/contact-bank-accounts`. Toko Berkah (batas kredit 5.000.000, termin 30 hari), CV Sumber Air.
- **Harus:** satu kontak bisa pelanggan sekaligus pemasok.

### 6. Buku akun, pajak, mata uang
- **Kerjakan:** `client-master/chart-of-account-type`, `client-master/chart-of-accounts` (coba rekomendasi kode dan isian AI, **BARU**), `client-master/taxes` (11%), `client-master/currencies`, `client-master/exchange-rates` (USD 16.000).
- **Harus:** pakai templat akun tidak galat; saran AI hanya mengisi, tidak menyimpan sendiri.

### 7. Cara bayar dan saluran
- **Kerjakan:** `client-master/payment-methods`, `client-master/payment-routes`, `client-master/sales-channels`, `client-master/order-types`, `client-master/charge-types`, `client-master/cash-registers`, `client-master/cash-denominations`, `finance/bank-accounts`.
- **Harus:** akun pendapatan per saluran terlihat di barisnya.

### 8. Saldo awal
- **Kerjakan:** `client-master/fiscal-year`, `client-master/accounting-period`, `client-master/chart-of-accounts-balances`: kas 5.000.000; bank 20.000.000; persediaan 15.000.000; piutang 4.000.000; utang 9.000.000; modal 35.000.000.
- **Harus:** total aset 44.000.000 sama dengan utang plus modal. Saldo awal tidak bisa diisi dua kali (**BARU**). [AK-01](../skenario-profesi/kasus-uji/akuntansi/AK-01-saldo-awal.id.md)

### 9. Organisasi akuntansi
- **Kerjakan:** `client-master/business-units`, `finance/cost-centers`, `client-master/statuses`.

## Coba salah
| Coba | Harus |
| --- | --- |
| Dua SKU kode sama | ditolak |
| Konversi satuan 0 | ditolak |
| Hapus satuan, pajak, akun yang terpakai | ditolak, disebut pemakainya (**BARU**) |
| Unggah gambar 50 MB atau berkas `.exe` | ditolak sebelum diunggah (**BARU**) |
| Impor dengan satu baris rusak | baris disebut; jelas nasib baris lain |
| Harga jual di bawah beli | diperingatkan atau tercatat |

## Sapu halaman
| Halaman | Periksa |
| --- | --- |
| `client-master/product-skus/low-stock` | muncul setelah ada stok minimum |
| `client-master/inventory`, `inventory/config` | metode harga pokok dan sakelar stok minus |
| `client-master/expense-categories`, `client-master/expenses`, `expense/expense-categories` | kategori biaya konsisten di dua jalan masuk |
| `client-master/legal-document-types`, `client-master/supplier-compliance` | izin pemasok dan masa berlakunya |
| `client-master/portal-accounts`, `client-master/portal-settings` | dipakai di bab 8 |

## Bukti selesai
`reports/trial-balance` seimbang sebelum ada transaksi apa pun, dan pencarian "air" menemukan satu barang saja.
