# Bab 3. Bayu mengisi rak data

## Cerita
Sebelum menjual satu botol pun, aplikasi harus tahu: akun mana, barang apa, satuan apa, harga berapa, siapa pelanggan dan pemasok. Bab ini dikerjakan **berurutan dari atas ke bawah**. Urutannya sengaja mengikuti ketergantungan data, jadi tidak ada halaman yang dikunjungi dua kali.

## Target
- [ ] 20 barang, 5 pelanggan, 3 pemasok, 3 gudang.
- [ ] Saldo awal seimbang dan masuk ke akun yang benar (lihat Peta akun).
- [ ] Harga benar per pelanggan.

## Aturan baca dokumen ini
- Satu langkah = satu halaman. Nilai yang harus diisi ditulis lengkap di tabel langkah. Bila angka tidak tertulis, jangan mengarang: catat sebagai kekurangan dokumen.
- Nama akun ditulis **kode + nama persis** seperti di daftar akun. Pilih dari daftar, jangan mengetik akun baru kecuali langkah menyuruh.
- Tanda **BARU** = fitur yang baru dibuat dan perlu perhatian ekstra.

## Peta akun (rujukan tunggal untuk seluruh paket uji)

| Peran | Kode dan nama akun | Diisi lewat |
| --- | --- | --- |
| Kas tunai toko | **1102 Kas Kecil** | Saldo awal akun (langkah 9) |
| Bank | **1103 Bank** | Rekening Bank (langkah 8), jangan lewat saldo awal akun |
| Piutang pelanggan | **1121 Piutang Usaha** | Saldo awal akun |
| Persediaan barang dagang | **1410 Persediaan Barang Dagang** | Lihat catatan persediaan di langkah 9 |
| Utang pemasok | **2102 Utang Usaha** | Saldo awal akun |
| Modal pemilik | **3101 Modal Disetor** | Saldo awal akun |
| Penampung saldo awal | **3103 Ekuitas Saldo Awal** | Otomatis oleh sistem; harus bersaldo 0 di akhir |

Akun yang **tidak boleh** dipakai untuk saldo awal: `5008 Persediaan - Awal` dan `5009 Persediaan - Akhir` (bertipe Beban, untuk metode persediaan berkala), `1101 Kas dan Setara Kas` (induk), serta semua akun penghubung sistem (`1425 Landed Cost Clearing`, `2105 GR/IR Clearing`, `1427 Kliring Pembayaran Online`).

## Data cerita

| Barang | Satuan dasar | Beli | Jual | Catatan |
| --- | --- | --- | --- | --- |
| Air mineral | botol (1 dus = 24) | 2.000 | 2.500 | stok toko |
| Singkong | kg | 5.000 | - | bahan |
| Minyak goreng | liter | 18.000 | - | bahan |
| Keripik 100 g | bungkus | - | 8.000 | hasil produksi |
| Kopi bubuk | gram | 200 | - | bahan dapur |
| Susu cair | ml | 20 | - | bahan dapur (untuk resep es kopi) |
| Gula pasir | gram | 15 | - | bahan dapur (untuk resep es kopi) |
| Es kopi susu | porsi | - | 22.000 | menu |
| Obat batuk | botol | 12.000 | 17.000 | berlot dan kedaluwarsa |
| Genset 5 kVA | unit | 12.000.000 | sewa 500.000/hari | aset sewa |
| Laptop | unit | 9.000.000 | - | barang kantor |
| Jasa pasang | jam | - | 200.000 | jasa tanpa stok |
| Plastik kemasan | pcs | 200 | - | bahan kemasan keripik (dipakai bab 7) |
| Barang uji 02 sampai 08 | pcs | 2.000 sampai 8.000 (naik 1.000) | 3.000 sampai 12.000 (naik 1.500) | pelengkap agar total 20; dibuat lewat impor |

Plastik kemasan + Barang uji 02 sampai 08 (8 barang) + 12 barang di atas = 20 barang.

## Langkah (berurutan)

### 1. Tahun fiskal dan periode, `client-master/fiscal-year` lalu `client-master/accounting-period`
Buat tahun fiskal tahun berjalan (1 Januari sampai 31 Desember) dan pastikan periode bulan berjalan berstatus **terbuka**. Tanpa periode terbuka, saldo awal akan ditolak.
- **Harus:** satu tahun fiskal aktif dan bulan berjalan terbuka.

### 2. Buku akun, `client-master/chart-of-accounts`
Pakai **templat akun** bawaan (jangan membuat akun satu per satu). Setelah templat terpasang, periksa tujuh akun di Peta akun ada dengan kode dan nama yang sama. Akun `3103 Ekuitas Saldo Awal` harus bertanda **akun penampung saldo awal**.
- **Coba BARU:** pada formulir akun, minta rekomendasi kode dan isian AI. Saran hanya mengisi formulir, tidak menyimpan sendiri.
- **Harus:** pemasangan templat tidak galat; tujuh akun peta ada.

### 3. Pajak dan mata uang, `client-master/taxes`, `client-master/currencies`, `client-master/exchange-rates`
PPN 11 persen; mata uang dasar IDR; kurs USD 16.000.
- **Harus:** satu pajak PPN 11% aktif; kurs USD tercatat.

### 4. Satuan, kategori, gudang, `client-master/product-units`, `client-master/product-categories`, `client-master/warehouses`
Satuan: botol, dus, kg, liter, gram, ml, bungkus, porsi, unit, jam, pcs. Konversi: 1 dus = 24 botol. Setiap satuan diberi jenis **barang** atau **waktu** (jam = waktu; **BARU**). Kategori: Minuman, Bahan baku, Barang jadi, Aset, Jasa. Gudang: Gudang Pusat (tipe pusat), Toko, Gudang Bahan.
- **Harus:** satuan punya jenis; tiga gudang ada dengan satu bertipe pusat.

### 5. Barang, `client-master/products/import` dahulu, sisanya sesudahnya
1. Unduh templat impor. Baca **lembar petunjuk** (**BARU**) sebelum mengisi.
2. Isi 20 barang dari tabel Data cerita (kolom Beli sebagai Harga Modal, Jual sebagai Harga Jual). Kolom **Qty Awal** dibiarkan **kosong** di langkah ini (lihat catatan persediaan di langkah 9).
3. Impor. Impor ulang berkas yang sama tidak boleh menggandakan.
4. Cek satu barang lewat `client-master/product-skus`; uji satu barang manual lewat `client-master/products`; uji `client-master/products/create-bulk` dengan dua barang tambahan lalu hapus keduanya.
5. Gambar: `client-master/products/bulk-images` untuk beberapa barang dan `client-master/products/suggest-images` untuk satu barang.
6. Cetak label satu barang lewat `client-master/products/print-labels`.
- **Harus:** 20 barang; impor ulang tidak menggandakan; label tercetak dan bisa dipindai; pencarian "air" menemukan satu barang.

### 6. Pilihan menu dan resep, `client-master/product-modifier-groups`, `client-master/product-modifiers`, `client-master/product-recipes`
Grup pilihan "Level pedas" (tidak pedas, sedang, pedas) dan "Tambahan" (tambah shot kopi). Resep **Es kopi susu**: 18 g Kopi bubuk + 150 ml Susu cair + 20 g Gula pasir (ketiganya sudah ada dari langkah 5).
- **Harus:** pilihan tersambung ke kasir dan dapur (**BARU**).

### 7. Harga, diskon, promo, member, `client-master/price-lists` dahulu
Daftar harga **Eceran**: Air mineral 2.500. Daftar harga **Grosir**: Air mineral 2.300. Lalu `client-master/discounts`, `client-master/promotions`, `client-master/product-sku-promotions`, `client-master/member-tiers`, `client-master/cashback-rules` (satu contoh tiap halaman; angka bebas, catat yang dipakai).
- **Harus:** harga tidak tertukar antar daftar harga (perbaikan **BARU**).

### 8. Mitra dan rekening, `client-master/contacts`, lalu `client-master/contact-addresses`, `client-master/contact-bank-accounts`, lalu `finance/bank-accounts`
Kontak: Toko Makmur (pelanggan, batas kredit 5.000.000, termin 30 hari), CV Mata Air (pemasok **dan** pelanggan), tiga pelanggan lain, dua pemasok lain. Rekening Bank perusahaan: nama bank BCA, atas nama perusahaan, **akun 1103 Bank**, **saldo awal 20.000.000** tanggal hari pertama periode.
- **Harus:** satu kontak bisa pelanggan sekaligus pemasok; saldo awal bank memunculkan satu jurnal ke 1103 dengan lawan 3103.

### 9. Saldo awal akun, `client-master/chart-of-accounts-balances`
Isi **tepat** tabel berikut (tanggal sama dengan tanggal saldo bank di langkah 8):

| Akun | Debit | Kredit |
| --- | --- | --- |
| 1102 Kas Kecil | 5.000.000 | |
| 1121 Piutang Usaha | 4.000.000 | |
| 2102 Utang Usaha | | 9.000.000 |
| 3101 Modal Disetor | | 35.000.000 |

(Bank 20.000.000 sudah masuk lewat langkah 8; jangan diisi lagi di sini.)

**Catatan persediaan 15.000.000 (temuan T-PERSEDIAAN, diperbaiki di rencana 39 fase F; berlaku setelah versi itu terpasang):** persediaan **tidak** dimasukkan sebagai baris saldo awal akun dan **jangan** memakai `5008` (kini bernama Persediaan Awal Periode, metode berkala; sistem menolak saldo awalnya). Kerjakan begini:
1. Impor barang dengan **Qty Awal** dan harga modal untuk barang stok sehingga nilai persediaan 15.000.000 (air mineral, singkong, minyak, kopi, susu, gula, obat batuk; angka bebas asal berjumlah 15.000.000).
2. Buka `reports/trial-balance`. Harapan: `1410 Persediaan Barang Dagang` 15.000.000 (debit) dan `3103 Ekuitas Saldo Awal` bertambah 15.000.000 (kredit). Bila lawannya `4502 Pendapatan Selisih Persediaan`, versi yang dipasang belum memuat perbaikan: catat sebagai **temuan Sedang**.
3. Bila Anda mencoba mengisi saldo awal akun 1410 setelah stok awal masuk, sistem menolak dengan pesan "stok awal sudah dimasukkan lewat penyesuaian stok": itu perilaku yang benar.

**Jalur cepat (alternatif langkah 8 dan 9, Pemandu Persiapan):** impor barang dengan Qty Awal lebih dulu (persediaan 15.000.000, lihat atas), lalu buka **Mulai Cepat > Buka Pemandu Persiapan**. Pilih tanggal mulai, lalu isi satu halaman: rekening bank BCA 20.000.000 (akun 1103), akun lain (1102 Kas Kecil 5.000.000, 3101 Modal Disetor 35.000.000), pelanggan dan pemasok dengan faktur terbuka (total piutang 4.000.000, total utang 9.000.000). Tekan **Coba dulu**: baris **Saldo Ekuitas Saldo Awal setelah simpan** harus **0** (20 jt + 5 jt + 4 jt + 15 jt stok - 9 jt - 35 jt). Bila tidak nol, ada angka yang kurang atau berlebih; perbaiki sebelum menekan **Simpan semua**. Hasil akhir neraca saldo harus sama dengan tabel di atas. Pilih salah satu jalur, jangan keduanya.

- **Harus (sebelum transaksi apa pun):**
  - 1103 Bank = 20.000.000; 1102 Kas Kecil = 5.000.000; 1121 Piutang Usaha = 4.000.000; 2102 Utang Usaha = 9.000.000; 3101 Modal Disetor = 35.000.000.
  - `1410 Persediaan Barang Dagang` = 15.000.000 (dari langkah persediaan).
  - Total aset 44.000.000 sama dengan utang plus modal.
  - Saldo awal tidak bisa diisi dua kali untuk akun yang sama (**BARU**). [AK-01](../skenario-profesi/kasus-uji/akuntansi/AK-01-saldo-awal.id.md)

### 10. Cara bayar dan saluran, `client-master/payment-methods` lalu berikutnya
`client-master/payment-methods` (Tunai, Transfer BCA, QRIS), `client-master/payment-routes`, `client-master/sales-channels` (Toko, Online), `client-master/order-types`, `client-master/charge-types`, `client-master/cash-registers` (Kasir 1), `client-master/cash-denominations`.
- **Harus:** akun pendapatan per saluran terlihat di barisnya.

### 11. Organisasi akuntansi, `client-master/business-units`, `finance/cost-centers`, `client-master/statuses`
Satu unit usaha per lini (Toko, Produksi, Sewa, Jasa, Tambang) dan satu pusat biaya per lini.

## Coba salah
| Coba | Harus |
| --- | --- |
| Dua SKU kode sama | ditolak |
| Konversi satuan 0 | ditolak |
| Hapus satuan, pajak, akun yang terpakai | ditolak, disebut pemakainya (**BARU**) |
| Unggah gambar 50 MB atau berkas `.exe` | ditolak sebelum diunggah (**BARU**) |
| Impor dengan satu baris rusak | baris disebut; jelas nasib baris lain |
| Harga jual di bawah beli | diperingatkan atau tercatat |
| Saldo awal persediaan ke `5008 Persediaan - Awal` | seharusnya ditolak atau diperingatkan (akun bertipe Beban); catat bila lolos (temuan, rencana 39 fase A) |
| Isi saldo awal akun yang sama dua kali | ditolak (**BARU**) |
| Isi saldo awal tanpa periode terbuka | ditolak dengan pesan jelas |

## Sapu halaman
| Halaman | Periksa |
| --- | --- |
| `client-master/product-skus/low-stock` | muncul setelah ada stok minimum |
| `client-master/inventory`, `inventory/config` | metode harga pokok dan sakelar stok minus |
| `client-master/expense-categories`, `client-master/expenses`, `expense/expense-categories` | kategori biaya konsisten di dua jalan masuk |
| `client-master/legal-document-types`, `client-master/supplier-compliance` | izin pemasok dan masa berlakunya |
| `client-master/portal-accounts`, `client-master/portal-settings` | dipakai di bab 8 |

## Bukti selesai
- `reports/trial-balance` seimbang sebelum ada transaksi apa pun, dan `3103 Ekuitas Saldo Awal` bersaldo 0 (bila tidak 0, tulis selisih dan akunnya).
- Tidak ada saldo di akun `5008` dan `5009`.
- Pencarian "air" menemukan satu barang saja.

## Catatan kode SKU
Kode SKU unik di **seluruh sistem**, bukan per klien. Kode umum seperti `OBT-001` bisa sudah dipakai klien lain dan barisnya dilewati saat impor (pratinjau menyebut alasannya). Awali semua kode barang uji dengan `BK-` (contoh `BK-AIR-001`, `BK-OBT-001`, `BK-BU-002`), dan periksa pratinjau impor: jumlah baris valid harus 20.
