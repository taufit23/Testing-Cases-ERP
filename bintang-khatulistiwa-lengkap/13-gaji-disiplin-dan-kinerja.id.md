# Bab 13. Akhir bulan: gaji, pinjaman, disiplin, kinerja

## Cerita
Nadia harus menggaji semua orang dengan benar. Ada yang berpinjaman, ada klaim, ada yang melanggar, dan THR mendekat.

## Target
- [ ] Satu slip cocok dengan hitungan tangan.
- [ ] Disiplin berjalan berurutan.
- [ ] Kinerja bisa dijelaskan.

## Langkah

### 1. Aturan gaji
- **Kerjakan:** `hrm/salary-components`, `hrm/bpjs-settings`, `hrm/payroll-tax-reference`, `hrm/payroll-journal-configuration`.

### 2. Pinjaman (**BARU**)
- **Kerjakan:** `hrm/loan-types`, `hrm/my-loans`, `hrm/employee-loans`: 3.000.000 dicicil 10.

### 3. Klaim biaya dan perjalanan (**BARU**)
- **Kerjakan:** `hrm/expense-claim-types`, `hrm/business-trip-rates`, `hrm/my-expense-claims`, `hrm/expense-claims`. [HR-06](../skenario-profesi/kasus-uji/hr/HR-06-klaim-dan-pinjaman.id.md)

### 4. Proses gaji
- **Kerjakan:** `hrm/payroll-periods`, `hrm/payslips`, `hrm/my-payslips`. Pokok 6.000.000 + makan 500.000 + klaim 150.000 - cicilan 300.000, dikurangi pajak dan BPJS.
- **Harus:** cocok dengan hitungan tangan; absensi terkunci setelah diproses. [HR-04](../skenario-profesi/kasus-uji/hr/HR-04-hitung-gaji.id.md)

### 5. THR dan bukti potong (**BARU**)
- **Kerjakan:** `hrm/thr-periods`, `hrm/employee-tax-certificates`. [HR-05](../skenario-profesi/kasus-uji/hr/HR-05-thr.id.md)

### 6. Pelanggaran dan sanksi (**BARU**)
- **Kerjakan:** `hrm/violation-types`, `hrm/violation-severities`, `hrm/sanction-levels`, `hrm/violation-configs`, `hrm/violation-escalation-rules`, `hrm/violation-reporting-scopes`, `hrm/violation-source-mappings`, `hrm/violation-ga-mappings`; kasus di `hrm/employee-violations`, `hrm/violation-hearings`, `hrm/employee-sanctions`, `hrm/my-violations`.
- **Harus:** selisih kas kasir (bab 10) atau selisih opname (bab 6) bisa menjadi draf pelanggaran; surat sanksi PDF terbit. [HR-09](../skenario-profesi/kasus-uji/hr/HR-09-disiplin.id.md)

### 7. Penilaian kinerja (**BARU**)
- **Kerjakan:** `hrm/kpi-configs`, `client-master/kpi-criteria`, `hrm/kpi-indicators`, `hrm/kpi-plans`, `hrm/kpi-assignments`, `hrm/kpi-goals`, `hrm/kpi-feedback`, `hrm/kpi-ticket-ratings`, `hrm/kpi-results`, `hrm/kpi-results/mine`, `hrm/kpi-development-plans`. [HR-08](../skenario-profesi/kasus-uji/hr/HR-08-penilaian-kinerja.id.md)

### 8. Sasaran bertingkat (**BARU**)
- **Kerjakan:** `hrm/okr-cycles`, `hrm/okr-objectives`, `hrm/my-okrs`: check-in dan sumber angka otomatis.

### 9. Karier dan pelatihan
- **Kerjakan:** `hrm/competencies`, `hrm/competency-assessments`, `hrm/career-paths`, `hrm/promotion-profiles`, `hrm/promotion-recommendations`, `hrm/courses`, `hrm/course-sessions`, `hrm/course-assignments` (berkas materi, **BARU**), `hrm/my-courses`, `hrm/training-budgets`, `hrm/training-records`.

### 10. Survei (**BARU**)
- **Kerjakan:** `hrm/surveys` (bagian, aturan tampil, duplikat), `hrm/my-surveys`.
- **Harus:** hasil menjaga kerahasiaan penjawab; kelompok terlalu kecil tidak membuka identitas.

### 11. Offboarding
- **Kerjakan:** keluarkan satu karyawan; periksa semua butir [HR-07](../skenario-profesi/kasus-uji/hr/HR-07-keluar-kerja.id.md).

## Coba salah
| Coba | Harus |
| --- | --- |
| Gaji tanpa status PTKP | ditolak |
| Bayar sebelum disetujui | ditolak |
| Sanksi saat banding tertunda | ditolak |
| Bobot penilaian 99% | ditolak |
| Karyawan membuka slip orang lain | ditolak |
| Lembur melebihi perintah yang disetujui | jam di atas perintah tidak dihitung (`hrm/overtime-orders`, fitur `overtime_orders`) |

## Sapu halaman
`reports/payroll-register`, `reports/bpjs-contributions`, `reports/pph21-recap`, `reports/pph21-annual`, `reports/thr-register`, `reports/employee-loan-balances`, `reports/expense-claim-register`, `reports/expense-exceptions`, `reports/violation-summary`, `reports/kpi-score-distribution`.

## Bukti selesai
Total register gaji = jurnal gaji = uang yang ditransfer + potongan terutang.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`hrm/payroll-journal-configuration`): 5501 Beban Gaji, 2108 Utang Gaji, 2109 Utang PPh 21, 2110 Utang BPJS, 2111 Utang Potongan Karyawan Lainnya, kas atau bank untuk transfer (periksa pemetaan; bila mengarah ke induk `1101`, catat sebagai temuan). Karyawan uji: Okta (bab 12), PTKP TK/0.

### Pengaturan yang harus diisi dulu
| Pengaturan | Nilai uji |
| --- | --- |
| Komponen | Gaji pokok 6.000.000 (tetap); Tunjangan makan 500.000 (tetap, kena pajak) |
| BPJS karyawan | Kesehatan 1%, JHT 2%, JP 1% dari gaji pokok | 
| Pinjaman | Jenis "Pinjaman karyawan", 3.000.000 dicicil 10 bulan, tanpa bunga = **300.000 per bulan** |
| Klaim biaya | Jenis "Transport" disetujui 150.000 (dibayar lewat gaji) |
| PPh 21 | Ikuti `hrm/payroll-tax-reference` (tarif efektif bulanan menurut kategori TK/0) |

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
| 8 OKR | Sasaran "Susut produksi di bawah 5%", angka kunci dari `reports/scrap-and-yield` (5 dari 100 = 5%); check-in memperbarui otomatis |
| 11 Keluar | Okta keluar akhir bulan: semua butir offboarding (alat kembali, akun nonaktif, gaji akhir, surat) selesai |

### Lembur (fitur baru, rencana 37)
Aktifkan `overtime_orders` di Fitur yang dipakai. Buat perintah lembur Okta 2 jam (tanggal Sabtu), disetujui atasan. Absensi mencatat 18.00 sampai 20.30 (2,5 jam). **Harus:** jam lembur yang dihitung hanya 2 jam sesuai perintah; 0,5 jam sisanya tidak dibayar kecuali perintah diubah.

### Cek silang
`reports/payroll-register` total = jumlah jurnal gaji; `reports/employee-loan-balances` Okta sisa 2.700.000 setelah satu cicilan; `reports/pph21-recap` memuat 65.000.
