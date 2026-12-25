# Uji Ranahku: paket Starter (POS), akun baru, toko kosmetik

Tanggal uji: 24 Desember 2026. Diuji lewat browser (1280 x 900) pada akun uji baru dengan masa trial Starter. Semua data yang dibuat diawali "UJI". Tidak ada perbaikan kode, pembayaran, upgrade, atau undangan pengguna.

## Kesimpulan

**Belum aman dipakai klien untuk transaksi harian.** Alur dasarnya jalan (buka sesi, jual tunai, refund, void, tutup sesi), tetapi ada empat masalah kritis:

1. Pembayaran tunai kurang dari total diterima.
2. Perubahan setelah pesanan tertahan dilanjutkan tidak tersimpan, sehingga uang di laci tidak cocok dengan sistem.
3. Katalog produk di layar kasir kosong setiap kali halaman dimuat.
4. Stok tidak bisa ditambah sama sekali di paket ini.

## 1. Ketersediaan modul untuk toko kosmetik

Keterangan: **Jalan** = bisa dipakai sesuai harapan. **Bermasalah** = ada tetapi gagal sebagian. **Tidak ada** = tidak tersedia. **Belum diuji**.

Sumber harapan:
- **Tier** = `paket-langganan/01-tier-starter.id.md`
- **POS** = `sehat-sentosa-farma/09-pos.id.md`
- **Urutan** = `ranahku/00a-urutan-kerja-terpadu-per-menu.id.md`
- **Harian** = `accounting-pos-retail/02-transaksi-pos-harian.id.md`
- **Prinsip** = `PRINSIP-ERP-IDEAL.id.md`

| Modul / kemampuan | Sumber harapan | Status | Catatan |
| --- | --- | --- | --- |
| Master produk, SKU, kategori, satuan, harga | Tier P1-004 | Jalan | Tidak ada satuan "ml". Tambah cepat bermasalah (K4). |
| Kontak pelanggan | kebutuhan toko | Jalan | Email salah ditolak. Jenis bawaan "Pemasok" (S6). |
| Metode bayar, pajak, gudang, jenis pesanan | Tier P1-004 | Jalan | Sudah terisi otomatis. |
| Wizard POS "siap tanpa buka halaman lain" | Tier P1-004 | Bermasalah | Menyatakan kesiapan 100% padahal katalog kasir kosong (K3). |
| Mulai Cepat tanpa langkah terkunci | Tier P1-003 | Belum diuji penuh | Langkah tidak diklik satu per satu. |
| Buka sesi kas | Tier P1-005, Urutan BG3 | Jalan | Saldo negatif ditolak. Sesi kedua tidak bisa dibuka (tombol nonaktif). |
| Katalog dan pencarian/barcode di kasir | Tier P1-A1 | Bermasalah | K3. |
| Jual tunai uang pas | Tier P1-005, Harian T1 | Jalan | |
| Tolak tunai kurang bayar | Urutan BG7, Harian T1 negatif | Bermasalah | K1. |
| Jual QRIS | Tier P1-A1, Harian T3 | Jalan (manual) | QRIS hanya sebagai metode manual. Tab gateway nonaktif, sesuai P1-C3 (terkunci). |
| Split payment | Harian T4 | Jalan | Kurang bayar ditolak. Struk dan laporan salah rinci (T4, S5). |
| Tahan dan lanjutkan pesanan | Harian T5 | Bermasalah | K2. |
| Diskon per baris | Harian T3 | Bermasalah | T1, T4. |
| Cetak / unduh struk | Tier P1-A1 | Belum diuji penuh | Pratinjau struk benar untuk tunai. Cetak dan unduh tidak dicoba. |
| Kirim struk WhatsApp/email | - | Tidak aktif | Dinonaktifkan di konfigurasi POS. |
| Refund sebagian dan penuh | Harian T7, POS | Jalan | Kuantitas lebih ditolak, refund kedua setelah habis ditolak. Lihat T5, S1. |
| Void penjualan | Harian T6 | Jalan | Stok dan kas kembali. Tanpa alasan atau persetujuan (T6). |
| Void setelah refund ditolak | POS | Jalan | Dialog tetap terbuka setelah pesan tolak. |
| Cek stok saat bayar | Urutan BG15 | Jalan | Pesan jelas (tersedia vs diminta). Keranjang masih bisa melebihi stok. |
| Tutup sesi tanpa selisih | Tier P1-005 | Jalan | |
| Tutup sesi dengan selisih | POS | Bermasalah | T2. |
| Kas masuk / keluar | POS | Tidak bisa dipakai | T3. |
| Tambah stok (stok masuk, pembelian, penyesuaian, opname) | kebutuhan toko, Prinsip (akurasi stok) | Tidak ada | Persediaan dan Pembelian memang dikunci di paket ini (Tier P1-B1, B2). Ini celah desain paket (K4). |
| Kedaluwarsa / batch kosmetik | kebutuhan toko | Tidak ada | |
| Promo / loyalitas | Tier P1-C11 | Terkunci | Sesuai dokumen. |
| Laporan selisih kas | Prinsip | Jalan | Angka benar. |
| Laporan rekonsiliasi pembayaran, laporan X | Prinsip | Jalan | Angka benar. |
| Ringkasan penjualan POS | Prinsip | Bermasalah | T4. |
| Peran kasir terpisah, batas 3 pengguna | Tier P1-D1 | Belum diuji | Tidak boleh mengundang pengguna. |
| Batas 1 cabang | Tier P1-D2 | Belum diuji | |
| Modul terkunci: menu hilang dan URL ditolak | Tier P1-B1 s.d. B18 | Bermasalah | Halaman modul ditolak, tetapi laporannya masih tampil (T7). |

**URL yang sudah dicek dan memang ditolak** (dialihkan ke dasbor POS dengan pesan "tidak memiliki akses"): konfigurasi persediaan, konfigurasi pembelian, pesanan penjualan, jurnal, buku besar, neraca saldo, jabatan SDM, denah restoran, penyelesaian pembayaran (Keuangan).

**Beda dengan dokumen:** Tier P1-C12 menulis `restaurant_advanced` "Tersedia" untuk Starter, tetapi denah restoran ditolak.

## 2. Temuan

### Kritis

**K1. Tunai kurang bayar diterima (mode pembayaran tunggal)**
1. Masukkan produk Rp 35.000 ke keranjang.
2. Bayar tunai, isi "Jumlah yang Diterima" 30.000.
3. Selesaikan.

Hasil: penjualan selesai, kembalian 0, dokumen mencatat tunai Rp 30.000 untuk total Rp 35.000 (POS/2026/12/24/0001). Seharusnya ditolak. Mode split sudah menolak dengan benar, jadi masalahnya hanya di pembayaran tunggal.

**K2. Perubahan setelah "Lanjutkan" pesanan tertahan tidak tersimpan**
1. Tahan pesanan berisi 1 produk Rp 35.000.
2. Lanjutkan, isi diskon baris 50.000.
3. Selesaikan dengan uang diterima 0.

Hasil (POS/2026/12/24/0002): struk menampilkan Total Rp 0, tetapi dokumen tersimpan Diskon Rp 0, Total Rp 35.000, Tunai Rp 0, dan sesi kas menghitungnya sebagai penjualan tunai Rp 35.000. Diskon pada penjualan baru (tanpa ditahan) tersimpan benar.

**Dampak K1 + K2 pada kas:** sistem mengharapkan Rp 275.000, uang di laci seharusnya Rp 235.000. Kasir akan dianggap kurang Rp 40.000.

**K3. Katalog kasir kosong setiap kali halaman dimuat**
1. Pastikan produk punya stok, harga, dan saluran POS.
2. Buka Terminal POS.

Hasil: "Semua (0)", "Produk tidak ditemukan", pencarian dan barcode juga kosong. Katalog baru muncul setelah membuat produk lewat tambah cepat, lalu kosong lagi setelah muat ulang. Setelah ada penjualan, hanya tombol "Pilihan Cepat" berisi produk yang pernah dijual.

**K4. Stok tidak bisa ditambah**
- Tidak ada stok masuk, pembelian, penyesuaian, atau opname di Starter. "Sesuaikan Stok" terkunci. Toko hanya punya stok awal.
- Tambah cepat dengan stok lebih dari 0 gagal ("Terjadi Kesalahan: Akses ditolak"), tetapi produk dan harganya sudah tersimpan dengan stok 0.

### Tinggi

**T1. Diskon baris lebih besar dari harga diam-diam menjadi Rp 0.** Tidak ada peringatan atau persetujuan. Struk tidak punya baris diskon: tertulis "1 x Rp 35.000" tetapi totalnya Rp 30.000.

**T2. Konfirmasi selisih kas tertutup dialog lain.** Tutup sesi dengan angka berbeda dari sistem. Dialog "Selisih Kas Ditemukan" muncul di belakang dialog "Tutup Sesi", sehingga tombol Konfirmasi tidak bisa diklik mouse dan terlihat seperti tidak terjadi apa-apa. Hanya bisa dengan keyboard (Tab, Tab, Enter).

**T3. Kas masuk/keluar tidak bisa dicatat.** "Akun Lawan" wajib, tetapi daftarnya "Tidak ada data" karena paket ini tanpa akuntansi.

**T4. Ringkasan Penjualan POS salah.** Total Diskon Rp 0 padahal ada diskon Rp 5.000. Metode bayar menulis Tunai Rp 100.000 dan QRIS Rp 35.000; seharusnya Tunai Rp 110.000 dan QRIS Rp 25.000 (split dihitung seluruhnya sebagai QRIS). Laporan rekonsiliasi pembayaran benar.

**T5. Refund penjualan kurang bayar mengembalikan penuh.** Diterima Rp 30.000, refund Rp 35.000. Refund juga bisa tanpa alasan.

**T6. Void tanpa alasan dan tanpa persetujuan.** Cukup satu konfirmasi "Apakah Anda yakin". Rawan disalahgunakan kasir.

**T7. Laporan modul terkunci tetap tampil.** Menu Laporan memuat kelompok Akuntansi dan Keuangan, Pajak, Penjualan, Persediaan, Restoran, dan SDM. Laporan Valuasi Stok, Ringkasan Stok, dan Daftar Klaim Pengeluaran bisa dibuka.

### Sedang

- **S1.** Status tetap "completed" setelah refund sebagian atau penuh, dan tombol Kembalikan/Void tetap tampil. "Penjualan Hari Ini" masih memuat yang sudah direfund (yang di-void sudah dikeluarkan).
- **S2.** Setiap penjualan memberi peringatan "Jurnal akuntansi tidak diposting otomatis ... pos_cash", padahal paket tanpa akuntansi. Tutup sesi juga memberi peringatan jurnal.
- **S3.** Tambah cepat dengan harga atau stok negatif diam-diam menjadi 0 dan tetap dinyatakan "siap dijual".
- **S4.** Kartu sesi kas menampilkan Saldo Awal Rp 100.000, Penjualan Tunai Rp 70.000, Kas Diharapkan Rp 135.000. Refund Rp 35.000 tidak ditampilkan, jadi terlihat tidak cocok.
- **S5.** Struk split payment tidak merinci tiap metode.
- **S6.** Form Tambah Kontak memilih "Pemasok" sebagai bawaan.
- **S7.** Form ubah produk menampilkan Saluran Penjualan kosong walau sudah tersimpan. Belum dicek apakah simpan ulang menghapusnya.
- **S8.** Kas aktual negatif saat tutup sesi ditolak, tetapi pesannya "wajib diisi".
- **S9.** Tidak pas untuk kosmetik: ada isian obat resep/terkendali dan jenis pesanan Dine In, wizard tidak punya jenis usaha kosmetik.
- **S10.** Kolom Harga Satuan bisa diketik langsung di layar kasir. Pengaruh ke dokumen dan pembatasan per peran belum diuji.

### Rendah

- Tombol bayar berlabel "Biaya Tambahan", seharusnya "Bayar".
- Hitungan "Pesanan Tertahan (1)" tidak berkurang setelah pesanan selesai.
- Label "_Mulai Tur" memakai garis bawah.
- Nama menu tidak konsisten (Produk / Barang Jual, Kategori Produk / Kategori Rak, Kasir / Mesin Kasir, Sesi Tunai / Sesi Kas).
- Pada lebar 1280, kolom harga dan jumlah minimum di form produk terlalu sempit; banner trial menutupi tombol bawah.
- Form produk meminta "Tambah Satuan Produk" padahal satuan sudah ada.
- Halaman langganan menampilkan Full HR tanpa tanda terkunci.
- Tombol Tambah metode pembayaran nonaktif untuk Owner.

### Sudah pernah dilaporkan dan masih terlihat di akun ini

- TM-011 / TM-006: tombol nonaktif dengan tooltip umum "Saat ini tidak tersedia." (terlihat di tombol pasang paket bisnis).
- TM-014 (sejenis): teks status dan efek pajak masih Inggris ("completed", "Voided", "increase/decrease").
- TM-031: mesin kasir bisa tanpa toko ("Belum Ditetapkan").

## 3. Yang lulus

- Kuantitas refund lebih dari yang dibeli ditahan (ketik 5, menjadi 1).
- Refund kedua setelah habis ditolak; void setelah refund ditolak.
- Refund sebagian (1 dari 2) benar: riwayat, alasan, kas, dan stok.
- Void penjualan tunai: status Voided, kas dan stok kembali.
- Klik ganda "Selesaikan Penjualan" hanya membuat satu transaksi.
- Stok akhir 6 pcs, cocok dengan hitungan manual dari semua jual, refund, dan void.
- Sesi kedua: kas diharapkan Rp 135.000 benar dan sesi tertutup tanpa selisih.
- Split kurang bayar ditolak; saldo awal negatif ditolak; nama produk kosong ditolak; email kontak salah ditolak.
- Tanpa sesi kas terbuka, layar kasir tidak bisa dipakai menjual.

## 4. Belum diuji

- Akun kasir atau peran lain, batas pengguna dan cabang (tidak boleh mengundang).
- Cetak dan unduh struk, cetak ulang, struk digital.
- Mode offline, ekspor laporan, impor Excel.
- Void dua kali pada transaksi yang sama (BG12).
- URL modul Aset Tetap, Sewa, Kanvasing, Manufaktur, Pertambangan, Proyek, Kerjasama, GA, Outreach, Live Chat, Acara (menunya tidak tampil).
- 2FA (tidak menyentuh keamanan akun).

## 5. Data uji dan kondisi akhir

- 3 kategori: Perawatan Wajah, Makeup, Perawatan Tubuh dan Rambut.
- 4 produk "UJI": KOS-FW100 (stok akhir 6), KOS-LT01, KOS-BL200, KOS-TN100 (stok 0).
- 1 pelanggan: UJI Pelanggan Dummy.
- Transaksi POS/2026/12/24/0001 s.d. 0006 (0006 di-void).
- Sesi CS/2026/12/24/001 (ditutup, selisih -Rp 40.000 akibat K1 dan K2) dan 002 (ditutup, cocok).
- Pengaturan yang diubah: Kasir 1 diarahkan ke Gudang Utama; jenis usaha di Mulai Cepat menjadi Perdagangan; cookie tambahan ditolak.

## 6. Urutan perbaikan yang disarankan

1. K1 dan K2 (uang tidak cocok).
2. K3 (kasir tidak bisa melihat produk).
3. K4 (beri Starter minimal stok masuk dan penyesuaian).
4. T2, T3, T4, lalu T6 dan T1 (persetujuan untuk void dan diskon).

## Catatan perbaikan (Claude, 2026-12-25)

Semua temuan di dokumen ini (K1-K4, T1-T7, S1-S10, dan daftar rendah) sudah dikerjakan dan ikut deploy sebelumnya. Mohon diuji ulang.

| Temuan | Commit |
| --- | --- |
| K1, K2, K3, T1 | `f046f9a0` |
| K4 | `84700d58` |
| T3, S2 | `e7c2cf78` |
| T4 | `e5f03223` |
| T5, T6, T7 | `d6420248` |
| T2, S1, S3-S10, rendah | `5e5e7e45`, `eff88e5a` |
