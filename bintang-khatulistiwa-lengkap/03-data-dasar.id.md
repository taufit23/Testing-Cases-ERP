# Bab 3. Bayu mengisi rak data

Login sebagai Dian (**dian@bintang.test**) di cabang **Pusat**. Kerjakan **berurutan dari atas ke bawah**; urutannya mengikuti ketergantungan data.

## Target
- 20 barang, 5 pelanggan, 3 pemasok, 3 gudang.
- Saldo awal seimbang dan masuk ke akun yang benar.
- Harga benar per daftar harga.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Manajemen Cabang > Tahun Fiskal**, lalu **Periode Akuntansi** | Tahun fiskal: Kode **GBK-2026**, Nama **GBK-2026**, Mulai **01-01-2026**, Selesai **31-12-2026**. Buat 12 periode bulanan dan pastikan Januari 2026 berstatus **terbuka**. | Satu tahun fiskal aktif; periode Januari terbuka. Tanpa periode terbuka saldo awal ditolak. |
| 2 | **Manajemen Cabang > Bagan Akun** | Pasang **templat akun** bawaan (jangan buat akun satu per satu). Setelah terpasang, pastikan ada tujuh akun ini dengan kode dan nama persis: **1102 Kas Kecil**, **1103 Bank**, **1121 Piutang Usaha**, **1410 Persediaan Barang Dagang**, **2102 Utang Usaha**, **3101 Modal Disetor**, **3103 Ekuitas Saldo Awal**. Tandai **3103** sebagai akun penampung saldo awal. Coba di formulir akun: minta rekomendasi kode dengan AI (hanya mengisi formulir, tidak menyimpan). | Templat terpasang tanpa galat; tujuh akun ada. |
| 3 | **Manajemen Cabang > Pajak**, **Mata Uang**, **Kurs Valuta Asing** | Pajak: Nama **PPN 11%**, Tarif **11**, jenis jual dan beli. Mata uang dasar **IDR**. Kurs: **USD** = **16.000** IDR, tanggal 01-01-2026. | Satu pajak PPN 11% aktif; kurs USD tercatat. |
| 4 | **Manajemen Cabang > Satuan Produk** | Satuan dan jenis: **botol, kg, liter, gram, ml, bungkus, porsi, unit, pcs** jenis **barang**; **jam** jenis **waktu**; **dus** jenis barang dengan konversi **1 dus = 24 botol**. | Setiap satuan punya jenis; konversi tersimpan. |
| 5 | **Manajemen Cabang > Kategori Produk** | Lima kategori: **Minuman, Bahan baku, Barang jadi, Aset, Jasa**. Setiap kategori: Nama, status aktif; kategori **Aset** dan **Jasa** bertanda tidak dijual eceran bila ada saklarnya. | Lima kategori tampil. |
| 6 | **Manajemen Cabang > Gudang** | Tiga gudang: **Gudang Pusat** (tipe **pusat**), **Gudang Toko**, **Gudang Dapur**. Isi: Nama, Kode (**GD-PST**, **GD-TKO**, **GD-DPR**), Cabang pemilik (Pusat, Toko dan Dapur, Toko dan Dapur), alamat singkat, status aktif. | Tiga gudang; satu bertipe pusat. |
| 7 | **Manajemen Cabang > Produk > Impor** | Unduh templat, baca lembar petunjuk, isi 20 baris dari tabel **Data impor produk** di bawah. Impor. Impor ulang berkas yang sama. | Pratinjau: 20 baris valid, tak ada yang dilewati. Setelah impor: 20 barang; impor ulang tidak menggandakan. |
| 8 | **Manajemen Cabang > SKU Produk**, **Produk**, **Produk > Tambah Banyak** | Buka satu SKU (BK-AIR-001) dan cek. Tambah satu barang manual: Nama **Uji Manual**, SKU **UJI-MNL**, satuan pcs, beli **1.000**, jual **1.500**. Tambah Banyak dua barang: **Uji Banyak 1** (UJI-B1, 1.000/1.500) dan **Uji Banyak 2** (UJI-B2, 2.000/3.000). Hapus ketiganya. | Barang ditambah lalu terhapus; total kembali 20. Pencarian "air" menemukan satu barang. |
| 9 | **Manajemen Cabang > Produk > Gambar Massal**, **Saran Gambar**, **Cetak Label** | Unggah gambar untuk 3 barang sekaligus (Gambar Massal). Minta saran gambar untuk Keripik 100 g. Cetak label barcode Air mineral. | Gambar tersimpan; label tercetak dan bisa dipindai. |
| 10 | **Manajemen Cabang > Grup Modifikasi Produk**, **Modifier Produk** | Grup **Level pedas**: Tidak pedas, Sedang, Pedas. Grup **Tambahan**: Tambah shot kopi (+**5.000**). Di produk **Es kopi susu** pasang kedua grup: Level pedas tidak wajib, Tambahan tidak wajib; pilihan bawaan **Sedang**. | Pilihan tersambung ke kasir dan dapur. |
| 11 | **Manajemen Cabang > Resep Produk** | Resep **Es kopi susu**: **Kopi bubuk 18 gram**, **Susu cair 150 ml**, **Gula pasir 20 gram**. Resep untuk **1 porsi**; biaya resep otomatis terhitung: kopi 18 g × 120/g + susu 150 ml × 18/ml + gula 20 g × 15/g = nilai yang tampil di resep. | Resep tersimpan; biaya bahan terhitung. |
| 12 | **Manajemen Cabang > Daftar Harga** | Daftar **Eceran**: Air mineral **2.500**, Keripik 100 g **8.000**. Daftar **Grosir**: Air mineral **2.300**, Keripik 100 g **7.500**. | Harga tidak tertukar antar daftar. |
| 13 | **Manajemen Cabang > Diskon**, **Promosi**, **Promosi Produk**, **Tingkatan Anggota**, **Aturan Cashback** | Diskon **Akhir Pekan** 10% untuk Keripik 100 g. Promosi Produk **Air Hemat**: Air mineral harga **2.200**, periode bulan ini. Tingkatan Anggota **Silver**: minimal belanja **500.000**, diskon **2%**. Aturan Cashback **Cashback Belanja**: **1%**, minimal belanja **100.000**. | Masing-masing tersimpan dan aktif. |
| 14 | **Manajemen Cabang > Kontak** | Pelanggan: **Toko Makmur** (batas kredit **5.000.000**, termin **30 hari**), **Warung Sari**, **Toko Berkah**, **CV Maju Jaya**. **CV Mata Air**: tipe **pemasok dan pelanggan**. Pemasok lain: **PT Tani Sejahtera**, **UD Minyak Jaya**. Isi alamat dan rekening bank satu kontak di **Alamat Kontak** dan **Rekening Bank Kontak** (Toko Makmur, BCA 1234567890). | 5 pelanggan, 3 pemasok. CV Mata Air muncul di kedua daftar. (Pelanggan Umum bawaan sistem tidak dihitung.) |
| 15 | **Keuangan > Rekening Bank** | Bank **BCA**, Atas nama **Grup Bintang Khatulistiwa**, Nomor **9876543210**, Akun **1103 Bank**, Saldo awal **20.000.000**, tanggal **01-01-2026**. | Satu jurnal ke 1103 (debit) lawan 3103 (kredit) 20.000.000. |
| 16 | **Manajemen Cabang > Saldo Akun** | Tanggal **01-01-2026**. Isi **tepat**: 1102 Kas Kecil debit **5.000.000**; 1121 Piutang Usaha debit **4.000.000**; 2102 Utang Usaha kredit **9.000.000**; 3101 Modal Disetor kredit **35.000.000**. **Jangan** isi 1103 (sudah masuk di langkah 15) dan **jangan** isi 1410. | Neraca saldo (langkah 17) cocok dengan tabel hasil. |
| 17 | **Persediaan > Penyesuaian Stok** atau impor ulang dengan Qty Awal | Stok awal total **15.000.000**, rincian di tabel **Stok awal** di bawah, gudang **Gudang Pusat**, tanggal 01-01-2026. (Jangan lewat saldo awal akun 1410 dan jangan pakai akun 5008.) | **Laporan > Neraca Saldo**: 1410 debit **15.000.000**, 3103 kredit bertambah 15.000.000. Bila lawannya 4502 Pendapatan Selisih Persediaan, catat temuan Sedang. |
| 18 | **Manajemen Cabang > Metode Pembayaran**, **Rute Pembayaran**, **Saluran Penjualan**, **Jenis Biaya**, **Pecahan Uang** | Metode: **Tunai, Transfer BCA, QRIS**. Saluran: **Toko, Online** (aktifkan). Jenis biaya: **Ongkos Angkut**. Pecahan: **100.000, 50.000, 20.000, 10.000, 5.000, 2.000, 1.000**. | Akun pendapatan per saluran terlihat di barisnya. |
| 19 | **Manajemen Cabang > Unit Bisnis**, **Keuangan > Pusat Biaya** | Unit bisnis dan pusat biaya, satu per lini: **Toko, Produksi, Sewa, Jasa, Tambang**. Tiap unit bisnis: Nama, Kode (**TKO, PRD, SWA, JSA, TBG**), aktif. Tiap pusat biaya: Nama sama, Kode **CC-** + kode unit bisnis, unit bisnis induk sesuai. | Sepuluh baris tersimpan. |
| 20 | **Manajemen Cabang > Jenis Pemesanan** | Tambah **Makan di Tempat**: kode **DINE**, cara sampai ke tamu **Diantar ke meja**, bayar **Bayar belakangan (tab terbuka)**, butuh meja: ya, butuh jumlah tamu: ya, kenakan biaya layanan: ya, kirim item pesanan ke dapur: ya, urutan **1**, jadikan bawaan. Tambah **Bawa Pulang**: kode **TAKE**, cara sampai **Ambil sendiri**, bayar **Bayar dulu**, butuh meja: tidak, butuh jumlah tamu: tidak, biaya layanan: tidak, kirim ke dapur: ya, urutan **2**. | Dua jenis tampil; Makan di Tempat bertanda bawaan. |
| 21 | **Manajemen Cabang > Kasir** (register kas) | Tambah **Kasir 1**: kode **KSR-01**, mode **Eceran** (di Toko dan Dapur boleh pilih **Eceran dan restoran**), toko **Toko dan Dapur**, perangkat **Tablet kasir**, kasir yang boleh memakai: **Intan**, **Jaka**. Tambah **Kasir 2**: kode **KSR-02**, mode Eceran, kasir yang boleh: **Intan**. | Dua register tampil, status Belum dipakai; jumlah register tidak boleh melebihi batas paket (coba tambah register ke-4 pada paket Mini: ditolak). |
| 22 | **Manajemen Cabang > Tingkat Member** | Tambah **Perak** (level **1**), **Emas** (level **2**), **Platinum** (level **3**), semua aktif. | Tiga tingkat urut menurut level; dipakai pada program loyalti di bab 10. |
| 23 | **Manajemen Cabang > Jenis Dokumen Legal** | Tambah **Perjanjian Sewa** (deskripsi **Dipakai pada pesanan sewa**, unggah templat berkas **sewa.docx** bila ada) dan **Perjanjian Kerja Sama** (deskripsi **Dipakai pada mitra bagi hasil**), aktif. | Dua jenis tersedia saat membuat perjanjian di bab 16 dan 18. |

### Data impor produk (langkah 7)
Kolom Qty Awal **dikosongkan** di impor ini; stok awal diisi di langkah 17.

| Nama | Kode SKU | Satuan | Kategori | Harga Modal | Harga Jual |
| --- | --- | --- | --- | --- | --- |
| Air mineral | BK-AIR-001 | botol | Minuman | 2.000 | 2.500 |
| Singkong | BK-SNG-001 | kg | Bahan baku | 5.000 | 0 |
| Minyak goreng | BK-MNY-001 | liter | Bahan baku | 18.000 | 0 |
| Keripik 100 g | BK-KRP-001 | bungkus | Barang jadi | 0 | 8.000 |
| Kopi bubuk | BK-KOP-001 | gram | Bahan baku | 200 | 0 |
| Susu cair | BK-SSU-001 | ml | Bahan baku | 20 | 0 |
| Gula pasir | BK-GUL-001 | gram | Bahan baku | 15 | 0 |
| Es kopi susu | BK-ESK-001 | porsi | Minuman | 0 | 22.000 |
| Obat batuk | BK-OBT-001 | botol | Barang jadi | 12.000 | 17.000 |
| Genset 5 kVA | BK-GNS-001 | unit | Aset | 12.000.000 | 0 |
| Laptop | BK-LPT-001 | unit | Aset | 9.000.000 | 0 |
| Jasa pasang | BK-JSP-001 | jam | Jasa | 0 | 200.000 |
| Plastik kemasan | BK-PLS-001 | pcs | Bahan baku | 200 | 0 |
| Barang uji 02 | UJI-02 | pcs | Barang jadi | 2.000 | 3.000 |
| Barang uji 03 | UJI-03 | pcs | Barang jadi | 3.000 | 4.500 |
| Barang uji 04 | UJI-04 | pcs | Barang jadi | 4.000 | 6.000 |
| Barang uji 05 | UJI-05 | pcs | Barang jadi | 5.000 | 7.500 |
| Barang uji 06 | UJI-06 | pcs | Barang jadi | 6.000 | 9.000 |
| Barang uji 07 | UJI-07 | pcs | Barang jadi | 7.000 | 10.500 |
| Barang uji 08 | UJI-08 | pcs | Barang jadi | 8.000 | 12.000 |

Catatan: Genset dan Laptop juga dipakai sebagai aset di bab 14 dan 16; tipe barang stok tidak perlu dicentang untuk Jasa pasang. Kode SKU unik per cabang.

### Stok awal (langkah 17)
| Barang | Jumlah | Harga modal | Nilai |
| --- | --- | --- | --- |
| Air mineral | 1.400 botol | 2.000 | 2.800.000 |
| Singkong | 200 kg | 5.000 | 1.000.000 |
| Minyak goreng | 100 liter | 18.000 | 1.800.000 |
| Kopi bubuk | 10.000 gram | 200 | 2.000.000 |
| Susu cair | 50.000 ml | 20 | 1.000.000 |
| Gula pasir | 40.000 gram | 15 | 600.000 |
| Obat batuk | 400 botol | 12.000 | 4.800.000 |
| Plastik kemasan | 5.000 pcs | 200 | 1.000.000 |
| **Total** | | | **15.000.000** |

### Hasil neraca saldo setelah langkah 15 sampai 17
| Akun | Saldo |
| --- | --- |
| 1102 Kas Kecil | 5.000.000 debit |
| 1103 Bank | 20.000.000 debit |
| 1121 Piutang Usaha | 4.000.000 debit |
| 1410 Persediaan Barang Dagang | 15.000.000 debit |
| 2102 Utang Usaha | 9.000.000 kredit |
| 3101 Modal Disetor | 35.000.000 kredit |
| 3103 Ekuitas Saldo Awal | **0** |

Total debit 44.000.000 = total kredit 44.000.000.

### Jalur cepat sebagai pengganti langkah 15, 16 (pilih salah satu jalur, jangan keduanya)
Impor produk dengan Qty Awal sesuai tabel Stok awal lebih dulu. Lalu **Mulai Cepat > Pemandu Persiapan**: Tanggal mulai **01-01-2026**; Rekening bank **BCA**, nomor **9876543210**, akun **1103 Bank**, saldo **20.000.000**; Akun lain **1102 Kas Kecil 5.000.000** dan **3101 Modal Disetor 35.000.000** (sisi kredit); Piutang: pelanggan **Toko Makmur**, faktur **INV-LAMA-01**, jatuh tempo **31-01-2026**, **4.000.000**; Utang: pemasok **CV Mata Air**, faktur **BILL-LAMA-01**, jatuh tempo **31-01-2026**, **9.000.000**. Tekan **Coba dulu**: baris selisih Ekuitas Saldo Awal harus **0** (20 + 5 + 4 + 15 − 9 − 35 jt). Bila bukan 0, perbaiki dulu, baru **Simpan semua**. Hasil akhir sama dengan tabel neraca saldo di atas.

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Dua SKU berkode sama di satu cabang | Ditolak |
| Konversi satuan **0** | Ditolak |
| Hapus satuan, pajak, atau akun yang sudah terpakai | Ditolak, pemakainya disebut |
| Unggah gambar **50 MB** atau berkas **.exe** | Ditolak sebelum diunggah |
| Impor dengan satu baris rusak (satuan kosong) | Baris disebut; jelas nasib baris lain |
| Harga jual **1.000** untuk beli **2.000** | Diperingatkan atau tercatat |
| Saldo awal persediaan ke akun **5008 Persediaan - Awal** | Ditolak atau diperingatkan; catat bila lolos |
| Isi saldo awal akun yang sama dua kali | Ditolak |
| Isi saldo awal saat tidak ada periode terbuka | Ditolak dengan pesan jelas |

## Periksa halaman
**Manajemen Cabang > Produk > Stok Menipis** (muncul setelah stok minimum diisi); **Pengaturan Persediaan** (metode harga pokok **rata-rata**, stok minus **mati**); **Kategori Biaya**, **Biaya**, **Biaya > Kategori Biaya** (kategori sama di dua jalan masuk); **Jenis Dokumen Hukum**, **Kepatuhan Pemasok**; **Akun Portal**, **Pengaturan Portal** (dipakai di bab 8).

## Bukti akhir
- **Laporan > Neraca Saldo** sama dengan tabel hasil di atas; 3103 bersaldo 0 (bila tidak, tulis selisih dan akunnya).
- Tidak ada saldo di akun 5008 dan 5009.
- Pencarian "air" menemukan satu barang saja.
