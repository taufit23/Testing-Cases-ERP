# Uji Ranahku: Modul Restoran, akun trial baru

Tanggal uji: 25 Desember 2026 (WIB). Diuji lewat browser pada akun uji baru dengan paket **Modul Restoran** masa trial (Rp 249.000/bulan, 5 pengguna, 1 cabang, trial sampai 2 Januari 2027). Tidak ada perbaikan kode, pembayaran paket, upgrade, atau undangan pengguna.

## Kesimpulan

**Belum bisa dipakai restoran, karena tagihan tidak bisa dibayar sama sekali.**

Alur meja, pesanan, dapur, dan penyajian jalan. Pembayaran tidak, baik untuk tagihan meja maupun penjualan langsung. Akibatnya pecah tagihan, refund, kas, potong stok setelah jual, dan angka laporan belum bisa diuji.

Halaman pesan lewat QR jalan sampai konfirmasi pelayan, tetapi tamu bisa memesan bahan baku seharga Rp 0 (T4), dan tanpa login halamannya tampil tanpa teks (T5).

Urutan perbaikan yang disarankan:

1. K1: aktifkan pembayaran untuk paket Modul Restoran.
2. T5: teks halaman QR untuk tamu yang tidak login.
3. T4: bahan baku jangan tampil di menu tamu.
4. T1: validasi diskon.
5. T2: satuan bahan di resep.
6. T3: alasan wajib saat void pesanan yang sudah dimasak.
7. Uji ulang semua yang butuh pembayaran.

## 1. Ketersediaan modul

Menu yang tampil di paket ini: Restoran (Layanan, Lantai dan Meja, Menu dan Harga, Dapur dan Bahan, Pesan Antar, Kasir, Pengaturan, Data Pendukung), Titik Penjualan, Dasbor, Manajemen Cabang, Laporan, Persetujuan. Menu Persediaan dan Pembelian tidak ada.

Keterangan: **Jalan** = sesuai harapan. **Bermasalah** = ada tetapi gagal sebagian. **Belum diuji**. **Tidak ditemukan** = tidak saya temukan di layar yang dibuka.

Sumber harapan:

- **06** = `skenario-profesi/06-restoran.id.md`
- **RS-01 s.d. RS-04** = `skenario-profesi/kasus-uji/restoran/`
- **SSF** = `sehat-sentosa-farma/10-restoran.id.md`

| Modul / kemampuan | Sumber | Status | Catatan |
| --- | --- | --- | --- |
| Konfigurasi restoran | 06 T1 | Jalan | Aturan bayar dan penyajian sudah terisi. |
| Lantai, area, meja, denah | 06 T1, SSF 1 | Jalan | 2 lantai, 15 meja bawaan. Status dan jumlah tamu tampil. |
| Cetak QR meja dan salin link | 06 T1 | Jalan | Kode tampil. Isi link belum dibuka. |
| Stasiun dapur dan menu | 06 T1 | Jalan | T2 dan S3 perlu diperhatikan saat menyiapkan. |
| Pesanan meja dari terminal POS | RS-01, SSF 9 | Jalan | S1: jumlah tamu tidak dibatasi. |
| Layar dapur (KDS) dan penyajian | 06 T2 | Jalan | Dipesan, disiapkan, siap, disajikan. |
| Bayar tagihan | RS-01, SSF | **Bermasalah** | K1. |
| Pecah tagihan | 06 T2, RS-01 | Tidak ditemukan | Tidak ada di daftar dan detail pesanan. Mungkin ada di layar bayar, yang tidak bisa dibuka (K1). |
| Pindah meja | RS-01 | Tidak ditemukan | Sama seperti di atas, di daftar dan detail pesanan. |
| Batalkan (void) pesanan | RS-01 | Bermasalah | T3. |
| Tahan dan lanjutkan pesanan | terminal POS | Jalan | Simpan perubahan saat bayar belum bisa diuji (K1). |
| Diskon per baris | terminal POS | Bermasalah | T1. |
| Reservasi | 06 T2 | Bermasalah | Kapasitas dan bentrok ditolak dengan benar. S2: tanggal lewat diterima. |
| Pesan mandiri lewat QR | RS-03 | Bermasalah | Konfirmasi pelayan jalan. T4, T5, S5. |
| Stok bahan | 06 T3, SSF 8 | Bermasalah | Stok masuk dan tolak buang berlebih jalan. S4: tanpa kolom biaya. |
| Prakiraan dan selisih bahan | 06 T3 | Belum diuji | Butuh penjualan. |
| Resep dan biaya bahan | RS-02 | Bermasalah | T2. Potong stok setelah jual belum bisa diuji. |
| Pesan antar dan pencairan | 06 T4, RS-04 | Belum diuji | Halaman koneksi terbuka dan kosong. Butuh akun mitra platform untuk koneksi langsung. |
| Dasbor dan laporan restoran | 06 T5 | Jalan (kosong) | Kartu laporan tampil. Angka tidak bisa diperiksa tanpa penjualan. |

## 2. Temuan

### Kritis

**K1. Tagihan tidak bisa dibayar sama sekali**

1. Buka meja di terminal POS, pesan, kirim ke dapur, selesaikan, sajikan.
2. Lihat tombol bayar (labelnya "Biaya Tambahan").

Hasil: tombol mati. Saat disorot muncul "Kanal penjualan ini sedang dinonaktifkan untuk cabang ini; aktifkan terlebih dahulu di Kanal Penjualan". Di Kanal Penjualan, "Point of Sale" terkunci dan tidak bisa diaktifkan. Hanya kanal "Restaurant" yang aktif. Penjualan langsung tanpa meja juga terblokir, begitu pula "Bayar di terminal POS" dari detail pesanan.

Dugaan penyebab (belum dicek ke kode): terminal POS memakai kanal `pos`, sedangkan paket Modul Restoran tidak menyertakan modul tersebut.

Bukti: [tombol mati](screenshots-resto/16-pos-bayar-ditolak-kanal-nonaktif.png), [kanal terkunci](screenshots-resto/17-kanal-penjualan-pos-terkunci.png), [tanpa meja](screenshots-resto/18-pos-penjualan-tanpa-meja-juga-terblokir.png), [dari detail pesanan](screenshots-resto/15b-menu-bayar-dan-batalkan.png).

### Tinggi

**T1. Diskon baris tidak divalidasi**

1. Masukkan item Rp 15.000 ke keranjang.
2. Isi diskon -5.000, lalu coba 999.999.

Hasil: diskon -5.000 diterima dan harga menjadi Rp 20.000. Diskon 999.999 menjadikan Rp 0 tanpa peringatan. Apakah server ikut menerima saat bayar belum bisa diuji (K1).

Bukti: [diskon negatif](screenshots-resto/21-diskon-negatif-diterima.png), [diskon melebihi harga](screenshots-resto/22-diskon-lebih-besar-dari-harga.png).

**T2. Resep tidak punya satuan, sehingga stok dibaca dalam kg**

1. Aktifkan resep bawaan Pangsit Goreng.
2. Kirim 1 porsi ke dapur.

Hasil: ditolak dengan "Stok Tepung terigu protein sedang tidak mencukupi. Tersedia: 0. Diminta: 20." Jadi 1 porsi meminta 20 kg tepung. Angka 20 kemungkinan dimaksudkan gram (dugaan). Pengiriman tetap diblokir walaupun opsi "blokir pembayaran jika stok kurang" mati.

Bukti: tidak sempat ditangkap layar.

**T3. Void pesanan yang sudah disajikan tanpa alasan**

1. Buka pesanan yang itemnya sudah disajikan.
2. Pilih Batalkan Pesanan.

Hasil: hanya dialog "Apakah Anda yakin" (kalimatnya tampil dua kali), lalu pesanan menjadi voided. RS-01 mengharapkan alasan wajib untuk menu yang sudah dimasak.

Bukti: [dialog void](screenshots-resto/23-void-pesanan-tanpa-alasan.png), [setelah void](screenshots-resto/24-pesanan-voided.png).

**T4. Tamu bisa memesan bahan baku seharga Rp 0 lewat QR**

1. Buka link QR meja 001 di layar seukuran HP.
2. Pilih Udang beku segar, lalu kirim.

Hasil: kategori Bahan Baku tampil paling atas di menu tamu. Pesanan masuk antrean konfirmasi pelayan dengan harga Rp 0. Item itu lalu saya tolak.

Bukti: [menu tamu](screenshots-resto/34-qr-menu-tamu-bahan-baku-rp0.png), [antrean pelayan](screenshots-resto/40-qr-tamu-pesan-bahan-baku-rp0.png).

**T5. Tanpa login, halaman QR tamu tampil tanpa teks**

1. Akhiri sesi login di browser.
2. Buka link QR meja, tunggu 25 detik, tambah satu item.

Hasil: judul "Meja", tombol Tambah, tombol Kirim, isian nama, status pesanan, dan catatan bayar semuanya tanpa tulisan. Tamu asli tidak login, jadi mereka kemungkinan melihat tampilan ini. Belum dicek di HP sungguhan. Dugaan penyebab: teks terjemahan hanya dimuat untuk yang sudah login.

Bukti: [menu](screenshots-resto/41-qr-tamu-tanpa-login-tanpa-teks.png), [keranjang](screenshots-resto/42-qr-tamu-tanpa-login-keranjang-tanpa-teks.png).

### Sedang

**S1. Jumlah tamu di terminal POS boleh melebihi kapasitas.** Meja 001 berkapasitas 2 menerima 99 tamu. Angka -3 ditolak, dan form reservasi menolak 50 tamu di meja yang sama. [Bukti](screenshots-resto/02-denah-meja001-99-tamu.png).

**S2. Reservasi tanggal lewat diterima dan bisa dikonfirmasi.** Reservasi untuk 1 Desember 2026 tersimpan dan berstatus "Diverifikasi". Skenario tidak menyebut tanggal lewat secara khusus; ini harapan validasi yang wajar. [Bukti](screenshots-resto/26-reservasi-tanggal-lewat-diterima.png).

**S3. Data bawaan membingungkan.** Bahan baku (udang, tepung, dan lain-lain) tampil sebagai menu jual Rp 0 dan bisa dipilih di kasir ([bukti](screenshots-resto/05-menu-bahan-baku-dijual-rp0.png)). Makanan bawaan diset "Stok siap", jadi tidak pernah masuk layar dapur ([layar dapur kosong](screenshots-resto/03-layar-dapur-kosong-setelah-kirim.png), [antrean](screenshots-resto/06-antrean-produksi-stok-siap.png)).

**S4. Stok masuk tidak punya kolom biaya per unit.** SSF 8 menyebut biaya per unit bisa diisi. Tanpa biaya, modal porsi dan food-cost tidak akan benar (dugaan, belum bisa diuji). [Form](screenshots-resto/30-sisa-bahan-melebihi-stok-pratinjau-minus.png).

**S5. Menu habis baru ditolak saat dikirim, dan keranjang tamu hilang.** Item berstok 0 tetap punya tombol Tambah. Saat dikirim, seluruh halaman diganti pesan galat berisi kode produk internal, tanpa tombol kembali ([keranjang](screenshots-resto/35-qr-keranjang-tamu.png), [galat](screenshots-resto/36-qr-stok-habis-halaman-diganti-pesan-galat.png)).

### Rendah

- Tombol bayar mati tanpa alasan yang terlihat, kecuali disorot.
- Tombol tamu berbunyi "Kirim Pesanan Ke Dapur", padahal pesanan ke pelayan dulu.
- Minuman keras bisa dipesan tamu lewat QR tanpa keterangan batas usia.
- Pelayan menolak item tamu tanpa mengisi alasan.
- Siapa pun yang punya link meja bisa melihat pesanan yang sedang terbuka di meja itu.
- Pratinjau sisa bahan menampilkan -50 kg dan tombol Simpan tetap aktif; baru ditolak setelah konfirmasi ([bukti](screenshots-resto/30-sisa-bahan-melebihi-stok-pratinjau-minus.png)).
- Banner "Siapkan Ini Terlebih Dahulu" (Tambah Pelanggan, Tambah Gudang) muncul padahal kontak opsional dan gudang sudah dipilih ([bukti](screenshots-resto/27-reservasi-bentrok-ditolak.png)).
- Pilihan cara penyajian di halaman Menu menampilkan nilai lama sampai halaman dimuat ulang.
- Setelah logout, halaman login tampil kosong sampai dimuat ulang.
- Label dan terjemahan: "Biaya Tambahan" untuk bayar, "Dasar" untuk denah, "Pelanggan" untuk jumlah tamu, "Sudah Dibantu" untuk disajikan, "Kembangkan" untuk lepas tab, "_Mulai Tur", nilai mentah `dine_in`, status berbahasa Inggris (open, preparing, served, voided, Held).
- "Mulai Cepat" menulis Jenis Pesanan 0/3 padahal jenis pesanan sudah ada.

## 3. Yang lulus

| Pemeriksaan | Bukti |
| --- | --- |
| Pesanan QR menunggu konfirmasi pelayan dan belum masuk dapur | [tamu](screenshots-resto/37-qr-menunggu-konfirmasi-pelayan.png), [dapur](screenshots-resto/38-qr-belum-masuk-dapur.png), [pelayan](screenshots-resto/39-pos-menunggu-konfirmasi-qr.png) |
| Pesanan QR kedua masuk ke pesanan yang sama, bukan pesanan baru | [bukti](screenshots-resto/40-qr-tamu-pesan-bahan-baku-rp0.png) |
| Pelayan bisa menolak item dari tamu | tidak ditangkap layar |
| Denah menandai meja terisi, lalu bebas lagi setelah void | [terisi](screenshots-resto/02-denah-meja001-99-tamu.png), [bebas](screenshots-resto/25-denah-meja-bebas-setelah-void.png) |
| Pesanan meja terkirim ke dapur | [POS](screenshots-resto/08-pos-item-terkirim-ke-dapur.png), [tiket](screenshots-resto/09-kds-tiket-meja001.png) |
| Status dapur berubah sampai disajikan | [disiapkan](screenshots-resto/10-kds-status-preparing.png), [sampaikan](screenshots-resto/11-antrean-siap-sampaikan.png), [item](screenshots-resto/13-item-pesanan-sudah-dibantu.png) |
| Tab meja dan daftar pesanan | [tab](screenshots-resto/07-tab-terbuka-meja001.png), [daftar](screenshots-resto/04-daftar-pesanan-status-open.png) |
| Tahan dan lanjutkan pesanan | [daftar](screenshots-resto/19-tahan-berhasil-daftar-transaksi.png), [lanjutkan](screenshots-resto/20-lanjutkan-pesanan-tertahan.png) |
| Reservasi bentrok ditolak ("Meja sudah dipesan") | [bukti](screenshots-resto/27-reservasi-bentrok-ditolak.png) |
| Reservasi melebihi kapasitas ditolak | tidak ditangkap layar |
| Buang bahan melebihi stok ditolak | [bukti](screenshots-resto/31-sisa-bahan-melebihi-stok-ditolak.png) |
| Stok masuk tercatat dengan konfirmasi | [bukti](screenshots-resto/29-stok-bahan-entri-tercatat.png) |

Layar lain yang dicatat: [detail pesanan](screenshots-resto/15-detail-pesanan.png), [menu aksi](screenshots-resto/14-menu-aksi-pesanan.png), [bayar mati setelah disajikan](screenshots-resto/12-pos-tombol-bayar-mati-setelah-disajikan.png), [menu meja](screenshots-resto/32-meja-menu-link-qr.png), [koneksi pesan antar](screenshots-resto/28-pesan-antar-koneksi-kosong.png), [dasbor restoran](screenshots-resto/33-dashboard-restoran.png).

## 4. Belum diuji

- Semua yang butuh pembayaran: tunai, QRIS, kurang bayar, pecah tagihan, refund, struk, total kas, potong bahan setelah jual, food-cost, angka laporan, pencairan platform.
- Sisa RS-03: ubah nomor meja di alamat, kirim berulang kali, ubah harga lewat alat peramban, pesan setelah meja ditutup.
- Pesan antar: pemetaan menu, pesanan manual, settlement.
- Dua pesanan terbuka pada satu meja dari terminal POS (06, coba salah nomor 1). Dari sisi QR sudah diuji.
- Buang bahan dengan jumlah valid, hitung fisik, prakiraan, selisih.
- Peran pelayan dan koki terpisah. Tidak mengundang pengguna.
- Buka dan tutup sesi kas. Sesi yang sudah terbuka dibiarkan.

Screenshot tidak ada untuk: cek paket, pembuatan stasiun dapur, aktivasi resep, galat stok resep, dan penolakan kapasitas. Sidebar dipotong dari semua gambar. Kotak abu-abu di beberapa gambar kemungkinan dari alat tes, bukan dari aplikasi.

## 5. Data yang berubah di akun uji

| Perubahan | Keadaan akhir |
| --- | --- |
| Stasiun dapur "UJI Dapur" dibuat | ada |
| Resep bawaan Pangsit Goreng diaktifkan | aktif (sebelumnya nonaktif) |
| Stok Udang beku segar +100 kg (ADJ/2026/12/0002) | 100 kg |
| Pangsit Goreng: cara penyajian jadi dibuat saat dipesan, stasiun UJI Dapur | berubah |
| Nasi Goreng Spesial: cara penyajian jadi dibuat saat dipesan | berubah |
| Pesanan ORD/2026/12/0001 (meja 001) | voided |
| Transaksi tertahan POS/2026/12/25/0001 (Rp 15.000) | masih Held |
| Reservasi BKG/2026/12/0001 "UJI Tamu", meja 001, 1 Desember 2026 19.00 | masih terkonfirmasi |
| Pesanan ORD/2026/12/0002 (meja 001, 1x Nasi Goreng, lewat QR, nama "UJI Tamu QR") | dikonfirmasi, masih terbuka |

## 6. Cek setelah tes dihentikan

Tes dihentikan 25 Desember sekitar 00.57 WIB saat saya membuka denah di terminal POS, langkah yang tidak mengubah data. Pukul 11.36 WIB sesi login sudah habis, jadi daftar pesanan belum bisa dibuka. Dari halaman QR, meja 001 masih menampilkan ORD/2026/12/0002 berisi 1x Nasi Goreng, sama seperti sebelumnya. Meja lain belum dicek.

## Catatan perbaikan (Claude, 2026-12-25)

Kode sudah di-commit, **belum di-push dan belum di-deploy**, jadi uji ulang setelah deploy. "Selesai" berarti sudah dikoding; hanya sebagian yang punya tes otomatis, dan belum ada yang dicoba lagi lewat peramban.

| Temuan | Status | Keterangan |
| --- | --- | --- |
| K1 | 🟢 Selesai | Tidak muncul lagi pada uji ulang Ultimate setelah Mode Restoran menyala; Mode Restoran kini menyala bawaan. `4936145a` |
| T1, T2, T3 | 🟢 Selesai | Diskon dibatasi, satuan resep diperiksa, pembatalan minta alasan. `f046f9a0`, `81fe48b4`, `d6420248` |
| T4, T5, S5 | 🟢 Selesai | Menu tamu hanya barang jual berharga, teks tampil tanpa login, makanan habis bertanda dan keranjang tidak hilang. `c29e7e99`, `f3fe6ce4` |
| S1, S2 | 🟢 Selesai | Dipastikan beres pada uji ulang Ultimate. |
| S3 | 🟢 Selesai | Barang tanpa harga jual ditolak di kasir. `c29e7e99` |
| S4 | 🟢 Selesai | Kolom biaya per unit tersedia pada stok masuk. |
| Rendah: tombol, alasan tolak, pratinjau minus, label | 🟢 Selesai | `c29e7e99`, `f3fe6ce4` |
| Rendah: minuman beralkohol | 🟢 Selesai | Restoran bisa menulis catatan sendiri untuk tamu di Konfigurasi Restoran; tidak ada batas usia otomatis. |
| Rendah: pesanan terbuka terlihat lewat link meja | 🟡 Dibiarkan | Bawaan cara kerja QR per meja: semua tamu di meja itu berbagi satu pesanan. |
| Rendah: halaman login kosong setelah keluar | 🟡 Dibiarkan | Penyebabnya tidak ditemukan dari kode. |
| Rendah: Mulai Cepat Jenis Pesanan 0/3 | ✅ Selesai | Hitungannya terbalik (yang belum dibuat ditampilkan sebagai yang sudah). Sudah diperbaiki 2026-12-25. |
