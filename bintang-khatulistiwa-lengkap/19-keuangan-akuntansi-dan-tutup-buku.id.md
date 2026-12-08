# Bab 19. Umar menutup bulan

## Target
- Semua transaksi berjurnal.
- Rincian sama dengan buku besar.
- Periode terkunci.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Jurnal**<br>**Akunting > Jurnal**, **Akunting > Jurnal > Tambah Banyak**, **Akunting > Jurnal > Ubah Banyak**, **Akunting > Buku Besar**. | yang terposting hanya bisa dibalik. |
| 2 | **Jurnal berulang**<br>**Akunting > Jurnal Berulang**: sewa dibayar di muka 12.000.000 untuk 12 bulan (1.000.000 per bulan). | - |
| 3 | **Biaya operasional**<br>**Biaya > Biaya**. | - |
| 4 | **Bank**<br>**Keuangan > Pencocokan Laporan Bank** (templat Excel, **BARU**), **Keuangan > Aturan Bank**, **Keuangan > Rekonsiliasi Bank**, **Keuangan > Penyelesaian Pembayaran**. | - |
| 5 | **Anggaran**<br>**Akunting > Anggaran**, **Laporan > Anggaran Vs Aktual**. | - |
| 6 | **Aset tetap**<br>**Aset Tetap > Aset**, **Aset Tetap > Proses Penyusutan**: metode baru, ubah estimasi, revaluasi, susut massal, lalu lepas satu aset. | - |
| 7 | **Mata uang asing**<br>**Akunting > Penilaian Ulang Mata Uang**, **Laporan > Posisi Mata Uang Asing**. | - |
| 8 | **Pajak**<br>**Laporan > Detail PPN**, **Laporan > Ringkasan Pajak**, **Laporan > Daftar Pemotongan**, **Dasbor > Pajak**. | - |
| 9 | **Cocokkan semua rincian**<br>daftar . | - |
| 10 | **Tutup dan kunci**<br>**Manajemen Cabang > Periode Akuntansi**, lalu coba transaksi bertanggal mundur dari semua modul. | - |
| 11 | **Konsolidasi tiga cabang**<br>**Akunting > Grup Konsolidasi**, **Akunting > Proses Konsolidasi**. | - |
| 12 | **Akuntan luar**<br>**Akunting > Akuntan Eksternal** undang Vikri; Vikri membaca, mencatat temuan di **Akunting > Temuan Akuntan**, mengunduh paket akhir tahun; cabut aksesnya. | Vikri tidak bisa mengubah apa pun; aksesnya tercatat; setelah dicabut langsung tertutup. |
| 13 | **Tutup tahun**<br>**Manajemen Cabang > Tahun Fiskal** (paling akhir, di data uji). | - |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Posting tidak seimbang | ditolak |
| Penyusutan bulan sama dua kali | ditolak |
| Kunci periode yang belum ditutup | ditolak |
| Akun klien lain di isian | ditolak, isiannya disebut |

## Cek laporan dan dasbor
**Dasbor > Akunting**, **Dasbor > Aset Tetap**, **Laporan > Neraca Saldo**, **Laporan > Neraca**, **Laporan > Laporan Laba Rugi**, **Laporan > Laporan Arus Kas**, **Laporan > Perubahan Ekuitas**, **Laporan > Catatan Pernyataan**, **Laporan > Neraca Komparatif**, **Laporan > Laporan Laba Rugi Komparatif**, **Laporan > Pendapatan Berdasarkan Unit Bisnis**, **Laporan > Pendapatan Menurut Pusat Biaya**, **Laporan > Analisis Pengeluaran**, **Laporan > Audit Jurnal**, **Laporan > Prakiraan Kas**, **Laporan > Rekonsiliasi Bank**, **Laporan > Bank Tidak Cocok**, **Laporan > Rekonsiliasi Gateway**, **Laporan > Laporan Pembayaran**, **Laporan > Daftar Aset Tetap**, **Laporan > Jadwal Penyusutan**.

## Bukti akhir
Neraca seimbang, laporan bulan terkunci tidak berubah seminggu kemudian.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun yang dipakai (kode dari buku akun klien; periksa ada): 1102 Kas Kecil, 1103 Bank, 1121 Piutang Usaha, 1410 Persediaan Barang Dagang, 1421 Beban Dibayar di Muka, 1530 Akumulasi Penyusutan - Aset Tetap Lainnya, 2102 Utang Usaha, 2190 Utang Pajak, 5314 Beban Penyusutan dan Amortisasi, 5315 Beban Sewa, 5322 Beban Umum dan Administrasi, 4511 Pendapatan Bunga, 5405 Kerugian Penjualan Aset selain Persediaan.

| Langkah | Isi | Hitungan dan jurnal |
| --- | --- | --- |
| 1 Jurnal manual | Beban listrik yang belum ditagih 750.000 | Dr 5322: 750.000 / Cr 2195 Beban yang Masih Harus Dibayar: 750.000; balik di bulan depan; coba jurnal tidak seimbang (ditolak) |
| 2 Berulang | Sewa dibayar di muka 12.000.000 (Dr 1421 / Cr 1103) lalu jurnal berulang bulanan | Tiap bulan Dr 5315 Beban Sewa 1.000.000 / Cr 1421 1.000.000; dijalankan dua kali bulan yang sama tidak menggandakan |
| 3 Biaya | **Biaya > Biaya** pulsa kantor 200.000 tunai | Dr 5322: 200.000 / Cr 1102: 200.000 |
| 4 Bank | Impor koran: -649.350 (bayar termin pemasok, bab 5), +1.526.250 (Toko Makmur, bab 8), -15.000 (biaya admin), +5.000 (bunga). Aturan bank: "biaya admin" otomatis ke 5322, "bunga" ke 4511 | Saldo koran = 20.000.000 - 649.350 + 1.526.250 - 15.000 + 5.000 = **20.866.900**; setelah rekonsiliasi selisih 0 (sesuaikan bila pembayaran bab 5 dan 8 Anda tidak lewat bank) |
| 5 Anggaran | Anggaran Beban Umum bulan ini 1.000.000 | Realisasi 5322 = 750.000 + 200.000 + 15.000 = 965.000 (96,5%) |
| 6 Aset tetap | Laptop 9.000.000 (bab 14), 4 tahun garis lurus, residu 1.000.000: (9.000.000 - 1.000.000)/48 = **166.667** per bulan. Genset 12.000.000, 8 tahun, residu 0: 12.000.000/96 = **125.000** per bulan | Susut bulan ini 291.667: Dr 5314 / Cr 1530. Jalankan dua kali bulan sama: ditolak. Jual Laptop 6.000.000 sesudah 1 bulan: nilai buku 9.000.000 - 166.667 = 8.833.333; rugi 2.833.333 ke 5405 |
| 7 Valas | Faktur kedua 50 USD kurs 16.000 (belum dibayar); revaluasi akhir bulan kurs 16.300 | Selisih belum terealisasi 50 x 300 = **15.000** (keuntungan); jurnal dibalik di awal bulan depan |
| 8 Pajak | **Laporan > Detail PPN**: keluaran = penjualan Toko Makmur 302.500 - retur 4.400 + kasir 49.550 + proyek 341.000 + sewa 385.000; masukan = 105.600 + 128.700 - 1.650 | Keluaran **1.073.650**; masukan **232.650**; kurang bayar **841.000** |
| 10 Tutup | Tutup periode bulan ini lalu coba transaksi bertanggal bulan itu dari tiap modul | Semua ditolak; buka kembali butuh izin khusus dan alasan |
| 11 Konsolidasi | Grup Bintang Khatulistiwa: Pusat, Toko, Pabrik. Penjualan antar cabang 1.000.000 (Pabrik ke Toko) | Dieliminasi: penjualan dan pembelian antar perusahaan 1.000.000 hilang dari laporan konsolidasi |
| 12 Akuntan luar | Vikri diundang, hanya baca | Semua tombol ubah mati; unduh paket akhir tahun sukses; setelah dicabut akses ditolak |

Angka PPN di atas mengasumsikan semua bab 5, 8, 10, 15, 16 dikerjakan persis; bila ada yang dilewati, hitung ulang dan catat. Pembulatan beda satu rupiah = temuan Ringan.

### Pencocokan akhir (AK-10)
| Rincian | Harus sama dengan |
| --- | --- |
| **Laporan > Umur Piutang** (termasuk faktur awal bab 3) | saldo 1121 |
| **Laporan > Umur Utang** (termasuk faktur awal bab 3) | saldo 2102 |
| **Laporan > Penilaian Stok** | saldo 1410 + 1415 |
| **Laporan > Daftar Aset Tetap** | akun aset dan 1530 |
| **Laporan > Neraca Saldo** | debit = kredit; 3103 Ekuitas Saldo Awal = 0 |
