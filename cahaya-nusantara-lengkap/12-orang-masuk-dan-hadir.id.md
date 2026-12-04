# Bab 12. Mira menerima karyawan baru

## Cerita
Pabrik butuh operator. Mira membuka lowongan, memilih, menerima, dan memastikan orangnya siap bekerja di hari pertama.

## Target
- [ ] Dari lamaran sampai karyawan tanpa ketik ulang.
- [ ] Absensi jujur.
- [ ] Cuti sesuai saldo.

## Langkah

### 1. Struktur
- **Kerjakan:** `hrm/departments`, `hrm/positions`, `hrm/positions/create-bulk`, `hrm/positions/edit-bulk`, `hrm/organization-structure`, `hrm/employment-types`, `hrm/hrm-configs`.

### 2. Rekrut
- **Kerjakan:** `hrm/job-vacancies` (teks berformat), `hrm/career-pages`; lamar dari ponsel; `hrm/applications`, `hrm/job-interviews`, `hrm/job-offers`. [HR-01](../skenario-profesi/kasus-uji/hr/HR-01-rekrutmen.id.md)

### 3. Karyawan dan penyambutan (**BARU**)
- **Kerjakan:** `hrm/employees`, `hrm/employee-lifecycles`, `hrm/my-lifecycle`.
- **Harus:** akun dengan sandi sementara tampil sekali; tugas penyambutan muncul pada penanggung jawabnya. Rinci: [pilot HRD](../skenario-profesi/hrd/01-karyawan-baru-siap-bekerja.id.md).

### 4. Jadwal dan alat absen
- **Kerjakan:** `hrm/shifts`, `hrm/work-schedules`, `hrm/attendance-statuses`, `hrm/attendance-devices`, `hrm/attendance-device-logs`.

### 5. Absensi
- **Kerjakan:** Oka: `hrm/my-attendances` dengan selfie dan lokasi (**BARU**), `hrm/my-attendance-adjustments`; HR: `hrm/attendances`, `hrm/attendance-photos`, `hrm/attendance-adjustments`, `hrm/attendance-recaps`. [HR-02](../skenario-profesi/kasus-uji/hr/HR-02-absensi-dan-kecurangan.id.md)

### 6. Cuti
- **Kerjakan:** `hrm/leave-types`, `hrm/leave-balances`, `hrm/leave-requests`, `hrm/my-leave-requests`. Saldo 12: ajukan 6 dua kali lalu 1. [HR-03](../skenario-profesi/kasus-uji/hr/HR-03-cuti.id.md)

### 7. Tautan kalender (**BARU**)
- **Kerjakan:** `settings/calendar`, `hrm/calendar-connections`: tambahkan ke Google Calendar atau ponsel.
- **Harus:** shift, cuti, tenggat tugas muncul; cabut tautan, langganan mati.

### 8. Perubahan status
- **Kerjakan:** `hrm/employee-status-changes`, `hrm/employee-status-changes/career-journey`, `hrm/employee-transfers`.

### 9. Pengumuman dan surat
- **Kerjakan:** `hrm/announcements`, `hrm/my-announcements`, `hrm/hr-letter-templates`, `hrm/hr-letters`, `hrm/my-letters`.
- **Harus:** nomor surat berulang menurut aturan; sasaran pengumuman tepat.

## Coba salah
| Coba | Harus |
| --- | --- |
| Lamar dua kali email sama | ditolak |
| Oka membuka data karyawan lain | ditolak |
| Absen di luar area | ditolak, kecuali ditandai boleh di mana saja |
| Hapus jabatan terpakai | ditolak |
| Karyawan tanpa tautan data mencoba absen lapangan | pesan jelas cara memperbaikinya |

## Sapu halaman
`dashboard/hrm`, `reports/recruitment-funnel`, `reports/employee-tenure`, `reports/leave-usage`, `reports/leave-liability`, `reports/overtime-and-lateness`, `reports/license-expiry`.

## Bukti selesai
Operator baru bisa login, absen, mengajukan cuti, dan muncul di rekap.
