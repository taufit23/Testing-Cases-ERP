# Bab 13. Akhir bulan: gaji, pinjaman, disiplin, kinerja

Akun: Nadia (penggajian; beri peran SDM, **nadia@bintang.test**), Maya (SDM), Okta (karyawan), Umar (keuangan). Syarat: bab 12 selesai (Okta karyawan, PTKP **TK/0**, gaji pokok 6.000.000). Bila langkah 6 dan lembur memakai selisih kas −5.000 dari bab 10, bab 10 harus selesai.

## Target
- Satu slip cocok dengan hitungan tangan.
- Disiplin berjalan berurutan.
- Kinerja bisa dijelaskan.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **SDM > Komponen Gaji**, **Pengaturan BPJS**, **Referensi Pajak Penggajian**, **Konfigurasi Jurnal Penggajian** (Nadia) | Komponen: **Gaji pokok 6.000.000** (tetap), **Tunjangan makan 500.000** (tetap, kena pajak). BPJS karyawan: **Kesehatan 1%**, **JHT 2%**, **JP 1%** dari gaji pokok. Referensi pajak: tarif efektif bulanan kategori **TK/0**. Pemetaan jurnal: Beban gaji **5501**, Utang gaji **2108**, Utang PPh 21 **2109**, Utang BPJS **2110**, Potongan lain **2111**, bank transfer **1103** (bukan induk 1101). | Tersimpan; pemetaan sesuai. |
| 2 | **SDM > Jenis Pinjaman**, **Pinjaman Karyawan**, **Pinjaman Saya** | Jenis **Pinjaman karyawan**, tanpa bunga. Pinjaman Okta **3.000.000**, cicilan **10 bulan** = **300.000 per bulan**. Setujui. | Jadwal 10 cicilan; Okta melihatnya di Pinjaman Saya. |
| 3 | **SDM > Jenis Klaim Biaya**, **Tarif Perjalanan Bisnis**, **Klaim Pengeluaran Saya**, **Klaim Biaya** | Jenis **Transport**, dibayar lewat gaji. Tarif perjalanan: **Bandung–Jakarta 150.000**. Okta mengajukan klaim **150.000**; Maya menyetujui. | Klaim 150.000 disetujui dan akan ikut slip. |
| 4 | **SDM > Periode Penggajian**, **Slip Gaji**, **Slip Gaji Saya** (Nadia) | Buat periode gaji **bulan ini**, proses untuk Okta. Setujui, lalu posting. Isi: nama periode **Gaji bulan ini**, tanggal mulai dan akhir sesuai siklus bulan kalender, tanggal bayar **akhir bulan**, pilih karyawan **Okta**. Alurnya: Proses → Setujui (orang lain) → Posting. | Slip Okta sesuai tabel di bawah; absensi terkunci setelah diproses; Okta melihat slipnya sendiri. |
| 5 | **SDM > Periode THR**, **Sertifikat Pajak Karyawan** | Periode THR: gaji pokok 1 bulan, proporsional masa kerja. Terbitkan sertifikat pajak untuk Okta. Isi periode THR: nama **THR tahun ini**, tanggal hari raya **sesuai bulan ini + 30 hari**, dasar upah **gaji pokok**, rumus **bulan masa kerja ÷ 12**. | THR Okta (masa kerja 1 bulan) = 1/12 × 6.000.000 = **500.000**. Sertifikat tampil. |
| 6 | **SDM > Jenis Pelanggaran**, **Tingkat Keparahan Pelanggaran**, **Tingkat Sanksi**, **Konfigurasi Pelanggaran**, **Pemetaan Sumber Pelanggaran**, **Pelanggaran Karyawan**, **Dengar Pendapat Pelanggaran**, **Sanksi Karyawan**, **Pelanggaran Saya** | Jenis **Selisih kas**; keparahan **Ringan**; sanksi **Teguran lisan**. Petakan sumber **selisih kas kasir** ke jenis Selisih kas. Dari selisih kas **−5.000** (bab 10) buat draf pelanggaran untuk Intan, proses, terbitkan sanksi. Ajukan **banding** lalu coba terbitkan sanksi berikutnya. | Surat sanksi **PDF terbit**. Sanksi saat banding tertunda **ditolak**. Intan melihatnya di Pelanggaran Saya. |
| 7 | **SDM > Pengaturan KPI**, **KPI Plans**, **KPI Assignments**, **KPI Goals**, **Umpan Balik KPI**, **Hasil KPI**, **Hasil KPI Saya**, **KPI Development Plans** | **Persiapan dulu (Dian/Maya):** di **Pengaturan KPI** nyalakan **KPI aktif**, **mode bayangan mati** (bila nyala tidak ada yang dinilai), periode **Bulanan**, batas skor **100**, bobot indikator maksimum **50%**, pita nilai mulai dari **0**, kelihatan oleh **atasan**; di **KPI Indicators** buat tiga indikator: **Kehadiran** (sumber SDM, arah lebih tinggi lebih baik, target 100), **Hasil produksi tanpa cacat** (sumber Manual, target 100), **Penilaian tiket** (sumber Tiket/SLA, target 100), sampel minimum **1**. Lalu rencana **Operator**: **Kehadiran bobot 40%** (skor **90**), **Hasil produksi tanpa cacat bobot 40%** (skor **80**), **Penilaian tiket bobot 20%** (skor **100**). Tetapkan ke Okta. Coba bobot total **99%** (harus ditolak). Isi umpan balik dan satu rencana pengembangan. | Skor akhir 36 + 32 + 20 = **88**. Bobot 99% ditolak. |
| 8 | **SDM > OKR Cycles**, **OKR Objectives**, **OKR Saya** | Siklus **Kuartal ini**. Sasaran **Susut produksi di bawah 5%**; angka kunci otomatis dari **Laporan > Sisa Bahan Dan Hasil** (5 dari 100 = **5%**). Check-in Okta. | Check-in memperbarui otomatis. |
| 9 | **SDM > Kompetensi**, **Penilaian Kompetensi**, **Jalur Karier**, **Profil Promosi**, **Rekomendasi Promosi**, **Kursus**, **Course Sessions**, **Penugasan Kursus**, **Kursus Saya**, **Anggaran Pelatihan**, **Arsip Pelatihan** | Kompetensi **Kerja sama tim**. Jalur karier **Operator → Penyelia Produksi**. Kursus **K3 Dasar** (satu sesi, berkas materi PDF terlampir), tugaskan ke Okta. Anggaran pelatihan **5.000.000**. | Okta melihat kursus di Kursus Saya dan membuka berkas; anggaran berkurang saat dipakai. |
| 10 | **SDM > Survei**, **Survei Saya** | Survei **Kepuasan Kerja**: dua bagian, satu pertanyaan tampil hanya bila jawaban sebelumnya **Tidak puas**; duplikatkan survei. Isi sebagai Okta. | Hasil merahasiakan penjawab; kelompok terlalu kecil tidak membuka identitas. |
| 11 | **SDM > Perintah Lembur** | Nyalakan fitur **Perintah Lembur** di **Manajemen Cabang > Fitur yang Dipakai**. Perintah lembur Okta **2 jam** (hari Sabtu), disetujui atasan. Absensi hari itu **18.00–20.30** (2,5 jam). | Jam lembur yang dihitung hanya **2 jam**; 0,5 jam sisanya tidak dibayar kecuali perintah diubah. |
| 12 | **SDM > Siklus Hidup Karyawan** (offboarding) | **Kerjakan setelah bab 15 selesai** (Okta masih dipakai di bab 14 dan 15). Keluarkan Okta akhir bulan: alat kembali, akun nonaktif, gaji akhir, surat. | Semua butir offboarding selesai. |
| 13 | **SDM > Aturan Eskalasi Pelanggaran**, **Cakupan Pelaporan Pelanggaran**, **Pelanggaran Penyelesaian Pemetaan** (Maya) | Aturan eskalasi: bila pelanggaran jenis **Selisih kas** terjadi **3 kali**, naikkan ke sanksi di atasnya. Cakupan pelaporan: atasan hanya melaporkan anggota **departemen Toko**. Pemetaan penyelesaian: kerugian Selisih kas ke akun beban kerugian kas. Catat isian yang ditawarkan layar bila berbeda. | Aturan tersimpan; kejadian ketiga otomatis naik tingkat; atasan tidak bisa melapor di luar cakupan. |

### Slip Okta bulan pertama
| Baris | Hitungan | Nilai |
| --- | --- | --- |
| Pendapatan | 6.000.000 + 500.000 + klaim 150.000 | 6.650.000 |
| BPJS karyawan | (1% + 2% + 1%) × 6.000.000 | 240.000 |
| PPh 21 | Tarif efektif kategori A untuk bruto 6.500.000 (1% bila tabel sesuai; catat angka tabel Anda bila beda) | 65.000 |
| Cicilan pinjaman | | 300.000 |
| **Dibawa pulang** | 6.650.000 − 240.000 − 65.000 − 300.000 | **6.045.000** |

### Jurnal saat periode gaji diposting
| Debit | Kredit |
| --- | --- |
| 5501 Beban Gaji 6.500.000; beban klaim 150.000 | 2108 Utang Gaji 6.045.000; 2110 Utang BPJS 240.000; 2109 Utang PPh 21 65.000; 2111 Potongan lain 300.000 |

Total debit 6.650.000 = total kredit 6.650.000. Transfer gaji: Dr 2108 6.045.000 / Cr 1103.

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Proses gaji karyawan yang status PTKP-nya kosong | Ditolak |
| Bayar gaji sebelum disetujui | Ditolak |
| Terbitkan sanksi saat banding tertunda | Ditolak |
| Bobot penilaian total **99%** | Ditolak |
| Okta membuka slip karyawan lain | Ditolak |
| Lembur 2,5 jam padahal perintah 2 jam | Hanya 2 jam dihitung |

## Periksa laporan dan dasbor
**Laporan > Daftar Penggajian** (total = jumlah jurnal gaji), **Iuran BPJS**, **Rekap PPh21** (memuat 65.000), **PPh21 Tahunan**, **Register THR**, **Saldo Pinjaman Karyawan** (Okta sisa **2.700.000** setelah satu cicilan), **Daftar Klaim Beban**, **Pengecualian Biaya**, **Ringkasan Pelanggaran**, **Distribusi Skor KPI**.

## Bukti akhir
Total register gaji = jurnal gaji = uang yang ditransfer + potongan terutang.
