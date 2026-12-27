# Cek ulang temuan Ranahku setelah perbaikan (27 Desember 2026)

Situs: ranahku.web.id, akun Owner/Admin dengan semua modul. Diuji 27 Desember 2026, mulai sekitar 11.10 WIB.

**Cakupan:** temuan dari empat laporan sebelumnya (landing/trial/WO, Starter, modul resto, paket ultimate), yang sama digabung. **Kritis, Tinggi, Sedang, dan Rendah sudah dicek semua** (yang tidak ikut dicek ada di "Belum sempat dicek").

**Arti status:** *Beres* = langkah aslinya diulang dan hasilnya benar. *Sebagian* = sebagian sudah benar. *Masih ada* = masih terjadi. *Belum bisa dicek* = butuh akun, paket, peran, atau data lain (alasannya ditulis di catatan).

## Ringkasan

| Tingkat | Beres | Sebagian | Masih ada | Belum bisa dicek | Total |
| --- | --- | --- | --- | --- | --- |
| Kritis | 7 | 0 | 0 | 3 | 10 |
| Tinggi | 23 | 5 | 5 | 6 | 39 |
| Sedang | 45 | 7 | 8 | 11 | 71 |
| Rendah | 86 | 21 | 12 | 25 | 144 |
| **Jumlah** | **161** | **33** | **25** | **45** | **264** |

## Masalah baru yang serius

1. **Satu retur pembelian dijurnal dua kali.** PJ-RTN-20261224-0001 dan 0002 isinya sama (Utang Usaha Rp80.000) untuk satu retur RTN-P/2026/12/0001, padahal stok hanya keluar sekali. Keduanya menunggu persetujuan; kalau dua-duanya disetujui, utang dan persediaan berkurang dua kali. Datanya dari 24 Desember; belum dicek apakah retur baru masih begitu. [1](screenshots-cek-ulang/baru-retur-beli-jurnal-ganda-1.png), [2](screenshots-cek-ulang/baru-retur-beli-jurnal-ganda-2.png), [3](screenshots-cek-ulang/baru-retur-beli-jurnal-ganda-3.png), [4](screenshots-cek-ulang/baru-retur-beli-jurnal-ganda-4.png)
2. **Pembayaran split dijurnal seluruhnya sebagai kas.** Penjualan dibayar tunai dan transfer bank, tetapi jurnal sesi POS mendebit Kas untuk semuanya. Rekening bank tidak bertambah. [struk](screenshots-cek-ulang/baru-1-struk-split.png), [jurnal](screenshots-cek-ulang/baru-1-jurnal-split-semua-kas.png)
3. **Refund penjualan split tidak mengurangi kas di laci.** Metode pengembalian tidak ditanyakan, jurnal refund mengkredit Kas seluruhnya, dan kas yang diharapkan di sesi tidak berkurang. [jurnal refund](screenshots-cek-ulang/baru-2-jurnal-refund-split.png)
4. **Pesanan antar makanan tersimpan tetapi tidak muncul di daftar.** Pesanan `UJI-GF-001` diterima. Daftar tetap kosong setelah dimuat ulang dan dicari, padahal simpan ulang bilang sudah tercatat. [daftar](screenshots-cek-ulang/u-t3-pesanan-antar-tidak-muncul.png)
5. **Diskon Tambahan boleh lebih besar dari subtotal.** Diskon Rp30.000 pada tagihan Rp24.000 diterima. Struk menulis total Rp0 dan kembalian Rp10.000 tanpa peringatan. [struk](screenshots-cek-ulang/baru-4-diskon-tambahan-lebih-besar.png)
6. **Retur sewa tidak bisa disetujui.** Menekan Setujui pada RTN-R/2026/12/0001 gagal dua kali dengan "Terjadi kesalahan di pihak kami". Akun yang menyetujui sama dengan pengaju; di penawaran pesannya "Persetujuan tidak diizinkan untuk langkah ini", jadi kemungkinan aturan setuju-sendiri yang keluar sebagai error server. Terjadi 27 Des 15.39 WIB, sidebar normal (bukan deploy). Order RNT/2026/12/0002 tetap Aktif. [gambar](screenshots-cek-ulang/baru-retur-sewa-gagal-disetujui.png)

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
- Tombol cepat "Soto Ayam + Nasi" menulis "Stok Habis", padahal dari kartu produk bisa ditambah. [tombol cepat](screenshots-cek-ulang/baru-tombol-cepat-stok-habis.png), [kartu](screenshots-cek-ulang/baru-kartu-produk-bisa.png)
- Sesi kas dengan laci kosong tidak bisa ditutup. [gambar](screenshots-cek-ulang/baru-tutup-sesi-kosong.png)
- Pilihan Vendor di Acara > Vendor dan kru lebarnya hanya sekitar 45 piksel. [gambar](screenshots-cek-ulang/baru-pilihan-vendor-sempit.png)
- Stockpile bisa dibuat di gudang Urusan Umum, tetapi verifikasi log produksi ke sana ditolak. [gambar](screenshots-cek-ulang/baru-stockpile-gudang-ga.png)
- POS mode Ritel: "Tahan" ditolak "Jenis pesanan ini memerlukan meja", juga setelah jenis pesanan dikosongkan. Dicoba setelah pindah dari mode Restoran. [gambar](screenshots-cek-ulang/baru-tahan-ritel-ditolak.png)
- Menu QR menulis "Habis Terjual" untuk Nasi Goreng dan Mie Goreng (tanpa resep), padahal di halaman Menu tersedia. Perlu dicek. [gambar](screenshots-cek-ulang/baru-qr-habis-terjual.png)
- Sisa porsi Soto Ayam di POS "8 Porsi", di halaman Menu "135 Porsi". Perlu dicek. [gambar](screenshots-cek-ulang/baru-porsi-beda.png)
- Item tamu yang sudah ditolak menulis "Dibatalkan" dan "Menunggu konfirmasi pelayan" sekaligus. [gambar](screenshots-cek-ulang/baru-item-ditolak-dua-status.png)
- Ada dua jenis "Cuti Tahunan" aktif (ANNUAL dan CUTI-TAHUNAN), keduanya otomatis, sehingga sebagian karyawan punya dua saldo tahunan. [gambar](screenshots-cek-ulang/baru-cuti-tahunan-ganda.png)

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
- Denah "Floor 1": meja M07 sampai M10 bertumpuk dan nomor pesanan terpotong.
- Status komisi ("paid", "pending") dan jenis jurnal ("POS Journal", "General Journal") masih Inggris.
- Waktu kru terbalik mematikan tombol Tambah tanpa alasan.
- Penawaran yang menunggu persetujuan tampil "Terkirim", dan halamannya sempat menyalakan "Konversi" saat memuat.
- Nama halaman di kotak pencarian berbeda dari nama di menu.
- Area kosong form Retur Pembelian hanya bertuliskan "Item Penerimaan Barang".
- Penggajian Agustus yang masih draf menulis "Diproses Pada 28 Sep 2026".
- Perlu dicek: setelah Simpan ditolak di pesanan sewa, pindah halaman tidak lagi memperingatkan.
- Perlu dicek: kolom cari di halaman Proyek tertutup kotak abu-abu, gejalanya sama dengan Ultimate S6.

## Temuan Sedang

Sudah dicek semua, 71 temuan.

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
| Ultimate S1 | Dasbor Owner kosong dan menyuruh minta akses | Beres |  | [1](screenshots-cek-ulang/sed-u-s1.png) |
| Ultimate S24 | Tanggal "Tandai Diterima" mundur sehari | Belum bisa dicek | Butuh pembayaran sewa berstatus "Disetujui". |  |
| Ultimate S25 | Aset sewa terkunci untuk tanggal lain selama ada pesanan aktif | Masih ada | Tanggal yang tidak bertabrakan tetap ditolak. | [1](screenshots-cek-ulang/sed-u-s25.png), [2](screenshots-cek-ulang/sed-u-s25-2.png) |
| Ultimate S26 | Produksi melebihi kapasitas stockpile diterima | Beres |  | [1](screenshots-cek-ulang/sed-u-s26.png) |
| Ultimate S27 | Pengangkutan bisa selesai tanpa produk | Sebagian | Produk sekarang wajib. Satuan berat belum tampil. | [1](screenshots-cek-ulang/sed-u-s27.png) |
| Ultimate S28 | Owner tidak bisa menambah ulasan kunjungan | Beres |  | [1](screenshots-cek-ulang/sed-u-s28.png) |
| Ultimate S30 | Stok Minimum tidak dipakai | Beres |  | [1](screenshots-cek-ulang/sed-u-s30.png) |
| Ultimate S31 | Acara ditandai "Lunas" padahal masih kurang | Beres |  | [1](screenshots-cek-ulang/sed-u-s31.png) |
| Ultimate S32 | Daftar tamu menulis "invited" untuk tamu yang belum diundang | Beres |  | [1](screenshots-cek-ulang/sed-u-s32.png) |
| Ultimate S33 | Tamu melebihi kapasitas kamar diterima | Beres |  | [1](screenshots-cek-ulang/sed-u-s33.png) |

### Modul resto

| Sumber | Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- | --- |
| Resto S1 | Jumlah tamu boleh melebihi kapasitas meja | Beres | Ada peringatan. | [1](screenshots-cek-ulang/sed-r-s1-kapasitas.png) |
| Resto S2 | Reservasi tanggal lewat diterima | Beres |  | [1](screenshots-cek-ulang/sed-r-s2-tanggal-lewat.png) |
| Resto S4 | Stok masuk tidak punya kolom biaya per unit | Sebagian | Kolom "Harga Pokok Satuan" sudah ada. Pengaruh ke nilai stok belum diuji. | [1](screenshots-cek-ulang/sed-r-s4-kolom-biaya.png) |
| Resto S5 | Menu habis baru ditolak saat dikirim, keranjang tamu hilang | Belum bisa dicek | Browser uji menolak tempel tautan QR. |  |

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
| Starter S2 | Peringatan jurnal di paket tanpa akuntansi | Belum bisa dicek | Butuh akun paket Starter. |  |
| Starter S9 | Isian tidak pas untuk usaha kosmetik | Belum bisa dicek | Butuh akun paket Starter. |  |

### Landing, trial, dan WO

| Sumber | Temuan | Status | Catatan | Bukti |
| --- | --- | --- | --- | --- |
| WO 4 | Tabel Terminologi menampilkan key internal | Beres |  |  |
| WO 15 | Kontak di footer dan kartu kontak kosong | Masih ada |  |  |
| WO 20 | Field yang sudah benar tetap berbingkai merah | Masih ada |  |  |
| WO 5 | Menu daftar acara baru muncul setelah muat ulang | Belum bisa dicek | Butuh tenant baru. |  |
| WO 6 | Preset istilah belum menyeluruh | Belum bisa dicek | Butuh ganti preset atau tenant baru. |  |
| WO 8 | Langkah tersembunyi untuk pemilik | Belum bisa dicek |  | [1](screenshots-cek-ulang/sed-wo-8.png) |
| WO 9 | Teks form Tambah Acara kontradiktif | Beres |  | [1](screenshots-cek-ulang/sed-wo-9.png) |
| WO 10 | Tombol "Confirmed" di header | Beres |  | [1](screenshots-cek-ulang/sed-wo-10.png), [2](screenshots-cek-ulang/sed-wo-10-2.png) |
| WO 14 | "Field guide" menutupi tombol kirim | Beres |  | [1](screenshots-cek-ulang/sed-wo-14.png), [2](screenshots-cek-ulang/sed-wo-14-2.png) |
| WO 17 | Angka dan daftar tidak konsisten | Masih ada | Masih ada "9+ Modul Bisnis" dan "15+ Modul Bisnis". |  |
| WO 22 | Halaman status langganan | Belum bisa dicek |  |  |
| WO 30 | Dokumen penawaran dari acara | Beres |  |  |
| WO 31 | Setelah penawaran diterima, Orders tetap kosong | Belum bisa dicek | QUO/2026/12/0003 masih menunggu persetujuan. Daftar menulisnya "Terkirim". |  |
| WO 33 | Vendor acara | Beres |  | [1](screenshots-cek-ulang/sed-wo-33.png) |
| WO 34 | Daftar tamu dan RSVP | Beres |  | [1](screenshots-cek-ulang/sed-wo-34.png), [2](screenshots-cek-ulang/sed-wo-34-2.png) |
| WO 37 | Key terjemahan mentah tambahan | Sebagian |  |  |
| WO 38 | Menu acara tumpang tindih | Beres |  |  |
| WO 43 | Validasi tanggal kurang ramah | Beres | Pesan belum menyebut nama kolom. | [1](screenshots-cek-ulang/sed-wo-43.png) |
| WO 45 | Penjadwalan kru | Beres | Tooltip "Masih diproses" menempel. | [1](screenshots-cek-ulang/sed-wo-45.png), [2](screenshots-cek-ulang/sed-wo-45-2.png) |
| WO 46 | Kru harus karyawan HR penuh | Sebagian |  | [1](screenshots-cek-ulang/sed-wo-46.png) |
| WO 47 | Pemilihan tema undangan | Sebagian |  | [1](screenshots-cek-ulang/sed-wo-47.png) |
| WO 48 | Key terjemahan mentah di versi baru | Beres |  | [1](screenshots-cek-ulang/sed-wo-48.png) |
| WO 49 | Istilah tidak konsisten | Beres | Tiga contoh lama beres. "Pesanan Peserta" berjudul "Pesanan". | [1](screenshots-cek-ulang/sed-wo-49.png), [2](screenshots-cek-ulang/sed-wo-49-2.png), [3](screenshots-cek-ulang/sed-wo-49-3.png) |

## Temuan Rendah

Sudah dicek semua, 144 temuan. Nomor R mengikuti laporan paket ultimate. WO mengikuti laporan landing/trial/WO. Starter dan Resto ditulis dengan uraian singkatnya.

| Sumber | Status | Catatan | Bukti |
| --- | --- | --- | --- |
| R1 | Beres |  | [1](screenshots-cek-ulang/rdh-r1.png) |
| R2 | Belum bisa dicek |  |  |
| R3 | Belum bisa dicek | Butuh akun lain. |  |
| R4 | Masih ada | Saat ganti bahasa, menu bahasa masih menulis "tidak tersedia" selama memuat. |  |
| R5 | Beres |  | [1](screenshots-cek-ulang/rdh-r5.png) |
| R6 | Beres |  |  |
| R7 | Beres |  | [1](screenshots-cek-ulang/rdh-r7.png), [2](screenshots-cek-ulang/rdh-r7-2.png) |
| R8 | Beres |  | [1](screenshots-cek-ulang/rdh-r8.png) |
| R9 | Beres |  | [1](screenshots-cek-ulang/rdh-r9.png) |
| R10 | Masih ada | Mungkin memang disengaja. | [1](screenshots-cek-ulang/rdh-r10.png) |
| R11 | Beres |  | [1](screenshots-cek-ulang/rdh-r11.png), [2](screenshots-cek-ulang/rdh-r11-2.png) |
| R12 | Beres |  | [1](screenshots-cek-ulang/rdh-r12.png) |
| R13 | Beres |  | [1](screenshots-cek-ulang/rdh-r13.png) |
| R14 | Beres |  | [1](screenshots-cek-ulang/rdh-r14.png), [2](screenshots-cek-ulang/rdh-r14-2.png) |
| R15 | Beres |  | [1](screenshots-cek-ulang/rdh-r15.png) |
| R16 | Beres |  | [1](screenshots-cek-ulang/rdh-r16.png) |
| R17 | Beres |  | [1](screenshots-cek-ulang/rdh-r17.png) |
| R18 | Beres |  | [1](screenshots-cek-ulang/rdh-r18.png) |
| R19 | Belum bisa dicek | Perlu menyelesaikan opname draf milik data lama. |  |
| R20 | Sebagian | Sudah Indonesia dan bertautan. Referensi "Refund POS" tanpa nomor, catatan lama masih Inggris. | [1](screenshots-cek-ulang/rdh-r20.png) |
| R21 | Beres | POS sekarang menulis "Hanya tersisa 3 pcs Susu UHT 1 L di stok." tanpa tanda baca ganda. | [1](screenshots-cek-ulang/rdh-r21.png) |
| R22 | Beres |  | [1](screenshots-cek-ulang/rdh-r22.png) |
| R23 | Belum bisa dicek | Butuh perangkat berzona WITA atau WIT. |  |
| R24 | Belum bisa dicek |  |  |
| R25 | Belum bisa dicek | Butuh faktur baru. |  |
| R26 | Beres |  | [1](screenshots-cek-ulang/rdh-r26.png) |
| R27 | Beres | Tombol Ubah ada di detail surat jalan draf. | [1](screenshots-cek-ulang/rdh-r27.png) |
| R28 | Beres |  | [1](screenshots-cek-ulang/rdh-r28.png) |
| R29 | Beres |  | [1](screenshots-cek-ulang/rdh-r29.png) |
| R30 | Sebagian | Riwayat sudah Indonesia, tetapi tertulis "Setujui". Baris konfirmasi pelanggan belum dicek. | [1](screenshots-cek-ulang/rdh-r30.png) |
| R31 | Beres | Di detail terkunci dengan alasan. Menu baris di daftar masih menawarkan Hapus (tidak dicoba). | [1](screenshots-cek-ulang/rdh-r31.png) |
| R32 | Belum bisa dicek | Hanya tampil sesaat saat form memuat. |  |
| R33 | Belum bisa dicek | Perlu menghapus surat jalan draf. |  |
| R34 | Beres |  | [1](screenshots-cek-ulang/rdh-r34.png) |
| R35 | Beres | Jurnal baru bertanggal bulan tertutup sekarang menulis "Periode akuntansi August 2026 sudah ditutup atau dikunci." dan Simpan mati. Pesan saat membalik tidak dicek. | [1](screenshots-cek-ulang/rdh-r35.png) |
| R36 | Belum bisa dicek | Perlu membalik jurnal. |  |
| R37 | Beres |  | [1](screenshots-cek-ulang/rdh-r37.png) |
| R38 | Beres |  |  |
| R39 | Belum bisa dicek | Perlu menekan tutup periode. |  |
| R40 | Beres |  | [1](screenshots-cek-ulang/rdh-r40.png) |
| R41 | Masih ada | Menu "Biaya", judul "Beban". | [1](screenshots-cek-ulang/rdh-r41.png) |
| R42 | Beres |  |  |
| R43 | Beres |  | [1](screenshots-cek-ulang/rdh-r43.png), [2](screenshots-cek-ulang/rdh-r43-2.png) |
| R44 | Beres |  | [1](screenshots-cek-ulang/rdh-r44.png) |
| R45 | Masih ada | Beban yang sudah dibayar masih punya Ubah dan Hapus. | [1](screenshots-cek-ulang/rdh-r45.png) |
| R46 | Sebagian | Dialog ubah masih berjudul "Ubah" dan saklar "Dompet Cashback" masih ada. Halaman 404 dan pesan impor belum dicek. | [1](screenshots-cek-ulang/rdh-r46.png) |
| R47 | Beres |  | [1](screenshots-cek-ulang/rdh-r47.png) |
| R48 | Beres |  |  |
| R49 | Beres |  | [1](screenshots-cek-ulang/rdh-r49.png) |
| R50 | Beres | Tombol mati untuk bulan depan, tetapi baris masih "Akan Disusutkan" tanpa penjelasan. | [1](screenshots-cek-ulang/rdh-r50.png) |
| R51 | Sebagian | Dialog sudah menutup saat ditolak. Tombol Hapus di aset terjual belum dicek. |  |
| R52 | Beres |  | [1](screenshots-cek-ulang/rdh-r52.png) |
| R53 | Beres |  | [1](screenshots-cek-ulang/rdh-r53.png) |
| R54 | Belum bisa dicek | Belum diuji langsung di form ini. |  |
| R55 | Sebagian | Tahun di dialog saldo massal sudah 2026 dan Cuti Tahunan kini Otomatis (Januari). Jenis cuti baru masih bawaan Manual, dan UjiKaryawan saldo Cuti Tahunannya masih 0. | [1](screenshots-cek-ulang/rdh-r55.png) |
| R56 | Masih ada | Ditolak, tetapi pesannya masih diawali "End Date:". | [1](screenshots-cek-ulang/rdh-r56.png) |
| R57 | Beres | Ada dua warna lencana "Diproses", perlu dicek. | [1](screenshots-cek-ulang/rdh-r57.png) |
| R58 | Belum bisa dicek | Nilainya disamarkan browser uji. |  |
| R59 | Beres |  | [1](screenshots-cek-ulang/rdh-r59.png) |
| R60 | Beres | Pesan kini menyebut angka yang diisi (12) dan batasnya (3). | [1](screenshots-cek-ulang/rdh-r60.png) |
| R61 | Belum bisa dicek | Di akun ini kasbon bisa diajukan (status Diajukan), jadi kondisi tanpa penyetuju tidak bisa diulang. Developer menyatakan itu disengaja. | [1](screenshots-cek-ulang/rdh-r61.png) |
| R62 | Belum bisa dicek | Dibuat order RNT/2026/12/0002 dan retur semua unit (RTN-R/2026/12/0001), tetapi persetujuan returnya gagal (lihat masalah baru), jadi kondisinya tidak bisa dicapai. | [1](screenshots-cek-ulang/rdh-r62.png) |
| R63 | Beres |  | [1](screenshots-cek-ulang/rdh-r63.png) |
| R64 | Beres |  | [1](screenshots-cek-ulang/rdh-r64.png), [2](screenshots-cek-ulang/rdh-r64-2.png) |
| R65 | Beres |  | [1](screenshots-cek-ulang/rdh-r65.png) |
| R66 | Beres | Pilihan kontak hanya berisi klien. | [1](screenshots-cek-ulang/rdh-r66.png) |
| R67 | Sebagian | Faktur lunas: "Buat Pembayaran" dan "Hapus" sekarang nonaktif. Pesanan "Selesai": "Buat Retur Sewa" nonaktif, tapi "Buat Faktur Sewa" masih aktif (mungkin disengaja, baru Rp 400.000 dari Rp 1.160.000 yang ditagih). Menu baris faktur lunas di daftar masih menampilkan "Hapus" (tidak ditekan). | [1](screenshots-cek-ulang/rdh-r67.png), [2](screenshots-cek-ulang/rdh-r67-2.png) |
| R68 | Beres | Kepala jurnal sudah menulis "24 Des 2026". | [1](screenshots-cek-ulang/rdh-r68.png) |
| R69 | Belum bisa dicek | Butuh pesanan produksi yang berjalan. |  |
| R70 | Belum bisa dicek | Tidak ada BOM draf untuk dicoba. |  |
| R71 | Belum bisa dicek | Tidak ada BOM draf untuk dicoba. |  |
| R72 | Beres |  | [1](screenshots-cek-ulang/rdh-r72.png) |
| R73 | Sebagian | Pesan di kolom sudah Indonesia, notifikasi masih diawali "Daily Available Hours:". | [1](screenshots-cek-ulang/rdh-r73.png) |
| R74 | Masih ada | UCP-1 bisa sampai "Selesai" tanpa penerima tugas di proyek "Perencanaan" tanpa manajer, progres proyek jadi 100%. Bedanya sekarang harus lewat "Sedang ditinjau" dulu. Developer menandai ini disengaja. | [1](screenshots-cek-ulang/rdh-r74.png) |
| R75 | Masih ada | Tombol status di halaman tugas masih "To Do, In Progress, Blocked, Done, Cancelled", sementara papan menulis "Daftar Tugas, Dalam Proses, Diblokir, Selesai". | [1](screenshots-cek-ulang/rdh-r75.png) |
| R76 | Sebagian | Pesan sekarang Bahasa Indonesia ("Anggaran jam minimal bernilai 0."), tapi angka minus masih baru ditolak setelah dialog konfirmasi. | [1](screenshots-cek-ulang/rdh-r76.png) |
| R77 | Belum bisa dicek | Butuh proyek aktif. |  |
| R78 | Masih ada | Daftar proyek menulis "2027-03-05". | [1](screenshots-cek-ulang/rdh-r78.png) |
| R79 | Sebagian |  | [1](screenshots-cek-ulang/rdh-r79.png) |
| R80 | Sebagian |  | [1](screenshots-cek-ulang/rdh-r80.png) |
| R81 | Beres | Riwayat Stok langsung berisi data saat dibuka (dulu kosong hanya sesekali; kali ini sekali dicoba). | [1](screenshots-cek-ulang/rdh-r81.png) |
| R82 | Beres | Jenis tujuan diganti "Lainnya": stockpile tujuan kosong dan nonaktif, stockpile itu muncul lagi di pilihan asal. | [1](screenshots-cek-ulang/rdh-r82.png) |
| R83 | Beres | Menu sekarang "Penagihan Lapangan" dan kolom tanggalnya "Tanggal Penagihan". | [1](screenshots-cek-ulang/rdh-r83.png) |
| R84 | Beres | Tombol "Sarankan Urutan Kunjungan", kartu "Cakupan Bulan Ini", dan detail kunjungan berlabel "Toko". | [1](screenshots-cek-ulang/rdh-r84.png) |
| R85 | Sebagian | Pesan sekarang Bahasa Indonesia ("Target jumlah minimal bernilai 0."), tapi angka minus masih baru ditolak setelah dialog "Simpan?". | [1](screenshots-cek-ulang/rdh-r85.png) |
| R86 | Beres | Muncul pemberitahuan "Tanggal berada di luar rentang yang diizinkan. Dari Tanggal 27 Des 2026". | [1](screenshots-cek-ulang/rdh-r86.png) |
| R87 | Beres | Menu "Pengeluaran Barang"; form pengembalian berlabel "Nomor Pengeluaran Barang". | [1](screenshots-cek-ulang/rdh-r87.png) |
| R88 | Sebagian | Tanda baca ganda sudah rapi ("Stok di gudang tidak mencukupi: UJI GA Kertas A4"), tapi pesan stok minimum masih "Min Stock: Stok minimum minimal bernilai 0.". | [1](screenshots-cek-ulang/rdh-r88.png), [2](screenshots-cek-ulang/rdh-r88-2.png) |
| R89 | Sebagian | Label yang salah sudah jadi "Gudang Tujuan", tapi label lain masih berupa kalimat ("Tanggal penerimaan dibuat.", "Referensi penerimaan ini.:"). | [1](screenshots-cek-ulang/rdh-r89.png) |
| R90 | Beres | Form pengeluaran sekarang menampilkan stok "Di Rak: 38", merah kalau jumlahnya melebihi. | [1](screenshots-cek-ulang/rdh-r90.png) |
| R91 | Beres | Skrip ditolak saat disimpan ("Pesan mengandung skrip. Hapus sebelum menyimpan.") dan baris templat punya menu "Pratinjau". | [1](screenshots-cek-ulang/rdh-r91.png) |
| R92 | Beres | Kolom Bahasa sekarang "Bahasa Indonesia". | [1](screenshots-cek-ulang/rdh-r92.png) |
| R93 | Beres | Halaman rincian kampanye sekarang berlabel "Nama Kampanye". | [1](screenshots-cek-ulang/rdh-r93.png) |
| R94 | Sebagian | Judul halaman sudah "Daftar Pengecualian Outreach" dan pesan di bawah field sudah Indonesia. Notifikasinya masih diawali "Daily Limit:" (pengirim) dan "Sort Order:" (industri). | [1](screenshots-cek-ulang/rdh-r94.png), [2](screenshots-cek-ulang/rdh-r94-2.png) |
| R95 | Beres | Halaman Akses Investigasi dibuka tanpa notifikasi "Akses Ditolak". | [1](screenshots-cek-ulang/rdh-r95.png) |
| R96 | Beres | Pesan validasi acara sekarang bahasa Indonesia. | [1](screenshots-cek-ulang/rdh-r96.png) |
| R97 | Masih ada | Paket baru tetap langsung "Diterbitkan v1" begitu disimpan. | [1](screenshots-cek-ulang/rdh-r97.png) |
| R98 | Sebagian | Tanggal lewat dan kontak kosong sekarang diperingatkan; huruf di Telepon masih hilang tanpa pesan. | [1](screenshots-cek-ulang/rdh-r98.png) |
| R99 | Beres | Tanggal selesai yang lebih awal sekarang diberi tahu "di luar rentang". | [1](screenshots-cek-ulang/rdh-r99.png) |
| R100 | Beres | Pesan sekarang menyebut angka yang diisi dan sisa tagihan. | [1](screenshots-cek-ulang/rdh-r100.png) |
| R101 | Beres | Tombol sekarang "Catat Pembayaran" dan "Simpan". | [1](screenshots-cek-ulang/rdh-r101.png) |
| R102 | Beres | Tambah tanpa nama diberi pesan; tamu belum diundang dihitung terpisah. | [1](screenshots-cek-ulang/rdh-r102.png) |
| R103 | Masih ada | "Kalender Acara" masih menampilkan tugas proyek biasa, bukan acara. | [1](screenshots-cek-ulang/rdh-r103.png) |
| R104 | Beres | "Buat Penawaran" sekarang minta konfirmasi dulu. | [1](screenshots-cek-ulang/rdh-r104.png) |
| R105 | Beres | Teks pengisi "Sumber daya ditampilkan di sini." sudah diganti penjelasan. | [1](screenshots-cek-ulang/rdh-r105.png) |
| R106 | Beres | Bayar lebih sekarang minta konfirmasi dan dijelaskan jadi kredit tamu. | [1](screenshots-cek-ulang/rdh-r106.png) |
| R107 | Beres | Rincian reservasi sekarang "Tamu Langsung", tanggal dan estimasi total tampil. | [1](screenshots-cek-ulang/rdh-r107.png) |
| R108 | Sebagian | Pesan di bawah kolom sudah Indonesia, tetapi notifikasi masih diawali "Max Occupancy:" dan "Commission Percent:". | [1](screenshots-cek-ulang/rdh-r108.png) |
| R109 | Beres | Identitas tanpa nomor sekarang diperingatkan bahwa nomor dibutuhkan untuk check-in. | [1](screenshots-cek-ulang/rdh-r109.png) |
| R110 | Masih ada | Lantai dikosongkan lalu disimpan, notifikasi berhasil, tetapi lantainya tetap "Floor 1". Isian kosong diabaikan. | [1](screenshots-cek-ulang/rdh-r110.png) |
| R111 | Sebagian | Nama "Tipe Kamar" dan "Kamar" sudah benar; grup "Hotel dan Reservasi" dan "Hotel" masih dua. | [1](screenshots-cek-ulang/rdh-r111.png) |
| R112 | Beres | Jam 17.00 sampai 08.00 sekarang tersimpan. | [1](screenshots-cek-ulang/rdh-r112.png) |
| R113 | Beres | Tiket baru tanpa petugas sekarang "Belum diambil". | [1](screenshots-cek-ulang/rdh-r113.png) |
| R114 | Beres | Rincian tiket tidak lagi punya pemisah kosong. | [1](screenshots-cek-ulang/rdh-r114.png) |
| R115 | Beres | Grup "Layanan Internal" sudah tidak ada di sidebar, tinggal "Meja Layanan". |  |
| R116 | Beres | Baris "Akses Slip Gaji" menampilkan kode internal. | [1](screenshots-cek-ulang/rdh-r116.png) |
| R117 | Beres |  | [1](screenshots-cek-ulang/rdh-r117.png) |
| WO 11 | Beres | Tombol "Buka" di alur acara tidak lagi ditutupi tooltip. | [1](screenshots-cek-ulang/rdh-wo-11.png) |
| WO 12 | Beres | Detail acara sekarang 5 tab dan judul tidak terpotong di layar 500px. | [1](screenshots-cek-ulang/rdh-wo-12.png) |
| WO 21 | Sebagian |  | [1](screenshots-cek-ulang/rdh-wo-21.png) |
| WO 23 | Belum bisa dicek |  |  |
| WO 24 | Belum bisa dicek |  |  |
| WO 36 | Sebagian | Dialog sekarang tertutup dan daftar langsung ter-refresh. Klien baru masih otomatis terisi termin 30 hari. | [1](screenshots-cek-ulang/rdh-wo-36.png), [2](screenshots-cek-ulang/rdh-wo-36-2.png) |
| WO 50 | Beres | Kartu "Tamu Tanpa RSVP" sekarang 2, sesuai tamu uji yang belum menjawab. | [1](screenshots-cek-ulang/rdh-wo-50.png) |
| WO 51 | Belum bisa dicek | Kedipan "No data" terlalu singkat untuk ditangkap alat uji. |  |
| Starter: tombol bayar berlabel "Biaya Tambahan" | Beres | Tombol sekarang "Bayar". | [1](screenshots-cek-ulang/rdh-s-r1.png) |
| Starter: hitungan Pesanan Tertahan tidak berkurang | Belum bisa dicek | Tombol Pesanan Tertahan tidak menampilkan angka dan menahan di mode Ritel gagal. |  |
| Starter: label "_Mulai Tur" | Beres | Tombol sekarang "Mulai Tur Halaman" tanpa garis bawah. | [1](screenshots-cek-ulang/rdh-s-r3.png) |
| Starter: nama menu tidak konsisten | Sebagian | Menu sekarang "Produk", "Kategori Produk", "Mesin Kasir", "Sesi Kas"; Mulai Cepat masih menyebutnya "Kasir". | [1](screenshots-cek-ulang/rdh-s-r4.png) |
| Starter: kolom form produk sempit di lebar 1280 | Beres | Di lebar 1280 kolom harga dan jumlah terbaca. Banner trial tidak bisa dicek di akun ini. | [1](screenshots-cek-ulang/rdh-s-r5.png) |
| Starter: form produk minta "Tambah Satuan Produk" | Beres | Form Tambah Produk tidak lagi meminta "Tambah Satuan Produk". | [1](screenshots-cek-ulang/rdh-s-r6.png) |
| Starter: halaman langganan tanpa tanda terkunci | Belum bisa dicek | Butuh akun paket Starter. |  |
| Starter: tombol Tambah metode pembayaran nonaktif | Belum bisa dicek | Butuh akun paket Starter. Di akun ini tidak ada tombol Tambah sama sekali, hanya "Gunakan Template". | [1](screenshots-cek-ulang/rdh-s-r8.png) |
| Resto: tombol bayar mati tanpa alasan | Beres | Ada alasan di bawah tombol: "Pilih meja terlebih dahulu." | [1](screenshots-cek-ulang/rdh-rs-r1.png) |
| Resto: tombol tamu "Kirim Pesanan Ke Dapur" | Beres | Tombol tamu sekarang "Kirim Pesanan ke Pelayan". | [1](screenshots-cek-ulang/rdh-rs-r2.png) |
| Resto: minuman keras tanpa keterangan usia | Beres | Konfigurasi Restoran punya "Catatan di Menu Tamu"; catatan uji tampil di menu QR (dikosongkan lagi setelahnya). | [1](screenshots-cek-ulang/rdh-rs-r3.png) |
| Resto: tolak item tamu tanpa alasan | Beres | Menolak item tamu sekarang wajib isi alasan ("Hapus Item" mati sampai alasan diisi). | [1](screenshots-cek-ulang/rdh-rs-r4.png) |
| Resto: link meja membuka pesanan berjalan | Masih ada | Link meja masih menampilkan nomor pesanan terbuka (ORD/2026/12/0003). Menurut developer sengaja dibiarkan. Isi pesanan tidak terbuka. | [1](screenshots-cek-ulang/rdh-rs-r5.png) |
| Resto: pratinjau sisa bahan minus | Beres | Pratinjau minus sekarang merah (325 → -75 pouch) dan "Simpan" tetap mati. | [1](screenshots-cek-ulang/rdh-rs-r6.png) |
| Resto: banner "Siapkan Ini Terlebih Dahulu" | Beres | Form Buat Pemesanan tidak lagi menampilkan banner "Siapkan Ini Terlebih Dahulu". | [1](screenshots-cek-ulang/rdh-rs-r7.png) |
| Resto: cara penyajian menampilkan nilai lama | Beres | Setelah diganti, halaman Menu langsung menampilkan nilai baru tanpa dimuat ulang (dikembalikan ke Stok siap). | [1](screenshots-cek-ulang/rdh-rs-r8.png) |
| Resto: halaman login kosong setelah logout | Belum bisa dicek | Butuh logout; sesi tidak diputus (katanya belum dibenerin). |  |
| Resto: label dan terjemahan | Sebagian | Sudah benar: Bayar, Denah Lantai, Jumlah Tamu, Sajikan, Lepaskan Tab Meja, Mulai Tur Halaman, status berbahasa Indonesia. Masih: Tab Terbuka menulis "2 Pelanggan". Nilai dine_in tidak terlihat di layar yang dicek. | [1](screenshots-cek-ulang/rdh-rs-r10.png) |
| Resto: Mulai Cepat Jenis Pesanan 0/3 | Beres | "Tambah Jenis Pesanan" di Mulai Cepat sekarang tercentang. | [1](screenshots-cek-ulang/rdh-rs-r11.png) |

## Temuan baru dari cek ulang temuan Sedang

- **Buka sesi kas menolak hitungan yang benar.** Saldo awal Rp95.000 sama dengan penutupan sebelumnya, tetapi ditolak "Hitungan Anda tidak sesuai" (dua kali). Setelah catatan diisi, sesi terbuka tanpa persetujuan. [gambar](screenshots-cek-ulang/baru-buka-sesi-hitungan-benar-ditolak.png)
- **Harga atau stok tanpa daftar harga/gudang dibuang diam-diam.** Produk tersimpan "Berhasil", baris harganya hilang. [form](screenshots-cek-ulang/baru-baris-harga-tanpa-daftar.png), [hasil](screenshots-cek-ulang/baru-harga-hilang.png)
- **"Kirim ke Dapur" gagal untuk Ayam Bakar + Nasi + Lalapan:** "Kedua satuan ini tidak memiliki konversi langsung (Pcs → Pouch)". [gambar](screenshots-cek-ulang/baru-kirim-dapur-gagal.png)
- **Cuti Tanpa Gaji tidak bisa diajukan:** "Tidak ada sisa saldo cuti". Perlu dicek pengaturan jenis cutinya. [gambar](screenshots-cek-ulang/baru-cuti-tanpa-gaji-ditolak.png)
- Penjualan yang sudah direfund masih ada di Layar Dapur sebagai "Dipesan". [gambar](screenshots-cek-ulang/baru-layar-dapur-refund.png)
- Tombol hapus di detail pesanan tidak melakukan apa-apa. [gambar](screenshots-cek-ulang/baru-tombol-hapus-pesanan.png)
- (Rendah) Pesan saldo cuti tetap tampil setelah jenis cuti diganti ke yang bersaldo 12.
- (Rendah) Daftar akun di form jurnal terlalu sempit, nama terpotong. [gambar](screenshots-cek-ulang/sed-u-s14-akun-rincian.png)

## Belum sempat dicek

- Tiga catatan "sudah pernah dilaporkan" di laporan Starter (TM-006/011, TM-014, TM-031) tidak dicek ulang satu per satu.

## Data uji yang dibuat

- Sesi kas CS/2026/12/27/001 sampai 003 (semua ditutup).
- Penjualan POS/2026/12/27/0001 sampai 0004, pesanan ORD/2026/12/0002, beserta jurnalnya.
- Penggajian Desember dan 4 slip, beban EXP/2026/12/0001, pengiriman DO/2026/12/0002.
- Aset FA/2026/0009 (dilepas), order produksi MO/2026/12/0003, prospek "UJI Cek Ulang".
- Koneksi "UJI Cek Ulang GoFood" dan pesanan UJI-GF-001.
- Paket "UJI Paket Gold", permintaan INQ/2026/12/0001, klien "UJI Klien Cek", acara EVT/2026/12/0001 dan 0002, penawaran QUO/2026/12/0003.
- Sesi kas CS/2026/12/27/004 (ditutup), pesanan ORD/2026/12/0003 (item dibatalkan, tab masih terbuka).
- Produk "UJI Harga Minus", draf pembayaran PAY-P/2026/12/0002, pusat biaya UJI-CC1, pengajuan cuti LVR/2026/12/0001.
- Sesi kas CS/2026/12/27/005 di register "Kasir Uji Duplikat" (**masih terbuka**, laci kosong tidak bisa ditutup).
- Tamu "UJI Tamu Cek" dan "UJI Tamu Tag", vendor "UJI Dekor", kru "UJI Jam Terbalik" dan "UJI MC" di EVT/2026/12/0001.
- Barang "UJI Cek Min", reservasi RSV/2026/12/0001, stockpile UJI-SPCEK, log produksi MPL/2026/12/0002 (+500 UJI-MINUS).
- Aturan bank "UJI Batas Nominal" (tidak aktif).
- Permintaan INQ/2026/12/0002 "UJI Tanpa Kontak", tamu "UJI Tamu Belum Diundang", paket "UJI Paket Cek", antrean "UJI Antrean Malam", tiket DI-1.
- Jenis pinjaman "UJI Pinjaman Cek" dan pinjaman LN/2026/0001 (diajukan).
- Order sewa RNT/2026/12/0002 (masih aktif) dan retur RTN-R/2026/12/0001 (menunggu persetujuan).
- Proyek "UJI Cek Proyek" dan tugas UCP-1, pengeluaran barang GAI/2026/12/0001 (draf), kontak "UJI Cek Termin".

Stok Beras Premium berkurang 1 karung dan bahan 1 porsi Soto Ayam terpakai. Bahasa aplikasi diubah ke Indonesia selama pengujian, lalu dikembalikan ke English.
