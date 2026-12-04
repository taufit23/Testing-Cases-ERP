# Admin HR

> Seperti petugas catatan sipil: masuk, pindah, keluar.

**Bagian tubuh:** Sel tubuh: tanpa dirawat, organ lain berhenti.

## Siapa lu
Mengurus berkas, absensi, cuti, surat.

**Yang menilai lu:** Karyawan dan penggajian.

**Serah terima:** Menerima orang baru; menyerahkan data bersih ke penggajian.

**Irama kerja:** Harian: koreksi. Bulanan: rekap.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Karyawan baru siap di hari pertama | tanpa data ia tidak bisa absen atau digaji | Ada | `hrm/employees`<br>`hrm/employee-lifecycles` | [HR-01](../../kasus-uji/hr/HR-01-rekrutmen.id.md) [HR-07](../../kasus-uji/hr/HR-07-keluar-kerja.id.md) |
| 2 | Rekap absensi bersih sebelum gaji | gaji salah | Ada | `hrm/attendance-recaps` | [HR-02](../../kasus-uji/hr/HR-02-absensi-dan-kecurangan.id.md) |
| 3 | Saldo cuti benar | hak karyawan | Ada | `hrm/leave-balances` | [HR-03](../../kasus-uji/hr/HR-03-cuti.id.md) |
| 4 | Surat resmi bernomor | bukti | Ada | `hrm/hr-letters` | - |
| 5 | Pengingat kontrak habis | kontrak lewat jadi masalah hukum | Sebagian | `hrm/employment-types`<br>`reports/license-expiry` | - |

## Godaan dan risiko
Mengubah jam absen tanpa bukti. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tidak ada koreksi tanpa alasan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
