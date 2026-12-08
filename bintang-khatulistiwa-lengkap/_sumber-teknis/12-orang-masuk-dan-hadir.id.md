# Bab 12. Maya menerima karyawan baru

## Cerita
Pabrik butuh operator. Maya membuka lowongan, memilih, menerima, dan memastikan orangnya siap bekerja di hari pertama.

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
- **Kerjakan:** Okta: `hrm/my-attendances` dengan selfie dan lokasi (**BARU**), `hrm/my-attendance-adjustments`; HR: `hrm/attendances`, `hrm/attendance-photos`, `hrm/attendance-adjustments`, `hrm/attendance-recaps`. [HR-02](../skenario-profesi/kasus-uji/hr/HR-02-absensi-dan-kecurangan.id.md)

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
| Okta membuka data karyawan lain | ditolak |
| Absen di luar area | ditolak, kecuali ditandai boleh di mana saja |
| Hapus jabatan terpakai | ditolak |
| Karyawan tanpa tautan data mencoba absen lapangan | pesan jelas cara memperbaikinya |

## Sapu halaman
`dashboard/hrm`, `reports/recruitment-funnel`, `reports/employee-tenure`, `reports/leave-usage`, `reports/leave-liability`, `reports/overtime-and-lateness`, `reports/license-expiry`.

## Bukti selesai
Operator baru bisa login, absen, mengajukan cuti, dan muncul di rekap.

## Rincian angka dan nilai (dipakai saat menguji)
Bab ini tidak menjurnal uang; yang diuji data dan aturan. Nilai di bawah dipakai juga di bab 13.

| Langkah | Isi |
| --- | --- |
| 1 Struktur | Departemen: Produksi, Toko, Keuangan. Jabatan: Operator Produksi (Produksi), Kasir (Toko), Staf Keuangan. Jenis kerja: Tetap, Kontrak |
| 2 Rekrut | Lowongan "Operator Produksi", 1 posisi, gaji 6.000.000, ditutup 30 hari lagi. Tiga pelamar (Okta, dua lainnya) dari ponsel; lamar kedua dengan email Okta ditolak. Wawancara satu orang; penawaran ke Okta gaji pokok 6.000.000 |
| 3 Karyawan | Okta diterima: nomor karyawan otomatis, departemen Produksi, jabatan Operator Produksi, mulai tanggal 1 bulan ini, status PTKP **TK/0**, rekening bank gaji diisi. Akun masuk dengan sandi sementara tampil **sekali**; tugas penyambutan (laptop, seragam, pengenalan) muncul ke penanggung jawab |
| 4 Jadwal | Shift Pagi 08.00 sampai 16.00, toleransi terlambat 10 menit, hari kerja Senin sampai Sabtu |
| 5 Absensi | Okta masuk 08.25 (terlambat 25 menit) dengan selfie di lokasi toko; satu percobaan dari luar area ditolak. Koreksi absensi diajukan Okta, disetujui HR |
| 6 Cuti | Jenis "Tahunan", saldo 12 hari: ajukan 6 (disetujui), ajukan 6 (disetujui), ajukan 1 harus **ditolak** karena saldo 0 |
| 8 Perubahan status | Kontrak menjadi tetap tanggal 1 bulan depan; riwayat karier menampilkan dua baris |
| 9 Surat | Templat "Surat Keterangan Kerja" bernomor SK/001/tahun; terbit untuk Okta |

Nomor surat berurutan tidak melompat; pengumuman "Libur bersama" dengan sasaran departemen Produksi hanya terlihat oleh anggota Produksi.

### Cek silang
`reports/leave-usage` Okta 12 hari terpakai; `reports/employee-tenure` memuat Okta; `reports/overtime-and-lateness` menunjukkan terlambat 25 menit.
