# Bab 13. Akhir bulan: gaji, pinjaman, disiplin, kinerja

## Target
- Satu slip cocok dengan hitungan tangan.
- Disiplin berjalan berurutan.
- Kinerja bisa dijelaskan.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Aturan gaji**<br>**SDM > Komponen Gaji**, **SDM > Pengaturan BPJS**, **SDM > Referensi Pajak Penggajian**, **SDM > Konfigurasi Jurnal Penggajian**. | - |
| 2 | **Pinjaman**<br>**SDM > Jenis Pinjaman**, **SDM > Pinjaman Saya**, **SDM > Pinjaman Karyawan**: 3.000.000 dicicil 10. | - |
| 3 | **Klaim biaya dan perjalanan**<br>**SDM > Jenis Klaim Biaya**, **SDM > Tarif Perjalanan Bisnis**, **SDM > Klaim Pengeluaran Saya**, **SDM > Klaim Biaya**. | - |
| 4 | **Proses gaji**<br>**SDM > Periode Penggajian**, **SDM > Slip Gaji**, **SDM > Slip Gaji Saya**. Pokok 6.000.000 + makan 500.000 + klaim 150.000 - cicilan 300.000, dikurangi pajak dan BPJS. | cocok dengan hitungan tangan; absensi terkunci setelah diproses. |
| 5 | **THR dan bukti potong**<br>**SDM > Periode Thr**, **SDM > Sertifikat Pajak Karyawan**. | - |
| 6 | **Pelanggaran dan sanksi**<br>**SDM > Jenis Pelanggaran**, **SDM > Tingkat Keparahan Pelanggaran**, **SDM > Tingkat Sanksi**, **SDM > Konfigurasi Pelanggaran**, **SDM > Aturan Eskalasi Pelanggaran**, **SDM > Cakupan Pelaporan Pelanggaran**, **SDM > Pemetaan Sumber Pelanggaran**, **SDM > Pelanggaran Penyelesaian Pemetaan**; kasus di **SDM > Pelanggaran Karyawan**, **SDM > Dengar Pendapat Pelanggaran**, **SDM > Sanksi Karyawan**, **SDM > Pelanggaran Saya**. | selisih kas kasir (bab 10) atau selisih opname (bab 6) bisa menjadi draf pelanggaran; surat sanksi PDF terbit. |
| 7 | **Penilaian kinerja**<br>**SDM > Pengaturan KPI**, **Manajemen Cabang > Kpi Criteria**, **SDM > Kpi Indicators**, **SDM > Kpi Plans**, **SDM > Kpi Assignments**, **SDM > Kpi Goals**, **SDM > Umpan Balik KPI**, **SDM > Kpi Ticket Ratings**, **SDM > Hasil KPI**, **SDM > Hasil KPI Saya**, **SDM > Kpi Development Plans**. | - |
| 8 | **Sasaran bertingkat**<br>**SDM > Okr Cycles**, **SDM > Okr Objectives**, **SDM > OKR Saya**: check-in dan sumber angka otomatis. | - |
| 9 | **Karier dan pelatihan**<br>**SDM > Kompetensi**, **SDM > Penilaian Kompetensi**, **SDM > Jalur Karier**, **SDM > Profil Promosi**, **SDM > Rekomendasi Promosi**, **SDM > Kursus**, **SDM > Course Sessions**, **SDM > Penugasan Kursus** (berkas materi, **BARU**), **SDM > Kursus Saya**, **SDM > Anggaran Pelatihan**, **SDM > Arsip pelatihan**. | - |
| 10 | **Survei**<br>**SDM > Survei** (bagian, aturan tampil, duplikat), **SDM > Survei Saya**. | hasil menjaga kerahasiaan penjawab; kelompok terlalu kecil tidak membuka identitas. |
| 11 | **Offboarding**<br>keluarkan satu karyawan; periksa semua butir . | - |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Gaji tanpa status PTKP | ditolak |
| Bayar sebelum disetujui | ditolak |
| Sanksi saat banding tertunda | ditolak |
| Bobot penilaian 99% | ditolak |
| Karyawan membuka slip orang lain | ditolak |
| Lembur melebihi perintah yang disetujui | jam di atas perintah tidak dihitung (**SDM > Perintah Lembur**, fitur `overtime_orders`) |

## Cek laporan dan dasbor
**Laporan > Daftar Penggajian**, **Laporan > Iuran BPJS**, **Laporan > Rekap Pph21**, **Laporan > Pph21 Tahunan**, **Laporan > Register THR**, **Laporan > Saldo Pinjaman Karyawan**, **Laporan > Daftar Klaim Beban**, **Laporan > Pengecualian Biaya**, **Laporan > Ringkasan Pelanggaran**, **Laporan > Distribusi Skor KPI**.

## Bukti akhir
Total register gaji = jurnal gaji = uang yang ditransfer + potongan terutang.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (**SDM > Konfigurasi Jurnal Penggajian**): 5501 Beban Gaji, 2108 Utang Gaji, 2109 Utang PPh 21, 2110 Utang BPJS, 2111 Utang Potongan Karyawan Lainnya, kas atau bank untuk transfer (periksa pemetaan; bila mengarah ke induk `1101`, catat sebagai temuan). Karyawan uji: Okta (bab 12), PTKP TK/0.

### Pengaturan yang harus diisi dulu
| Pengaturan | Nilai uji |
| --- | --- |
| Komponen | Gaji pokok 6.000.000 (tetap); Tunjangan makan 500.000 (tetap, kena pajak) |
| BPJS karyawan | Kesehatan 1%, JHT 2%, JP 1% dari gaji pokok |
| Pinjaman | Jenis "Pinjaman karyawan", 3.000.000 dicicil 10 bulan, tanpa bunga = **300.000 per bulan** |
| Klaim biaya | Jenis "Transport" disetujui 150.000 (dibayar lewat gaji) |
| PPh 21 | Ikuti **SDM > Referensi Pajak Penggajian** (tarif efektif bulanan menurut kategori TK/0) |

### Hitungan tangan slip Okta (bulan pertama)
| Baris | Hitungan | Nilai |
| --- | --- | --- |
| Pendapatan | 6.000.000 + 500.000 + klaim 150.000 | 6.650.000 |
| BPJS karyawan | (1% + 2% + 1%) x 6.000.000 | 240.000 |
| PPh 21 | Tarif efektif kategori A untuk bruto 6.500.000 (1% bila tabel referensi sesuai) | 65.000 (catat angka tabel Anda bila berbeda) |
| Cicilan pinjaman | | 300.000 |
| **Dibawa pulang** | 6.650.000 - 240.000 - 65.000 - 300.000 | **6.045.000** |

### Jurnal yang harus terbentuk saat periode gaji diposting
| Debit | Kredit |
| --- | --- |
| 5501 Beban Gaji 6.500.000; beban klaim 150.000 | 2108 Utang Gaji 6.045.000; 2110 Utang BPJS 240.000; 2109 Utang PPh 21 65.000; 2111 Potongan lain (cicilan) 300.000 |
Total debit 6.650.000 = total kredit 6.650.000. Bagian BPJS perusahaan (bila diatur) menambah beban dan utang BPJS terpisah. Transfer gaji: Dr 2108 6.045.000 / Cr bank 1103.

### Nilai bab lain
| Langkah | Nilai |
| --- | --- |
| 5 THR | THR 1 bulan gaji pokok setelah masa kerja 12 bulan; untuk Okta yang baru, proporsional: masa kerja 1 bulan = 1/12 x 6.000.000 = 500.000 |
| 6 Pelanggaran | Draf dari selisih kas -5.000 (bab 10): jenis "Selisih kas", tingkat Ringan, sanksi Teguran lisan; surat sanksi PDF terbit; banding menahan sanksi berikutnya |
| 7 KPI | Rencana "Operator": Kehadiran 40% (skor 90), Hasil produksi tanpa cacat 40% (skor 80), Penilaian tiket 20% (skor 100); bobot total harus 100% | Skor akhir 36 + 32 + 20 = **88** |
| 8 OKR | Sasaran "Susut produksi di bawah 5%", angka kunci dari **Laporan > Sisa Bahan Dan Hasil** (5 dari 100 = 5%); check-in memperbarui otomatis |
| 11 Keluar | Okta keluar akhir bulan: semua butir offboarding (alat kembali, akun nonaktif, gaji akhir, surat) selesai |

### Lembur (fitur baru, rencana 37)
Aktifkan `overtime_orders` di Fitur yang dipakai. Buat perintah lembur Okta 2 jam (tanggal Sabtu), disetujui atasan. Absensi mencatat 18.00 sampai 20.30 (2,5 jam). **Harus:** jam lembur yang dihitung hanya 2 jam sesuai perintah; 0,5 jam sisanya tidak dibayar kecuali perintah diubah.

### Cek silang
**Laporan > Daftar Penggajian** total = jumlah jurnal gaji; **Laporan > Saldo Pinjaman Karyawan** Okta sisa 2.700.000 setelah satu cicilan; **Laporan > Rekap Pph21** memuat 65.000.
