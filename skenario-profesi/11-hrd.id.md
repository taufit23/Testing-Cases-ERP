# 11. HRD

**Kamu adalah** pengurus orang. **Yang dikejar:** posisi kosong terisi, karyawan baru siap bekerja, kehadiran tercatat jujur, kinerja dan disiplin adil dan terdokumentasi.

**Bekal:** berkas 02. Latar profesi: [hrd/00-peran-dan-target.id.md](hrd/00-peran-dan-target.id.md). Versi rinci T2: [hrd/01-karyawan-baru-siap-bekerja.id.md](hrd/01-karyawan-baru-siap-bekerja.id.md).

## T1. Mencari orang

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/job-vacancies`, `hrm/career-pages` | Lowongan Kasir, terbitkan | Tampil di halaman publik |
| `hrm/applications`, `hrm/job-interviews`, `hrm/job-offers` | Lamar dari luar, wawancara, tawari | Hanya yang diterima jadi karyawan |
| `reports/recruitment-funnel` | Periksa | Jumlah tiap tahap benar |

## T2. Karyawan siap bekerja

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/hrm-configs`, `hrm/departments`, `hrm/positions`, `hrm/positions/create-bulk`, `hrm/positions/edit-bulk`, `hrm/employment-types` | Susunan organisasi | Bisa dipilih di karyawan |
| `hrm/employees`, `hrm/organization-structure`, `hrm/employee-lifecycles` | Karyawan Rina, akun, daftar onboarding | Bisa login, muncul di struktur |
| `hrm/calendar-connections` | Lihat siapa menghubungkan kalender | Terlihat jenis yang dibagikan |

## T3. Hadir dan cuti

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/shifts`, `hrm/work-schedules`, `hrm/attendance-statuses` | Jadwal seminggu | Jadi dasar terlambat |
| `hrm/attendance-devices`, `hrm/attendance-device-logs`, `hrm/attendances`, `hrm/attendance-photos` | Absen dari aplikasi, selfie berlokasi | Lokasi dan jam tercatat |
| `hrm/attendance-adjustments`, `hrm/attendance-recaps` | Koreksi lupa absen | Rekap berubah |
| `hrm/leave-types`, `hrm/leave-balances`, `hrm/leave-requests` | Ajukan dan setujui cuti | Saldo berkurang |
| `dashboard/hrm`, `reports/overtime-and-lateness`, `reports/leave-usage`, `reports/leave-liability` | Periksa | Sesuai data |

## T4. Perubahan perjalanan karier

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/employee-status-changes`, `hrm/employee-status-changes/career-journey`, `hrm/employee-transfers` | Percobaan jadi tetap; mutasi cabang | Riwayat berurutan |
| `reports/employee-tenure`, `reports/license-expiry`, `hrm/training-records` | Kontrak dan izin hampir habis | Muncul sebelum jatuh tempo |

## T5. Kinerja dan pengembangan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/kpi-configs`, `hrm/kpi-indicators`, `hrm/competencies`, `client-master/kpi-criteria` | Bobot berjumlah 100 | Selain 100 ditolak |
| `hrm/kpi-plans`, `hrm/kpi-assignments`, `hrm/kpi-goals`, `hrm/competency-assessments`, `hrm/kpi-feedback`, `hrm/kpi-ticket-ratings` | Nilai satu karyawan | Masukan masuk skor |
| `hrm/kpi-results`, `hrm/kpi-development-plans`, `reports/kpi-score-distribution` | Hasil dan rencana tindak | Skor bisa dirinci |
| `hrm/career-paths`, `hrm/promotion-profiles`, `hrm/promotion-recommendations` | Syarat naik jabatan | Kesiapan dinilai |
| `hrm/okr-cycles`, `hrm/okr-objectives` | Sasaran perusahaan ke perorangan | Pohon tersambung |
| `hrm/activity-logs`, `client-master/activity-types`, `dashboard/employee` | Catat aktivitas | Tercatat per orang |

## T6. Pelatihan, survei, komunikasi

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/courses`, `hrm/course-sessions`, `hrm/course-assignments`, `hrm/training-budgets` | Tugaskan kursus | Karyawan melihat tenggat |
| `hrm/surveys` | Survei singkat | Jawaban terkumpul |
| `hrm/announcements`, `hrm/hr-letter-templates`, `hrm/hr-letters` | Pengumuman dan surat keterangan | Hanya sasaran yang melihat |

## T7. Disiplin

- **Apa:** pelanggaran dicatat, karyawan diberi kesempatan membela diri, baru sanksi.
- **Kenapa:** sanksi tanpa proses mudah digugat.
- **Akibat:** pelanggaran berulang bisa naik tingkat.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/violation-configs`, `hrm/violation-severities`, `hrm/violation-types`, `hrm/sanction-levels` | Aturan | Dipakai saat mencatat |
| `hrm/violation-reporting-scopes`, `hrm/violation-escalation-rules`, `hrm/violation-source-mappings`, `hrm/violation-ga-mappings` | Siapa boleh melapor; sumber otomatis | Laporan di luar cakupan ditolak |
| `hrm/employee-violations`, `hrm/violation-hearings`, `hrm/employee-sanctions`, `reports/violation-summary` | Catat, banding, sidang, sanksi, surat | Urutan tidak bisa dilompati |

## Coba salah

1. Karyawan jadi atasannya sendiri. **Harus** ditolak.
2. Cuti melebihi saldo. **Harus** ditolak.
3. Absen di luar area. **Harus** ditolak.
4. Hapus karyawan yang punya riwayat gaji. **Harus** ditolak.
5. Surat dengan isian yang tidak dikenal. **Harus** ditolak.

## Lulus kalau

Satu orang bisa diikuti dari lamaran sampai punya jadwal, cuti, nilai, dan riwayat karier tanpa input ulang.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Tanda tangan elektronik dan pra-onboarding sebelum hari pertama. Pelaporan wajib ke instansi pemerintah.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [HR-01 Dari lowongan sampai karyawan](kasus-uji/hr/HR-01-rekrutmen.id.md)
- [HR-02 Absensi yang jujur](kasus-uji/hr/HR-02-absensi-dan-kecurangan.id.md)
- [HR-03 Saldo cuti](kasus-uji/hr/HR-03-cuti.id.md)
- [HR-04 Satu slip dihitung tangan](kasus-uji/hr/HR-04-hitung-gaji.id.md)
- [HR-05 THR](kasus-uji/hr/HR-05-thr.id.md)
- [HR-06 Klaim biaya dan kasbon](kasus-uji/hr/HR-06-klaim-dan-pinjaman.id.md)
- [HR-07 Hari terakhir karyawan](kasus-uji/hr/HR-07-keluar-kerja.id.md)
- [HR-08 Penilaian yang adil](kasus-uji/hr/HR-08-penilaian-kinerja.id.md)
- [HR-09 Pelanggaran sampai sanksi](kasus-uji/hr/HR-09-disiplin.id.md)
