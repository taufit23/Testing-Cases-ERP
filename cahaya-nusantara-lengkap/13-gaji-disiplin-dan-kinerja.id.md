# Bab 13. Akhir bulan: gaji, pinjaman, disiplin, kinerja

## Cerita
Nanda harus menggaji semua orang dengan benar. Ada yang berpinjaman, ada klaim, ada yang melanggar, dan THR mendekat.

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
| Pengajuan lembur dengan persetujuan | catat: belum ada |

## Sapu halaman
`reports/payroll-register`, `reports/bpjs-contributions`, `reports/pph21-recap`, `reports/pph21-annual`, `reports/thr-register`, `reports/employee-loan-balances`, `reports/expense-claim-register`, `reports/expense-exceptions`, `reports/violation-summary`, `reports/kpi-score-distribution`.

## Bukti selesai
Total register gaji = jurnal gaji = uang yang ditransfer + potongan terutang.
