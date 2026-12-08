# Bab 18. Teguh dan mitra bagi hasil

Akun: Teguh (pengelola kerjasama, **teguh@bintang.test**; beri peran Kerjasama), Umar (keuangan), Dian (admin). Sandi **Bintang#2026**. Fitur **Kerjasama** menyala.

## Target
- Perjanjian jelas dan hitungan terbuka.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Kerjasama > Konfigurasi** (Dian) | Pemetaan jurnal (bawaan **kosong**): Beban bagi hasil **5399 Beban Usaha Lainnya**; Utang bagi hasil **2228 Liabilitas Jangka Pendek Lainnya**. Dulu coba buat penyelesaian saat pemetaan masih kosong (langkah 5). Aturan kerjasama: perjanjian butuh persetujuan **mati**; jurnal butuh persetujuan **mati**; kadensi bawaan **Bulanan**; tenggang bayar bawaan **3 hari kerja**; tindakan bila terlambat **Beri peringatan**; tangguhkan setelah **10 hari kerja**; estimasi jatuh tempo **14 hari kerja**; pengingat kewajiban **3 hari** sebelumnya; mode penagihan penyelesaian **Utang ke mitra**; fungsi akun Kas/bank **1103**, Beban **5399**, Utang **2228**, Piutang **1121**, Pendapatan **4001**. | Pemetaan tersimpan. |
| 2 | **Kerjasama > Jenis Kerjasama**, **Kartu Tarif** | Jenis **Bagi hasil usaha**; porsi mitra **30%**; **wajib penerimaan tertulis**. Kartu tarif **Bagi Hasil Standar**: 30%. | Tersimpan. |
| 3 | **Manajemen Cabang > Kontak** lalu **Kerjasama > Usulan**, **Perjanjian**, **Permintaan Kerja** | Kontak baru **Ibu Wati**. Usulan: mitra **Ibu Wati**, modal **50.000.000** untuk **Dapur 2**, jenis Bagi hasil usaha. Setujui. Buat perjanjian lalu coba **aktifkan sebelum** mengunggah penerimaan tertulis; lalu unggah berkas **penerimaan.pdf** dan aktifkan. Buat satu permintaan kerja uji. | Perjanjian **tidak bisa aktif** tanpa penerimaan tertulis; setelah diunggah, aktif. |
| 4 | **Kerjasama > Penyelesaian**, **Dasbor** | Periode **bulan ini**, laba Dapur 2 **10.000.000**. Hitung penyelesaian. Pilih perjanjian Dapur 2, periode awal-akhir bulan ini, laba **10.000.000**; bagian mitra 30% = **3.000.000**. | Bagian mitra 30% × 10.000.000 = **3.000.000**; bagian kita **7.000.000**. Jurnal: Dr 5399 3.000.000 / Cr 2228 3.000.000. Bayar: Dr 2228 / Cr 1103 3.000.000. |
| 5 | **Kerjasama > Penyelesaian** (pemetaan kosong) | Pada klien uji lain (Warung Bu Sri) atau sebelum langkah 1: hitung penyelesaian tanpa pemetaan. Hasil: penyelesaian dihitung tetapi **tidak diposting** dengan pesan pemetaan jurnal belum ada. | Ditolak karena pemetaan akun belum lengkap. |
| 6 | **Kerjasama > Penyelesaian** (terlambat) | Jatuh tempo bayar **14 hari**, tenggang **3 hari**; biarkan lewat **20 hari**. Hasil: penyelesaian ditandai **Terlambat** setelah tenggang 3 hari, dan masuk butir Hari Ini. | Ditandai terlambat setelah hari ke-17; tenggang tercatat. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Porsi mitra **60%** + usaha **60%** (total 120%) | Ditolak |
| Hitung periode bulan ini **dua kali** | Ditolak |
| Mitra membuka perjanjian mitra lain | Ditolak |

## Periksa laporan dan dasbor
**Dasbor > Kerjasama**, **Laporan > Penyelesaian Kerjasama** (bagian mitra 3.000.000).

## Bukti akhir
Mitra bisa menghitung ulang bagiannya sendiri: 30% × 10.000.000 = 3.000.000.
