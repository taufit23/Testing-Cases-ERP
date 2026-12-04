# 17. Manajer proyek dan anggota tim

**Yang dikejar:** selesai tepat waktu, beban tim wajar, jam kerja bisa ditagih.

**Bekal:** berkas 02, 11 (karyawan).

## T1. Menyiapkan cara kerja

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `projects/config`, `projects/workflows`, `projects/task-types`, `projects/labels`, `projects/custom-fields` | Alur status dan jenis tugas | Dipakai di tugas |
| `projects/roles`, `projects/rate-cards`, `projects/sla-policies`, `projects/templates` | Tarif per peran, tenggat respons | Dasar tagihan dan SLA |

## T2. Merencanakan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `projects/projects` | Proyek dengan manajer dan anggota | Tanpa anggota tidak bisa aktif |
| `projects/tasks`, `projects/board`, `projects/timeline`, `projects/calendar` | Tugas, ketergantungan, tenggat | Tampil konsisten di empat tampilan |
| `projects/releases`, `projects/allocations`, `projects/workload` | Rilis dan jam per minggu | Kelebihan beban terlihat |

## T3. Mengerjakan (anggota)

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `projects/my-tasks` | Pindahkan status | Syarat perpindahan ditegakkan |
| `projects/time-entries`, `projects/time-entries/week` | Timer dan lembar mingguan | Satu timer per orang |

## T4. Otomasi dan sambungan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `projects/automation-rules`, `projects/webhooks`, `projects/scm-connections` | Aturan "selesai kirim notifikasi"; sambungkan repositori uji | Aksi berjalan dan tercatat |

## T5. Menagih dan melaporkan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `projects/held-journals` | Setelah membuat faktur dari jam disetujui | Jurnal tertahan bila mode manual |
| `projects/dashboard`, `dashboard/projects`, `projects/reports` | Periksa | Dua dasbor ini mirip: catat apakah angkanya sama |
| `reports/project-progress`, `reports/project-billing-aging`, `reports/task-workload` | Periksa | Sesuai tugas dan faktur |

## Coba salah

1. Ketergantungan berputar. **Harus** ditolak.
2. Tutup proyek yang masih punya tugas terbuka. **Harus** ditolak.
3. Jam melebihi batas harian. **Harus** ditolak.
4. Ubah catatan waktu yang sudah ditagih. **Harus** ditolak.
5. Anggota biasa mengubah proyek. **Harus** ditolak.

## Lulus kalau

Satu jam kerja bisa diikuti: tugas, catatan waktu, persetujuan, faktur.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Daftar risiko proyek.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [PY-01 Jam kerja menjadi uang](kasus-uji/proyek/PY-01-jam-menjadi-tagihan.id.md)
- [PY-02 Satu tugas terlambat](kasus-uji/proyek/PY-02-jadwal-dan-ketergantungan.id.md)
