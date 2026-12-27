# Cek ulang temuan Ranahku setelah perbaikan (27 Desember 2026)

Situs: ranahku.web.id, akun Owner/Admin dengan semua modul. Diuji 27 Desember 2026, mulai sekitar 11.10 WIB.

**Cakupan:** semua temuan dari empat laporan sebelumnya (landing/trial/WO, Starter, modul resto, paket ultimate), yang sama digabung. **Temuan Kritis dan Tinggi sudah dicek semua.** Temuan Sedang baru sebagian, dan temuan Rendah belum (lihat "Belum sempat dicek").

**Arti status:** *Beres* = langkah aslinya diulang dan hasilnya benar. *Sebagian* = sebagian sudah benar. *Masih ada* = masih terjadi. *Belum bisa dicek* = butuh akun, paket, atau peran lain.

## Ringkasan

| Tingkat | Beres | Sebagian | Masih ada | Belum bisa dicek | Total |
| --- | --- | --- | --- | --- | --- |
| Kritis | 7 | 0 | 0 | 3 | 10 |
| Tinggi | 23 | 5 | 5 | 6 | 39 |
| Sedang (baru sebagian) | 27 | 3 | 6 | 2 | 38 |
| **Jumlah** | **57** | **8** | **11** | **11** | **87** |

## Masalah baru yang serius

1. **Pembayaran split dijurnal seluruhnya sebagai kas.** Penjualan dibayar tunai dan transfer bank, tetapi jurnal sesi POS mendebit Kas untuk semuanya. Rekening bank tidak bertambah. [struk](screenshots-cek-ulang/baru-1-struk-split.png), [jurnal](screenshots-cek-ulang/baru-1-jurnal-split-semua-kas.png)
2. **Refund penjualan split tidak mengurangi kas di laci.** Metode pengembalian tidak ditanyakan, jurnal refund mengkredit Kas seluruhnya, dan kas yang diharapkan di sesi tidak berkurang. [jurnal refund](screenshots-cek-ulang/baru-2-jurnal-refund-split.png)
3. **Pesanan antar makanan tersimpan tetapi tidak muncul di daftar.** Pesanan `UJI-GF-001` diterima. Daftar tetap kosong setelah dimuat ulang dan dicari, padahal simpan ulang bilang sudah tercatat. [daftar](screenshots-cek-ulang/u-t3-pesanan-antar-tidak-muncul.png)
4. **Diskon Tambahan boleh lebih besar dari subtotal.** Diskon Rp30.000 pada tagihan Rp24.000 diterima. Struk menulis total Rp0 dan kembalian Rp10.000 tanpa peringatan. [struk](screenshots-cek-ulang/baru-4-diskon-tambahan-lebih-besar.png)

## Temuan Kritis

| Sumber | Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- | --- |
| Ultimate T1, Resto K1 | Tagihan meja tidak bisa dibayar, Mode Restoran mati | Beres | Di akun semua modul. Paket resto saja belum dicek. | [1](screenshots-cek-ulang/u-t1-mode-restoran-aktif.png), [2](screenshots-cek-ulang/u-t1-pembayaran-meja-bisa.png) |
| Starter K1 | Bayar kurang diterima | Beres | | [1](screenshots-cek-ulang/s-k1-bayar-kurang-ditahan.png) |
| Starter K2 | Perubahan setelah lanjutkan pesanan tidak tersimpan | Beres | | [1](screenshots-cek-ulang/s-k2-perubahan-tahan-tersimpan.png) |
| Starter K3 | Katalog POS kosong | Beres | Di akun ini. | [1](screenshots-cek-ulang/s-k3-katalog-tampil.png) |
| Starter K4 | Tidak bisa menambah stok di Starter | Belum bisa dicek | Butuh akun Starter. | |
| WO #25 | Fitur acara mati di trial paket WO | Belum bisa dicek | Butuh trial WO baru. | |
| WO #26 | Acara tanpa paket tidak bisa diberi paket | Beres | Tombol "Pilih paket" dan "Ubah" bekerja. | [1](screenshots-cek-ulang/wo-26-42-paket-bisa-dipilih-peringatan-bentrok.png) |
| WO #28 | Pembayaran tidak masuk ke termin | Beres | DP Rp25 juta: termin Lunas, langkah Uang muka selesai. | [1](screenshots-cek-ulang/wo-28-29-termin-lunas-akui-pendapatan-mati.png) |
| WO #39 | Ubah penawaran jadi pesanan penjualan error | Belum bisa dicek | Penawaran QUO/2026/12/0003 menunggu persetujuan. Akun Owner/Admin tidak punya peran penyetuju. | |
| WO #40 | Acara dari permintaan tidak membawa klien | Beres | Muncul tombol "Jadikan orang ini klien". | [1](screenshots-cek-ulang/wo-40-42-jadikan-klien-peringatan.png) |

## Temuan Tinggi

### Paket ultimate

| Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- |
| T2 Resep memakai satuan salah | Beres | Ditolak saat simpan. Resep lama berbahan non-makanan perlu dicek. | [1](screenshots-cek-ulang/u-t2-resep-satuan-ditolak.png) |
| T3 Pesan antar tidak bisa dinyalakan | Sebagian | Bisa dicatat, tetapi pesanan tidak muncul (masalah baru no. 3). Barang ritel ikut di menu antar. | [1](screenshots-cek-ulang/u-t3-pesanan-antar-tidak-muncul.png), [2](screenshots-cek-ulang/u-t3-daftar-pesanan-antar-kosong.png) |
| T4 Status pesanan selesai padahal sebagian | Belum bisa dicek | Surat jalan DO/2026/12/0002 butuh 2 tahap persetujuan. Perlu dicek: DO berstatus "Terkirim" padahal persetujuan 0/2. | [1](screenshots-cek-ulang/u-t4-daftar-pesanan-penjualan.png) |
| T5 Faktur penjualan tidak menjurnal | Belum bisa dicek | Mode jurnal penjualan cabang ini Manual. Perlu dicek juga: Piutang Usaha dipetakan ke "Piutang Sewa Aplikasi". | [1](screenshots-cek-ulang/u-t5-jurnal-penjualan-manual.png) |
| T6 Beban dibayar tidak masuk pembukuan | Masih ada | EXP/2026/12/0001 dibayar, tanpa jurnal dan tanpa peringatan. Akun beban cabang ini kosong (0). Perbaikan hanya berlaku untuk cabang baru. | [1](screenshots-cek-ulang/u-t6-akun-beban-kosong.png) |
| T7 Pelepasan aset tanpa jurnal | Sebagian | Tidak ada jurnal otomatis dan akun tidak ditanyakan. "Ekspor ke Jurnal" tidak memposting apa pun. | [1](screenshots-cek-ulang/u-t7-akun-pelepasan-aset-kosong.png) |
| T8 Tabel TER PPh 21 salah | Beres | Sesuai PP 58. | [1](screenshots-cek-ulang/u-t8-t9-tarif-ter-bpjs.png) |
| T9 BPJS 2026 kosong | Beres | Perlu dicek: batas upah JP masih Rp10.547.400. | [1](screenshots-cek-ulang/u-t9-penggajian-desember.png) |
| T10 Slip Desember salah | Beres | Perlu dicek: ada tunjangan ganda di slip 00004. | [1](screenshots-cek-ulang/u-t10-slip-desember.png) |
| T11 Sewa melebihi jumlah unit | Beres | | [1](screenshots-cek-ulang/u-t11-sewa-lebih-unit-ditolak.png) |
| T12 Bayar melebihi sisa tagihan | Beres | | [1](screenshots-cek-ulang/u-t12-bayar-lebih-ditolak.png) |
| T13 Produksi selesai dengan bahan kurang | Beres | Ditahan, minta alasan. | [1](screenshots-cek-ulang/u-t13-produksi-bahan-kurang-ditahan.png) |
| T14 Prospek tidak bisa ditambah | Beres | | [1](screenshots-cek-ulang/u-t14-prospek-tersimpan.png) |
| T15 Laporan stok kosong | Beres | Nilai stok Rp169.025.132. Lihat selisih dasbor di bawah. | [1](screenshots-cek-ulang/u-t15-ringkasan-stok-ada-nilai.png) |

### Starter dan resto

| Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- |
| Starter T1, Resto T1: diskon baris tidak divalidasi | Beres | Lebih besar dari harga ditolak, negatif dihapus dengan pemberitahuan. | [1](screenshots-cek-ulang/s-t1-diskon-baris-ditolak.png), [2](screenshots-cek-ulang/r-t1-diskon-negatif-ditolak.png) |
| Starter T2: konfirmasi selisih kas tertutup | Beres | | [1](screenshots-cek-ulang/s-t2-selisih-kas-bisa-dikonfirmasi.png) |
| Starter T3: kas masuk/keluar tidak bisa dicatat | Belum bisa dicek | Di akun ini bisa. Paket tanpa akuntansi butuh akun Starter. | [1](screenshots-cek-ulang/s-t3-kas-keluar-tercatat.png) |
| Starter T4: ringkasan penjualan POS salah | Beres | | [1](screenshots-cek-ulang/s-t4-ringkasan-penjualan-pos.png) |
| Starter T5: refund kurang bayar penuh, tanpa alasan | Beres | Alasan wajib, dan bayar kurang sudah ditolak. | [1](screenshots-cek-ulang/s-t5-refund-wajib-alasan.png) |
| Starter T6: void tanpa alasan dan persetujuan | Sebagian | Alasan sudah wajib. Persetujuan belum teruji. | [1](screenshots-cek-ulang/s-t6-void-wajib-alasan.png) |
| Starter T7: laporan modul terkunci tetap tampil | Belum bisa dicek | Butuh akun Starter. | |
| Resto T3: void pesanan tanpa alasan | Beres | Diuji pada pesanan POS terbuka, bukan item yang sudah disajikan. | [1](screenshots-cek-ulang/r-t3-void-pesanan-wajib-alasan.png) |
| Resto T4: tamu bisa pesan bahan baku Rp0 | Beres | Barang ritel (baterai, dll.) masih tampil di menu tamu. | [1](screenshots-cek-ulang/r-t4-menu-qr-tanpa-bahan-baku.png) |
| Resto T5: halaman QR tanpa login kosong teks | Belum bisa dicek | Harus keluar dari akun. | |

### Landing, trial, dan WO

| Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- |
| #1 Bahasa hilang dari Coba Gratis | Sebagian | Halaman langganan sudah Indonesia, chip modul masih Inggris. Bahasa setelah daftar belum dicek. | [1](screenshots-cek-ulang/wo-01-18-halaman-langganan.png) |
| #2 Kunci terjemahan mentah | Belum bisa dicek penuh | Di layar yang dibuka tidak ada. Banner cookie dan tab titik pemeriksaan belum dicek. | |
| #3 Sekitar 100 saklar sekaligus | Beres | Sekarang 5 pertanyaan, sisanya di Pengaturan Lanjutan. | [1](screenshots-cek-ulang/wo-03-pengaturan-acara.png) |
| #7 Mulai Cepat terlalu panjang | Masih ada | 237 langkah di akun semua modul, langkah yang sama berulang. Sidebar 230, halaman 233. Jumlah di paket WO belum bisa dicek. | [1](screenshots-cek-ulang/wo-07-mulai-cepat.png) |
| #13 Link mati di landing | Sebagian | Kontak sudah jalan. Menu "Testimoni" dan "Tim" masih tidak ke mana-mana. | [1](screenshots-cek-ulang/wo-13-menu-testimoni-tidak-pindah.png) |
| #16 Klaim "tim kami" | Masih ada | Juga "Dipercaya oleh" tanpa testimoni. | |
| #18 Paket WO lebih murah dari Business | Masih ada | Rp299.000 dengan 9 modul, Business Rp399.000. | [1](screenshots-cek-ulang/wo-01-18-halaman-langganan.png) |
| #19 Kotak setuju tanpa link ketentuan | Masih ada | | [1](screenshots-cek-ulang/wo-19-setuju-tanpa-link.png) |
| #27 Termin tanpa label dan urutan | Beres | | [1](screenshots-cek-ulang/wo-27-urutan-termin-ditolak.png) |
| #29 Akui pendapatan sebelum acara | Beres | Tombol mati. Alasannya tidak dijelaskan. | [1](screenshots-cek-ulang/wo-28-29-termin-lunas-akui-pendapatan-mati.png) |
| #32 Kru tidak bisa ditambah | Beres | | [1](screenshots-cek-ulang/wo-32-kru-bisa-ditambah.png) |
| #35 Tombol status hijau semua | Beres | Batalkan merah dan ada konfirmasi. | [1](screenshots-cek-ulang/wo-35-konfirmasi-batalkan.png) |
| #41 Tanggal mundur 1 hari | Beres | | [1](screenshots-cek-ulang/wo-41-tanggal-tetap.png) |
| #42 Tidak ada peringatan bentrok, kapasitas, anggaran | Beres | Ketiganya muncul. | [1](screenshots-cek-ulang/wo-42-peringatan-bentrok-lokasi.png), [2](screenshots-cek-ulang/wo-40-42-jadikan-klien-peringatan.png) |
| #44 Uang muka lebih bayar diterima | Beres | | [1](screenshots-cek-ulang/wo-44-bayar-lebih-ditolak.png) |

## Temuan baru lain (sedang atau perlu dicek)

- Dasbor persediaan dan rekonsiliasi menulis Rp42.849.706, Ringkasan Stok Rp169.025.132. Rekonsiliasi selisih Rp-47.421.412 terhadap akun 1-130. [dasbor](screenshots-cek-ulang/baru-nilai-persediaan-dasbor.png), [rekonsiliasi](screenshots-cek-ulang/baru-rekonsiliasi-selisih.png)
- Buka sesi kas dengan jumlah berbeda ditolak, lalu diterima dengan alasan tanpa persetujuan. [gambar](screenshots-cek-ulang/baru-buka-sesi-beda-jumlah.png)
- Tutup sesi 001 memunculkan "1 Jurnal transaksi tidak dapat diposting". [jurnal](screenshots-cek-ulang/baru-jurnal-tutup-sesi.png)
- Di POS ritel, jenis pesanan bawaan "Dine In" memblokir pembayaran karena minta meja. [gambar](screenshots-cek-ulang/baru-dine-in-wajib-meja.png)
- Penjualan POS yang sudah direfund masih berstatus "Buka" di daftar pesanan restoran. [gambar](screenshots-cek-ulang/baru-pesanan-refund-masih-buka.png)
- Tambah Acara gagal dengan "Ada kolom wajib yang masih kosong" jika Target peserta kosong. Kolom itu tidak ditandai wajib dan tidak disebut. [gambar](screenshots-cek-ulang/baru-target-peserta-wajib.png)
- Stok di kartu produk POS tidak berubah setelah terjual.
- Konfigurasi Urusan Umum menyalakan "Jurnal diaktifkan" tanpa akun.
- Waktu di detail pesanan tertahan memakai waktu saat ditahan. Waktu struk (UTC) berbeda dari detail (WIB).
- Peringatan pengiriman menyebut DO/2026/09/0001 yang sudah terkirim sebagai belum dikirim.

## Rendah (baru)

- Detail transaksi POS tidak menampilkan diskon baris.
- Ringkasan penjualan POS tidak punya angka penjualan bersih.
- Ada dua akun "Potongan Penjualan" (4-202 dan 4-203).
- HPP Kopi Sachet Rp50.000 padahal harga jual Rp14.000 (perlu dicek datanya).
- Paket acara dengan maks tamu terisi dan min kosong ditolak "maks harus >= min".
- Tabel termin memakai format tanggal 2027-01-17. Ketentuan penawaran menulis "(90 Jumlah Hari Sebelum Acara)".
- Label tombol "Ditandai sudah dikonfirmasi" dan "Dibatalkan" terasa janggal.
- Daftar anggota kru terlalu sempit, nama terpotong.
- Error Urusan Umum memakai nama kolom Inggris. Pelepasan aset memunculkan "Terjadi Kesalahan" dan "Akun Lawan Perolehan" tidak ditandai wajib.
- Judul dasbor Canvassing, status slip lama, dan "BPJS (Employee)" masih Inggris.
- Nomor karyawan EMP/2026/0009 dan 0010 kembar.
- Tooltip muncul di kiri atas. Halaman QR tamu butuh sekitar 30 detik.

## Temuan Sedang

Sudah dicek 38 temuan. Sisanya ada di "Belum sempat dicek".

### Paket ultimate

| Sumber | Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- | --- |
| Ultimate S2 | Mulai Cepat memuat terus | Beres |  |  |
| Ultimate S3 | Daftar transaksi menyesatkan untuk pecah pembayaran | Beres |  | [1](screenshots-cek-ulang/sed-u-s3-daftar-transaksi.png) |
| Ultimate S4 | Jam struk beda dengan jam di detail transaksi | Masih ada | Struk mengikuti zona perangkat (browser uji UTC), detail mengikuti WIB. | [1](screenshots-cek-ulang/sed-u-s4-struk-utc.png), [2](screenshots-cek-ulang/sed-u-s4-detail-wib.png) |
| Ultimate S5 | Pesan salah berbahasa teknis saat tambah produk | Masih ada | "Skus.0.stocks.0.stock_qty minimal bernilai 0." | [1](screenshots-cek-ulang/sed-u-s5-pesan-teknis.png) |
| Ultimate S6 | Harga Satuan terbaca sebagai kolom kata sandi | Masih ada | Di browser uji masih tertutup kotak abu-abu, juga di form Retur Pembelian. Cek di perangkat asli. | [1](screenshots-cek-ulang/sed-u-s6-harga-tertutup.png) |
| Ultimate S7 | Warna meja "Siap Diantarkan" sama dengan "Tersedia" | Beres |  |  |
| Ultimate S8 | Item pesanan bisa dihapus tanpa alasan | Beres | Alasan sekarang wajib. | [1](screenshots-cek-ulang/sed-u-s8-alasan-wajib.png) |
| Ultimate S9 | Tombol Bayar aktif padahal item belum disajikan | Beres |  |  |
| Ultimate S10, Resto S3 | Bahan mentah bisa dijual Rp 0 di kasir ritel; data bawaan membingungkan | Beres |  |  |
| Ultimate S11 | Tombol "Buat Retur" di penerimaan barang mati | Beres | Form retur terisi dari penerimaan. Tidak disimpan. | [1](screenshots-cek-ulang/sed-u-s11-buat-retur.png) |
| Ultimate S12 | Halaman tagihan yang belum dibayar hampir kosong | Beres |  | [1](screenshots-cek-ulang/sed-u-s12-detail-tagihan.png) |
| Ultimate S13 | Pembayaran pelanggan bisa diterima tanpa metode | Belum bisa dicek | Pembayaran penjualan sekarang butuh persetujuan; perlu akun penyetuju. |  |
| Ultimate S14 | Jurnal bisa diposting ke akun induk | Beres | Pilihan akun hanya akun rincian. | [1](screenshots-cek-ulang/sed-u-s14-akun-rincian.png) |
| Ultimate S15 | Menu tingkat tiga tidak bisa dibuka saat bilah sisi diciutkan | Beres |  | [1](screenshots-cek-ulang/sed-u-s15-menu-diciutkan.png) |
| Ultimate S16 | Laporan memperingatkan jurnal draf yang tidak ada | Beres | Jurnal yang disebut ada di daftar sebagai "Tinjauan tertunda". | [1](screenshots-cek-ulang/sed-u-s16-peringatan.png) |
| Ultimate S17 | Kode pusat biaya kembar diterima | Beres | Data kembar lama (CC-OPS) masih ada. | [1](screenshots-cek-ulang/sed-u-s17-kode-ditolak.png) |
| Ultimate S18 | Nilai sisa lebih besar dari biaya diterima | Beres | Ditolak saat simpan. Ringkasan masih menampilkan angka minus sebelum disimpan. | [1](screenshots-cek-ulang/sed-u-s18-ditolak.png) |
| Ultimate S19 | Kode departemen kembar diterima | Beres | Dua departemen lama berkode KEU masih ada. | [1](screenshots-cek-ulang/sed-u-s19-ditolak.png) |
| Ultimate S20 | Cuti langsung "Disetujui" tanpa persetujuan | Beres | Status "Terkirim", menunggu persetujuan. | [1](screenshots-cek-ulang/sed-u-s20-terkirim.png) |
| Ultimate S21 | Penggajian "Dibayar" tidak bisa dibuatkan slip | Beres |  |  |
| Ultimate S22 | Slip gaji tidak cocok dengan penggajiannya | Beres |  |  |
| Ultimate S23 | Jurnal gaji November dicatat di Desember | Belum bisa dicek | Butuh penggajian bulan lalu yang baru; November sudah ditutup. |  |
| Ultimate S29 | Jurnal Urusan Umum aktif tanpa akun | Masih ada |  |  |
| Ultimate S34 | Alur persetujuan terpasang tetapi PR langsung "Disetujui" | Sebagian | Penawaran, surat jalan, dan pembayaran penjualan sekarang tertahan persetujuan. PR belum diulang. |  |

### Modul resto

| Sumber | Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- | --- |
| Resto S1 | Jumlah tamu boleh melebihi kapasitas meja | Beres | Ada peringatan. | [1](screenshots-cek-ulang/sed-r-s1-kapasitas.png) |
| Resto S2 | Reservasi tanggal lewat diterima | Beres |  | [1](screenshots-cek-ulang/sed-r-s2-tanggal-lewat.png) |
| Resto S4 | Stok masuk tidak punya kolom biaya per unit | Sebagian | Kolom "Harga Pokok Satuan" sudah ada. Pengaruh ke nilai stok belum diuji. | [1](screenshots-cek-ulang/sed-r-s4-kolom-biaya.png) |

### Starter

| Sumber | Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- | --- |
| Starter S1 | Status tetap "completed" setelah refund | Beres |  | [1](screenshots-cek-ulang/sed-s-s1-status-refund.png) |
| Starter S3 | Tambah cepat harga/stok negatif diam-diam jadi 0 | Beres |  | [1](screenshots-cek-ulang/sed-s-s3-negatif-ditolak.png) |
| Starter S4 | Refund tidak tampil di kartu sesi kas | Beres |  | [1](screenshots-cek-ulang/sed-s-s4-laporan-laci.png) |
| Starter S5 | Struk split payment tidak merinci metode | Beres |  | [1](screenshots-cek-ulang/sed-s-s5-struk-split.png) |
| Starter S6 | Tambah Kontak memilih "Pemasok" sebagai bawaan | Beres | Teks "days" masih Inggris. | [1](screenshots-cek-ulang/sed-s-s6-bawaan-klien.png) |
| Starter S7 | Saluran Penjualan kosong di form ubah produk | Beres |  | [1](screenshots-cek-ulang/sed-s-s7-saluran.png) |
| Starter S8 | Kas aktual negatif ditolak dengan pesan "wajib diisi" | Beres | Pesan sekarang "Jumlah tidak boleh negatif." | [1](screenshots-cek-ulang/sed-s-s8-kas-negatif.png) |
| Starter S10 | Harga Satuan bisa diketik di kasir | Sebagian | Sebagai Owner masih bisa. Pembatasan per peran butuh akun kasir. |  |

### Landing, trial, dan WO

| Sumber | Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- | --- |
| WO 4 | Tabel Terminologi menampilkan key internal | Beres |  |  |
| WO 15 | Kontak di footer dan kartu kontak kosong | Masih ada |  |  |
| WO 20 | Field yang sudah benar tetap berbingkai merah | Masih ada |  |  |

## Temuan baru dari cek ulang temuan Sedang

- **Buka sesi kas menolak hitungan yang benar.** Saldo awal Rp95.000 sama dengan penutupan sebelumnya, tetapi ditolak "Hitungan Anda tidak sesuai" (dua kali). Setelah catatan diisi, sesi terbuka tanpa persetujuan. [gambar](screenshots-cek-ulang/baru-buka-sesi-hitungan-benar-ditolak.png)
- **Harga atau stok tanpa daftar harga/gudang dibuang diam-diam.** Produk tersimpan "Berhasil", baris harganya hilang. [form](screenshots-cek-ulang/baru-baris-harga-tanpa-daftar.png), [hasil](screenshots-cek-ulang/baru-harga-hilang.png)
- **"Kirim ke Dapur" gagal untuk Ayam Bakar + Nasi + Lalapan:** "Kedua satuan ini tidak memiliki konversi langsung (Pcs → Pouch)". [gambar](screenshots-cek-ulang/baru-kirim-dapur-gagal.png)
- **Cuti Tanpa Gaji tidak bisa diajukan:** "Tidak ada sisa saldo cuti". Perlu dicek pengaturan jenis cutinya. [gambar](screenshots-cek-ulang/baru-cuti-tanpa-gaji-ditolak.png)
- Penjualan yang sudah direfund masih ada di Layar Dapur sebagai "Dipesan". [gambar](screenshots-cek-ulang/baru-layar-dapur-refund.png)
- Tombol hapus di detail pesanan tidak melakukan apa-apa. [gambar](screenshots-cek-ulang/baru-tombol-hapus-pesanan.png)
- (Rendah) Pesan saldo cuti tetap tampil setelah jenis cuti diganti ke yang bersaldo 12. Ada dua pilihan "Cuti Tahunan".
- (Rendah) Daftar akun di form jurnal terlalu sempit, nama terpotong. [gambar](screenshots-cek-ulang/sed-u-s14-akun-rincian.png)

## Belum sempat dicek

- Sedang, ultimate: S1, S24, S25, S26, S27, S28, S30, S31, S32, S33.
- Sedang, resto: S5. Starter: S2 dan S9 (butuh akun paket Starter).
- Sedang, WO: 5, 6, 8, 9, 10, 14, 17, 22, 30, 31, 33, 34, 37, 38, 43, 45, 46, 47, 48, 49.
- Semua temuan Rendah dari keempat laporan.

## Data uji yang dibuat

- Sesi kas CS/2026/12/27/001 sampai 003 (semua ditutup).
- Penjualan POS/2026/12/27/0001 sampai 0004, pesanan ORD/2026/12/0002, beserta jurnalnya.
- Penggajian Desember dan 4 slip, beban EXP/2026/12/0001, pengiriman DO/2026/12/0002.
- Aset FA/2026/0009 (dilepas), order produksi MO/2026/12/0003, prospek "UJI Cek Ulang".
- Koneksi "UJI Cek Ulang GoFood" dan pesanan UJI-GF-001.
- Paket "UJI Paket Gold", permintaan INQ/2026/12/0001, klien "UJI Klien Cek", acara EVT/2026/12/0001 dan 0002, penawaran QUO/2026/12/0003.
- Sesi kas CS/2026/12/27/004 (ditutup), pesanan ORD/2026/12/0003 (item dibatalkan, tab masih terbuka).
- Produk "UJI Harga Minus", draf pembayaran PAY-P/2026/12/0002, pusat biaya UJI-CC1, pengajuan cuti LVR/2026/12/0001.

Stok Beras Premium berkurang 1 karung dan bahan 1 porsi Soto Ayam terpakai. Bahasa aplikasi diubah ke Indonesia selama pengujian.
