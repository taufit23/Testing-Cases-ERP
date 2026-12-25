# Temuan Uji Paket Business (ranahku.web.id)

Tanggal uji: 2026-12-25. Akun: `bisnis@mail.com` (Owner bisnis, ONB-202612-0012). Paket: **Business**, Rp 399.000/bulan, "POS, Inventori, Pembelian, dan Penjualan untuk 10 pengguna", masa uji berakhir 08 Jan 2027, 1/10 pengguna, 1/1 cabang.
Skenario klien: distributor/toko alat tulis kecil "Toko Buku Mandiri Jaya" membeli kertas dari "PT Sinar Kertas Nusantara". Sudut pandang klien awam. Data uji tidak dihapus.

## Data uji yang dibuat
| Dokumen | Isi | Hasil |
| --- | --- | --- |
| Kontak | PT Sinar Kertas Nusantara (pemasok), Toko Buku Mandiri Jaya (klien) | tersimpan |
| Produk | Kertas HVS A4 80gsm (rim), SKU HVS-A4-80, Pack, harga jual Rp 55.000 | tersimpan |
| PO/2026/12/0001 | 100 pack x Rp 42.000 + PPN Masukan 11% | total Rp 3.738.000 (SALAH, lihat PB-001) |
| GR/2026/12/0001 | terima 95, tolak 5 | stok +90 (benar) |
| GR/2026/12/0002 | terima 5 | stok +5 |
| INV-P/2026/12/0001 | Rp 3.738.000 | dibayar sebagian Rp 2.000.000 (PAY-P/2026/12/0001) |
| SO/2026/12/0001 | 120 x Rp 55.000 + PPN 11% | Rp 7.326.000 (benar) |
| DO/2026/12/0001 | 120 (draf, stok kurang) | ditolak saat diajukan |
| ADJ/2026/12/0001 | stok jadi 120 | diposting |
| DO kedua | disetujui, stok keluar 120 | benar |
| INV-S/2026/12/0001 | Rp 7.326.000 | dibayar penuh (PAY-S/2026/12/0001) |
| Sesi kas POS CS/2026/12/25/001 | saldo awal Rp 0 | terbuka |

## Temuan

### PB-001 🟢 PPN Masukan pada pembelian MENGURANGI total
- Di form Pesanan Pembelian, pajak "PPN Masukan 11%" berlabel "Pajak mengurangi total", dan "PPN Keluaran 11%" berlabel "Pajak menambah total" (terbalik dari sudut pandang pembeli). Pembelian Rp 4.200.000 dengan PPN Masukan 11% menghasilkan total **Rp 3.738.000** (seharusnya Rp 4.662.000 bila PPN dibayar ke pemasok). Seluruh daftar pajak (PPh 15/21/22/23/26, PPh 4(2), PPh Badan, PPnBM) muncul untuk transaksi beli/jual tanpa penyaringan, termasuk "PPh Badan 22%" dan "PPh 21 Karyawan" yang tidak lazim pada PO.
- Akibat berantai: faktur yang benar dari pemasok (90 x 42.000 = Rp 3.780.000) **ditolak** "Total faktur melebihi total pesanan pembelian" karena batasnya Rp 3.738.000; kolom Pajak pada Faktur Pembelian tidak membawa pajak PO (Pajak Rp 0, tombol pajak tidak bisa dipilih), jadi PPN pembelian tidak pernah masuk faktur. Penjualan sebaliknya benar (PPN Keluaran 726.000 masuk faktur).
- Pesan "Subtotal Pesanan Pembelian: Rp 4.200.000" muncul pada faktur tetapi validasi membandingkan dengan total Rp 3.738.000 (dua acuan berbeda).

> **Catatan perbaikan (Claude, 2026-12-25):** Akar masalah: pajak bawaan PPN Masukan diisi efek "mengurangi", padahal PPN masukan ditagihkan pemasok sehingga menambah total. Sudah diperbaiki di data bawaan, ditambah migrasi untuk data yang sudah ada (dokumen lama tidak dihitung ulang). Faktur pembelian dari PO sekarang membawa PPN yang sama, sehingga tidak lagi ditolak "melebihi total PO". Daftar pilihan pajak juga dipisah: pembelian tanpa PPN Keluaran, penjualan dan POS tanpa PPN Masukan dan PPh badan/karyawan. Menunggu deploy; setelah itu uji dengan PO baru.

### PB-002 🟢 POS tidak menampilkan produk apa pun
- Sesi kas bisa dibuka setelah stok ada (benar: ditolak "Gudang ini tidak memiliki stok yang dapat dijual" saat stok 0). Namun Terminal POS menampilkan "Produk tidak ditemukan", "Semua (0)", walau produk aktif, berstok 5, berharga, bersaluran Point of Sale. Dicoba muat ulang penuh dua kali, isi saluran, cari "HVS": tetap kosong. Tidak ada petunjuk penyebab. Karena POS jualan utama paket Business, klien awam tidak bisa berjualan di kasir. Transaksi POS tidak dapat diuji.
- Terkait: form Buat Produk menampilkan "Saluran Penjualan: Point of Sale, Sales" sebagai bawaan, tetapi produk tersimpan dengan saluran kosong; form Ubah menampilkan kosong. Mengisi hanya "Point of Sale" membuat produk **ditolak untuk penjualan biasa** ("Produk ini tidak aktif untuk saluran penjualan ini (sales)") sehingga edit sederhana mematahkan penjualan. Ikon pilihan saluran memakai istilah Inggris ("Point of Sale", "Sales", "Online Store").

> **Catatan perbaikan (Claude, 2026-12-25):** Akar masalah: versi layar kasir yang sedang ter-deploy membaca saluran penjualan sebelum variabelnya disiapkan, sehingga pengambilan daftar produk gagal diam-diam dan selalu tampil "Semua (0)". Data produknya sendiri benar (saluran POS dan Penjualan tersimpan aktif sejak dibuat). Sudah diperbaiki, begitu juga form Ubah Produk yang menampilkan saluran kosong. Tambahan: kasir sekarang membedakan "gagal dimuat" (ada tombol Coba Lagi) dan "belum ada produk di saluran ini", nama saluran tampil berbahasa Indonesia, dan penolakan produk menyebut saluran serta cara mengaktifkannya. Saluran yang tidak dipilih memang menolak produk di saluran itu (itu perilaku yang disengaja). Menunggu deploy; setelah itu uji ulang kasir.

### PB-003 🟢 Paket tidak memiliki akuntansi, tetapi layar meminta pemetaan akun yang tidak dapat diisi
- Menu paket: Dasbor, Manajemen Cabang, Laporan, Pembelian, Penjualan, Persetujuan, Persediaan, Titik Penjualan. Tidak ada Jurnal, Bagan Akun, Kas/Bank, Utang/Piutang, Laba Rugi, Neraca. Klien tidak bisa melihat hasil keuangan jual-beli; laporan hanya operasional.
- Konfigurasi Jurnal Penjualan, Konfigurasi POS (12 akun "Belum Dipilih"), Konfigurasi Pembelian meminta Bagan Akun, tetapi daftar akunnya kosong (hanya "— Belum Dipilih"). Tombol "Petakan Otomatis dari Bagan Akun" menjawab "Tidak ada yang perlu dipetakan. Semua sudah diatur" padahal semuanya belum dipilih. Dokumen menampilkan "Belum Ada Jurnal ... ekspor ke jurnal" dan tombol "Ekspor ke Jurnal" di GR, DO, faktur, pembayaran tanpa tujuan jelas.
- Laporan Rekonsiliasi Inventaris: "Tidak ada akun inventaris yang dipetakan". Klien awam akuntansi konvensional tidak punya jalan keluar selain upgrade, tetapi layar tidak menyebut itu.

> **Catatan perbaikan (Claude, 2026-12-25):** Paket tanpa Akuntansi kini melihat pemberitahuan "paket Anda belum mencakup Akuntansi" di halaman konfigurasi jurnal, dengan tautan ke Langganan. Tombol Ekspor ke Jurnal dan peringatan "Belum Ada Jurnal" disembunyikan (FE `a84af08e`).

### PB-004 🟢 Siklus dokumen: status dan tombol
- Pesanan Penjualan baru memiliki status "Menunggu Respons Pelanggan" dan **Buat Surat Jalan/Faktur nonaktif dengan tooltip "Saat ini tidak tersedia."** (alasan tidak menyebut harus "Catat Konfirmasi Pelanggan" di menu Selengkapnya). Klien kecil harus mencari sendiri.
- Draf Surat Jalan 120 (stok 90) tersimpan tanpa halangan, tanpa tombol Ubah, dan "memesan" seluruh kuantitas (sisa dapat dikirim 0) sehingga surat jalan kedua tidak bisa dibuat; hanya jalan keluar menambah stok atau menghapus draf. Ajukan menolak dengan benar: "Stok tidak mencukupi untuk item: HVS-A4-80 (90 / 120)".
- Tombol "Ajukan" tetap tampil pada dokumen yang sudah Disetujui/Diterima (PO, GR, SO, DO, pembayaran), tombol Ubah/Ajukan/Posting tetap tampil (nonaktif) pada penyesuaian stok yang sudah diposting.
- Faktur penjualan bisa dibuat dan dibayar tanpa melalui Ajukan; Faktur Pembelian dengan status "Sebagian" tetap berbunyi "Ajukan".
- Penerimaan sebagian: barang ditolak (5) dihitung sebagai "sudah diterima" pada sisa PO form (sisa 5) tetapi laporan Pesanan Pembelian Terbuka menghitung sisa 10 (Rp 420.000). Dua laporan tidak sepakat.
- Faktur pembelian tidak ditautkan ke jumlah barang yang diterima (3-way match): terisi otomatis Rp 4,2 juta dengan galat "melebihi total".

> **Catatan perbaikan (Claude, 2026-12-25):** Tombol Ajukan/Ubah mengikuti status (`64015acf`, `8f9b3464`); draf surat jalan tidak lagi mengunci jumlah (`979fc019`); tooltip Buat Surat Jalan/Faktur menyebut pesanan harus dikonfirmasi pelanggan (`abc6fda9`); sisa PO tidak menghitung barang ditolak (`71cd0364`); nilai awal faktur pembelian mengikuti barang diterima bila pencocokan penerimaan menyala. Faktur penjualan bisa dibayar tanpa Ajukan bila persetujuan dimatikan di konfigurasi, dan itu disengaja.

### PB-005 🟢 Penyesuaian stok
- Alasan penyesuaian berbahasa Inggris seluruhnya (Correction, Damaged, Evaporation, Found, Lost, Theft, Washed Away, Spontaneous Combustion, dll.); beberapa tidak masuk akal untuk usaha biasa.
- "Jumlah Aktual" adalah hitungan absolut (bukan selisih), kolom jumlah memakai input angka dengan tombol putar; klik berdekatan dapat mengubah nilai (jumlah terisi 42000 dan selisih +41.910 pada draf) tanpa peringatan wajar atas lonjakan. Draf masih bisa diubah dan diposting setelah koreksi (baik).
- Baris riwayat stok menulis "Stock Adjustment", "Purchase Receipt", "Sales Delivery" (Inggris) dan "Stock adjustment: ADJ/... (variance: 30)".

> **Catatan perbaikan (Claude, 2026-12-25):** Alasan bawaan berbahasa Indonesia; alasan tambang hanya untuk cabang tambang (yang belum pernah dipakai dinonaktifkan di cabang lain lewat migrasi saat deploy). Nama sumber di riwayat stok dan catatan otomatisnya diterjemahkan. Lonjakan jumlah: isian minus kini ditolak sejak diketik; peringatan lonjakan besar belum dibuat (perlu ambang dari Anda).

### PB-006 🟢 Kontrol nominal
- Jumlah -5 menghasilkan subtotal -Rp 275.000 di form tanpa pesan; dialog konfirmasi menampilkan "Total Keseluruhan Rp 0"; server menolak benar "Jumlah harus lebih dari 0".
- Harga Rp 99.999.999.999.999.999.999 (10^20) diterima form, dialog konfirmasi menampilkan Rp 100.000.000.000.000.000.000, server menjawab galat umum "Terjadi kesalahan di pihak kami" (bukan pesan validasi batas). Tidak tersimpan.
- Harga produk Rp 0 diterima tanpa peringatan (daftar harga "0 / pack").
- Bayar lebih dari sisa faktur ditolak dengan benar (maks Rp 3.738.000). Terima barang melebihi pesanan ditolak dengan benar.
- Email kontak tidak valid ditolak ("Email tidak valid"); Nama kontak wajib.

> **Catatan perbaikan (Claude, 2026-12-25):** Isian dengan batas minimal nol tidak lagi menerima tanda minus (seluruh aplikasi). Angka terlalu besar sudah dijawab "Angka terlalu besar" (`7ba2fff4`). Harga Rp 0 sengaja tetap boleh (barang bonus atau sampel).

### PB-007 🟢 Istilah dan bahasa
- Tabel Kontak menampilkan Jenis "supplier"/"customer" dan "0 days" (Inggris); pilihan Jenis: "Pemasok | Klien | Kedua" ("Kedua" untuk Both). Di Pesanan Penjualan label "Klien", di tempat lain "Pelanggan"; POS memakai "Pelanggan Walk-In". Kolom GR "Biaya Satuan Terendam" (salah terjemah dari landed cost). Riwayat status: "Sales Order Auto Awaiting Customer Response", "Delivery Approved". Pilihan Saluran: Point of Sale/Sales/Online Store. Form produk menampilkan "Obat Resep" dan "Kelas Obat Terkendali" untuk produk kertas (relevan hanya apotek). Daftar harga tampil "#32" bukan nama pada detail produk.
- Banner "Siapkan Ini Terlebih Dahulu" muncul di semua form buat walau satuan, gudang, pajak sudah ada, dengan tombol "Tambah Satuan Produk" (tidak berlabel Opsional) padahal satuan ada.
- Banner cookie menumpuk (2 sampai 3 salinan) setiap berpindah halaman.
- Laporan Kartu Stok menampilkan galat merah "Produk wajib diisi" saat dibuka pertama kali (seharusnya keadaan kosong).
- Sesi kas dibuka dengan saldo awal Rp 0 tanpa peringatan.

> **Catatan perbaikan (Claude, 2026-12-25):** Jenis kontak, "0 hari", biaya satuan barang diterima, riwayat status, nama daftar harga, banner cookie, dan peringatan saldo awal kas Rp 0 sudah dibetulkan; isian apotek sudah di Opsi lainnya; panel prasyarat tidak lagi meminta data yang sudah ada. Konsistensi istilah Klien/Pelanggan masuk pemeriksaan tata bahasa menyeluruh.

### PB-008 🟢 Kebocoran paket
- Rute di luar paket tetap terbuka: `/dashboard/ai-tester` ("Mode penguji hanya untuk pemilik aplikasi"), `/dashboard/ai-usage`, `/dashboard/employee` ("Dashboard Saya"), `/chat` (Chat belum diaktifkan). Rute lain di luar paket dialihkan benar (`/accounting/*`, `/finance/*`, `/projects/*`, `/fixed-assets/*`, hr dan marketplace menjadi Halaman Tidak Ditemukan). Halaman Langganan menandai AI Assistant, Live chat, HR, QRIS, Marketplace sebagai "Tingkatkan paket" tetapi halamannya bisa dibuka. Tombol "Buat Tugas" (modul Proyek) muncul pada PO dan SO.

> **Catatan perbaikan (Claude, 2026-12-25):** Halaman fitur di luar paket (pemakaian AI, mode penguji, portal akuntan) ikut ditutup; tombol Buat Tugas tidak muncul tanpa modul Proyek (`134359ed`). Halaman Chat menampilkan keterangan belum diaktifkan; Dasbor Saya sengaja tetap terbuka karena data milik sendiri.

### PB-009 🟢 Yang berfungsi baik
- Stok: penerimaan +90 (bukan 95), pengiriman -120, penyesuaian +30 tercatat di Riwayat Stok dengan saldo berjalan benar; Nilai Persediaan Rp 3.780.000 (90 x 42.000) benar; Laporan Margin Kotor benar (penjualan Rp 6.600.000, HPP Rp 5.040.000, margin Rp 1.560.000, 23,6%); Analisis Pembelian dan Penjualan, Kinerja Pemasok, Integritas Stok (0 masalah) tampil.
- Penjualan: PPN Keluaran 11% = Rp 726.000, total Rp 7.326.000 terbawa ke faktur; stok tidak cukup diblokir saat Ajukan pengiriman; jatuh tempo faktur otomatis 30 hari.
- Isolasi data, validasi nomor, konfirmasi sebelum simpan, ringkasan pembayaran (Total Faktur, Sudah Ditagihkan, Sisa Utang, Saldo Sesudah), dan pesan "Jumlah melebihi sisa (maks: ...)" jelas.
- Dropdown Kasir di POS memberi tautan "Kelola Kasir".

## Skor sementara (1-5, sudut pandang klien awam)
Kelengkapan paket 3, kesiapan pakai dari nol 2, integritas angka 2 (PPN beli terbalik), keamanan transaksi 4, keamanan data 4, kejelasan bagi awam 3.
