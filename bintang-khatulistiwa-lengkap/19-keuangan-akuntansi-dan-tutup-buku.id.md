# Bab 19. Umar menutup bulan

Akun: Umar (keuangan, **umar@bintang.test**), Vikri (akuntan luar, **vikri@mail.com**, hanya baca), Dian (admin). Sandi **Bintang#2026**. Syarat: bab 3 sampai 18 sudah dikerjakan persis (angka di bawah bergantung padanya; bila ada yang dilewati, hitung ulang dan catat).

## Target
- Semua transaksi berjurnal.
- Rincian sama dengan buku besar.
- Periode terkunci.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Akunting > Jurnal**, **Buku Besar** | Jurnal manual **Beban listrik belum ditagih**: Dr **5322 Beban Umum dan Administrasi 750.000** / Cr **2195 Beban yang Masih Harus Dibayar 750.000**; tandai balik di bulan depan. Coba jurnal **tidak seimbang** (Dr 100.000 / Cr 90.000). Coba **Tambah Banyak** (dua jurnal uji) dan **Ubah Banyak**, lalu balik keduanya. Posting lalu coba ubah. | Tidak seimbang **ditolak**; yang terposting hanya bisa dibalik. |
| 2 | **Akunting > Jurnal Berulang** | Jurnal **Sewa dibayar di muka**: Dr **1421 Beban Dibayar di Muka 12.000.000** / Cr **1103 Bank 12.000.000**. Jurnal berulang bulanan: Dr **5315 Beban Sewa 1.000.000** / Cr **1421 1.000.000**. Jalankan **dua kali** untuk bulan yang sama. | Satu jurnal per bulan; tidak menggandakan. |
| 3 | **Biaya > Biaya** | Kategori **Pulsa**. Biaya **Pulsa kantor 200.000** tunai. Isi: akun beban **Beban Pulsa**, dibayar dari **Kas**, tanggal hari ini, lampiran foto struk bila ada. Hasil: jurnal beban 200.000 terbentuk otomatis. | Dr **5322 200.000** / Cr **1102 200.000**. |
| 4 | **Keuangan > Aturan Bank**, **Pencocokan Laporan Bank**, **Rekonsiliasi Bank**, **Penyelesaian Pembayaran** | Aturan bank: teks **biaya admin** → akun **5322**; teks **bunga** → akun **4511**. Impor laporan bank (templat Excel) rekening **BCA 9876543210** dengan baris: **−649.350** (Bayar termin Tani Sejahtera), **+1.526.250** (Toko Makmur), **+3.885.000** (Sewa genset), **+1.000.000** (Jaminan genset), **−200.000** (Refund jaminan), **−3.000.000** (Bagi hasil Ibu Wati), **−15.000** (Biaya admin), **+5.000** (Bunga). Cocokkan semua, rekonsiliasi. | Saldo koran = 20.000.000 − 649.350 + 1.526.250 + 3.885.000 + 1.000.000 − 200.000 − 3.000.000 − 15.000 + 5.000 = **22.551.900**; setelah rekonsiliasi selisih **0**. (Bila pembayaran bab 5, 8, 16, 18 Anda tidak lewat bank, sesuaikan baris dan catat.) |
| 5 | **Akunting > Anggaran**, **Laporan > Anggaran Vs Aktual** | Anggaran **Beban Umum (5322)** bulan ini **1.000.000**. Setelah ada realisasi, buka **Anggaran Vs Aktual**: selisih = anggaran 1.000.000 − realisasi akun 5322. | Realisasi 750.000 + 200.000 + 15.000 + 20.000 (kas keluar kasir bab 10) = **985.000 (98,5%)**. |
| 6 | **Aset Tetap > Aset**, **Proses Penyusutan** | Aset **Laptop** 9.000.000 (dari GA bab 14), **4 tahun** garis lurus, residu **1.000.000**: (9.000.000 − 1.000.000)/48 = **166.667** per bulan. Aset **Genset** 12.000.000, **8 tahun**, residu **0**: 12.000.000/96 = **125.000** per bulan. Jalankan susut bulan ini (dua kali). Coba: metode baru, ubah estimasi umur Laptop jadi 5 tahun, revaluasi, susut massal. Jual Laptop **6.000.000** setelah 1 bulan. | Susut bulan ini **291.667**: Dr 5314 / Cr 1530. Susut dua kali bulan sama **ditolak**. Nilai buku Laptop 9.000.000 − 166.667 = 8.833.333; rugi jual **2.833.333** ke 5405. |
| 7 | **Akunting > Penilaian Ulang Mata Uang**, **Laporan > Posisi Mata Uang Asing** | Faktur kedua **50 USD** kurs **16.000** (belum dibayar; pelanggan CV Maju Jaya). Revaluasi akhir bulan kurs **16.300**. | Selisih belum terealisasi 50 × 300 = **15.000** (keuntungan); jurnal dibalik di awal bulan depan. |
| 8 | **Laporan > Detail PPN**, **Ringkasan Pajak**, **Daftar Pemotongan**, **Dasbor > Pajak** | Buka Detail PPN bulan ini. Rentang **bulan ini**, jenis **PPN**. Hasil: PPN keluaran **1.083.880** dan masukan **364.650**, kurang bayar **719.230**. | Keluaran: penjualan 302.500 − retur 4.400 + kasir 49.550 + restoran 10.230 + proyek 341.000 + sewa 385.000 = **1.083.880**. Masukan: 105.600 + 128.700 + 132.000 − 1.650 = **364.650**. Kurang bayar **719.230**. (Pembulatan beda satu rupiah = temuan Ringan.) |
| 9 | **Laporan** (pencocokan) | Cocokkan rincian: **Umur Piutang** vs akun 1121; **Umur Utang** vs 2102; **Penilaian Stok** vs 1410 + 1415; **Daftar Aset Tetap** vs akun aset dan 1530; **Neraca Saldo** debit = kredit, 3103 = 0. | Semua sama (tabel di bawah). |
| 10 | **Manajemen Cabang > Periode Akuntansi** | Tutup periode bulan ini. Coba buat transaksi bertanggal bulan itu dari tiap modul (penjualan, pembelian, jurnal, biaya, kasir). | Semua **ditolak**; buka kembali butuh izin khusus dan alasan. |
| 11 | **Akunting > Grup Konsolidasi**, **Proses Konsolidasi** | Grup **Bintang Khatulistiwa**: anggota **Pusat**, **Toko dan Dapur**, **Lapangan**. Pasangan eliminasi: Piutang antar cabang (Pusat) ↔ Utang antar cabang (Toko dan Dapur). Penjualan antar cabang **1.000.000** (Pusat ke Toko dan Dapur). Jalankan konsolidasi bulan ini. | Penjualan dan pembelian antar cabang **1.000.000 dieliminasi**, hilang dari laporan konsolidasi. |
| 12 | **Akunting > Akuntan Eksternal**, **Temuan Akuntan** | Undang **Vikri** (**vikri@mail.com**), akses baca saja. Sebagai Vikri: baca, catat satu temuan, unduh paket akhir tahun. Lalu cabut aksesnya. | Semua tombol ubah mati; akses tercatat; setelah dicabut langsung tertutup. |
| 13 | **Manajemen Cabang > Tahun Fiskal** | Tutup tahun **paling akhir**, hanya di data uji. Isi tahun fiskal berjalan, klik **Tutup tahun**, isi alasan **Uji tutup tahun**. Hasil: saldo laba rugi dipindah ke laba ditahan dan periode terkunci. Pakai hanya di data uji. | Tahun tertutup; saldo laba rugi dipindah ke laba ditahan. |

### Pencocokan akhir
| Rincian | Harus sama dengan |
| --- | --- |
| **Laporan > Umur Piutang** (termasuk piutang awal bab 3 bila jalur cepat) | Saldo 1121 |
| **Laporan > Umur Utang** (termasuk utang awal bab 3 bila jalur cepat) | Saldo 2102 |
| **Laporan > Penilaian Stok** | Saldo 1410 + 1415 |
| **Laporan > Daftar Aset Tetap** | Akun aset dan 1530 |
| **Laporan > Neraca Saldo** | Debit = kredit; 3103 Ekuitas Saldo Awal = 0 |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Posting jurnal tidak seimbang | Ditolak |
| Susut bulan yang sama dua kali | Ditolak |
| Kunci periode yang belum ditutup | Ditolak |
| Isi akun milik klien lain (Warung Bu Sri) di jurnal | Ditolak, isiannya disebut |

## Periksa laporan dan dasbor
**Dasbor > Akunting**, **Dasbor > Aset Tetap**, **Laporan > Neraca Saldo, Neraca, Laporan Laba Rugi, Laporan Arus Kas, Perubahan Ekuitas, Catatan Pernyataan, Neraca Komparatif, Laporan Laba Rugi Komparatif, Pendapatan Berdasarkan Unit Bisnis, Pendapatan Menurut Pusat Biaya, Analisis Pengeluaran, Audit Jurnal, Prakiraan Kas, Rekonsiliasi Bank, Bank Tidak Cocok, Rekonsiliasi Gateway, Laporan Pembayaran, Daftar Aset Tetap, Jadwal Penyusutan**.

## Bukti akhir
Neraca seimbang; laporan bulan terkunci tidak berubah seminggu kemudian.
