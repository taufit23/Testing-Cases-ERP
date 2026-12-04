# 12. Staf penggajian, atasan langsung, dan karyawan biasa

**Penggajian mengejar:** gaji benar dan tepat waktu. **Karyawan mengejar:** mengurus diri tanpa bertanya ke HR. **Atasan mengejar:** memutuskan pengajuan tim dengan cepat.

**Bekal:** berkas 11 (karyawan, absensi, status PTKP).

## T1. Aturan hitung

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/salary-components` | Tunjangan makan dan potongan koperasi | Muncul di slip |
| `hrm/payroll-tax-reference`, `hrm/bpjs-settings` | Periksa tarif | Dipakai menghitung |
| `hrm/loan-types`, `hrm/expense-claim-types`, `hrm/business-trip-rates` | Plafon pinjaman, klaim, uang harian | Membatasi pengajuan |
| `hrm/payroll-journal-configuration` | Petakan akun | Gaji bisa dijurnal |

## T2. Karyawan mengurus diri

Login **sebagai karyawan**, bukan HR.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `dashboard/employee`, `today`, `hrm/my-lifecycle` | Lihat tugas | Hanya milikmu |
| `hrm/my-attendances`, `hrm/my-attendance-adjustments` | Absen, minta koreksi | Menunggu keputusan |
| `hrm/my-leave-requests`, `hrm/my-expense-claims`, `hrm/my-loans` | Ajukan cuti, klaim, kasbon | Sisa plafon terlihat |
| `hrm/my-announcements`, `hrm/my-letters`, `hrm/my-courses`, `hrm/my-surveys` | Baca, ikuti | Sesuai sasaran |
| `hrm/my-okrs`, `hrm/kpi-results/mine`, `hrm/my-violations`, `ga/my-requests` | Lihat dan tanggapi | Tidak ada data orang lain |
| `settings/calendar` | Buat tautan kalender | Cuti disetujui muncul di kalender |

## T3. Atasan memutuskan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `approvals/approval-requests`, `hrm/leave-requests`, `hrm/expense-claims`, `hrm/employee-loans` | Setujui, potong nominal, tolak | Pengurangan dan penolakan berasalan |

## T4. Menggaji sebulan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/attendance-recaps` | Periksa sebelum proses | Setelah diproses, absensi terkunci |
| `hrm/payroll-periods` | Proses, setujui, bayar | Urutan wajib |
| `hrm/payslips`, `hrm/my-payslips` | Cocokkan satu slip dengan hitungan tangan | Cicilan, klaim, komisi masuk |
| `reports/payroll-register`, `reports/employee-loan-balances`, `reports/expense-claim-register`, `reports/commission-payouts`, `reports/bpjs-contributions`, `reports/pph21-recap` | Cocokkan total | Sama dengan slip |

## T5. THR dan bukti potong

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/thr-periods`, `reports/thr-register` | Hitung THR; karyawan baru 3 bulan | Proporsional |
| `hrm/employee-tax-certificates`, `reports/pph21-annual` | Siapkan 1721-A1 | Tanpa nomor identitas ditolak |

## Coba salah

1. Proses gaji karyawan tanpa status PTKP. **Harus** ditolak.
2. Bayar sebelum disetujui. **Harus** ditolak.
3. Klaim memakai bukti yang sudah diklaim. **Harus** ditolak.
4. Pinjaman melebihi plafon. **Harus** ditolak.
5. Karyawan membuka alamat slip orang lain. **Harus** ditolak.

## Lulus kalau

Satu slip bisa kamu hitung ulang dari gaji pokok sampai bersih, dan total register sama dengan jurnal gaji.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Pengajuan lembur dengan persetujuan sebelum dikerjakan.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [HR-03 Saldo cuti](kasus-uji/hr/HR-03-cuti.id.md)
- [HR-04 Satu slip dihitung tangan](kasus-uji/hr/HR-04-hitung-gaji.id.md)
- [HR-05 THR](kasus-uji/hr/HR-05-thr.id.md)
- [HR-06 Klaim biaya dan kasbon](kasus-uji/hr/HR-06-klaim-dan-pinjaman.id.md)
