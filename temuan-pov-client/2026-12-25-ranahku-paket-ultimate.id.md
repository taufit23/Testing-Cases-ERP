# Uji Ranahku: Paket Ultimate (semua modul)

Tanggal uji: 25 Desember 2026 (WIB). Diuji lewat browser pada akun uji paket **Ultimate** masa trial, sebagai Owner. Tidak ada perbaikan kode, pembayaran paket, upgrade, undangan pengguna, atau pesan yang dikirim.

**Status laporan: selesai untuk ronde ini.** Yang belum diuji didaftar di bagian "Yang belum diuji". POS dan pembayaran sudah diuji. Restoran sudah diuji: meja sampai lunas, limbah, hitung fisik, prakiraan, dan selisih bahan; pesan antar terhenti karena tidak bisa dinyalakan (T3). Persediaan sudah diuji untuk stok opname, riwayat stok, dan jual melebihi stok. Pembelian sudah diuji dari pesanan sampai retur. Penjualan sudah diuji dari pesanan, surat jalan, faktur, pembayaran, sampai retur. Akuntansi sudah diuji untuk jurnal, periode, neraca saldo, laba rugi, dan neraca. Keuangan sudah diuji untuk bank, metode pembayaran, pusat biaya, dan beban. Aset Tetap sudah diuji untuk buat aset, penyusutan, dan penjualan aset. HRM sudah diuji untuk karyawan, cuti, penggajian, slip gaji, dan kasbon. Sewa sudah diuji dari aset, pesanan, faktur, pembayaran, sampai pengembalian. Manufaktur sudah diuji untuk BOM, pesanan produksi sampai selesai, jurnalnya, dan MRP. Proyek dan Tugas sudah diuji untuk proyek, tugas, papan, linimasa, dan BOQ. Penambangan sudah diuji untuk lokasi, stockpile, log produksi sampai dibatalkan, dan pengangkutan. Canvassing sudah diuji untuk wilayah, rute, kunjungan terencana, dan target penjualan. Urusan Umum sudah diuji untuk barang, penerimaan, permintaan, pengeluaran, dan pengembalian. Penjangkauan sudah diuji untuk konfigurasi, prospek, template, industri, daftar pengecualian, pengirim, dan draf kampanye. Obrolan, Acara, Hotel, Meja Layanan, Persetujuan, serta Laporan dan Dasbor sudah diuji sebagian.

Sampai bagian 8, sebagian halaman saya buka lewat alamat atau pencarian menu. Mulai bagian 9 saya berpindah lewat bilah sisi. Sekitar pukul 14.13 WIB aplikasi mulai di-deploy ulang, jadi hasil sebelum dan sesudah jam itu bisa berasal dari versi yang berbeda. Hasil bagian 1 sampai 9 diambil sebelum jam itu; bagian 10 (Aset Tetap), 11 (HRM), 12 (Sewa), 13 (Manufaktur), 14 (Proyek dan Tugas), 15 (Penambangan), 16 (Canvassing), 17 (Urusan Umum), 18 (Penjangkauan), 19 (Obrolan), 20 (Acara), 21 (Hotel), 22 (Meja Layanan), 23 (Persetujuan), dan 24 (Laporan dan Dasbor) sesudahnya. Selama menguji bagian-bagian itu menu di bilah sisi tidak pernah hilang.

Sumber harapan: `paket-langganan/README.md` dan `paket-langganan/05-tier-ultimate.id.md`.

## Ringkasan

**Laporan stok tidak bisa dipakai:** Ringkasan Stok, Valuasi Stok, dan Dasbor Persediaan menunjukkan kosong atau Rp 0 padahal stok ada, sedangkan buku besar persediaan berisi Rp 48.000 (T15).

**Alur kasir jalan:** jual, pecah pembayaran (tunai + transfer), struk, tahan dan lanjutkan, refund sebagian, void, kas keluar, dan tutup sesi dengan selisih. Hitungan kas yang diharapkan benar (Rp 192.000).

Temuan lama yang sekarang sudah tertangani di POS:

- Bayar kurang dari total ditolak.
- Diskon melebihi jumlah baris ditolak.
- Diskon minus tidak lagi menaikkan harga.
- Produk tampil di terminal.

**Alur meja restoran jalan, tetapi baru setelah "Mode Restoran" dinyalakan sendiri.** Secara bawaan mode ini mati, sehingga klien baru tidak bisa dine in, kirim ke dapur, atau menagih pesanan QR (T1).

**Pesan antar (GoFood dan sejenisnya) tidak bisa dipakai.** Koneksi bisa dibuat, tetapi pesanan ditolak karena fiturnya belum aktif, dan tempat menyalakannya tidak bisa dibuka (T3).

**Pencatatan bahan jalan.** Stok berkurang sesuai resep, limbah dan hitung fisik tercatat, dan angka laporan selisih cocok. Sisanya masalah tampilan dan istilah (R14 s.d. R18).

**Stok opname jalan.** Selisih terhitung benar, stok di kasir ikut berubah, dan jual melebihi stok ditolak.

**Sewa perlu dibenahi:** 5 unit bisa disewakan padahal hanya ada 1 (T11), dan pembayaran melebihi tagihan diterima sampai sisa faktur minus (T12).

**Manufaktur: produksi bisa diselesaikan penuh walau bahannya hampir tidak ada.** 1.000 pcs masuk stok hanya dari 1 kg dari 200 kg bahan yang dibutuhkan, dengan harga pokok Rp 12 per pcs (T13).

**Pembelian jalan** dari pesanan sampai bayar dan retur, dan stoknya cocok. Tetapi tombol "Buat Retur" di penerimaan barang mati (S11).

**Penjualan menyesatkan di status pesanan.** Kirim sebagian, tagih sebagian, dan retur jalan dengan stok yang cocok. Tetapi pesanan langsung berstatus "Dibayar" padahal baru 10 dari 25 pcs dikirim dan Rp 180.000 dari Rp 450.000 dibayar (T4). Pembayaran pelanggan juga bisa ditandai diterima tanpa metode bayar (S13).

**Akuntansi: angkanya seimbang, tetapi penjualan tidak otomatis masuk pembukuan.** Jurnal POS dan pembelian dibuat sendiri, sedangkan faktur dan pembayaran penjualan baru masuk setelah diekspor manual satu per satu (T5). Jurnal juga bisa diposting ke akun induk (S14). Tolakan untuk jurnal tidak seimbang dan bulan yang sudah ditutup jalan.

**Beban yang ditandai dibayar tidak masuk pembukuan.** Dua beban uji, dengan dan tanpa kategori, berstatus "Dibayar" tetapi tidak membuat jurnal sama sekali (T6).

**Penyusutan aset masuk pembukuan, tetapi penjualan aset tidak.** Aset yang sudah dijual berstatus "Terjual" dengan rugi Rp 250.000 di layar, tetapi tidak ada jurnalnya, padahal aplikasi menulis jurnal diposting otomatis (T7).

**Penggajian belum aman dipakai.** Tabel tarif PPh 21 bulanan beda dengan lampiran resmi (T8), tarif BPJS 2026 kosong sehingga BPJS terhitung Rp 0 tanpa peringatan (T9), dan slip gaji Desember karyawan uji menampilkan pendapatan Rp 0 dengan PPh 21 Rp 1.150.000 padahal seharusnya nihil (T10).

**Penambangan: alur produksi jalan sampai jurnal dan pembatalan, tetapi batasnya longgar.** Produksi 5.000 kg masuk ke stockpile berkapasitas 1.000 tanpa peringatan (S26), dan pengangkutan bisa selesai tanpa produk sehingga stok tidak berkurang (S27).

**Canvassing: wilayah, rute, kunjungan terencana, dan target penjualan jalan.** Kunjungan di luar hari rute ditolak. Owner tidak bisa menambah ulasan kunjungan (S28). Check-in lapangan belum diuji karena akun belum ditautkan ke karyawan.

**Urusan Umum: penerimaan sampai pengembalian jalan dengan stok yang cocok, dan jumlah berlebih ditolak.** Tetapi jurnalnya aktif tanpa akun sehingga penerimaan tidak masuk pembukuan (S29), dan Stok Minimum tidak dipakai (S30).

**Penjangkauan: prospek tidak bisa ditambahkan lewat form.** Form tidak punya isian Email, tetapi penyimpanan ditolak karena Email (T14).

**Hotel: pesan kamar dan bayar jalan, tamu melebihi kapasitas lolos.** Kamar penuh dan tanggal terbalik ditolak, tetapi 5 dewasa bisa dipesan ke kamar untuk 2 orang (S33). Check-in dan check-out belum diuji karena butuh nomor identitas tamu.

**Meja Layanan jalan** dari permintaan, catatan internal, selesai, sampai dibuka kembali. Temuannya kecil (R112 s.d. R115).

**Persetujuan belum menahan apa pun untuk Owner.** Setelah alur dipasang, PR yang diajukan langsung "Disetujui" tanpa catatan penyetuju (S34).

**Sebagian besar fitur paket mati secara bawaan.** Di halaman Fitur Bisnis, 31 dari 33 saklar mati (bagian 1).

Yang perlu dibereskan sejauh ini: POS di bagian 2 (S1 s.d. R4), restoran di bagian 4 (T1 s.d. T3 tingkat Tinggi, S7 s.d. R18), Persediaan di bagian 5 (R19 s.d. R21), Pembelian di bagian 6 (S11 s.d. R26), Penjualan di bagian 7 (T4 tingkat Tinggi, S13, R27 s.d. R33), Akuntansi di bagian 8 (T5 tingkat Tinggi, S14 s.d. S16, R34 s.d. R39), Keuangan di bagian 9 (T6 tingkat Tinggi, S17, R40 s.d. R46), Aset Tetap di bagian 10 (T7 tingkat Tinggi, S18, R47 s.d. R51), HRM di bagian 11 (T8 s.d. T10 tingkat Tinggi, S19 s.d. S23, R52 s.d. R61), Sewa di bagian 12 (T11 dan T12 tingkat Tinggi, S24, S25, R62 s.d. R68), Manufaktur di bagian 13 (T13 tingkat Tinggi, R69 s.d. R73), Proyek dan Tugas di bagian 14 (R74 s.d. R78), Penambangan di bagian 15 (S26, S27, R79 s.d. R82), Canvassing di bagian 16 (S28, R83 s.d. R86), Urusan Umum di bagian 17 (S29, S30, R87 s.d. R90), Penjangkauan di bagian 18 (T14 tingkat Tinggi, R91 s.d. R94), Obrolan di bagian 19 (R95), Acara di bagian 20 (S31, S32, R96 s.d. R105), Hotel di bagian 21 (S33, R106 s.d. R111), Meja Layanan di bagian 22 (R112 s.d. R115), Persetujuan di bagian 23 (S34, R116), dan Laporan di bagian 24 (T15 tingkat Tinggi, R117).

## 1. Ketersediaan modul

Keterangan: **Jalan** = sesuai harapan. **Bermasalah** = ada tetapi gagal sebagian. **Belum diuji** = menunya ada, alurnya belum saya coba. **Tidak ditemukan** = belum saya temukan di menu.

| Modul (dokumen) | Di aplikasi | Status |
| --- | --- | --- |
| POS | Titik Penjualan | Jalan, lihat temuan |
| Restoran | Restoran | Bermasalah, lihat bagian 4 |
| Persediaan | Persediaan | Stok opname dan riwayat stok jalan, lihat bagian 5 |
| Pembelian | Pembelian | Jalan, ada temuan, lihat bagian 6 |
| Penjualan | Penjualan | Bermasalah, lihat bagian 7 |
| Akuntansi | Akuntansi | Bermasalah, lihat bagian 8 |
| Keuangan | Keuangan | Bermasalah, lihat bagian 9 |
| Aset Tetap | Aset Tetap | Bermasalah, lihat bagian 10 |
| SDM | HRM | Bermasalah, lihat bagian 11 |
| Sewa | Sewa | Bermasalah, lihat bagian 12 |
| Kanvasing | Canvassing | Jalan, ada temuan, lihat bagian 16 |
| Manufaktur | Manufaktur | Bermasalah, lihat bagian 13 |
| Pertambangan | Penambangan | Jalan, ada temuan, lihat bagian 15 |
| Proyek dan Tugas | Proyek dan tugas | Jalan, temuan kecil di bagian 14 |
| Kerjasama | belum ketemu | Tidak ditemukan (masih dicari) |
| General Affairs | Urusan Umum | Jalan sebagian diuji, ada temuan, lihat bagian 17 |
| Outreach | Penjangkauan | Jalan sebagian, prospek tidak bisa disimpan, lihat bagian 18 |
| Live Chat | Obrolan | Diuji sebagian, kirim pesan belum, lihat bagian 19 |
| Acara | Acara | Diuji sebagian, ada temuan, lihat bagian 20 |

Menu lain yang juga tampil: Hotel dan Reservasi (diuji sebagian, ada temuan, lihat bagian 21), Meja Layanan dan Layanan Internal (satu modul, diuji sebagian, lihat bagian 22), Manajemen Cabang, Persetujuan (diuji sebagian, lihat bagian 23), Laporan dan Dasbor (diuji sebagian, lihat bagian 24).

Di pencarian menu (Ctrl+K) ada grup "Switched Off Features": Akun/Pengajuan/Pengaturan Portal, Aturan Cashback, Tingkat Member, Promosi, Diskon, Kurs, Jurnal Berulang, Anggaran. Semuanya mati secara bawaan dan bisa dinyalakan. Dokumen menulis loyalti dan portal sebagai "Tersedia", jadi klien baru tidak akan melihatnya sebelum dinyalakan.

Sumber saklarnya ada di Manajemen Cabang, Akses dan Pengaturan Organisasi, **Fitur Bisnis**. Di akun uji ini hanya 2 dari 33 saklar menyala (acara, dan sewa kamar atau janji temu). Yang mati antara lain aset tetap dan penyusutan, anggaran, diskon, keanggotaan, portal, batch dan kedaluwarsa, penilaian kinerja, OKR, pelatihan, kasbon, perencanaan material, dan rekrutmen. Di pencarian menu, grup Aset Tetap belum berisi daftar aset. Ternyata benar karena saklarnya mati: setelah dinyalakan, menu Aset muncul (bagian 10). Angka 2 dari 33 adalah kondisi awal; saat menguji Aset Tetap saya menyalakan 15 saklar (bagian 25). ![saklar atas](screenshots-ultimate/41-fitur-bisnis-mati-bagian-atas.png) ![saklar bawah](screenshots-ultimate/42-fitur-bisnis-mati-bagian-bawah.png)

Manual di menu Bantuan juga memuat bab Kerjasama, tetapi menunya belum saya temukan.

## 2. Temuan

### Sedang

**S1. Dasbor Owner kosong dan menyuruh minta akses ke administrator.** Buka `/dashboard` sebagai Owner paket semua modul. Tampil "Anda belum memiliki Dashboard yang ditetapkan". Harapan: Owner langsung melihat dasbor. ![S1](screenshots-ultimate/01-dasbor-owner-kosong.png)

**S2. Mulai Cepat memuat terus.** Buka Mulai Cepat (`/getting-started`). Lebih dari 60 detik, dua kali muat, tetap berputar. Tombol "Sembunyikan" dan "Tampilkan kartu bilah sisi" tampil bersamaan. ![S2](screenshots-ultimate/02-mulai-cepat-memuat-terus.png)

**S3. Daftar transaksi menyesatkan untuk pecah pembayaran.** Jual Rp 36.000, bayar Tunai 20.000 + Transfer 16.000. Di daftar, kolom Metode Pembayaran hanya menulis "Tunai". Kolom berjudul "Laporan disimpan" isinya nomor sesi kas (mestinya "Sesi Kas"). Detail transaksi sudah benar. ![S3](screenshots-ultimate/06-daftar-transaksi-split-tampil-tunai-saja.png)

**S4. Jam struk beda dengan jam di detail transaksi.** Struk menulis 05:12, detail menulis 12:12 (WIB). Struk dan sesi kas mengikuti jam perangkat (browser uji memakai UTC), detail tidak. ![S4](screenshots-ultimate/05-pos-split-bayar-struk.png) ![S4 detail](screenshots-ultimate/14-refund-detail.png)

**S5. Pesan salah berbahasa teknis saat tambah produk.** Isi stok atau harga minus. Muncul "Skus.0.stocks.0.stock_qty minimal bernilai 0." atau "Skus.0.prices.0.price minimal bernilai 0.", dan hanya satu kesalahan per kali simpan. Penolakannya sudah benar. ![S5 stok](screenshots-ultimate/03-produk-stok-negatif-pesan-teknis.png) ![S5 harga](screenshots-ultimate/04-harga-negatif-pesan-teknis.png)

**S6. Perlu dicek: kolom Harga Satuan terbaca sebagai kolom kata sandi.** Di keranjang POS, browser uji menutup isi Harga Satuan (kotak abu-abu), begitu juga kolom jumlah pertama saat pecah pembayaran. Saya tidak bisa memastikan apa yang dilihat kasir. Cek di perangkat asli apakah angkanya terlihat. ![S6](screenshots-ultimate/12-diskon-terlalu-besar-ditolak.png)

### Rendah

- **R1.** Diskon baris diisi `-5000` berubah diam-diam menjadi 5000, tanpa pemberitahuan.
- **R2.** Terminal POS menampilkan kategori "Lain-lain (0)" padahal satu-satunya produk tidak berkategori.
- **R3.** Pencarian Ctrl+K menampilkan "Recently Opened" dari akun lain yang sebelumnya dipakai di browser yang sama. Riwayat tidak dipisah per akun.
- **R4.** Bawaan akun berbahasa Inggris. Saat diganti ke Indonesia, sempat tampil "Not available right now." selama memuat.

## 3. Uji POS dan pembayaran

| Uji | Hasil |
| --- | --- |
| Buka sesi sebelum ada stok | Ditolak: "Gudang ini tidak memiliki stok yang dapat dijual" |
| Saldo awal minus | Ditolak |
| Buka sesi saldo awal Rp 200.000 | Jalan |
| Diskon baris melebihi harga | Ditolak, tombol Bayar mati ([gambar](screenshots-ultimate/12-diskon-terlalu-besar-ditolak.png)) |
| Bayar tunai kurang | Ditolak, tampil kekurangan ([gambar](screenshots-ultimate/13-bayar-kurang-ditolak.png)) |
| Pecah pembayaran tunai + transfer | Jalan ([struk](screenshots-ultimate/05-pos-split-bayar-struk.png)) |
| Refund melebihi jumlah dibeli | Dibatasi otomatis ke jumlah beli, alasan wajib |
| Refund 1 dari 2 barang (Rp 18.000) | Jalan ([gambar](screenshots-ultimate/14-refund-detail.png)) |
| Kas keluar ke akun kas POS | Ditolak: "Akun lawan tidak boleh menjadi akun kas POS." |
| Kas keluar Rp 500.000, isi laci Rp 202.000 | Ditolak ([gambar](screenshots-ultimate/07-kas-keluar-melebihi-laci-ditolak.png)) |
| Kas keluar Rp 10.000 | Jalan, kas diharapkan jadi Rp 192.000 ([gambar](screenshots-ultimate/08-kas-keluar-tercatat.png)) |
| Tahan dan lanjutkan pesanan | Jalan ([gambar](screenshots-ultimate/09-pesanan-tertahan.png)) |
| Void penjualan | Jalan, alasan wajib, total hari ini ikut berkurang ([gambar](screenshots-ultimate/10-void-penjualan.png)) |
| Tutup sesi tanpa hitungan kas | Ditolak |
| Tutup sesi kurang Rp 2.000 | Ada peringatan selisih, lalu tertutup ([gambar](screenshots-ultimate/11-tutup-sesi-selisih.png)) |

Belum diuji di POS:

- QRIS (tombolnya mati di layar bayar; kemungkinan perlu pengaturan pembayaran online).
- Kirim struk lewat WhatsApp atau email (dimatikan di konfigurasi POS).
- Cetak struk, mode offline, diskon dari daftar promo, member.

## 4. Restoran

### Yang harus disiapkan sendiri dulu

Akun Ultimate tidak berisi lantai, area, meja, atau stasiun dapur. Saya buat data UJI sendiri, lalu menyalakan "Mode Restoran" di Konfigurasi POS (Pengaturan POS Lanjutan). ![tanpa lantai](screenshots-ultimate/15-resto-belum-ada-lantai.png) ![denah](screenshots-ultimate/17-denah-meja.png)

### Temuan tingkat Tinggi

**T1. Mode Restoran mati secara bawaan dan tidak ada petunjuk.** Harapan: paket dengan modul Restoran langsung bisa melayani meja. Kenyataan: terminal POS hanya punya Takeaway/Delivery, meja diabaikan, dan pesanan dari QR tidak bisa dibayar (tombol mati, pesan "Terminal POS belum disiapkan untuk pesanan restoran." tanpa tautan). Mengatur mesin kasir ke "Ritel dan Restoran" tidak cukup. Saklarnya ada di Konfigurasi POS, tab Restoran, bagian lanjutan. ![tanpa dine in](screenshots-ultimate/16-pos-tanpa-dine-in.png) ![tidak bisa dibayar](screenshots-ultimate/26-resto-pesanan-tidak-bisa-dibayar.png) ![saklar mati](screenshots-ultimate/27-mode-restoran-mati-di-pos.png) ![setelah dinyalakan](screenshots-ultimate/28-pos-mode-restoran-tab-meja.png)

**T2. Resep boleh memakai satuan yang salah, lalu pembayaran gagal.** Beras distok dalam kg, resep diisi satuan "Pieces" dan tersimpan. Saat menu dibayar muncul "Terjadi Kesalahan" tanpa sebab. Setelah resep diubah ke 0,2 kg, penjualan jalan dan stok turun 10 ke 9,8. ![resep](screenshots-ultimate/19-resep-satuan-pcs-untuk-beras-kg.png) ![gagal](screenshots-ultimate/20-resto-bayar-menu-resep-error.png) ![jalan](screenshots-ultimate/21-resto-menu-resep-terbayar-struk.png)

**T3. Pesan antar tidak bisa dinyalakan.** Saya buat koneksi "UJI GoFood Manual", lalu Catat Pesanan Antar. Saat disimpan ditolak: "Pesan antar makanan belum diaktifkan untuk cabang ini.", tanpa menyebut tempatnya. Manual di aplikasi menulis "Nyalakan pesan antar di Setup Cabang". Menu Setup Cabang tidak ada di bilah sisi maupun pencarian, dan alamat `/client-master/branch-setup` langsung pindah ke Dashboard Canvassing tanpa pesan (dicoba 2 kali). Saklarnya juga tidak ada di Konfigurasi Restoran, Konfigurasi POS, Kelola Cabang, atau Fitur Bisnis. Akibatnya pesanan antar manual dan pemetaan menu tidak bisa diuji. ![ditolak](screenshots-ultimate/39-pesan-antar-ditolak-belum-diaktifkan.png) ![manual](screenshots-ultimate/40-panduan-pesan-antar-nyalakan-di-setup-cabang.png) ![pindah halaman](screenshots-ultimate/43-setup-cabang-loncat-ke-dasbor-canvassing.png)

### Temuan tingkat Sedang

- **S7. Warna meja "Siap Diantarkan" sama dengan "Tersedia".** Meja terisi yang makanannya siap tampak seperti meja kosong. ![denah](screenshots-ultimate/32-denah-u1-siap-u2-terisi.png) ![terisi sama dengan kosong](screenshots-ultimate/29-denah-warna-terisi-sama-dengan-kosong.png)
- **S8. Item pesanan bisa dihapus tanpa alasan** (masih sama seperti ronde resto). ![hapus](screenshots-ultimate/25-resto-hapus-item-tanpa-alasan.png)
- **S9. Tombol Bayar aktif padahal item belum disajikan.** Ditolak baru setelah layar pembayaran diisi ("Pesanan memiliki item yang belum disajikan."), tanpa petunjuk harus ke mana. Di terminal POS, item berlabel "Siap Diantarkan" tetap berlabel itu setelah disajikan, jadi kasir tidak bisa membedakan. ![ditolak](screenshots-ultimate/34-bayar-ditolak-item-belum-disajikan.png)
- **S10. Bahan mentah bisa dijual Rp 0 di kasir ritel.** Produk bahan (UJI Beras) yang tanpa harga tetap tampil dan bisa dipilih di terminal.

### Temuan tingkat Rendah

- **R5.** Tombol di Antrean Produksi berbunyi "Sampaikan", mestinya "Sajikan". ![antrean](screenshots-ultimate/35-antrean-produksi-tombol-sampaikan.png)
- **R6.** "Kirim ke Dapur" mati saat Jumlah Tamu kosong, tetapi pesan di bawahnya tidak menyebut jumlah tamu.
- **R7.** Daftar pilihan meja masih menawarkan meja yang baru saja terisi (penyimpanan tetap ditolak).
- **R8.** Jumlah tamu minus tidak dicegah di layar, baru ditolak saat dikirim.
- **R9.** Menu tanpa resep tampil "Stok Habis"; menu dengan resep tidak menampilkan sisa porsi.
- **R10.** Produk baru tidak masuk kanal Restoran, jadi halaman Menu restoran kosong sampai kanalnya ditambah. ![menu](screenshots-ultimate/18-resto-menu-item.png)
- **R11.** Saat edit resep, pilihan tipe komponen tampil kosong. "Area" diterjemahkan "Luas". Nomor meja di denah keluar dari kotaknya.
- **R12.** Di koneksi GoFood, "Jeda Toko" mati dengan keterangan "Peran Anda tidak diizinkan melakukan ini." padahal saya Owner. Menurut manual, jeda toko memang hanya untuk GrabFood, jadi keterangannya salah. ![jeda](screenshots-ultimate/38-koneksi-antar-jeda-toko-tidak-diizinkan.png)
- **R13.** Daftar item di Catat Pesanan Antar berisi semua produk, termasuk bahan mentah (UJI Beras) dan produk di luar kanal Restoran.
- **R14.** Hitung fisik diisi `-1`: tombol Simpan mati, tetapi keterangannya "Isi Bahan dan Kuantitas" padahal keduanya sudah diisi, dan pratinjau "-1 kg" tidak diberi warna merah. ![minus](screenshots-ultimate/46-hitung-fisik-minus-ditolak.png)
- **R15.** Jenis catatan untuk limbah tertulis "Sisa Bahan", padahal di tempat lain disebut bahan terbuang. Salah satu pilihan alasannya "Alasan Bahan Tersisa", terbaca seperti judul kolom, bukan alasan.
- **R16.** Prakiraan Bahan menulis "Stok dalam sistem" 8,8 kg, sedangkan halaman stok 9 kg. Selisih 0,2 kg cocok dengan satu porsi di pesanan terbuka (saklar "Hitung Bahan Pesanan Terbuka" menyala), tetapi labelnya tidak bilang begitu. "Perkiraan Habis 01.11 – 01.11" tanpa tanggal, dan batas awal sama dengan batas akhir. ![prakiraan](screenshots-ultimate/47-prakiraan-bahan.png)
- **R17.** Di Konfigurasi Prakiraan Bahan, "Metode Pembagian" dan "Jendela Tingkat Pemakaian" kosong dan kotaknya gepeng seperti garis. ![pilihan kosong](screenshots-ultimate/49-konfigurasi-prakiraan-pilihan-kosong.png)
- **R18.** Halaman Stok Bahan, Prakiraan, dan Selisih Bahan ada di bilah sisi (Restoran, Dapur dan Bahan), tetapi tidak muncul di daftar pencarian menu Ctrl+K.

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Tamu 10 di meja kapasitas 4 | Ditolak ([gambar](screenshots-ultimate/30-resto-tamu-melebihi-kapasitas-ditolak.png)) |
| Jumlah tamu -2 | Ditolak: "Jumlah tamu minimal bernilai 1." |
| Pesanan meja dari POS, kirim ke dapur | Jalan ([gambar](screenshots-ultimate/31-resto-pesanan-meja-dikirim-ke-dapur.png)) |
| Pesanan kedua di meja yang sama dari POS | Ditolak: "Meja memiliki pesanan yang masih terbuka" ([gambar](screenshots-ultimate/33-pesanan-kedua-meja-sama-ditolak.png)) |
| Dua pesanan QR di meja yang sama | Digabung ke satu pesanan ([gambar](screenshots-ultimate/23-resto-pesanan-qr-digabung.png)) |
| Menu di halaman QR tamu | Hanya produk kanal Restoran, bahan mentah tidak tampil ([gambar](screenshots-ultimate/22-qr-menu-tamu.png)) |
| Kirim ke dapur sebagian | Hanya item yang dikonfirmasi yang terkirim ([gambar](screenshots-ultimate/24-resto-kirim-dapur-hanya-yang-dikonfirmasi.png)) |
| Sajikan lalu bayar tunai | Jalan, struk memuat meja dan jumlah tamu ([gambar](screenshots-ultimate/36-resto-tagihan-meja-lunas-struk.png)) |
| Meja setelah lunas | Otomatis kosong ([gambar](screenshots-ultimate/37-denah-u1-kosong-lagi-setelah-lunas.png)) |
| Komisi koneksi antar 150% | Ditolak: "Persentase komisi maksimal bernilai 100." |
| Bahan berkurang sesuai resep (2 porsi, 0,2 kg per porsi) | Stok 10 menjadi 9,6 kg |
| Pilihan bahan di Stok Bahan | Hanya bahan yang ada di resep |
| Limbah 100 kg, melebihi stok | Ditolak, pratinjau merah dan Simpan mati ([gambar](screenshots-ultimate/44-limbah-melebihi-stok-simpan-mati.png)) |
| Limbah 0,1 kg, alasan Gagal Dimasak | Tercatat ADJ/2026/12/0001, stok 9,6 ke 9,5 kg |
| Hitung fisik 9 kg | Tercatat ADJ/2026/12/0002, stok 9,5 ke 9 kg, langsung diposting tanpa persetujuan ([gambar](screenshots-ultimate/45-limbah-dan-stok-opname-tercatat.png)) |
| Prakiraan porsi | 44 porsi dari 8,8 kg, terjual hari ini 2 ([gambar](screenshots-ultimate/47-prakiraan-bahan.png)) |
| Laporan selisih bahan | Teoretis 0,4 kg, limbah 0,1, kurang 0,5, bersih 0,6 kg; angkanya cocok ([gambar](screenshots-ultimate/48-laporan-selisih-bahan.png)) |

Belum diuji: batas persentase selisih yang memerlukan persetujuan (Pengaturan Bahan Lanjutan).

### Cek ulang temuan ronde resto

Temuan dari laporan modul resto, dicoba lagi di akun Ultimate:

| Temuan ronde resto | Hasil di Ultimate |
| --- | --- |
| K1, tagihan tidak bisa dibayar | Tidak muncul setelah "Mode Restoran" dinyalakan: tagihan meja lunas |
| T1, diskon baris tidak divalidasi | Diskon melebihi harga ditolak. Minus diubah diam-diam jadi positif (R1) |
| T2, resep tanpa satuan | Sekarang ada pilihan satuan, tetapi satuan yang salah masih bisa disimpan (T2 di atas) |
| T3, void pesanan tersaji tanpa alasan | **Sudah beres.** Alasan wajib, tombol mati saat kosong atau hanya spasi ([item disajikan](screenshots-ultimate/448-resto-ulang-item-disajikan.png), [minta alasan](screenshots-ultimate/449-resto-ulang-void-minta-alasan.png), [hanya spasi](screenshots-ultimate/450-resto-ulang-void-alasan-spasi.png)) |
| T4, tamu QR bisa memesan bahan baku | Tidak muncul: menu tamu hanya produk kanal Restoran |
| T5, halaman QR tanpa login tanpa teks | Belum dicek ulang (harus keluar dari akun, sesi login Anda akan hilang) |
| S1, tamu melebihi kapasitas | Sudah ditolak |
| S2, reservasi tanggal lewat | **Sudah beres.** Ditolak: "Tanggal reservasi tidak boleh di masa lalu." ([daftar](screenshots-ultimate/444-resto-ulang-daftar-pemesanan.png), [isian](screenshots-ultimate/445-resto-ulang-form-pemesanan-tanggal-lewat.png), [ditolak](screenshots-ultimate/446-resto-ulang-tanggal-lewat-ditolak.png)) |
| S3, bahan baku bisa dijual Rp 0 | Masih bisa di kasir ritel (S10) |
| S4 (biaya stok masuk), S5 (menu habis di keranjang tamu) | Belum dicek ulang |

Pesanan yang dipakai untuk uji void tetap terbuka, void tidak saya teruskan ([sebelum disajikan](screenshots-ultimate/447-resto-ulang-pesanan-u2.png)).

## 5. Persediaan

### Temuan tingkat Rendah

- **R19.** Dialog selesaikan stok opname menampilkan tulisan "Peringatan Penyelesaian Stok Opname", seperti judul yang belum diisi kalimat peringatannya. ![label](screenshots-ultimate/50-stok-opname-peringatan-label.png)
- **R20.** Riwayat Stok memakai istilah Inggris di kolom Referensi ("Stock Take", "Stock Adjustment", "Purchase Receipt", "Purchase Return", "Pos Transaction Refund", tanpa nomor dokumen) dan Catatan ("Stock take adjustment: ... (variance: -1.0000)"). ![riwayat](screenshots-ultimate/53-riwayat-stok.png)
- **R21.** Pesan jual melebihi stok bertanda baca ganda: "Stok yang tersisa hanya sebanyak ini.: 9 kg".

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Stok opname baru untuk Gudang Utama | Item terisi otomatis dengan jumlah sistem yang benar (19 pcs dan 9 kg), nomor STK/2026/12/0001 |
| Selesaikan tanpa ada item dihitung | Diperingatkan item akan memakai jumlah sistem, saya batalkan ([gambar](screenshots-ultimate/51-stok-opname-item-belum-dihitung.png)) |
| Jumlah aktual -5 | Ditolak: "Jumlah Aktual minimal bernilai 0." |
| Jumlah aktual 18 (sistem 19), lalu selesaikan | Selisih -1, status Selesai, stok di kasir jadi 18 ([gambar](screenshots-ultimate/52-stok-opname-selesai.png)) |
| Riwayat Stok | Semua gerak stok hari ini tercatat dengan saldo sesudahnya: jual, refund, void, limbah, hitung fisik, opname |
| Jual 10 kg saat stok 9 kg | Ditolak di keranjang, jumlah berhenti di 9 ([gambar](screenshots-ultimate/54-pos-jual-melebihi-stok-ditolak.png)) |

Belum diuji: transfer stok (hanya ada satu gudang), nomor seri, stok cadangan, menu Kualitas, dan jurnal akuntansi dari opname.

## 6. Pembelian

Alur pesan, terima, faktur, bayar, dan retur jalan. Stok UJI Beras cocok: 9 kg, jadi 14 kg setelah terima, jadi 13 kg setelah retur.

### Temuan tingkat Sedang

- **S11. Tombol "Buat Retur" di penerimaan barang mati walau barang sudah diterima.** GR/2026/12/0001 sudah Disetujui dan stok sudah masuk, tetapi keterangannya "Retur hanya dapat dibuat setelah barang diterima". Retur baru bisa dibuat lewat menu Retur Pembelian, dan di sana penerimaan yang sama bisa dipilih. ![tombol retur mati](screenshots-ultimate/63-tombol-retur-mati.png)
- **S12. Halaman tagihan pembayaran yang belum dibayar hampir kosong.** Saat Draf dan Disetujui, halaman PAY-P/2026/12/0001 hanya menampilkan Faktur Referensi, tanpa jumlah tagihan, tanggal, atau metode. Rinciannya baru muncul setelah ditandai dibayar.

### Temuan tingkat Rendah

- **R22.** Kolom alasan di form Retur Pembelian (dan Retur Penjualan) berlabel "Hapus permanen retur ini?". ![label retur](screenshots-ultimate/64-label-alasan-retur-salah.png)
- **R23.** Tanggal terima diisi 25 Des 2026 06:15, tetapi tampil "24 Desember 2026". Browser uji memakai UTC. Dugaan saya jam disimpan memakai zona perusahaan lalu ditampilkan memakai zona perangkat. Di perangkat WIB mungkin tidak muncul; cek di perangkat WITA atau WIT. Di Penjualan sama: surat jalan dan pembayaran tertulis 24 Des, termasuk "Tanggal Diterima" yang isinya hanya tanggal. ![tanggal terima](screenshots-ultimate/58-terima-draf-tanggal-24.png)
- **R24.** Peringatan "Siapkan Ini Terlebih Dahulu: Tambah Pemasok" tetap tampil setelah pemasok dibuat dan dipilih. ![peringatan pemasok](screenshots-ultimate/55-po-peringatan-pemasok-tetap-tampil.png)
- **R25.** "Buat Tagihan Otomatis" menjanjikan tagihan "saat faktur disimpan", tetapi setelah disimpan faktur menulis "Tidak Ada Tagihan Pembayaran". Tagihan baru muncul setelah faktur diajukan. ![tanpa tagihan](screenshots-ultimate/60-faktur-tanpa-tagihan.png) ![dengan tagihan](screenshots-ultimate/61-faktur-dengan-tagihan.png)
- **R26.** Jumlah -3 di Permintaan Pembelian ditolak dengan pesan "Jumlah wajib diisi", padahal sudah diisi.

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Buat pemasok dari form pesanan | UJI Pemasok Beras terbuat |
| Pesanan 5 kg x Rp 12.000, lalu ajukan | PO/2026/12/0001, Rp 60.000, langsung Disetujui untuk Owner ([gambar](screenshots-ultimate/56-po-dibuat.png)) |
| Terima 8 kg dari pesanan 5 kg | Ditolak ([gambar](screenshots-ultimate/57-terima-lebih-ditolak.png)) |
| Terima 5 kg, lalu ajukan | GR/2026/12/0001, stok 9 ke 14 kg, biaya satuan 12.000 ([gambar](screenshots-ultimate/59-terima-disetujui-stok-14.png)) |
| Faktur Rp 90.000 untuk pesanan Rp 60.000 | Ditolak: "Total faktur melebihi total pesanan pembelian." |
| Faktur Rp 60.000, lalu ajukan | INV-P/2026/12/0001, Belum Dibayar, tagihan PAY-P/2026/12/0001 |
| Tandai dibayar tanpa metode | Ditolak: "Pilih metode pembayaran sebelum menandai pembayaran sebagai lunas" |
| Tandai dibayar, Transfer Bank | Pembayaran dan faktur Dibayar, sisa Rp 0 ([gambar](screenshots-ultimate/62-pembayaran-dibayar.png)) |
| Retur 8 kg dari terima 5 kg | Ditolak |
| Retur 1 kg, ajukan, selesaikan | RTN-P/2026/12/0001 Selesai, stok 14 ke 13 kg ([gambar](screenshots-ultimate/65-retur-selesai.png)) |
| Riwayat Stok | Terima dan retur tercatat dengan saldo yang benar ([gambar](screenshots-ultimate/66-riwayat-stok-pembelian.png)) |
| Permintaan pembelian tanpa SKU | Ditolak |
| Permintaan pembelian 3 kg | PR/2026/12/0001 tersimpan sebagai Draf ([gambar](screenshots-ultimate/67-permintaan-pembelian.png)) |

Belum diuji: RFQ, penawaran pemasok, mengubah permintaan menjadi pesanan, perencanaan pembelian, biaya landed dan logistik, dan jurnal akuntansi dari pembelian.

## 7. Penjualan

Diuji: tambah pelanggan, pesanan 25 pcs (stok 18), konfirmasi pelanggan, surat jalan, faktur, pembayaran, dan retur.

### Temuan tingkat Tinggi

**T4. Status pesanan menulis selesai padahal baru sebagian.** Pesanan SO/2026/12/0001: 25 pcs, Rp 450.000. Setelah dikirim 10 pcs, status pesanan menjadi "Terkirim". Setelah faktur Rp 180.000 dibayar, menjadi "Dibayar". Tombol "Buat Surat Jalan" dan "Buat Faktur Penjualan" hilang dari halaman pesanan. Pesanannya masih bisa dipilih dari form Pengiriman dan Faktur di menu (saya tidak menyimpan dokumen kedua setelah status Dibayar), tetapi pemilik yang melihat pesanan akan mengira sudah beres. Sebaliknya, surat jalan yang sudah disetujui justru berstatus "Sebagian". Harapan: pesanan "Terkirim sebagian" dan "Dibayar sebagian", tombol tetap ada. ![pesanan Dibayar](screenshots-ultimate/85-so-berstatus-dibayar.png) ![surat jalan Sebagian](screenshots-ultimate/73-sj-disetujui-berstatus-sebagian.png) ![sisa 15](screenshots-ultimate/74-sj-sisa-15-masih-bisa.png)

### Temuan tingkat Sedang

- **S13. Pembayaran pelanggan bisa diterima tanpa metode pembayaran.** Di PAY-S/2026/12/0001 saya tekan "Tandai Diterima" dengan Metode Pembayaran kosong. Diterima, dan faktur jadi Dibayar dengan metode "—", sehingga tidak ketahuan uang masuk ke kas atau bank. Di Pembelian hal yang sama ditolak. ![form tanpa metode](screenshots-ultimate/77-tandai-diterima-tanpa-metode.png) ![diterima](screenshots-ultimate/78-pembayaran-diterima-tanpa-metode.png)

### Temuan tingkat Rendah

- **R27.** Surat jalan Draf tidak bisa diubah (hanya Ajukan dan Hapus), padahal pesan di form pengiriman menyuruh "Ubah atau hapus pengiriman tersebut". Salah isi jumlah harus hapus dan buat ulang. ![pesan ubah atau hapus](screenshots-ultimate/72-sj-jumlah-dicadangkan-draf.png) ![draf tanpa Ubah](screenshots-ultimate/70-sj-draf-25.png)
- **R28.** Halaman detail surat jalan tidak menampilkan gudang sumber.
- **R29.** Tabel tagihan di faktur menulis Tanggal Terjadwal "—", padahal tagihannya berjadwal 25 Desember 2026. ![tabel tagihan](screenshots-ultimate/76-faktur-diajukan-tagihan.png)
- **R30.** Riwayat Status memakai kode Inggris ("Sales Order Auto Awaiting Customer Response", "Delivery Approved"), dan "Catat Konfirmasi Pelanggan" tidak menambah baris riwayat.
- **R31.** Tombol "Hapus" tetap aktif di faktur yang sudah dibayar. Penolakannya baru muncul setelah dikonfirmasi, dengan salah ketik "tidak dapat di hapus". ![hapus ditolak](screenshots-ultimate/81-hapus-faktur-dibayar-ditolak.png)
- **R32.** Saat form surat jalan masih memuat, sempat tampil "Pesanan penjualan tidak memiliki item".
- **R33.** Perlu dicek: setelah surat jalan draf DO/2026/12/0001 dihapus, surat jalan berikutnya memakai nomor yang sama. Untuk audit, nomor biasanya tidak dipakai ulang.

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Tambah pelanggan dari form pesanan | UJI Pelanggan Toko terbuat |
| Ajukan pesanan, lalu catat konfirmasi pelanggan | SO/2026/12/0001 Terkonfirmasi ([gambar](screenshots-ultimate/68-so-terkonfirmasi.png)) |
| Surat jalan 25 pcs saat stok 18 | Diberi peringatan, tersimpan sebagai Draf, ditolak saat diajukan: "Tersedia: 18. Diminta: 25." ([peringatan](screenshots-ultimate/69-sj-peringatan-stok-kurang.png), [ditolak](screenshots-ultimate/71-sj-ajukan-ditolak-stok.png)) |
| Jumlah pesanan yang dipakai draf | Tercadang, lepas lagi setelah draf dihapus |
| Kirim 10 pcs | Disetujui, stok 18 ke 8 |
| Faktur Rp 500.000 untuk pesanan Rp 450.000 | Ditolak ([gambar](screenshots-ultimate/75-faktur-melebihi-total-ditolak.png)) |
| Faktur Rp 180.000 dengan tagihan otomatis, lalu ajukan | INV-S/2026/12/0001, tagihan PAY-S/2026/12/0001, lalu Dibayar ([gambar](screenshots-ultimate/79-faktur-dibayar.png)) |
| Bayar Rp 50.000 pada faktur yang sudah lunas | Ditolak ([gambar](screenshots-ultimate/80-bayar-lebih-ditolak.png)) |
| Hapus faktur yang sudah dibayar | Ditolak |
| Retur 12 pcs dari kiriman 10 pcs | Ditolak ([gambar](screenshots-ultimate/82-retur-jual-melebihi-ditolak.png)) |
| Retur 2 pcs, ajukan | RTN/2026/12/0001 Disetujui, stok 8 ke 10 ([gambar](screenshots-ultimate/83-retur-jual-disetujui.png)) |
| Riwayat Stok | Kirim dan retur tercatat dengan saldo yang benar ([gambar](screenshots-ultimate/84-riwayat-stok-penjualan.png)) |

Belum diuji: penawaran penjualan, negosiasi dan penolakan pelanggan, kirim ulang ke pelanggan dan tautan pembayaran (sengaja tidak, supaya tidak ada pesan keluar), nota kredit atau pengembalian uang untuk retur pada faktur lunas, pajak (saklarnya terkunci), multi pembayaran, dan jurnal akuntansi dari penjualan.

## 8. Akuntansi

Diuji: daftar jurnal, jurnal manual (tidak seimbang, seimbang, posting, balik), periode, neraca saldo, laba rugi, dan neraca.

### Temuan tingkat Tinggi

**T5. Penjualan tidak otomatis masuk pembukuan.** Setelah faktur INV-S/2026/12/0001 (Rp 180.000) diajukan dan dibayar, tidak ada jurnal penjualan sama sekali, padahal halaman faktur menyatakan bahwa faktur yang diterbitkan menjadi piutang dan memposting pendapatan ke pembukuan. Jurnalnya baru ada setelah saya tekan "Ekspor ke Jurnal" di faktur dan di pembayaran, satu per satu. Jurnal hasil ekspor manual itu pun berdeskripsi "Diposting otomatis". POS dan Pembelian membuat jurnal sendiri. Akibatnya pemilik yang tidak tahu harus mengekspor akan melihat pendapatan dan piutang lebih kecil dari sebenarnya. Retur penjualan 2 pcs juga tidak membuat jurnal, jadi pendapatan tidak dikurangi. ![daftar jurnal tanpa penjualan](screenshots-ultimate/88-jurnal-tanpa-penjualan.png) ![jurnal faktur hasil ekspor](screenshots-ultimate/89-jurnal-faktur-hasil-ekspor.png) ![jurnal pembayaran hasil ekspor](screenshots-ultimate/90-jurnal-pembayaran-hasil-ekspor.png)

### Temuan tingkat Sedang

- **S14. Jurnal bisa diposting ke akun induk.** Pilihan akun di form jurnal ikut menampilkan akun induk (1-000 Aset, GRP11, dan lainnya). Saya posting Rp 1.000 ke "1-000 Aset", berhasil, dan neraca menampilkan baris "Aset Rp 1.000" di bawah kelompok Aset. Harapan: hanya akun rincian yang bisa dipilih. Jurnalnya sudah saya balik. ![jurnal ke akun induk](screenshots-ultimate/99-jurnal-akun-induk-diposting.png) ![neraca memuat akun induk](screenshots-ultimate/100-neraca-akun-induk.png)
- **S15. Menu tingkat tiga tidak bisa dibuka saat bilah sisi diciutkan.** Akuntansi lalu "Jurnal dan Buku Besar" tidak membuka apa pun, baik diklik, disorot, maupun dari keyboard. Jalan lain: pencarian menu (Ctrl+K). ![submenu tidak terbuka](screenshots-ultimate/86-menu-tingkat-tiga-tidak-bisa-dibuka.png)
- **S16. Laba Rugi dan Neraca memperingatkan jurnal draf yang tidak ada.** Keduanya menulis "1 jurnal masih berstatus draf atau menunggu peninjauan", padahal daftar jurnal tanpa filter hanya berisi jurnal yang sudah diposting atau dibalik. Pemilik akan mencari jurnal yang tidak ada dan ragu pada angkanya. ![peringatan draf](screenshots-ultimate/98-laba-rugi-peringatan-draf.png)

### Temuan tingkat Rendah

- **R34.** Neraca Saldo, kolom "Saldo Akhir", menampilkan total debit dan kredit sekaligus, bukan saldo bersih. Contoh Kas: debit 284.000 dan kredit 48.000, padahal saldonya debit 236.000. ![neraca saldo](screenshots-ultimate/97-neraca-saldo.png)
- **R35.** Tanggal di bulan yang sudah ditutup memang ditolak, tetapi pesannya menyesatkan: "Tidak ada periode akuntansi ... Buat periode akuntansi terlebih dahulu" di jurnal baru, dan "Tidak ada periode akuntansi aktif" saat membalik. Periodenya ada, hanya sudah ditutup. ![pesan jurnal bulan ditutup](screenshots-ultimate/93-jurnal-bulan-ditutup-pesan-salah.png) ![pesan balik bulan ditutup](screenshots-ultimate/95-balik-ke-bulan-ditutup-ditolak.png)
- **R36.** Riwayat Status jurnal mencatat "Draf ke Tinjauan tertunda" dua kali, tetapi pembalikan tidak dicatat (tidak ada siapa dan kapan jurnal dibalik). ![dua baris riwayat](screenshots-ultimate/92-jurnal-manual-tinjauan-tertunda.png) ![status Dibalik tanpa riwayat](screenshots-ultimate/101-riwayat-tanpa-catatan-pembalikan.png)
- **R37.** "Dokumen Sumber" di jurnal menampilkan kode internal, bukan nomor dokumen (di gambar saya buramkan).
- **R38.** Di pencarian menu, beberapa baris "Baru dibuka" kosong tanpa nama. ![baru dibuka kosong](screenshots-ultimate/87-pencarian-baru-dibuka-kosong.png)
- **R39.** Penolakan tutup periode diawali kode "#248:". ![tutup periode ditolak](screenshots-ultimate/94-tutup-periode-ditolak.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Jurnal otomatis POS dan Pembelian | Jual, refund, void, kas keluar, selisih kas, terima barang, faktur, bayar, dan retur masuk jurnal |
| Jurnal tidak seimbang (50.000 dan 40.000) | Ditolak (![jurnal tidak seimbang](screenshots-ultimate/91-jurnal-tidak-seimbang-ditolak.png)) |
| Jurnal manual Rp 50.000, lalu posting | Tinjauan tertunda, lalu Sudah Diposting; Ubah dan Hapus terkunci |
| Balik jurnal | Jurnal pembalik dibuat, asalnya berstatus Dibalik (![daftar setelah dibalik](screenshots-ultimate/96-daftar-jurnal-setelah-dibalik.png)) |
| Jurnal baru atau pembalikan di November (sudah ditutup) | Ditolak |
| Tutup Desember saat ada jurnal belum diposting | Ditolak |
| Neraca Saldo | Debit dan kredit sama, Rp 804.000 |
| Laba Rugi Desember | Pendapatan Rp 248.000, beban Rp 2.000, laba Rp 246.000 (setelah ekspor manual penjualan) |
| Neraca | Seimbang, dan memberi tahu bila ada dokumen tanpa jurnal serta akun bersaldo terbalik |

Belum diuji: anggaran dan jurnal berulang (saklarnya mati), mata uang asing, konsolidasi cabang, tinjauan akuntan eksternal, tutup tahun, dan jurnal nilai stok dari opname (barang yang diopname tidak punya harga pokok).

## 9. Keuangan

Diuji: Rekening Bank, Impor Rekening Koran, Aturan Bank, Rekening Bank Kontak, Metode Pembayaran, Settlement Pembayaran, Pembayaran Online, Pusat Biaya, Beban, dan Kategori Beban. Pengaturan Akuntansi dan Faktur Terkait di menu ini membuka halaman yang sama dengan modul Akuntansi, Penjualan, dan Pembelian.

### Temuan tingkat Tinggi

**T6. Beban yang dibayar tidak masuk pembukuan.** Saya buat **EXP/2026/12/0001** (Rp 5.000, tanpa kategori) dan **EXP/2026/12/0002** (Rp 7.000, kategori "UJI Listrik"), keduanya Tunai, lalu "Tandai Sebagai Dibayar". Status keduanya menjadi "Dibayar", tetapi daftar jurnal Desember tetap 18 baris dan tidak ada jurnal beban. Tidak ada tombol posting lain, dan tidak ada peringatan. Padahal keterangan halaman Beban menulis bahwa saat beban diposting sistem membuat jurnal memakai akun dari kategorinya. Form kategori sendiri hanya berisi Nama, Kategori Induk, dan Deskripsi, jadi **akun beban tidak bisa dipilih sama sekali**, walaupun keterangan halamannya menulis setiap kategori dipetakan ke akun beban. Akibatnya kas dan beban di laporan tidak mencatat pengeluaran ini. ![dua beban dibayar](screenshots-ultimate/108-beban-dua-duanya-dibayar.png) ![jurnal tanpa beban](screenshots-ultimate/109-jurnal-tanpa-beban.png) ![form kategori tanpa akun](screenshots-ultimate/107-kategori-beban-tanpa-akun.png)

### Temuan tingkat Sedang

- **S17. Kode pusat biaya kembar diterima.** Setelah "UJI Pusat Biaya Toko" berkode UJI-CC1 dibuat, pusat biaya kedua dengan kode UJI-CC1 juga tersimpan. Harapan: ditolak, apalagi form menyatakan kode diperiksa keunikannya. ![dua kode sama](screenshots-ultimate/103-pusat-biaya-kode-kembar.png)

### Temuan tingkat Rendah

- **R40.** Form rekening bank menampilkan satu pesan wajib isi setiap kali (nama akun dulu, lalu nama bank), bukan semuanya sekaligus. ![validasi satu-satu](screenshots-ultimate/102-bank-validasi-satu-satu.png)
- **R41.** Istilah tidak seragam: menu "Beban" berjudul "Biaya"; menu "Settlement Pembayaran" berjudul "Penyelesaian Pembayaran Online"; tab di Pembayaran Online bertuliskan "Biaya" (dugaan saya terjemahan dari "Charges"); kolom "Akun Penghitung" di daftar aturan bank disebut "Akun Lawan" di formnya.
- **R42.** Total di form beban ditulis "5,000" dengan koma, sedangkan isian dan daftar memakai titik ("5.000").
- **R43.** Daftar aturan bank tidak menampilkan batas nominal minimum dan maksimum. Pilihan akun lawannya juga memuat akun induk (sama seperti S14).
- **R44.** Di bawah nama kategori beban tampil kode internal akun ("...-exp-cat").
- **R45.** Menu baris beban yang sudah "Dibayar" masih menawarkan Ubah dan Hapus (hasilnya belum saya coba).
- **R46.** Kecil-kecil: pesan impor template berbunyi "1 Berhasil dibuat., 1 Dilewati"; judul kedua dialog ubah hanya "Ubah"; halaman "tidak ditemukan" (404) berbahasa Inggris; saklar "Dompet Cashback" tampil di form metode pembayaran padahal fitur Cashback mati.

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Impor template metode pembayaran "Cek atau Giro" bersama "Transfer Bank" yang sudah ada | Satu dibuat, duplikat dilewati |
| Impor Rekening Koran tanpa rekening bank | Ada petunjuk tambah rekening, Simpan mati (![petunjuk](screenshots-ultimate/104-impor-koran-butuh-rekening.png)) |
| Aturan bank dengan minimum 100.000 dan maksimum 50.000 | Ditolak (![batas terbalik](screenshots-ultimate/105-aturan-bank-batas-terbalik.png)) |
| Aturan bank yang benar, pusat biaya, kategori beban | Tersimpan |
| Harga beban minus | Ditolak (![harga minus](screenshots-ultimate/106-beban-harga-negatif.png)) |
| Settlement Pembayaran dan Pembayaran Online | Terbuka, masih kosong |

Belum diuji: rekening bank (nomor rekening tidak saya isikan, itu bagian lu), sehingga impor rekening koran dan rekonsiliasi belum bisa dijalankan sampai selesai; rekening bank kontak (alasan sama); pembayaran online dan settlement (butuh akun payment gateway).

## 10. Aset Tetap

Menu daftar aset baru ada setelah saklar "aset tetap dan penyusutan" dinyalakan di Fitur Bisnis. Sebelum itu grup Aset Tetap hanya berisi pengaturan akuntansi dan data pendukung, tanpa petunjuk bahwa modulnya perlu dinyalakan.

Diuji: buat aset, penyusutan satu aset dan massal, dan penjualan aset. Dua aset uji: **UJI Kulkas** (FA/2026/0001) dan **UJI Meja** (FA/2026/0002, Rp 600.000, 12 bulan).

### Temuan tingkat Tinggi

**T7. Penjualan aset tidak membuat jurnal.** UJI Meja (nilai buku Rp 550.000) saya lepas dengan metode "Terjual" seharga Rp 300.000. Aplikasi menyatakan berhasil, status menjadi "Terjual", nilai buku Rp 0, dan laba/rugi Rp -250.000. Tetapi daftar jurnal tidak bertambah: tetap 19 baris, dan satu-satunya jurnal baru dari modul ini adalah penyusutan. Tombol "Ekspor ke Jurnal" mati dengan keterangan "Jurnal diposting otomatis untuk cabang ini", jadi tidak ada cara memostingnya sendiri. Dialog pelepasan juga tidak menanyakan akun kas atau akun laba/rugi, dan tidak ada peringatan. Akibatnya di buku besar aset dan akumulasi penyusutannya masih ada, sedangkan uang penjualan dan ruginya tidak tercatat. ![rugi di layar](screenshots-ultimate/117-aset-pelepasan.png) ![keterangan jurnal otomatis](screenshots-ultimate/118-pelepasan-tooltip-jurnal.png) ![daftar jurnal halaman 2](screenshots-ultimate/119-jurnal-tanpa-pelepasan.png)

### Temuan tingkat Sedang

- **S18. Nilai sisa yang lebih besar dari biaya diterima.** Biaya Rp 1.200.000 dengan nilai sisa Rp 2.000.000 tersimpan. Ringkasan di form menampilkan jumlah disusutkan Rp -800.000 dan penyusutan bulanan Rp -66.666,667. Di Proses Penyusutan untuk bulan depan, aset ini ditandai "Sepenuhnya Disusutkan" padahal belum pernah disusutkan dan nilai bukunya masih Rp 1.200.000. Harapan: ditolak saat disimpan. ![nilai sisa di form](screenshots-ultimate/110-aset-nilai-sisa-lebih-besar.png) ![tersimpan](screenshots-ultimate/111-aset-tersimpan-nilai-sisa.png)

### Temuan tingkat Rendah

- **R47.** Pesan tolakan bercampur bahasa Inggris: "Useful life months minimal bernilai 1." dan "Disposal proceeds minimal bernilai 0." ![pesan campur](screenshots-ultimate/112-aset-pesan-inggris.png)
- **R48.** Pilihan akun di form aset memuat semua akun, termasuk akun induk dan jenis lain (utang, ekuitas, pendapatan). Bagan akun bawaan juga tidak punya akun beban penyusutan; untuk uji ini saya pakai 5502 Beban Operasional Lainnya. ![pilihan akun](screenshots-ultimate/113-aset-pilihan-akun.png)
- **R49.** Kolom Kategori di daftar aset menampilkan "equipment", sedangkan form dan detail menulis "Peralatan". ![kategori](screenshots-ultimate/114-aset-daftar-kategori.png)
- **R50.** Proses Penyusutan massal untuk bulan yang belum tiba (Juni 2027) tetap menawarkan "Akan Disusutkan" dengan tombol aktif, dan baru ditolak setelah dikonfirmasi. Tolakannya sendiri benar. ![masa depan](screenshots-ultimate/116-penyusutan-masa-depan.png)
- **R51.** Kecil-kecil: saat biaya minus ditolak, dialog konfirmasi tetap terbuka menutupi pesannya; tanggal "2027-01-01" menempel di ujung kalimat "Perubahan berlaku mulai periode berikutnya ..."; aset yang sudah punya jurnal dan sudah terjual masih menawarkan "Hapus" (tidak saya coba).

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Biaya perolehan minus | Ditolak, "Harus lebih besar dari nol" |
| Umur manfaat 0 | Ditolak (lihat R47) |
| Aset tanpa akun penyusutan | Tersimpan, dengan peringatan bahwa penyusutan tidak akan diposting |
| Penyusutan Desember UJI Meja | Nilai buku jadi Rp 550.000; jurnal DEP-20261201-0001 debit 5502, kredit 1601, Rp 50.000 (![jurnal penyusutan](screenshots-ultimate/115-jurnal-penyusutan.png)) |
| Penyusutan bulan yang sama dua kali | Tidak digandakan ("Sudah Diproses") |
| Penyusutan bulan yang belum tiba | Ditolak saat dikonfirmasi |
| Hasil pelepasan minus | Ditolak (lihat R47) |
| Hitungan laba/rugi pelepasan | Benar: Rp 300.000 - Rp 550.000 = Rp -250.000 |

Belum diuji: ubah estimasi, penilaian ulang, jurnal perolehan (perlu pengaturan cabang), dan hapus aset.

## 11. HRM

Diuji: departemen, karyawan, saldo dan pengajuan cuti, penggajian November dan Desember 2026, jurnal gaji, slip gaji, dan kasbon. Dua karyawan uji: **UJI Karyawan Satu** (TK/0, Rp 3.000.000, masuk 25 Desember) dan **UJI Karyawan Dua** (TK/0, Rp 10.000.000, masuk 1 November).

Di Konfigurasi HRM, persetujuan cuti, persetujuan penggajian, dan persetujuan akses slip gaji mati secara bawaan. Saya tidak mengubahnya.

### Temuan tingkat Tinggi

**T8. Tabel tarif PPh 21 bulanan (TER) salah.** Saya bandingkan tabel TER A di aplikasi dengan lampiran PP 58/2023 dari pajak.go.id (https://www.pajak.go.id/sites/default/files/lampiran/Lampiran%20PP58TAHUN2023.pdf).

| Penghasilan bruto sebulan | TER A resmi | TER A di aplikasi |
| --- | --- | --- |
| Rp 8.550.001 - 9.650.000 | 1,75% | 2% |
| Rp 9.650.001 - 10.050.000 | 2% | 2,5% |
| Rp 10.050.001 - 10.350.000 | 2,25% | 3% |
| Rp 10.350.001 - 10.700.000 | 2,5% | 3,5% |
| Rp 12.500.001 - 13.750.000 | 5% | 5,5% |

Tabel di aplikasi juga berhenti di "di atas Rp 150 juta = 22%", sedangkan lampiran resmi berlanjut sampai 34%. Beberapa baris TER B dan C juga berbeda. Akibat nyatanya terlihat di penggajian November: gaji Rp 10.000.000 (TK/0) dipotong PPh 21 **Rp 250.000**, seharusnya **Rp 200.000**. ![tabel TER di aplikasi](screenshots-ultimate/123-bpjs-kosong-ter.png) ![potongan November](screenshots-ultimate/124-pph21-november.png)

**T9. Tarif BPJS 2026 kosong, dan penggajian 2026 menghitung BPJS Rp 0 tanpa peringatan.** Halaman Pengaturan BPJS menampilkan "Tarif Kontribusi BPJS 2026: Tidak ada data", padahal tarif 2025 ada. Penggajian November dan Desember 2026 tetap bisa diproses, disetujui, dan ditandai dibayar dengan semua iuran karyawan dan pemberi kerja Rp 0. Harapan: tarif tahun berjalan terisi, atau proses dihentikan dengan peringatan. ![tarif 2026 kosong](screenshots-ultimate/123-bpjs-kosong-ter.png)

**T10. Slip gaji Desember salah.** Slip SLIP/2026/12/00002 (UJI Karyawan Dua):

- Gaji Pokok dan semua pendapatan **Rp 0**, "Total Pendapatan Rp 0", padahal Gaji Bruto Rp 10.000.000.
- **PPh 21 Rp 1.150.000**, tertulis "Tarif TER 0.0000%", sehingga gaji bersih Rp 8.850.000.
- Harapan: penghasilannya setahun hanya November dan Desember (Rp 20.000.000), di bawah PTKP Rp 54.000.000. PPh Desember seharusnya Rp 0, dan potongan November dikembalikan.

Angka Rp 1.150.000 persis sama kalau aplikasi menganggap gaji 12 bulan penuh tanpa biaya jabatan, lalu menganggap Januari sampai November sudah dipotong 11 x Rp 250.000. Ini dugaan saya dari angkanya, bukan dari kode. ![slip Desember](screenshots-ultimate/127-slip-desember-rincian.png)

### Temuan tingkat Sedang

- **S19. Kode departemen kembar diterima.** Dua departemen berkode UJI-DEP tersimpan. ![kode kembar](screenshots-ultimate/120-departemen-kode-kembar.png)
- **S20. Cuti langsung "Disetujui" walau jenis cutinya "Memerlukan Persetujuan: Ya".** Sebabnya "Wajibkan Persetujuan Cuti" di Konfigurasi HRM mati secara bawaan. "Disetujui Oleh" dan "Disetujui Pada" kosong. Harapan: pengaturan per jenis cuti dipakai, atau bawaan persetujuan dinyalakan. ![cuti disetujui otomatis](screenshots-ultimate/121-cuti-disetujui-otomatis.png)
- **S21. Penggajian yang sudah "Dibayar" tidak bisa dibuatkan slip gaji.** Slip tidak dibuat otomatis. Untuk November, "Buat Slip Gaji" ditolak dengan "Tidak dapat diproses pada status saat ini" dan tombol Buat tertahan. Jadi kalau penggajian ditandai dibayar sebelum slip dibuat, karyawan tidak akan pernah punya slip. ![slip ditolak](screenshots-ultimate/126-slip-gaji-ditolak.png)
- **S22. Slip gaji tidak cocok dengan penggajiannya.** Penggajian Desember diproses saat baru ada satu karyawan (1 item, Rp 3.000.000). Sesudah itu "Buat Slip Gaji" membuat **2** slip, termasuk karyawan yang tidak ada di penggajian. Total slip Rp 13.000.000, total penggajian Rp 3.000.000. ![penggajian Desember](screenshots-ultimate/128-periode-desember-1-orang.png)
- **S23. Jurnal gaji November dicatat di Desember.** Jurnal akrual dan pembayaran dibuat otomatis (bagus), tetapi keduanya bertanggal 25 Desember, periode 2026-12. Akibatnya beban gaji November muncul di laba rugi Desember. ![jurnal gaji](screenshots-ultimate/125-jurnal-gaji-otomatis.png)

### Temuan tingkat Rendah

- **R52.** Form karyawan menulis "Ini dibutuhkan sebelum dokumen ini dapat disimpan: Tambah Jabatan", tetapi simpan tanpa Jabatan berhasil.
- **R53.** Jenis Kelamin sudah terisi "Laki-laki" sebelum dipilih.
- **R54.** Gaji minus ditolak (bagus), tetapi pesannya "Basic salary minimal bernilai 0." dan dialog konfirmasi tetap terbuka.
- **R55.** "Buat Saldo Cuti Otomatis" bawaannya Manual, jadi karyawan baru bersaldo 0 sampai saldo dibuat sendiri. Di dialog buat saldo massal, tahun tertulis "2.026".
- **R56.** Tanggal selesai sebelum tanggal mulai ditolak (bagus), tetapi pesannya diawali "End Date:".
- **R57.** Penggajian yang sudah diproses berstatus **"Memproses"**, seharusnya "Diproses". ![status](screenshots-ultimate/122-payroll-diproses.png)
- **R58.** Keterangan di Referensi PTKP terpotong menjadi "0 tang...".
- **R59.** Dialog Buat Slip Gaji: kotak info hanya berisi teks contoh "Informasi pembuatan slip gaji.", dan "Buat Ulang yang Sudah Ada" menyala secara bawaan.
- **R60.** Pesan kasbon "Jumlah cicilan (3) melebihi yang diizinkan" menyebut batasnya, bukan angka yang diisi (12), jadi terbaca seolah 3 cicilan tidak boleh. ![pesan kasbon](screenshots-ultimate/129-kasbon-melebihi-plafon.png)
- **R61.** Kasbon tidak bisa diajukan kalau cabang belum punya pengguna dengan peran "HR Approval: Manager". Pesannya jelas, tetapi Owner sendiri tidak bisa mengajukan atau menyetujui, jadi alur cicilan dan potong gaji belum bisa saya uji. ![kasbon tertahan](screenshots-ultimate/130-kasbon-tidak-bisa-diajukan.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Tambah departemen dan karyawan | Tersimpan |
| Membuat akun login karyawan tanpa email | Saklarnya mati, tidak bisa |
| Cuti melebihi saldo | Ditolak |
| Saldo cuti sesudah disetujui | Berkurang dari 12 menjadi 10 |
| Periode penggajian bulan yang sama dua kali | Tidak digandakan, periode lama yang dibuka |
| Karyawan yang masuk sesudah periode | Tidak ikut di penggajian November |
| Penggajian bulan lampau | Bisa dibuat, diproses, disetujui, ditandai dibayar |
| Jurnal gaji | Akrual dan pembayaran dibuat dan diposting otomatis |
| Kasbon melebihi plafon atau jumlah cicilan | Ditolak |
| Kasbon bernilai minus | Ditolak, "Jumlah pinjaman harus lebih dari nol" |
| Pratinjau jadwal cicilan | Tampil |

Belum diuji: absensi, lembur, klaim biaya, THR, komisi, penilaian kinerja, disiplin, rekrutmen, menyetujui slip gaji dan unduh PDF, serta pencairan dan potongan kasbon.

## 12. Sewa

Diuji: buat aset, pesanan, aktivasi, faktur, pembayaran, jurnal, pengembalian, dan penyelesaian pesanan. Data uji: aset **UJI Tenda** (UJI-SW1, Rp 50.000 per hari, **1 unit**), pesanan **RNT/2026/12/0001** untuk **UJI Pelanggan Toko**, 28 s.d. 30 Desember.

### Temuan tingkat Tinggi

**T11. Bisa menyewakan lebih banyak unit daripada yang ada.** Aset UJI Tenda hanya 1 unit, tetapi pesanan dengan jumlah **5** tersimpan sebagai Draf dan bisa **diaktifkan**, total Rp 500.000. Tidak ada peringatan stok. Harapan: ditolak karena melebihi unit tersedia. ![pesanan 5 unit](screenshots-ultimate/132-sewa-pesanan-melebihi-unit.png) ![diaktifkan](screenshots-ultimate/133-sewa-diaktifkan-toast.png) ![status aktif](screenshots-ultimate/134-sewa-pesanan-aktif.png)

**T12. Pembayaran melebihi sisa tagihan diterima.** Faktur Rp 500.000, saya bayar **Rp 600.000**. Form menulis "Sisa: Rp 500.000" tetapi tetap menyimpan. Pembayaran bisa diajukan (langsung "Disetujui"), ditandai diterima, dan jurnalnya diposting. Faktur menjadi "Dibayar" dengan **Sisa Rp -100.000**, dan jurnal mengkredit Piutang Usaha Rp 600.000 padahal piutang faktur ini hanya Rp 500.000. Faktur yang melebihi total pesanan (Rp 900.000) justru ditolak, jadi pembayaran seharusnya punya batas yang sama. ![konfirmasi bayar 600rb](screenshots-ultimate/145-sewa-bayar-600rb-konfirmasi.png) ![draf](screenshots-ultimate/146-sewa-bayar-600rb-draf.png) ![disetujui](screenshots-ultimate/147-sewa-bayar-600rb-disetujui.png) ![sisa minus](screenshots-ultimate/150-sewa-faktur-kelebihan-bayar.png) ![daftar faktur](screenshots-ultimate/169-sewa-daftar-faktur-sisa-minus.png) ![posting jurnal](screenshots-ultimate/151-sewa-bayar-jurnal-diposting.png) ![jurnal pembayaran](screenshots-ultimate/153-sewa-jurnal-pembayaran.png)

### Temuan tingkat Sedang

- **S24. Tanggal diterima mundur sehari.** Di dialog "Tandai Diterima" saya isi 25 Desember 2026, yang tersimpan **24 Desember 2026**. Browser uji memakai zona UTC, jadi mohon dicek lagi dari browser ber-zona WIB. ![dialog tanggal 25](screenshots-ultimate/148-sewa-tandai-diterima.png) ![tersimpan 24](screenshots-ultimate/149-sewa-diterima-tanggal-mundur.png)
- **S25. Aset tidak bisa dipesan untuk tanggal lain selama ada pesanan aktif.** Setelah pesanan 28 s.d. 30 Desember diaktifkan, form pesanan untuk 10 s.d. 12 Januari 2027 tidak menawarkan aset apa pun ("Tidak ada data"). Aset baru muncul lagi setelah pesanan diselesaikan. Akibatnya klien tidak bisa mencatat pemesanan di muka. ![aset hilang](screenshots-ultimate/135-sewa-aset-hilang-januari.png) ![muncul lagi](screenshots-ultimate/166-sewa-aset-tersedia-lagi.png)

### Temuan tingkat Rendah

- **R62.** Setelah semua 5 unit dikembalikan dan returnya disetujui, pesanan tetap "Aktif" sampai "Selesai" ditekan sendiri, tanpa petunjuk. ![masih aktif](screenshots-ultimate/161-sewa-pesanan-masih-aktif.png)
- **R63.** Tarif harian minus ditolak, tetapi pesannya "Tarif harian wajib diisi.", bukan bahwa nilainya tidak boleh minus. ![tarif minus](screenshots-ultimate/165-sewa-tarif-negatif-ditolak.png)
- **R64.** Bahasa Inggris tersisa: status aset "available" dan kondisi retur "good". ![status aset](screenshots-ultimate/164-sewa-daftar-aset.png) ![kondisi retur](screenshots-ultimate/159-sewa-retur-draf-good.png)
- **R65.** Saat tanggal selesai lebih awal dari tanggal mulai, ringkasan tetap menghitung "1 Hari". Penolakan saat disimpan sudah benar. ![tanggal terbalik](screenshots-ultimate/167-sewa-tanggal-terbalik.png)
- **R66.** Pilihan kontak pesanan sewa memuat pemasok (UJI Pemasok Beras). ![kontak](screenshots-ultimate/168-sewa-kontak-memuat-pemasok.png)
- **R67.** Tombol yang tidak pada tempatnya: faktur yang sudah lunas masih menawarkan "Buat Pembayaran" dan "Hapus" (keduanya tidak saya coba dari tombol itu), dan pesanan "Selesai" masih menawarkan "Buat Faktur Sewa" dan "Buat Retur Sewa" (tidak saya coba). ![pesanan selesai](screenshots-ultimate/163-sewa-pesanan-selesai.png)
- **R68.** Tanggal di kepala jurnal memakai format 2026-12-25, berbeda dengan halaman lain.

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Daftar pesanan | Tampil (![daftar pesanan](screenshots-ultimate/136-sewa-daftar-pesanan.png)) |
| Faktur dari pesanan | Terisi otomatis sebesar sisa tagihan (![form faktur](screenshots-ultimate/137-sewa-form-faktur.png)) |
| Faktur melebihi total pesanan (Rp 900.000) | Ditolak setelah konfirmasi (![konfirmasi](screenshots-ultimate/138-sewa-faktur-konfirmasi.png) ![ditolak](screenshots-ultimate/139-sewa-faktur-melebihi-ditolak.png)) |
| Faktur Rp 500.000 | Draf, lalu diajukan dan langsung "Disetujui" (![draf](screenshots-ultimate/140-sewa-faktur-draf.png) ![disetujui](screenshots-ultimate/141-sewa-faktur-disetujui.png)) |
| Jurnal faktur | Seimbang: debit 1121 Piutang Usaha, kredit 4002 Pendapatan Sewa (![konfirmasi](screenshots-ultimate/142-sewa-konfirmasi-jurnal.png) ![diposting](screenshots-ultimate/143-sewa-jurnal-diposting.png) ![daftar jurnal](screenshots-ultimate/152-sewa-daftar-jurnal.png) ![baris jurnal](screenshots-ultimate/154-sewa-jurnal-faktur.png)) |
| Form pengembalian | Terisi dari pesanan (![daftar retur](screenshots-ultimate/155-sewa-daftar-retur.png) ![form retur](screenshots-ultimate/156-sewa-form-retur.png)) |
| Kembali 10 unit dari 5 yang disewa | Ditolak (![isi 10](screenshots-ultimate/157-sewa-retur-isi-10.png) ![ditolak](screenshots-ultimate/158-sewa-retur-melebihi-ditolak.png)) |
| Pengembalian 5 unit | Tersimpan dan disetujui (![retur disetujui](screenshots-ultimate/160-sewa-retur-disetujui.png)) |
| Faktur lunas di form pembayaran baru | Tidak ditawarkan lagi (![pilihan faktur](screenshots-ultimate/170-sewa-faktur-lunas-tidak-ditawarkan.png)) |
| Menyelesaikan pesanan | Dialog tanggal retur, deposit, dan jumlah dibayar; status jadi "Selesai" (![dialog](screenshots-ultimate/162-sewa-dialog-selesai.png)) |

Belum diuji: penawaran sewa, entri penggunaan, penagihan berdasarkan penggunaan, deposit bernilai, diskon dan pajak sewa, dan aset bersama (lebih dari 1 unit).

## 13. Manufaktur

Diuji lewat bilah sisi. Data: **BOM/0001** "UJI BOM Nasi Goreng" (1 pcs UJI Nasi Goreng dari 0,2 kg UJI Beras) dan pesanan produksi **MO/2026/12/0001** (1.000 pcs, butuh 200 kg beras, stok 13 kg). BOM, produksi, dan jurnalnya jalan dari awal sampai akhir, tetapi produksi bisa diselesaikan penuh walau bahannya hampir tidak ada.

### Temuan tingkat Tinggi

- **T13. Produksi bisa diselesaikan penuh dengan bahan jauh kurang.** Dari 200 kg beras yang dibutuhkan, hanya **1 kg** (0,5%) yang saya keluarkan. Dialog "Selesaikan Produksi" tetap terisi **1.000 pcs**, dan diterima tanpa peringatan atau penolakan. Hasilnya 1.000 pcs UJI Nasi Goreng masuk stok dengan biaya **Rp 12 per pcs**, padahal menurut BOM sekitar Rp 2.400 per pcs. Pesanan berstatus "Selesai" dengan sisa bahan 199 kg. Akibatnya stok barang jadi bisa muncul dari hampir tidak ada bahan, dan harga pokoknya salah. ![keluarkan 1 kg](screenshots-ultimate/190-produksi-keluarkan-1kg-biaya.png) ![dialog selesai](screenshots-ultimate/193-produksi-selesai-dialog-default-1000.png) ![selesai 1000](screenshots-ultimate/195-produksi-selesai-1000-dari-1kg.png)

### Temuan tingkat Rendah

- **R69.** Selama pesanan berjalan, "Total Biaya" dan "Biaya per Satuan" tetap Rp 0 padahal biaya bahan sudah Rp 12.000. Angkanya baru terisi setelah selesai. ![total nol](screenshots-ultimate/192-produksi-dalam-proses.png)
- **R70.** BOM yang masih Draf tidak muncul di pilihan BOM pesanan produksi ("Tidak ada data"), tanpa petunjuk bahwa BOM harus diajukan dulu. ![BOM tidak muncul](screenshots-ultimate/176-produksi-bom-draf-tidak-muncul.png)
- **R71.** Halaman BOM Draf menampilkan "Versi yang disetujui dikunci. Buat versi baru untuk mengubahnya." ![BOM draf](screenshots-ultimate/178-bom-struktur-draf.png)
- **R72.** Di form Pusat Kerja, isian jam per hari berlabel "**Jenis Permintaan Paket**". ![label salah](screenshots-ultimate/204-pusat-kerja-label-salah.png)
- **R73.** Pesan validasi Pusat Kerja bercampur bahasa Inggris, misalnya "Daily available hours maksimal bernilai 24." ![validasi](screenshots-ultimate/205-pusat-kerja-validasi-inggris.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| BOM disimpan kosong | Ditolak, nama wajib diisi (![daftar kosong](screenshots-ultimate/171-bom-daftar-kosong.png) ![wajib isi](screenshots-ultimate/172-bom-nama-wajib.png)) |
| Pilihan komponen BOM | Produk jadinya sendiri tidak ditawarkan (![komponen](screenshots-ultimate/173-bom-komponen-tanpa-produk-jadi.png)) |
| Jumlah komponen minus | Ditolak (![minus](screenshots-ultimate/174-bom-qty-minus-ditolak.png)) |
| Simpan BOM lalu ajukan | Tersimpan Draf, lalu langsung "Disetujui" (![tersimpan](screenshots-ultimate/175-bom-tersimpan.png) ![daftar](screenshots-ultimate/177-bom-daftar-draf.png) ![ajukan](screenshots-ultimate/179-bom-menu-ajukan.png) ![disetujui](screenshots-ultimate/180-bom-disetujui.png)) |
| Hitung biaya BOM | 0,2 kg x Rp 12.000 = Rp 2.400, benar (![biaya](screenshots-ultimate/181-bom-hitung-biaya.png)) |
| Buat pesanan produksi | Tersimpan Draf (![form](screenshots-ultimate/182-produksi-form-1000.png) ![draf](screenshots-ultimate/183-produksi-draf-bahan-kurang.png)) |
| Rilis saat bahan kurang | Dirilis dengan peringatan "Tersedia: 13. Diminta: 200." (![konfirmasi](screenshots-ultimate/184-produksi-rilis-konfirmasi.png) ![peringatan](screenshots-ultimate/185-produksi-rilis-peringatan-stok.png) ![status](screenshots-ultimate/186-produksi-rilis-status.png)) |
| Keluarkan 200 kg padahal stok 13 kg | Ditolak (![ditolak](screenshots-ultimate/188-produksi-keluarkan-200-ditolak.png)) |
| Jumlah bahan minus | Tombol keluarkan nonaktif (![minus](screenshots-ultimate/189-produksi-qty-minus-tombol-nonaktif.png)) |
| Mulai produksi | Status "Dalam Proses" (![konfirmasi mulai](screenshots-ultimate/191-produksi-mulai-konfirmasi.png)) |
| Jumlah diproduksi minus | Ditolak (![minus](screenshots-ultimate/194-produksi-jumlah-minus-ditolak.png)) |
| Jurnal otomatis | Bahan keluar dan barang jadi masuk tercatat; jurnal hasil produksi debit 1410 Persediaan, kredit 1416 Barang Dalam Proses, seimbang (![daftar jurnal](screenshots-ultimate/196-jurnal-otomatis-produksi.png) ![baris jurnal](screenshots-ultimate/197-jurnal-output-produksi.png)) |
| MRP | Hitungan MRP/0001 jalan, hasilnya "stok dan order masuk sudah mencukupi" (![daftar](screenshots-ultimate/198-mrp-daftar-kosong.png) ![form](screenshots-ultimate/199-mrp-form-hitung.png) ![hasil](screenshots-ultimate/200-mrp-hasil.png)) |
| Pesanan kontrak (maklon) disimpan kosong | Ditolak dengan isian wajib (![maklon](screenshots-ultimate/201-maklon-kontrak-wajib-isi.png)) |
| Pesanan kit disimpan kosong | Ditolak (![kit](screenshots-ultimate/202-pesanan-kit-wajib-isi.png)) |
| Pusat Kerja: tarif minus dan 30 jam per hari | Ditolak (![daftar](screenshots-ultimate/203-pusat-kerja-daftar-kosong.png) ![ditolak](screenshots-ultimate/205-pusat-kerja-validasi-inggris.png)) |

Belum diuji: perakitan atau pembongkaran sampai selesai, pesanan subkontrak, menyimpan pesanan kontrak, rute produksi, kartu kerja, perubahan BOM, pusat kerja yang dipakai di operasi, serta menu Pengaturan dan Data Pendukung manufaktur.

## 14. Proyek dan Tugas

Diuji lewat bilah sisi. Data: proyek **PRJ/2026/0001** "UJI Proyek Renovasi" (kunci UPR), tugas **UPR-1** "UJI Tugas Cat Dinding", dan BOQ **RAB/0001** "UJI BOQ Renovasi". Alur pokoknya jalan dari proyek sampai tugas selesai, dan isian yang salah ditolak. Saya tidak menemukan masalah tingkat Tinggi atau Sedang di bagian yang diuji.

### Temuan tingkat Rendah

- **R74. Tugas bisa selesai di proyek yang belum aktif.** Proyek masih "Perencanaan" (tanpa manajer dan anggota, sehingga tombol Aktif terkunci), tetapi tugasnya bisa dipindah dari Backlog langsung ke Selesai tanpa penerima tugas, dan progres proyek menjadi **100%**. Kalau memang disengaja, abaikan. ![langsung selesai](screenshots-ultimate/217-tugas-langsung-selesai.png) ![progres 100](screenshots-ultimate/218-proyek-progres-100-perencanaan.png)
- **R75. Nama status tugas tidak sama antar halaman.** Halaman tugas memakai "To Do, In Progress, In Review, Blocked, Done, Cancelled", sedangkan Papan memakai "Daftar Tugas, Dalam Proses, Sedang ditinjau, Diblokir, Selesai, Dibatalkan". ![halaman tugas](screenshots-ultimate/216-tugas-tersimpan-backlog.png) ![papan](screenshots-ultimate/219-papan-tugas.png)
- **R76. Angka minus baru ditolak setelah konfirmasi simpan, dengan pesan campur bahasa.** Jam atau jumlah anggaran minus tetap memunculkan "Apakah Anda yakin?", lalu ditolak server dengan "Budget hours minimal bernilai 0.", "Budget amount minimal bernilai 0.", atau "Estimated hours minimal bernilai 0.". Salah tanggal langsung ditandai di bawah kolomnya. Untuk pesan jumlah anggaran saya tidak punya gambar notifikasinya. ![konfirmasi](screenshots-ultimate/209-proyek-konfirmasi-simpan-angka-minus.png) ![jam minus](screenshots-ultimate/211-proyek-jam-minus-ditolak.png) ![jam estimasi minus](screenshots-ultimate/215-tugas-jam-minus-ditolak.png)
- **R77.** Tombol nonaktif menampilkan dua keterangan sekaligus, "Saat ini tidak tersedia." dan alasannya. ![dua keterangan](screenshots-ultimate/213-proyek-aktif-dikunci-alasan.png)
- **R78.** Tanggal di daftar proyek tampil "2026-12-31", di halaman lain "31 Des 2026". ![format tanggal](screenshots-ultimate/218-proyek-progres-100-perencanaan.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Daftar proyek awal | Kosong (![daftar kosong](screenshots-ultimate/206-proyek-daftar-kosong.png)) |
| Proyek disimpan kosong | Ditolak, "Nama wajib diisi" (![wajib isi](screenshots-ultimate/207-proyek-nama-wajib.png)) |
| Jatuh tempo proyek sebelum tanggal mulai | Ditolak (![jatuh tempo](screenshots-ultimate/208-proyek-jatuh-tempo-ditolak.png)) |
| Anggaran uang atau jam minus | Tidak tersimpan (lihat R76) (![setelah ditolak](screenshots-ultimate/210-proyek-setelah-anggaran-minus-ditolak.png)) |
| Simpan proyek | PRJ/2026/0001 terbuat (![tersimpan](screenshots-ultimate/212-proyek-tersimpan.png)) |
| Aktifkan tanpa manajer dan anggota | Tombol terkunci dengan alasan |
| Jatuh tempo tugas sebelum tanggal mulai | Ditolak (![jatuh tempo tugas](screenshots-ultimate/214-tugas-jatuh-tempo-ditolak.png)) |
| Simpan tugas di proyek | UPR-1 terbuat, status Backlog (![tugas tersimpan](screenshots-ultimate/216-tugas-tersimpan-backlog.png)) |
| Pindah status tugas | Selesai, progres 100%, tercatat di riwayat status |
| Papan dan Linimasa | Tampil, tugas ada di kolom Selesai dan di batang 20 s.d. 28 Desember (![papan](screenshots-ultimate/219-papan-tugas.png) ![linimasa](screenshots-ultimate/220-linimasa.png)) |
| Tambah tugas dari Papan tanpa memilih proyek | Terkunci, "Pilih proyek untuk menambahkan tugas dari papan" |
| BOQ: overhead -50% | Ditolak, "Margin harus antara 0 dan 500 persen." (![form BOQ](screenshots-ultimate/221-boq-form-baru.png) ![overhead minus](screenshots-ultimate/222-boq-overhead-minus-ditolak.png)) |
| BOQ: overhead 10%, simpan | RAB/0001 versi 1 status Draf (![konfirmasi BOQ](screenshots-ultimate/223-boq-konfirmasi-simpan.png) ![RAB draf](screenshots-ultimate/224-boq-rab-draf.png) ![bantuan](screenshots-ultimate/225-boq-bantuan-halaman.png)) |
| Setujui BOQ tanpa item | Ditolak, "BoQ memerlukan item bernilai sebelum dapat disetujui." (![konfirmasi setujui](screenshots-ultimate/226-boq-konfirmasi-setujui.png) ![ditolak](screenshots-ultimate/228-boq-kosong-ditolak.png)) |

Belum diuji: Tugas saya, Kalender, Folder, Rilis, Waktu dan Kapasitas, Pengaturan proyek, Kontak, Jenis Aktivitas, anggota proyek, tonggak, komentar dan lampiran, item BOQ sampai disetujui, termin dan tagihan progres, subkontraktor, dan portal klien.

## 15. Penambangan

Diuji lewat bilah sisi. Data: lokasi **UJI-ST** "UJI Site Tambang" (nikel), stockpile **UJI-SP** "UJI Stockpile ROM" (Gudang Utama, kapasitas 1.000), log produksi **MPL/2026/12/0001**, dan pengangkutan **HAL/2026/12/0001**. Alur produksi jalan: simpan, verifikasi, stok bertambah, jurnal otomatis, lalu pembatalan yang membalik stok dan jurnal.

### Temuan tingkat Sedang

- **S26. Produksi melebihi kapasitas stockpile diterima tanpa peringatan.** Kapasitas UJI-SP 1.000, tetapi log produksi 5.000 kg bisa disimpan dan diverifikasi. Tidak ada peringatan di form, saat verifikasi, atau sesudahnya. ![log 5000](screenshots-ultimate/236-mine-log-draf-5000.png) ![terverifikasi](screenshots-ultimate/238-mine-log-terverifikasi.png) ![stok masuk](screenshots-ultimate/239-mine-stok-masuk.png)
- **S27. Pengangkutan bisa selesai tanpa produk, dan stok tidak berubah.** Kolom Produk tidak wajib. Pengangkutan 4.990 dari UJI-SP ke tujuan luar disimpan, dikirim, lalu dikonfirmasi "Terkirim" tanpa peringatan, padahal isi beras di stockpile itu hanya 12 kg. Jumlah di stockpile tetap sama sesudahnya, jadi muatannya tidak tercatat keluar. Kolom berat juga tidak menulis satuannya. ![draf](screenshots-ultimate/250-mine-angkut-draf.png) ![dalam perjalanan](screenshots-ultimate/251-mine-angkut-dalam-perjalanan.png) ![terkirim](screenshots-ultimate/252-mine-angkut-terkirim.png) ![stok stockpile](screenshots-ultimate/254-mine-kualitas-stockpile.png)

### Temuan tingkat Rendah

- **R79. Stockpile yang memakai gudang umum menampilkan barang toko sebagai isinya.** Saya memasang UJI-SP ke Gudang Utama. Akibatnya Kopi Susu dan Nasi Goreng tampil sebagai isi stockpile dan disandingkan dengan kapasitas 1.000. Form stockpile tidak memperingatkan. ![kualitas stockpile](screenshots-ultimate/254-mine-kualitas-stockpile.png)
- **R80. Istilah belum seragam.** Di Riwayat Stok, referensinya tertulis "Mining Production Log" (tidak bisa diklik, beda dengan pesanan produksi) dan catatannya berbahasa Inggris. Daftar log menulis jenis bahan "ore", sedangkan form menulis "Bijih", dan tanggalnya "2026-12-25". Tolakan kapasitas minus berbunyi "Capacity qty minimal bernilai 0.". ![riwayat stok](screenshots-ultimate/239-mine-stok-masuk.png) ![daftar log](screenshots-ultimate/241-mine-log-daftar.png) ![kapasitas minus](screenshots-ultimate/234-mine-stockpile-kapasitas-negatif.png)
- **R81. Daftar kadang tampil kosong saat pertama dibuka.** Riwayat Stok menulis "Mutasi tidak ditemukan" dan Jurnal menulis "Tidak ada data", padahal datanya ada dan muncul setelah tombol segarkan ditekan. Masing-masing saya lihat sekali, sekitar pukul 15.25 WIB. ![stok kosong](screenshots-ultimate/244-mine-stok-tampil-kosong.png) ![setelah segarkan](screenshots-ultimate/245-mine-stok-setelah-segarkan.png) ![jurnal kosong](screenshots-ultimate/246-mine-jurnal-tampil-kosong.png)
- **R82. Stockpile tujuan tetap terisi setelah jenis tujuan diganti.** Setelah jenis tujuan diubah ke "Lainnya", stockpile tujuan yang lama masih terisi, sehingga stockpile itu hilang dari pilihan asal sampai tujuannya dikosongkan. ![pilihan asal hilang](screenshots-ultimate/249-mine-angkut-asal-hilang.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Buat log produksi sebelum ada lokasi | Ada petunjuk apa yang harus dibuat dulu (![prasyarat](screenshots-ultimate/229-mine-log-prasyarat.png)) |
| Simpan log kosong | Ditolak, "Site tambang wajib diisi" (![wajib isi](screenshots-ultimate/230-mine-log-simpan-kosong.png)) |
| Buat lokasi tambang | UJI-ST tersimpan (![form](screenshots-ultimate/231-mine-site-form.png) ![konfirmasi](screenshots-ultimate/232-mine-site-konfirmasi.png) ![tersimpan](screenshots-ultimate/233-mine-site-tersimpan.png)) |
| Kapasitas stockpile -100 | Ditolak (lihat R80) |
| Jumlah produksi -5 | Ditolak, "Kuantitas harus lebih besar dari nol." (![minus](screenshots-ultimate/235-mine-log-jumlah-negatif.png)) |
| Verifikasi log 5.000 kg | Stok UJI Beras menjadi 5.012 dan jurnal Rp 50.000.000 diposting otomatis (![konfirmasi](screenshots-ultimate/237-mine-log-konfirmasi-verifikasi.png) ![jurnal](screenshots-ultimate/240-mine-jurnal-otomatis.png)) |
| Batalkan log terverifikasi | Status Dibatalkan, stok kembali 12, jurnal pembalik diposting (![konfirmasi batal](screenshots-ultimate/242-mine-log-konfirmasi-batal.png) ![dibatalkan](screenshots-ultimate/243-mine-log-dibatalkan.png) ![stok kembali](screenshots-ultimate/245-mine-stok-setelah-segarkan.png) ![jurnal pembalik](screenshots-ultimate/247-mine-jurnal-pembalik.png)) |
| Berat tara lebih besar dari berat kotor | Ditolak, "Berat tara tidak boleh melebihi berat kotor" (![tara](screenshots-ultimate/248-mine-angkut-tara-lebih.png)) |
| Stockpile asal sama dengan tujuan | Tidak bisa dipilih |
| Daftar stockpile | UJI-SP tampil Aktif (![daftar](screenshots-ultimate/253-mine-stockpile-daftar.png)) |

Belum diuji: Catatan Peralatan, Pengeluaran Material, Rencana Produksi, Perintah Kerja, Proses Pesanan, Rekonsiliasi Survei, Pengiriman dan Kontrak, Biaya Tambang, Konfigurasi, Peralatan, Pit, Parameter Mutu, dan kartu kualitas.

## 16. Canvassing

Diuji lewat bilah sisi. Data: wilayah **UJI-WIL** "UJI Wilayah Kota", rute **UJI-RUTE** "UJI Rute Senin" dengan satu outlet (UJI Pelanggan Toko), kunjungan **VST/2026/12/0001**, dan satu target penjualan untuk wilayah itu.

### Temuan tingkat Sedang

- **S28. Owner tidak bisa menambah ulasan kunjungan.** Di detail kunjungan, tombol "Tambah Ulasan" terkunci dan tertulis "Anda tidak memiliki izin untuk melakukan tindakan ini", padahal akun uji adalah Owner. Kalau ulasan memang hanya untuk peran tertentu, pesannya perlu menyebut peran itu. ![ulasan terkunci](screenshots-ultimate/265-kanvasing-detail-kunjungan.png)

### Temuan tingkat Rendah

- **R83. Menu "Koleksi Survei" membuka halaman "Penagihan Lapangan".** Isinya pembayaran yang ditagih sales, bukan survei. Judul kolom tanggalnya juga janggal, "Sudah Ditagih". ![penagihan lapangan](screenshots-ultimate/268-kanvasing-penagihan-lapangan.png)
- **R84. Beberapa label salah atau masih berbahasa Inggris.** Tombol pengurutan perhentian tertulis "Sarankan Pesanan" (maksudnya urutan), judul kartu "Coverage Bulan Ini", dan di detail kunjungan nama outlet diberi label "Kantor Cabang". ![rute](screenshots-ultimate/260-kanvasing-rute-satu-perhentian.png)
- **R85. Pesan validasi campur bahasa dan baru muncul setelah konfirmasi "Simpan?".** Contohnya "Target store count minimal bernilai 0.", "Target qty minimal bernilai 0.", dan "Target amount minimal bernilai 0.". ![outlet minus](screenshots-ultimate/256-kanvasing-target-outlet-minus.png) ![qty minus](screenshots-ultimate/271-kanvasing-target-qty-minus-ditolak.png) ![nominal minus](screenshots-ultimate/272-kanvasing-target-nominal-minus-ditolak.png)
- **R86. "Hingga Tanggal" yang lebih awal dari tanggal mulai dikosongkan diam-diam.** Saya isi 20 Desember dengan tanggal mulai 25 Desember. Saat tombol Buat ditekan, isiannya hilang dan dialog konfirmasi muncul tanpa pemberitahuan. ![konfirmasi kunjungan](screenshots-ultimate/261-kanvasing-konfirmasi-buat-kunjungan.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Buat wilayah | UJI-WIL tersimpan aktif dengan target 5 outlet (![form wilayah](screenshots-ultimate/255-kanvasing-form-wilayah.png) ![tersimpan](screenshots-ultimate/257-kanvasing-wilayah-tersimpan.png)) |
| Target jumlah outlet -5 | Ditolak (lihat R85) |
| Buat rute mingguan hari Senin | Tersimpan, lalu satu outlet ditambahkan sebagai perhentian (![form rute](screenshots-ultimate/258-kanvasing-form-rute.png) ![rute kosong](screenshots-ultimate/259-kanvasing-rute-kosong.png)) |
| Tambah outlet yang sama dua kali | Outlet yang sudah masuk tidak muncul lagi di pilihan |
| Buat kunjungan di hari Jumat untuk rute Senin | Ditolak, "Rute ini tidak dijalankan pada hari tersebut." (![ditolak](screenshots-ultimate/262-kanvasing-kunjungan-jumat-ditolak.png)) |
| Buat kunjungan di hari Senin (28 Desember) | VST/2026/12/0001 dibuat, status Direncanakan (![berhasil](screenshots-ultimate/263-kanvasing-kunjungan-senin-dibuat.png) ![daftar](screenshots-ultimate/264-kanvasing-daftar-kunjungan.png)) |
| Buka Canvassing Lapangan | Pesannya jelas, "Akun Anda belum ditautkan ke data karyawan", dengan tombol untuk memperbaikinya (![lapangan](screenshots-ultimate/266-kanvasing-lapangan.png) ![belum ditautkan](screenshots-ultimate/267-kanvasing-lapangan-belum-ditautkan.png)) |
| Target penjualan minus | Kuantitas dan nominal minus ditolak (lihat R85) (![form target](screenshots-ultimate/269-kanvasing-form-target.png) ![diisi minus](screenshots-ultimate/270-kanvasing-target-diisi-minus.png)) |
| Target penjualan yang benar | Tersimpan, 5 pcs dan Rp 1.000.000 untuk 2026-12 (![target tersimpan](screenshots-ultimate/273-kanvasing-target-tersimpan.png)) |

Belum diuji: mulai hari kerja dan check-in lapangan (akun saya belum ditautkan ke karyawan, dan penautan akun tidak saya ubah), pencatatan penagihan (dibuat dari kunjungan lapangan), Hasil Kunjungan, Template Audit Toko, Audit Toko, Pemeriksaan Kendaraan, Pelacakan Langsung, Tujuan Perhentian, Sesi Kerja, Lead dan Pelanggan, Penyelesaian Stok, Penitipan Stok Penjualan, Klaim, dan Pengaturan.

## 17. Urusan Umum

Diuji: barang, stok, konfigurasi, penerimaan barang, permintaan, pengeluaran, dan pengembalian barang.

### Temuan tingkat Sedang

- **S29. Jurnal Urusan Umum aktif tanpa akun, dan penerimaan barang tidak masuk pembukuan.** Secara bawaan "Jurnal diaktifkan" menyala dengan ketiga akun jurnal kosong, padahal teksnya menyebut akun diperlukan. Konfigurasi bisa disimpan begitu saja. Penerimaan 10 pcs senilai Rp 500.000 selesai berstatus Diterima tanpa peringatan, dan tidak ada jurnal baru di daftar Jurnal. ![konfigurasi tersimpan, akun jurnal kosong](screenshots-ultimate/281-ga-konfigurasi-akun-kosong.png) ![penerimaan diterima](screenshots-ultimate/285-ga-penerimaan-diterima.png) ![daftar jurnal tanpa jurnal penerimaan](screenshots-ultimate/287-ga-daftar-jurnal.png) ![pencarian jurnal GA kosong](screenshots-ultimate/288-ga-cari-jurnal-kosong.png)
- **S30. Stok Minimum tidak dipakai.** Barang dengan Stok Minimum 5 dan stok 0 tetap berstatus "Stok OK". Halaman Stok hanya punya kolom Titik Pemesanan Ulang, yang kosong untuk barang ini. ![stok nol berstatus Stok OK](screenshots-ultimate/278-ga-stok-nol-status-ok.png)

### Temuan tingkat Rendah

- **R87. Menu pengeluaran barang bernama "Permasalahan".** Halamannya berisi Pengeluaran Barang; kata "Issues" tampaknya diterjemahkan sebagai masalah. Di form pengembalian, nomor pengeluarannya juga berlabel "Masalah". ![menu Permasalahan untuk pengeluaran barang](screenshots-ultimate/296-ga-form-pengeluaran.png)
- **R88. Kalimat pesan galat kurang rapi.** Campur bahasa ("Min Stock: Stok minimum minimal bernilai 0.") dan tanda baca ganda ("Stok di gudang tidak mencukupi.: UJI Kertas A4", "Jumlah yang masih dipegang karyawan.: 3"). ![pesan campur bahasa](screenshots-ultimate/276-ga-stok-minimum-minus-ditolak.png) ![tanda baca ganda](screenshots-ultimate/298-ga-pengeluaran-stok-kurang.png)
- **R89. Label rincian dokumen berupa kalimat bantuan, dan satu salah.** Di penerimaan barang tertulis "Gudang tempat barang dikeluarkan." ![label salah di penerimaan](screenshots-ultimate/283-ga-penerimaan-draf.png)
- **R90. Stok tersedia tidak ditampilkan saat meminta atau mengeluarkan.** Permintaan 50 pcs dari stok 10 langsung Disetujui dan draf pengeluarannya tersimpan; baru ditolak saat diposting. Teks di samping kuantitas, "Dibiarkan Sesuai Permintaan: 50", juga sulit dipahami. ![permintaan 50 disetujui](screenshots-ultimate/295-ga-permintaan-disetujui.png) ![form pengeluaran tanpa info stok](screenshots-ultimate/296-ga-form-pengeluaran.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Stok minimum minus | Ditolak ![stok minimum minus ditolak](screenshots-ultimate/276-ga-stok-minimum-minus-ditolak.png) |
| Tambah barang UJI Kertas A4 | Tersimpan ![daftar barang kosong](screenshots-ultimate/274-ga-barang-kosong.png) ![form tambah barang](screenshots-ultimate/275-ga-form-tambah-barang.png) ![barang tersimpan](screenshots-ultimate/277-ga-barang-uji-tersimpan.png) |
| Penerimaan sebelum gudang diatur | Ada peringatan jelas dan tombol Buka Konfigurasi ![peringatan atur gudang](screenshots-ultimate/279-ga-penerimaan-minta-gudang.png) ![konfigurasi sebelum diubah](screenshots-ultimate/280-ga-konfigurasi-sebelum.png) |
| Penerimaan kuantitas minus | Ditolak (gambar menunjukkan isian -5; pesannya tidak ikut terekam) ![isian kuantitas minus](screenshots-ultimate/282-ga-penerimaan-jumlah-minus.png) |
| Penerimaan 10 pcs | Diterima, stok jadi 10 ![penerimaan diproses](screenshots-ultimate/284-ga-penerimaan-diproses.png) ![stok 10](screenshots-ultimate/286-ga-stok-sepuluh.png) |
| Permintaan tanpa pemohon | Ditolak ![daftar permintaan kosong](screenshots-ultimate/289-ga-permintaan-kosong.png) ![form permintaan](screenshots-ultimate/290-ga-form-permintaan.png) ![isian 50 pcs](screenshots-ultimate/291-ga-permintaan-lima-puluh.png) ![ditolak tanpa pemohon](screenshots-ultimate/292-ga-permintaan-tanpa-pemohon.png) |
| Simpan dan ajukan permintaan | Draf, lalu Disetujui (tidak ada alur persetujuan yang disetel) ![konfirmasi simpan](screenshots-ultimate/293-ga-konfirmasi-simpan.png) ![permintaan draf](screenshots-ultimate/294-ga-permintaan-draf.png) |
| Posting pengeluaran 50 pcs, stok 10 | Ditolak, dokumen tetap Draf ![pengeluaran draf](screenshots-ultimate/297-ga-pengeluaran-draf.png) ![ditolak stok kurang](screenshots-ultimate/298-ga-pengeluaran-stok-kurang.png) |
| Ubah draf jadi 3 pcs lalu posting | Berstatus Dikeluarkan ![konfirmasi ubah pengeluaran](screenshots-ultimate/299-ga-konfirmasi-ubah-pengeluaran.png) ![pengeluaran dikeluarkan](screenshots-ultimate/300-ga-pengeluaran-dikeluarkan.png) |
| Kembalikan 5 pcs padahal dipegang 3 | Ditolak ![form pengembalian](screenshots-ultimate/301-ga-form-pengembalian.png) ![pengembalian melebihi ditolak](screenshots-ultimate/302-ga-pengembalian-melebihi-ditolak.png) |
| Kembalikan 1 pcs lalu terima | Diterima, stok jadi 8 (10 dikurangi 3 ditambah 1) ![pengembalian draf](screenshots-ultimate/303-ga-pengembalian-draf.png) ![pengembalian diterima](screenshots-ultimate/304-ga-pengembalian-diterima.png) ![stok 8](screenshots-ultimate/305-ga-stok-delapan.png) |

Belum diuji: Permintaan Saya, Pemesanan, Izin, Kedaluwarsa, Permintaan Pengadaan, Kuota, Unit, Pemeliharaan dan Program, serta Penyelesaian.

## 18. Penjangkauan

Diuji: konfigurasi, prospek, template, industri, daftar pengecualian, pengirim, dan draf kampanye. Tidak ada email yang dikirim atau dijadwalkan. Alamat yang dipakai hanya domain contoh example.com.

### Temuan tingkat Tinggi

- **T14. Prospek tidak bisa ditambahkan lewat form.** Form "Tambah Prospek" tidak punya isian Email, tetapi Simpan selalu ditolak dengan "Email: Email harus berupa alamat surel yang valid." Saya coba dua kali, dengan situs web salah dan dengan situs web kosong. Akibatnya prospek tidak bisa dibuat manual, sehingga audiens kampanye tetap 0. ![form tanpa isian Email](screenshots-ultimate/307-prospek-form.png) ![ditolak karena Email](screenshots-ultimate/308-prospek-tolak-email.png) ![percobaan kedua tanpa situs web](screenshots-ultimate/309-prospek-tolak-email-tanpa-situs.png)

### Temuan tingkat Rendah

- **R91. Template ditulis sebagai HTML mentah tanpa tombol pratinjau.** Tag script yang saya coba juga tersimpan apa adanya. ![template dengan tag script tersimpan](screenshots-ultimate/313-outreach-template-ubah-script.png)
- **R92. Kolom Bahasa di daftar template berisi kode "id".** ![kolom Bahasa berisi id](screenshots-ultimate/312-outreach-template-tersimpan.png)
- **R93. Label nama kampanye berupa kalimat bantuan yang salah.** Nama kampanye diberi label "Nama yang tampil di kotak masuk penerima." ![label pada rincian kampanye](screenshots-ultimate/328-kampanye-draf-detail.png)
- **R94. Campur bahasa.** Menu "Daftar Pengecualian" membuka halaman berjudul "Daftar Suppression Outreach", dan pesan batas pengirim berbunyi "Daily limit minimal bernilai 0." Notifikasi galat industri juga diawali "Code:" dan "Sort Order:" (notifikasinya tidak ikut terekam). ![judul Daftar Suppression](screenshots-ultimate/317-pengecualian-kosong.png) ![pesan Daily limit](screenshots-ultimate/322-pengirim-tolak-limit.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Konfigurasi Outreach | Terbuka, berisi pemakaian, audiens, dan batas kirim ![konfigurasi outreach](screenshots-ultimate/310-outreach-konfigurasi.png) |
| Daftar prospek | Terbuka, masih kosong ![daftar prospek kosong](screenshots-ultimate/306-prospek-kosong.png) |
| Tambah template UJI Template | Tersimpan ![daftar template kosong](screenshots-ultimate/311-outreach-template-kosong.png) ![template tersimpan](screenshots-ultimate/312-outreach-template-tersimpan.png) |
| Industri: kode berspasi dan urutan minus | Ditolak ![daftar industri kosong](screenshots-ultimate/314-outreach-industri-kosong.png) ![industri ditolak](screenshots-ultimate/315-outreach-industri-tolak.png) |
| Industri: isian benar | Tersimpan ![industri tersimpan](screenshots-ultimate/316-outreach-industri-tersimpan.png) |
| Daftar pengecualian: satu alamat salah dan satu benar | Yang salah dilewati dengan peringatan, yang benar tersimpan ![peringatan alamat tidak valid](screenshots-ultimate/318-pengecualian-tidak-valid.png) ![alamat tersimpan](screenshots-ultimate/319-pengecualian-tersimpan.png) |
| Pengirim: batas harian minus | Ditolak ![daftar pengirim kosong](screenshots-ultimate/320-pengirim-kosong.png) ![form pengirim](screenshots-ultimate/321-pengirim-form.png) ![batas minus ditolak](screenshots-ultimate/322-pengirim-tolak-limit.png) |
| Pengirim UJI dengan batas 5 | Tersimpan ![pengirim tersimpan](screenshots-ultimate/323-pengirim-tersimpan.png) |
| Pratinjau audiens kampanye | Menghitung 0 penerima ![daftar kampanye kosong](screenshots-ultimate/324-kampanye-kosong.png) ![form kampanye](screenshots-ultimate/325-kampanye-form.png) ![pratinjau audiens](screenshots-ultimate/326-kampanye-audiens-nol.png) |
| Simpan kampanye | Ada konfirmasi bahwa hanya disimpan sebagai draf; jadi OUT/2026/12/0001 ![konfirmasi draf](screenshots-ultimate/327-kampanye-konfirmasi-draf.png) |
| Penjadwalan tanpa pengirim, penyedia email, dan audiens | Tertahan dengan alasan yang jelas ![draf kampanye dan alasannya](screenshots-ultimate/328-kampanye-draf-detail.png) |

Belum diuji: impor dari Excel, cari prospek berdasarkan area, tombol "Tulis dengan AI", pengaturan penyedia email, serta penjadwalan dan pengiriman.

## 19. Obrolan

Diuji: aturan akses, halaman chat, percakapan baru, audit, dan konfigurasi. Akun ini hanya punya satu pengguna, jadi tidak ada pesan yang dikirim.

### Temuan tingkat Rendah

- **R95. Owner mendapat "Akses Ditolak" di halaman audit yang tetap terbuka.** Saat Akses Investigasi pertama dibuka, muncul notifikasi "Akses Ditolak: Anda tidak memiliki akses ke data ini" padahal halaman tampil dengan tombol Minta Akses. Notifikasinya tidak ikut terekam. ![halaman Akses Investigasi](screenshots-ultimate/332-obrolan-audit-akses.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Aturan akses lintas cabang | Terbuka, masih kosong ![aturan akses kosong](screenshots-ultimate/329-obrolan-aturan-akses-kosong.png) |
| Halaman chat (ikon di bawah bilah sisi) | Terbuka, belum ada percakapan ![chat kosong](screenshots-ultimate/330-obrolan-chat-kosong.png) |
| Percakapan baru | Dialog terbuka, tidak ada orang lain untuk dipilih ![percakapan baru](screenshots-ultimate/331-obrolan-percakapan-baru.png) |
| Konfigurasi chat | Terbuka; tidak saya ubah ![konfigurasi chat](screenshots-ultimate/333-obrolan-konfigurasi.png) |

Belum diuji: kirim pesan, grup, pesan suara, dan Minta Akses. Tiga yang pertama butuh pengguna kedua, dan akun pengguna dibuat oleh lu.

## 20. Acara

Diuji: penyiapan, jenis acara, paket, permintaan informasi, pembuatan acara dari permintaan, pembayaran klien, tab tamu, vendor, rundown, dan keuangan, penawaran, daftar acara, dan kalender. Tidak ada undangan yang dikirim dan tidak ada tautan yang diterbitkan.

### Temuan tingkat Sedang

- **S31. Acara ditandai "Lunas" padahal masih kurang Rp 4.000.000.** Di tab Ringkasan tertulis "Lunas" saat pembayaran masih Rp 0 dari Rp 5.000.000, dan tetap "Lunas" setelah dibayar Rp 1.000.000. Tab Keuangan menulis sisa tagihan Rp 4.000.000. Orang yang hanya melihat Ringkasan bisa tidak menagih sisanya. ![Lunas saat baru dibayar sebagian](screenshots-ultimate/358-acara-lunas-padahal-kurang.png) ![tab Keuangan menulis sisa tagihan](screenshots-ultimate/359-acara-keuangan-sisa.png)

- **S32. Daftar tamu menulis "invited" untuk tamu yang belum diundang.** Di menu Daftar tamu, UJI Tamu berstatus "invited" dengan jenis "guest", padahal di tab acara tertulis belum diundang. Panitia bisa mengira undangannya sudah terkirim. ![Daftar tamu berstatus invited](screenshots-ultimate/373-acara-daftar-tamu.png) ![tab tamu belum diundang](screenshots-ultimate/362-acara-tamu-tersimpan.png)

### Temuan tingkat Rendah

- **R96. Pesan validasi campur bahasa.** Contohnya "Service price minimal bernilai 0.", "Max guests harus ...", "Expected guests minimal bernilai 1.", "Target participants ...", dan "Duration minutes minimal bernilai 1." ![pesan Service price](screenshots-ultimate/340-acara-paket-tolak-harga.png) ![pesan Duration minutes](screenshots-ultimate/365-acara-rundown-tolak-durasi.png)
- **R97. Paket langsung "Diterbitkan v1" begitu disimpan.** Tombol Terbitkan masih ada di baris yang sama. Kolom Preset pada jenis acara berisi "general". ![paket tersimpan sudah diterbitkan](screenshots-ultimate/342-acara-paket-tersimpan.png) ![preset general](screenshots-ultimate/337-acara-jenis-tersimpan.png)
- **R98. Tanggal yang sudah lewat diterima tanpa peringatan.** Permintaan informasi dan acara bertanggal 01 Januari 2020 tersimpan. Permintaan tanpa telepon maupun email juga diterima, dan huruf yang diketik di Telepon hilang tanpa pesan. ![permintaan bertanggal 2020](screenshots-ultimate/349-acara-inquiry-tanggal-lampau.png) ![acara 2550 hari lalu berstatus Perencanaan](screenshots-ultimate/355-acara-ringkasan.png)
- **R99. Tanggal selesai sebelum tanggal acara hilang diam-diam.** Saya isi 01-01-2019 untuk acara 01-01-2020; kolomnya kosong lagi tanpa pesan. ![tanggal selesai kosong lagi](screenshots-ultimate/354-acara-tanggal-selesai.png)
- **R100. Pesan tolak bayar lebih membingungkan.** Saya isi Rp 6.000.000, pesannya "Jumlah 5.000.000 melebihi sisa tagihan acara ini." ![pesan bayar lebih](screenshots-ultimate/357-acara-bayar-lebih-ditolak.png)
- **R101. Tombol untuk mencatat pembayaran berlabel "Pembayaran dicatat"**, seakan sudah tercatat. ![form Pembayaran dicatat](screenshots-ultimate/356-acara-bayar-form.png)
- **R102. Tamu yang belum diundang dihitung "Total diundang: 1" dan "Menunggu: 1".** Menekan Tambah tanpa nama tidak memberi pesan apa pun. ![hitungan tamu](screenshots-ultimate/362-acara-tamu-tersimpan.png) ![tambah tanpa nama tanpa pesan](screenshots-ultimate/361-acara-tamu-tanpa-nama.png)
- **R103. "Kalender Acara" membuka kalender tugas modul Proyek.** Di bulan ini isinya tugas proyek biasa, bukan acara. Di bawah Dasbor ada juga menu bernama "Peristiwa", istilah yang beda dari "Acara" (menu ini tidak ikut terekam). ![Kalender Acara berisi tugas proyek](screenshots-ultimate/369-acara-kalender.png)
- **R104. "Buat Penawaran" langsung membuat penawaran tanpa konfirmasi.** Jadi QUO/2026/12/0001 (draf), dan catatannya memuat tanggal berformat "2020-01-01". ![penawaran langsung terbuat](screenshots-ultimate/367-acara-penawaran-draf.png)
- **R105. Halaman daftar masih memakai teks pengisi.** Di bawah judul tertulis "Sumber daya ditampilkan di sini." pada Pesanan Peserta, Daftar tamu, Vendor, dan Insiden. ![Pesanan Peserta](screenshots-ultimate/370-acara-pesanan-peserta.png) ![Vendor](screenshots-ultimate/376-acara-vendor-acara.png) ![Insiden](screenshots-ultimate/377-acara-insiden.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Penyiapan dan beranda acara | Terbuka ![daftar penyiapan](screenshots-ultimate/334-acara-pengaturan-checklist.png) ![beranda acara](screenshots-ultimate/343-acara-beranda.png) |
| Jenis acara kosong | Ditolak; yang benar tersimpan ![daftar jenis kosong](screenshots-ultimate/335-acara-jenis-kosong.png) ![jenis kosong ditolak](screenshots-ultimate/336-acara-jenis-tolak-kosong.png) ![jenis tersimpan](screenshots-ultimate/337-acara-jenis-tersimpan.png) |
| Paket: harga minus, maksimum tamu di bawah minimum | Ditolak ![daftar paket kosong](screenshots-ultimate/338-acara-paket-kosong.png) ![form paket](screenshots-ultimate/339-acara-paket-form.png) ![harga minus ditolak](screenshots-ultimate/340-acara-paket-tolak-harga.png) ![maksimum tamu ditolak](screenshots-ultimate/341-acara-paket-tolak-max-min.png) |
| Permintaan: email salah, tamu dan anggaran minus | Ditolak ![daftar permintaan kosong](screenshots-ultimate/344-acara-pertanyaan-kosong.png) ![email ditolak](screenshots-ultimate/345-acara-inquiry-tolak-email.png) ![tamu minus ditolak](screenshots-ultimate/346-acara-inquiry-tolak-tamu.png) ![anggaran minus](screenshots-ultimate/347-acara-inquiry-tolak-anggaran.png) ![form permintaan](screenshots-ultimate/348-acara-inquiry-form.png) |
| Buat acara dari permintaan, sekalian buat klien | Jalan ![form dari permintaan](screenshots-ultimate/350-acara-dari-inquiry.png) ![buat kontak klien](screenshots-ultimate/351-acara-buat-kontak.png) ![konfirmasi buat acara](screenshots-ultimate/352-acara-konfirmasi-buat.png) |
| Target peserta minus dan URL Peta "javascript:" | Ditolak ![target minus ditolak](screenshots-ultimate/353-acara-tolak-target.png) |
| Jumlah tamu di bawah minimum paket | Diberi peringatan ![peringatan minimum paket](screenshots-ultimate/355-acara-ringkasan.png) |
| Bayar lebih dari tagihan | Ditolak; bayar sebagian tercatat ![ditolak](screenshots-ultimate/357-acara-bayar-lebih-ditolak.png) |
| Tambah tamu | Tersimpan ![tab tamu kosong](screenshots-ultimate/360-acara-tamu-kosong.png) ![tamu tersimpan](screenshots-ultimate/362-acara-tamu-tersimpan.png) |
| Tab vendor | Terbuka, masih kosong ![tab vendor](screenshots-ultimate/363-acara-vendor-kosong.png) |
| Rundown: durasi minus ditolak, yang benar tersimpan | Jalan ![rundown kosong](screenshots-ultimate/364-acara-rundown-kosong.png) ![rundown tersimpan](screenshots-ultimate/366-acara-rundown-tersimpan.png) |
| Daftar acara | Acara uji muncul ![daftar acara](screenshots-ultimate/368-acara-daftar.png) |
| Tema undangan dan pustaka musik | Terbuka, berisi bawaan ![tema undangan](screenshots-ultimate/371-acara-tema-undangan.png) ![pustaka musik](screenshots-ultimate/372-acara-pustaka-musik.png) |
| Kampanye undangan dan album media | Terbuka, masih kosong; tidak ada yang dikirim ![kampanye undangan](screenshots-ultimate/374-acara-kampanye-undangan.png) ![album media](screenshots-ultimate/375-acara-album-media.png) |
| Uang muka klien | Pembayaran uji tercatat sebagai uang muka ![uang muka](screenshots-ultimate/378-acara-uang-muka.png) |
| Tagihan aplikasi | Terbuka; tombol beli tidak saya tekan ![tagihan aplikasi](screenshots-ultimate/379-acara-tagihan-aplikasi.png) |

Catatan: pada gambar dialog paket, sisi kiri dialog ikut terpotong saat saya membuang bilah sisi. Notifikasi penolakan URL "javascript:" ("Format map url tidak valid.") hilang sebelum gambar diambil; pesan itu juga termasuk R96.

## 21. Hotel dan Reservasi

Diuji: tipe kamar, kamar, reservasi, pembayaran tamu, check-in sampai ditolak, batas kamar penuh, dan membuka halaman utama lewat bilah sisi. Audit malam tidak saya jalankan karena mengunci tanggal.

### Temuan tingkat Sedang

- **S33. Tamu melebihi kapasitas kamar diterima.** Tipe UJI Deluxe maksimal 2 tamu, tetapi reservasi 5 dewasa tersimpan tanpa peringatan. ![form 5 dewasa](screenshots-ultimate/386-hotel-reservasi-form.png) ![reservasi tersimpan](screenshots-ultimate/391-hotel-reservasi-tersimpan.png) ![tipe kamar maksimal 2](screenshots-ultimate/383-hotel-tipe-kamar-tersimpan.png)

### Temuan tingkat Rendah

- **R106. Pembayaran melebihi total diterima tanpa peringatan.** Total menginap Rp 600.000, saya catat Rp 1.000.000, lalu Saldo jadi Rp -1.000.000. Uang muka bisa saja sah, tetapi tidak ada konfirmasi. ![bayar lebih diterima](screenshots-ultimate/393-hotel-bayar-lebih-diterima.png)
- **R107. Rincian reservasi memakai kode mentah.** Sumber tertulis "walk_in", tanggal berbentuk "2026-12-28", dan perkiraan total tidak tampil (Biaya Rp 0 sampai audit malam). ![rincian reservasi](screenshots-ultimate/391-hotel-reservasi-tersimpan.png) ![daftar reservasi](screenshots-ultimate/395-hotel-reservasi-daftar.png)
- **R108. Pesan validasi campur bahasa.** "Guest email harus ...", "Max occupancy harus ...", "Base price minimal ...", dan "Commission Percent: ...". ![pesan email](screenshots-ultimate/388-hotel-reservasi-email-tolak.png) ![pesan tipe kamar](screenshots-ultimate/381-hotel-tipe-kamar-tolak.png) ![pesan komisi](screenshots-ultimate/384-hotel-kamar-komisi-tolak.png)
- **R109. Identitas tanpa nomor bilang "Berhasil", tetapi check-in tetap ditolak.** Pesannya "Catat identitas tamu sebelum check-in." tanpa menyebut apa yang kurang. Dugaan saya karena nomornya kosong. ![identitas tersimpan](screenshots-ultimate/408-hotel-identitas-tersimpan-tanpa-nomor.png) ![check-in tetap ditolak](screenshots-ultimate/409-hotel-checkin-tetap-ditolak.png)
- **R110. Lantai dikosongkan, daftar menulis "Lantai Hotel 1".** ![lantai dikosongkan](screenshots-ultimate/384-hotel-kamar-komisi-tolak.png) ![daftar kamar](screenshots-ultimate/385-hotel-kamar-tersimpan.png)
- **R111. Menu hotel ganda dan namanya tidak sama dengan judul.** Ada "Hotel dan Reservasi" serta "Hotel" yang menuju halaman yang sama. Menu "Jenis Sumber Daya" membuka "Tipe Kamar", "Sumber daya" membuka "Kamar". ![menu hotel](screenshots-ultimate/404-hotel-menu-keuangan.png) ![judul Tipe Kamar](screenshots-ultimate/380-hotel-tipe-kamar-kosong.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Tipe kamar: maksimum di bawah standar, harga minus, harga tertinggi di bawah terendah | Ditolak; yang benar tersimpan ![tipe kamar kosong](screenshots-ultimate/380-hotel-tipe-kamar-kosong.png) ![harga tertinggi ditolak](screenshots-ultimate/382-hotel-tipe-kamar-tolak-tertinggi.png) ![tipe kamar tersimpan](screenshots-ultimate/383-hotel-tipe-kamar-tersimpan.png) |
| Kamar: komisi 150 persen | Ditolak; yang benar tersimpan ![komisi ditolak](screenshots-ultimate/384-hotel-kamar-komisi-tolak.png) ![kamar tersimpan](screenshots-ultimate/385-hotel-kamar-tersimpan.png) |
| Reservasi: email salah, check-out sebelum check-in | Ditolak ![konfirmasi simpan](screenshots-ultimate/387-hotel-reservasi-konfirmasi-simpan.png) ![tanggal ditolak](screenshots-ultimate/389-hotel-reservasi-tanggal-tolak.png) |
| Harga 2 malam | Rp 600.000, benar ![harga 2 malam](screenshots-ultimate/390-hotel-reservasi-harga.png) ![reservasi hari ini](screenshots-ultimate/405-hotel-checkin-reservasi-form.png) |
| Pembayaran nominal minus | Ditolak ![bayar minus ditolak](screenshots-ultimate/392-hotel-bayar-negatif-tolak.png) |
| Check-in sebelum tanggal kedatangan | Ditolak ![check-in awal ditolak](screenshots-ultimate/394-hotel-checkin-awal-tolak.png) |
| Kamar sudah penuh | Sisa unit 0 dan simpan ditolak ![sisa unit 0](screenshots-ultimate/396-hotel-overbooking-sisa-nol.png) ![penuh ditolak](screenshots-ultimate/397-hotel-overbooking-tolak.png) |
| Check-in tanpa identitas tamu | Ditolak ![identitas diminta](screenshots-ultimate/406-hotel-checkin-tolak-identitas.png) ![form identitas](screenshots-ultimate/407-hotel-identitas-tamu-form.png) |
| Resepsionis, Kalender Kamar, Tata Graha, Audit Malam, Laporan | Terbuka ![resepsionis](screenshots-ultimate/398-hotel-resepsionis.png) ![kalender kamar](screenshots-ultimate/399-hotel-kalender.png) ![papan tata graha](screenshots-ultimate/400-hotel-papan-tata-graha.png) ![tugas tata graha](screenshots-ultimate/403-hotel-tugas-tata-graha.png) ![audit malam](screenshots-ultimate/401-hotel-audit-malam.png) ![laporan okupansi](screenshots-ultimate/402-hotel-laporan-okupansi.png) |
| Menu Hotel, Keuangan | Terbuka ![identitas masih ada setelah dibuka lagi](screenshots-ultimate/410-hotel-identitas-masih-ada.png) |

Belum diuji: check-in sampai check-out, biaya tambahan, tugas tata graha, grup, koneksi channel, keanggotaan, skema dan aturan tarif, denah kamar, dan komisi staf. Check-in butuh nomor identitas tamu, dan saya tidak mengisi nomor identitas walau karangan. Bagian ini bisa lu coba sendiri.

## 22. Meja Layanan

Diuji: antrean, permintaan dari "Minta Bantuan", tiket sisi petugas, catatan internal, selesaikan, buka kembali, laporan, dan membuka halaman lain lewat bilah sisi. "Minta Bantuan" ada di ikon bawah bilah sisi, bukan di grup Meja Layanan.

### Temuan tingkat Rendah

- **R112. Jam layanan malam ditolak dengan pesan campur bahasa.** Jam 17.00 sampai 08.00 ditolak dengan "Service end harus berisi tanggal setelah service start.", padahal yang diisi jam. Antrean shift malam jadi tidak bisa dibuat. ![jam layanan ditolak](screenshots-ultimate/412-meja-antrean-jam-ditolak.png)
- **R113. Tiket langsung "Sedang Proses" padahal belum ada petugasnya.** Penerima tugas kosong, baik saat baru masuk maupun setelah dibuka kembali. ![daftar tiket tanpa penerima tugas](screenshots-ultimate/420-meja-tiket-daftar.png) ![tiket dibuka kembali](screenshots-ultimate/432-meja-dibuka-kembali.png)
- **R114. Keterangan tiket menyisakan pemisah kosong "· ·".** ![rincian tiket petugas](screenshots-ultimate/421-meja-tiket-petugas.png)
- **R115. Modul yang sama punya dua grup menu dengan nama beda.** "Meja Layanan" dan "Layanan Internal" menuju halaman yang sama: Makro = Balasan Siap Pakai (judul halamannya "Template Balasan"), Tiket = Antrean Permintaan, Artikel = Artikel Bantuan. ![menu Meja Layanan dan Layanan Internal](screenshots-ultimate/433-layanan-menu-ganda.png) ![menu Layanan Internal lengkap](screenshots-ultimate/434-layanan-menu-internal.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Antrean | Jam yang benar (08.00 sampai 17.00) tersimpan ![antrean kosong](screenshots-ultimate/411-meja-antrean-kosong.png) ![antrean tersimpan](screenshots-ultimate/413-meja-antrean-tersimpan.png) |
| Kirim permintaan teks bebas | Ada konfirmasi, nomor UAI-1 dibuat ![minta bantuan](screenshots-ultimate/415-meja-minta-bantuan.png) ![form permintaan](screenshots-ultimate/416-meja-minta-form-isi.png) ![konfirmasi kirim](screenshots-ultimate/417-meja-minta-konfirmasi.png) ![permintaan terkirim](screenshots-ultimate/418-meja-minta-terkirim.png) |
| Isi berupa tag script | Tampil sebagai teks biasa, tidak dijalankan ![rincian permintaan](screenshots-ultimate/419-meja-permintaan-rincian.png) |
| Catatan internal | Tersimpan dan ditandai "Catatan Internal" ![tiket kosong sebelum ada permintaan](screenshots-ultimate/414-meja-tiket-kosong.png) ![catatan internal](screenshots-ultimate/422-meja-tiket-catatan-internal.png) |
| Selesaikan | Minta konfirmasi, status "Selesai", tombol aksi mati ![konfirmasi selesai](screenshots-ultimate/423-meja-tiket-konfirmasi-selesai.png) ![tiket selesai](screenshots-ultimate/424-meja-tiket-selesai.png) |
| Buka kembali oleh peminta | Alasan wajib diisi, status kembali "Sedang Proses", alasan tampil di percakapan ![permintaan selesai](screenshots-ultimate/430-meja-permintaan-selesai.png) ![dialog buka kembali](screenshots-ultimate/431-meja-buka-kembali-dialog.png) |
| Laporan | 1 permintaan, 1 selesai, cocok dengan data saat itu ![laporan layanan](screenshots-ultimate/427-meja-laporan.png) |
| Katalog, Artikel, Makro, Konfigurasi | Terbuka, masih kosong di akun uji; tidak saya ubah ![katalog](screenshots-ultimate/425-meja-katalog-kosong.png) ![artikel](screenshots-ultimate/426-meja-artikel-kosong.png) ![makro](screenshots-ultimate/428-meja-makro-kosong.png) ![konfigurasi](screenshots-ultimate/429-meja-konfigurasi.png) |

Belum diuji: kirim penilaian, unggah lampiran, jenis permintaan di katalog (termasuk persetujuan dan target waktunya), artikel, makro, alihkan, gabung duplikat, minta informasi, dan batalkan. Katalog kosong, jadi permintaan hanya bisa teks bebas.

## 23. Persetujuan

Diuji: kotak masuk persetujuan, memasang satu alur dari template (Permintaan Pembelian, satu tingkat), lalu mengajukan PR/2026/12/0001 sebagai Owner.

### Temuan tingkat Sedang

- **S34. Alur persetujuan sudah dipasang, tetapi PR langsung "Disetujui" tanpa ada yang diminta menyetujui.** Tidak muncul di Kotak Masuk Persetujuan, juga setelah filter "Hanya yang Menunggu" dimatikan, dan rincian PR tidak menulis siapa atau kapan menyetujui. Dugaan saya otomatis karena pengaju juga penyetuju (peran Owner); belum bisa dicek dengan pengguna kedua. ![alur dengan penyetuju Owner](screenshots-ultimate/443-persetujuan-alur-ubah.png) ![langsung disetujui](screenshots-ultimate/440-persetujuan-pr-disetujui.png) ![rincian tanpa riwayat](screenshots-ultimate/441-persetujuan-pr-rincian.png) ![kotak masuk kosong tanpa filter](screenshots-ultimate/442-persetujuan-kotak-tanpa-filter.png)

### Temuan tingkat Rendah

- **R116. Sebagian nama modul persetujuan masih bahasa Inggris.** "Employee Branch Assignment" di daftar template, dan "Purchase Request" di halaman ubah padahal daftarnya "Permintaan Pembelian". ![daftar template](screenshots-ultimate/437-persetujuan-alur-template.png) ![halaman ubah](screenshots-ultimate/443-persetujuan-alur-ubah.png)

### Yang jalan

| Uji | Hasil |
| --- | --- |
| Kotak masuk persetujuan | Terbuka dengan tab per modul dan filter ![kotak masuk](screenshots-ultimate/435-persetujuan-kotak-kosong.png) |
| Gunakan Template | Alur Permintaan Pembelian terpasang dengan satu langkah ![belum ada alur](screenshots-ultimate/436-persetujuan-alur-kosong.png) ![alur terpasang](screenshots-ultimate/438-persetujuan-alur-terpasang.png) |
| Ajukan PR | Berhasil, status berubah dari "Draf" ke "Disetujui", tombol Ubah dan Ajukan mati ![PR diajukan](screenshots-ultimate/439-persetujuan-pr-diajukan.png) ![rincian PR](screenshots-ultimate/441-persetujuan-pr-rincian.png) |

Belum diuji: setujui, tolak, dan minta revisi oleh penyetuju lain, batas nominal, dan alur modul lain. Itu butuh pengguna kedua, dan akun baru lu yang buat.

## 24. Laporan dan Dasbor

Saya membuka Ringkasan Penjualan POS, Ringkasan Stok, Valuasi Stok, Rekonsiliasi Inventaris, dan Dasbor Persediaan lewat bilah sisi.

### Temuan tingkat Tinggi

**T15. Laporan stok dan dasbor persediaan kosong atau Rp 0 padahal stok ada.** Harapan: empat SKU uji tampil beserta jumlah dan nilainya. Kenyataan:

- Ringkasan Stok: Total Item 0, "Tidak ada data", juga setelah "Jalankan Laporan". ![ringkasan stok](screenshots-ultimate/452-laporan-ringkasan-stok-kosong.png)
- Valuasi Stok: Rp 0 dan 0 SKU. ![valuasi](screenshots-ultimate/453-laporan-valuasi-stok-kosong.png)
- Dasbor Persediaan: nilai persediaan Rp 0, panel per gudang dan per kategori "Tidak ada data", walau panel lain menulis 4 SKU stok tersedia. ![dasbor](screenshots-ultimate/455-dasbor-persediaan-nilai-nol.png)
- Rekonsiliasi Inventaris: nilai stok Rp 0, saldo buku besar akun 1410 Rp 48.000, selisih Rp -48.000. ![rekonsiliasi](screenshots-ultimate/456-rekonsiliasi-inventaris-selisih.png)

Pembanding: Riwayat Stok menunjukkan saldo UJI-KS250 10 pcs, UJI-BRS 12 kg, UJI-NG01 1.000 pcs, dan UJI-GA1 8 pcs. ![riwayat](screenshots-ultimate/454-riwayat-stok-ada-saldo.png) Akibatnya klien tidak bisa melihat nilai persediaan dan tidak bisa mencocokkannya dengan pembukuan sebelum tutup periode. Penyebabnya belum saya cek di kode.

### Temuan tingkat Rendah

- **R117.** Di Dasbor Persediaan, aktivitas terkini memakai nama internal ("Perbarui StockTake #15") dan status penyesuaian tertulis "Posted", belum diterjemahkan.

### Yang jalan

Ringkasan Penjualan POS cocok dengan transaksi uji: 3 transaksi Rp 86.000 (tunai Rp 70.000, transfer Rp 16.000), penjualan yang di-void tidak ikut, dan refund Rp 18.000 ditampilkan terpisah. ![ringkasan penjualan](screenshots-ultimate/451-laporan-ringkasan-penjualan-pos.png)

## Yang belum diuji

- Uji peran dan batas akses dengan pengguna selain Owner (akun penggunanya lu yang buat).
- Check-in dan check-out hotel (butuh nomor identitas tamu).
- Anggaran, jurnal berulang, diskon dan promosi, serta keanggotaan: saklarnya sudah saya nyalakan, alurnya belum.
- HRM: absensi, lembur, klaim, THR, komisi, kinerja, disiplin, rekrutmen, persetujuan slip, pencairan kasbon.
- Sebagian besar halaman Laporan dan Dasbor, sebagian Manajemen Cabang, dan Data Master Acara.
- Daftar rinci per modul ada di akhir tiap bagian.

## Temuan tanpa gambar sendiri

Semua modul yang diuji punya gambar. Temuan berikut saya catat tanpa gambar sendiri: R1 s.d. R4, S10, R6 s.d. R9, R11, R13, R15, R18, R21, S12, R26, R28, R30, R32, R33, R37, R41 s.d. R46, R51 s.d. R56, R58, R59, R68, dan R117. Panel Dasbor Persediaan di bawah layar pertama juga tidak saya gambar.

## 25. Data yang saya tambahkan atau ubah

- Bahasa tampilan akun diganti Inggris ke Indonesia; bilah sisi sempat saya ciutkan, sekarang terbuka lagi.
- Produk **UJI Kopi Susu 250ml** (SKU UJI-KS250), stok awal 20, harga Rp 18.000.
- Sesi kas **CS/2026/12/25/001**: saldo awal Rp 200.000, ditutup dengan hitungan Rp 190.000 (selisih -Rp 2.000, tercatat di jurnal selisih).
- Penjualan **POS/2026/12/25/0001** Rp 36.000, lalu refund Rp 18.000.
- Penjualan **POS/2026/12/25/0002** Rp 18.000, lalu di-void.
- Kas keluar Rp 10.000 "UJI beli galon air".
- Sesi kas **CS/2026/12/25/002**: saya tutup dengan hitungan Rp 125.000, sama dengan yang diharapkan. Sesi **003** (saldo awal Rp 100.000) masih terbuka.
- Pesanan tertahan **POS/2026/12/25/0003** (Rp 18.000), masih tertahan.
- Lantai **UJI Lantai 1**, area **UJI Ruang Utama**, meja **U1** dan **U2**.
- Produk **UJI Nasi Goreng** dan **UJI Beras** (stok awal 10 kg), resep 0,2 kg.
- Penjualan **POS/2026/12/25/0004** dan **0005** (masing-masing Rp 25.000).
- Pesanan **ORD/2026/12/0001** (dari QR, "UJI Tamu", sudah lunas; satu item saya hapus) dan **ORD/2026/12/0002** (meja U2, masih terbuka; itemnya saya tandai "Makanan Disajikan" saat cek ulang). Reservasi tanggal lewat ditolak, jadi tidak tersimpan.
- Koneksi pesan antar **UJI GoFood Manual** (komisi 20%, entri manual). Pesanan antar tidak tersimpan.
- Catatan bahan UJI Beras: limbah 0,1 kg (**ADJ/2026/12/0001**) dan hitung fisik ke 9 kg (**ADJ/2026/12/0002**).
- Stok opname **STK/2026/12/0001**: UJI Kopi Susu dari 19 menjadi 18 pcs.
- Pemasok **UJI Pemasok Beras**, pesanan **PO/2026/12/0001**, penerimaan **GR/2026/12/0001**, faktur **INV-P/2026/12/0001**, pembayaran **PAY-P/2026/12/0001** (ditandai dibayar, Transfer Bank), retur **RTN-P/2026/12/0001** (1 kg), permintaan **PR/2026/12/0001** (diajukan saat uji persetujuan, sekarang "Disetujui"). Stok UJI Beras sekarang 13 kg.
- Pelanggan **UJI Pelanggan Toko**, pesanan **SO/2026/12/0001** (25 pcs; 10 dikirim, Rp 180.000 ditagih), surat jalan **DO/2026/12/0001** (disetujui, 10 pcs), faktur **INV-S/2026/12/0001**, pembayaran **PAY-S/2026/12/0001** (ditandai diterima, tanpa metode), retur **RTN/2026/12/0001** (2 pcs). Stok UJI Kopi Susu sekarang 10 pcs.
- Jurnal **SJ-SI-20261225-0001** dan **SJ-SPB-20261225-0001** (ekspor manual dari faktur dan pembayaran di atas). Jurnal manual **JRN-202612-0001** (Rp 50.000) dan **JRN-202612-0002** (Rp 1.000 ke akun induk), keduanya sudah diposting lalu dibalik. Uji tutup periode Desember ditolak, tidak ada periode yang berubah.
- **Pengaturan yang saya ubah:** Mode Mesin Kasir "Kasir 1" dari kosong menjadi "Ritel dan Restoran"; **Mode Restoran** di Konfigurasi POS dinyalakan (bawaan mati).

- Metode pembayaran **Cek atau Giro** (dari template), pusat biaya **UJI-CC1** (dua, kode sama), aturan bank **UJI Biaya Admin**, kategori beban **UJI Listrik**, beban **EXP/2026/12/0001** (Rp 5.000) dan **0002** (Rp 7.000), keduanya ditandai dibayar.

- **Fitur Bisnis: 15 saklar saya nyalakan** (jurnal berulang, anggaran, aset tetap dan penyusutan, keanggotaan/Cashback, diskon dan promosi, penilaian kinerja, OKR, pelatihan karyawan, pinjaman/kasbon, pelanggaran dan sanksi, kirim bahan ke pemasok luar, perencanaan kapasitas, persetujuan lembur, proyek konstruksi, rekrutmen). Sebelumnya hanya acara dan sewa kamar atau janji temu. Bisa dimatikan lagi di halaman yang sama.
- Aset **FA/2026/0001** UJI Kulkas (Rp 1.200.000, nilai sisa Rp 2.000.000) dan **FA/2026/0002** UJI Meja (Rp 600.000, sudah dilepas seharga Rp 300.000), serta jurnal penyusutan **DEP-20261201-0001** (Rp 50.000).

- HRM: dua departemen berkode **UJI-DEP**; karyawan **EMP/2026/0001** UJI Karyawan Satu dan **EMP/2026/0002** UJI Karyawan Dua (tanpa akun login); saldo Cuti Tahunan 2026 untuk karyawan satu (12 hari) dan cuti **LVR/2026/12/0001** (28-29 Desember).
- Penggajian Desember 2026 (diproses) dan November 2026 (diproses, disetujui, ditandai dibayar, hanya catatan), dua jurnal gaji otomatis, serta slip **SLIP/2026/12/00001** dan **00002** (Draf).
- Jenis pinjaman **UJI Kasbon** dan kasbon **LN/2026/0001** Rp 900.000 (Draf).
- Sewa: aset **UJI-SW1** UJI Tenda; pesanan **RNT/2026/12/0001** (5 unit, sekarang "Selesai"); faktur **INV-R/2026/12/0001** Rp 500.000 ("Dibayar"); pembayaran **PAY-R/2026/12/0001** Rp 600.000 ("Diterima"); jurnal **RJ-RI-20261225-0001** dan **RJ-PAY-R-20261225-0001**; pengembalian **RTN-R/2026/12/0001** (5 unit, disetujui).
- Manufaktur: **BOM/0001** UJI BOM Nasi Goreng (disetujui); pesanan produksi **MO/2026/12/0001** (1.000 pcs, "Selesai"); jurnal **IJ-MFG-ISSUE-20261225-0001** dan **IJ-MFG-OUTPUT-20261225-0001** (Rp 12.000); hitungan **MRP/0001**. Akibatnya stok UJI Beras berkurang 1 kg dan UJI Nasi Goreng bertambah 1.000 pcs.
- Penambangan: lokasi **UJI-ST**, stockpile **UJI-SP**, log produksi **MPL/2026/12/0001** 5.000 kg (diverifikasi lalu dibatalkan; jurnal **IJ-MINE-PROD-20261225-0001** sudah dibalik oleh **IJ-MINE-PROD-REV-20261225-0001**), dan pengangkutan **HAL/2026/12/0001** ("Terkirim", tanpa produk, tidak mengubah stok).

Semua pembayaran hanya catatan di aplikasi uji. Yang saya hapus hanya satu surat jalan Draf buatan saya sendiri (25 pcs, bernomor DO/2026/12/0001).
- Proyek **PRJ/2026/0001** "UJI Proyek Renovasi" (UPR), tugas **UPR-1** "UJI Tugas Cat Dinding" (dipindah ke Selesai), dan BOQ **RAB/0001** "UJI BOQ Renovasi" (masih Draf).
- Canvassing: wilayah **UJI-WIL** "UJI Wilayah Kota", rute **UJI-RUTE** "UJI Rute Senin" dengan outlet UJI Pelanggan Toko, kunjungan **VST/2026/12/0001** (28 Desember, Direncanakan), dan target penjualan wilayah itu untuk 2026-12 (5 pcs, Rp 1.000.000).
- Urusan Umum: barang UJI Kertas A4 (UJI-GA1); konfigurasi diubah (Gudang diisi "Gudang Utama", sebelumnya kosong); penerimaan GAG/2026/12/0001 (10 pcs, total Rp 500.000, Diterima, stok 10); permintaan GAR/2026/12/0001 (50 pcs, Disetujui); pengeluaran GAI/2026/12/0001 (dibuat 50 pcs, ditolak, diubah jadi 3 pcs, Dikeluarkan); pengembalian GAT/2026/12/0001 (1 pcs, Diterima). Stok akhir 8.
- Penjangkauan: industri **uji_industri**, template **UJI Template** (berisi tag script percobaan), alamat pengecualian uji-tes@example.com, pengirim **UJI Pengirim** (uji-kirim@example.com, 5 per hari), dan kampanye draf **OUT/2026/12/0001**. Tidak ada email yang dikirim.
- Obrolan: tidak ada data yang dibuat atau pesan yang dikirim.
- Acara: jenis **UJI-SEM** "UJI Seminar", paket **UJI Paket Seminar** (Rp 5.000.000), permintaan **INQ/2026/12/0001**, kontak klien **UJI Penanya**, acara **EVT/2026/12/0001** dengan pembayaran tercatat Rp 1.000.000 (data uji, bukan uang asli), tamu **UJI Tamu**, rundown **UJI Pembukaan**, penawaran **QUO/2026/12/0001** (draf, tidak diajukan).
- Hotel: tipe kamar **UJI Deluxe** (UJI-DLX, Rp 300.000), kamar **UJI-101**, reservasi **RSV/2026/12/0001** (UJI Tamu Hotel, 28 s.d. 30 Desember) dengan pembayaran tercatat Rp 1.000.000 (data uji, bukan uang asli), dan **RSV/2026/12/0002** (UJI Tamu CheckIn, 25 s.d. 26 Desember) dengan identitas tamu tanpa nomor. Keduanya belum check-in.
- Meja Layanan: antrean **UJI Antrean IT** (08.00 sampai 17.00), tiket **UAI-1** "UJI Printer kasir macet" (deskripsinya berisi tag script percobaan) dengan catatan internal, diselesaikan lalu dibuka kembali (sekarang "Sedang Proses").
- Persetujuan: alur **Permintaan Pembelian** satu tingkat (penyetuju peran Owner) saya pasang dari template. Bisa dihapus di Konfigurasi Alur Persetujuan.

## Catatan perbaikan (Claude, 2026-12-25)

Kode sudah di-commit, **belum di-push dan belum di-deploy**, jadi uji ulang setelah deploy. "Selesai" berarti sudah dikoding; hanya sebagian yang punya tes otomatis, dan belum ada yang dicoba lagi lewat peramban.

| Temuan | Status | Keterangan |
| --- | --- | --- |
| T1, T3 | 🟢 Selesai | Saklar fitur cabang (Mode Restoran, pesan antar, dan 16 lainnya) bisa diubah klien di halaman Fitur yang Dipakai, dan pesan penolakannya menunjuk ke sana. Mode Restoran menyala bawaan. `4936145a`, `10e0fe7f` |
| T2 | 🟢 Selesai | Satuan bahan resep dan BOM diperiksa saat disimpan. `81fe48b4` |
| T4 | 🟢 Selesai | Status pesanan membedakan sebagian dan penuh dari jumlahnya. `b4e487bf` |
| T5, T6, T7 | 🟢 Selesai | Jurnal penjualan dan sewa otomatis untuk cabang baru, akun bawaan beban dan pelepasan aset. Cabang yang modenya sudah manual tidak diubah. `3cac4d31`, `e06f723a` |
| T8, T9, T10 | 🟢 Selesai | Tabel TER sesuai PP 58/2023, tarif BPJS 2026 terisi, PPh 21 Desember dihitung setahun penuh. Batas upah JP per Maret 2026 perlu diperiksa pemilik. `cf4a254a`, `7c77e033` |
| T11, T12 | 🟢 Selesai | Sewa diperiksa terhadap unit yang tersedia per tanggal; pembayaran di atas sisa ditolak. `b4e487bf`, `0a688b10` |
| T13 | 🟢 Selesai | Hasil produksi diperiksa terhadap bahan yang dikeluarkan. `d1e1b88b` |
| T14 | 🟢 Selesai | Isian email ada, tetapi labelnya tampil "Alamat". Label diperbaiki. `cc62c7f8` |
| T15 | 🟢 Selesai | Sebabnya satu-satunya gudang toko tertandai sebagai gudang Urusan Umum. Pilihan itu sekarang ditolak, dan gudang yang terlanjur tercampur dipisahkan otomatis saat deploy. `38e595e6` |
| S1, S15 | 🟢 Selesai | `/dashboard` mengantar ke dasbor pertama yang boleh dibuka; menu bertingkat tetap terbuka saat bilah sisi diciutkan. `3beaa130` |
| S2 | 🟢 Selesai | Hitungan Mulai Cepat dipercepat pada perbaikan sebelumnya. `81fe48b4`. Mohon diuji ulang. |
| S3, S7, S8, S9, S10 | 🟢 Selesai | Semua metode bayar tampil, warna meja dibedakan, hapus item minta alasan, Bayar terkunci selama ada item belum disajikan, barang tanpa harga ditolak. `c29e7e99`, `f3fe6ce4` |
| S4, S24, R23 | 🟢 Selesai | Jam dan tanggal memakai zona waktu aplikasi bila perangkat di luar WIB/WITA/WIT. `0a688b10` |
| S5, R47, R54, R56, R73, R76, R85, R96, R108 | 🟢 Selesai | Nama isian pada pesan validasi diterjemahkan (ribuan nama). `b4e487bf`, `436dd587` |
| S6 | 🟢 Selesai | Isian uang diberi `autocomplete="off"`. Penyebab kotak abu-abu di peramban uji tidak bisa dipastikan dari kode. `f3fe6ce4` |
| S11, S12, S13 | 🟢 Selesai | Buat Retur aktif setelah barang diterima, halaman tagihan tidak lagi jatuh saat metode kosong, metode pembayaran wajib. `b4e487bf`, `0a688b10` |
| S14 | 🟢 Selesai | Akun induk tidak bisa dipilih di jurnal. `3d690d9d` |
| S16 | 🟢 Selesai | Peringatan menyebut nomor jurnalnya, supaya bisa ditelusuri. `0f8676c5` |
| S17, S19 | 🟢 Selesai | Kode kembar ditolak. `0f8676c5` |
| S18 | 🟢 Sudah benar | Nilai sisa yang tidak di bawah biaya perolehan ditolak server. |
| S20 | 🟢 Selesai | Persetujuan cuti menyala untuk cabang baru; bila mati, pengajuan menampilkan keterangannya. `0f8676c5` |
| S21, S22, S23 | 🟢 Selesai | Slip terbit saat periode diproses, hanya untuk karyawan di penggajian itu, dan jurnal mengikuti periodenya. `cf4a254a` |
| S25 | 🟢 Selesai | Ketersediaan aset dihitung per tanggal. `b4e487bf` |
| S26, S27 | 🟢 Selesai | Peringatan kapasitas stockpile; pengangkutan wajib berproduk. `d1e1b88b`, `01455ca8` |
| S28 | 🟢 Selesai | Ulasan kunjungan memakai izin modulnya sendiri. Baru berlaku setelah `permission:sync`. `0f8676c5` |
| S29, S30, R87, R89, R90 | 🟢 Selesai | Peringatan akun jurnal kosong, stok minimum dipakai, nama menu Pengeluaran Barang, stok rak tampil di form. `5881e2d6`, `adac35f6` |
| S31, S32, R97, R98, R100, R101, R102, R104 | 🟢 Selesai | Sisa tagihan acara benar, tamu belum diundang dibedakan, peringatan tanggal lewat, konfirmasi sebelum membuat penawaran. `436dd587`, `cc62c7f8` |
| S33, R106, R107, R109 | 🟢 Selesai | Tamu melebihi kapasitas diberi peringatan (bisa diatur menjadi ditolak), bayar lebih ditanyakan dulu, rincian reservasi tidak lagi memakai kode. `436dd587`, `cc62c7f8` |
| S34 | 🟢 Selesai | Sebabnya saklar "wajib persetujuan" di konfigurasi modul masih mati. Halaman alur sekarang menandainya, dan riwayat menyebut dokumen yang disetujui tanpa penyetuju. `436dd587` |
| R1 s.d. R8, R10 s.d. R18 | 🟢 Selesai | `c29e7e99`, `f3fe6ce4`. R16: tulisannya kini menjelaskan stok setelah pesanan terbuka. |
| R9 | 🟡 Sebagian | Menu tanpa resep kini bertanda "Resep belum diatur". Sisa porsi untuk menu beresep belum ditampilkan. |
| R19 | 🟢 Selesai | Dialog memakai kalimat peringatannya. `52da69e3` |
| R20, R21, R88 | 🟢 Selesai | Referensi dan catatan stok berbahasa pengguna, tanda baca ganda dirapikan. `0c773eb6`, `5881e2d6` |
| R22, R25, R41, R72, R83, R84, R94, R103, R105, R110 | 🟢 Selesai | Nilai terjemahan diluruskan langsung di database, jadi sudah berlaku. |
| R24 | 🟢 Selesai | Panel prasyarat memeriksa ulang setelah data dibuat. `adac35f6` |
| R26 | 🟢 Sudah benar | Form menulis bahwa jumlah harus lebih dari nol. |
| R27, R28, R29, R31, R35, R36, R37, R40 | 🟢 Selesai | `0c773eb6`, `6b128a80` |
| R30, R32, R51 | 🟢 Selesai | Jawaban pelanggan masuk riwayat status, tulisan memuat saat item dimuat, dialog aset ditutup sebelum pesan tampil. `38e595e6`, `99b335a2` |
| R33 | 🟡 Dibiarkan | Nomor draf yang dihapus dipakai lagi. Draf belum menjadi dokumen sah; perlu keputusan pemilik bila nomor harus hangus. |
| R34 | 🟢 Selesai | Saldo akhir ditampilkan bersih. `bdfe4fe7` |
| R38, R39, R42, R45, R50, R57, R65, R66, R67, R69, R70, R71, R79, R80, R82 | 🟢 Sudah benar | Diperiksa di kode terbaru: perilakunya sudah sesuai harapan. |
| R43, R44, R46, R48 | 🟢 Selesai | Akun induk terkunci di aturan bank dan aset, kode internal dihapus, saklar cashback disembunyikan bila tidak dipakai. `adac35f6` |
| R49, R52, R53, R55, R58, R59, R64, R68, R75, R78, R86 | 🟢 Selesai | `0c773eb6`, `6b128a80` |
| R60, R62, R63, R77 | 🟢 Selesai | Pesan kasbon menyebut angka yang diisi dan batasnya, pengingat menyelesaikan sewa, pesan tarif minus, satu tooltip saja. `5881e2d6`, `adac35f6`, `52da69e3` |
| R61 | 🟡 Dibiarkan | Memang butuh pengguna berperan penyetuju; pesannya sudah menyebut peran itu. |
| R74 | 🟡 Dibiarkan | Disengaja. Syarat perpindahan status bisa diatur di alur kerja proyek. |
| R81 | 🟡 Ditangani sebagian | Penyebab pastinya belum terbukti. Dugaan: permintaan gagal tampil seperti data kosong. Sejak 2026-12-26 dicoba sekali lagi dan diberi pemberitahuan bila tetap gagal. |
| R91, R92, R93, R95 | 🟢 Selesai | Pratinjau templat, skrip ditolak saat disimpan, label bahasa dan nama kampanye, alasan akses ditolak ditampilkan. `5881e2d6`, `adac35f6`, `cc62c7f8` |
| R99 | 🟢 Selesai | Tanggal di luar batas kini diberi tahu, tidak lagi hilang diam-diam. `6b128a80` |
| R111, R115 | 🟡 Sebagian | Nama menu dan judul sudah disamakan. Grup ganda dibiarkan karena menu modul bersama memang sengaja tampil di dua tempat. |
| R112, R113, R114, R116 | 🟢 Selesai | Jam layanan boleh melewati tengah malam, tiket tanpa petugas tertulis belum diambil, pemisah kosong hilang, nama modul diterjemahkan. `436dd587`, `cc62c7f8`, `adac35f6` |
| R117 | 🟢 Selesai | Dasbor memakai nama status dan jenis dokumen yang diterjemahkan. `38e595e6`, `99b335a2` |
