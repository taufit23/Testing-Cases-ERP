# Cek ulang temuan Ranahku setelah perbaikan (27 Desember 2026)

Situs: ranahku.web.id, akun Owner/Admin dengan semua modul. Diuji 27 Desember 2026, mulai sekitar 11.10 WIB.

**Cakupan:** semua temuan dari empat laporan sebelumnya (landing/trial/WO, Starter, modul resto, paket ultimate), yang sama digabung. **Bagian ini baru temuan Kritis dan Tinggi.** Temuan Sedang dan Rendah menyusul.

**Arti status:** *Beres* = langkah aslinya diulang dan hasilnya benar. *Sebagian* = sebagian sudah benar. *Masih ada* = masih terjadi. *Belum bisa dicek* = butuh akun, paket, atau peran lain.

## Ringkasan

| Tingkat | Beres | Sebagian | Masih ada | Belum bisa dicek | Total |
| --- | --- | --- | --- | --- | --- |
| Kritis | 7 | 0 | 0 | 3 | 10 |
| Tinggi | 23 | 5 | 5 | 6 | 39 |
| **Jumlah** | **30** | **5** | **5** | **9** | **49** |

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

## Data uji yang dibuat

- Sesi kas CS/2026/12/27/001 sampai 003 (semua ditutup).
- Penjualan POS/2026/12/27/0001 sampai 0004, pesanan ORD/2026/12/0002, beserta jurnalnya.
- Penggajian Desember dan 4 slip, beban EXP/2026/12/0001, pengiriman DO/2026/12/0002.
- Aset FA/2026/0009 (dilepas), order produksi MO/2026/12/0003, prospek "UJI Cek Ulang".
- Koneksi "UJI Cek Ulang GoFood" dan pesanan UJI-GF-001.
- Paket "UJI Paket Gold", permintaan INQ/2026/12/0001, klien "UJI Klien Cek", acara EVT/2026/12/0001 dan 0002, penawaran QUO/2026/12/0003.

Stok Beras Premium berkurang 1 karung dan bahan 1 porsi Soto Ayam terpakai. Bahasa aplikasi diubah ke Indonesia selama pengujian.
