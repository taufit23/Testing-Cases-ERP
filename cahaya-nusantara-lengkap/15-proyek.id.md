# Bab 15. Qori mengerjakan proyek pemasangan

## Cerita
Pelanggan memesan pemasangan instalasi: dua bulan, empat orang, ditagih per jam dan per biaya.

## Target
- [ ] Setiap jam ditagih tepat sekali.
- [ ] Margin proyek diketahui.

## Langkah

### 1. Pengaturan
- **Kerjakan:** `projects/config`, `projects/roles`, `projects/task-types`, `projects/workflows`, `projects/custom-fields`, `projects/labels` (templat dan dua bahasa, **BARU**), `projects/rate-cards`, `projects/sla-policies`, `projects/templates`, `projects/automation-rules`, `projects/webhooks`, `projects/scm-connections`.

### 2. Rencana
- **Kerjakan:** `projects/projects`, `projects/tasks`, `projects/board`, `projects/timeline`, `projects/calendar`, `projects/releases`, `projects/allocations`, `projects/workload`. [PY-02](../skenario-profesi/kasus-uji/proyek/PY-02-jadwal-dan-ketergantungan.id.md)

### 3. Kerja dan waktu
- **Kerjakan:** `projects/my-tasks`, `projects/time-entries`, `projects/time-entries/week`; ajukan dan setujui.

### 4. Tagih (**BARU**)
- **Kerjakan:** jam minimum per entri, lembur, markup per kategori, tagih ulang biaya, tambahan anggaran, jurnal pekerjaan dalam proses, persetujuan klien lewat portal proyek.
- **Data:** 10 jam x 200.000 = 2.000.000; biaya 1.000.000 + markup 10% = 1.100.000.
- **Harus:** total 3.100.000 sebelum pajak; jam yang sudah ditagih tidak bisa ditagih lagi. [PY-01](../skenario-profesi/kasus-uji/proyek/PY-01-jam-menjadi-tagihan.id.md)

### 5. Peringatan dan jurnal
- **Kerjakan:** lampaui anggaran jam; `projects/held-journals`.
- **Harus:** peringatan muncul (**BARU**).

## Coba salah
| Coba | Harus |
| --- | --- |
| Ketergantungan berputar | ditolak |
| Ubah waktu yang sudah disetujui | ditolak |
| Faktur proyek mata uang asing | ditolak bila belum didukung |
| Hapus status atau orang yang dipakai | ditolak |

## Sapu halaman
`projects/dashboard`, `projects/reports`, `dashboard/projects`, `reports/project-progress`, `reports/project-billing-aging`, `reports/task-workload`.

## Bukti selesai
Margin = tagihan - biaya, dan cocok dengan buku besar.
