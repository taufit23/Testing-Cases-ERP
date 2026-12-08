# Bab 15. Qonita mengerjakan proyek pemasangan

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

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`projects/config` dan pemetaan jurnal): 1121 Piutang Usaha, pendapatan jasa (4001 Penjualan atau akun jasa yang dipetakan), 2190 Utang Pajak (PPN Keluaran), pekerjaan dalam proses bila dinyalakan. **Periksa pemetaan dulu.**

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 1 Pengaturan | Peran: Teknisi, Penyelia. Rate card (tarif tagih) Teknisi **200.000 per jam**; tarif biaya internal Teknisi **100.000 per jam**; jam minimum per entri 0,5 jam; markup biaya 10% | |
| 2 Rencana | Proyek "Pemasangan Instalasi Toko Makmur", klien Toko Makmur, 2 bulan, 4 anggota (Okta, Galuh, dua staf), anggaran 60 jam, tugas A (4 jam) dan B (6 jam) dengan B bergantung pada A | |
| 3 Waktu | Okta mencatat 4 jam di A dan 6 jam di B, diajukan lalu disetujui Penyelia | Total 10 jam |
| 4 Tagih | Jam: 10 x 200.000 = 2.000.000. Biaya material yang ditagih ulang 1.000.000 + markup 10% = 1.100.000 | Subtotal **3.100.000**; PPN 11% = 341.000; total **3.441.000** |
| 5 Peringatan | Catat 52 jam lagi sehingga total 62 jam melewati anggaran 60 | Peringatan melewati anggaran jam muncul |

### Jurnal yang harus terbentuk
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Faktur proyek | 1121: 3.441.000 | Pendapatan jasa: 3.100.000; 2190: 341.000 |
| Biaya jam internal (bila jurnal pekerjaan dalam proses dinyalakan) | Pekerjaan dalam proses atau beban: 10 x 100.000 = 1.000.000 | Beban gaji dialokasikan atau akun alokasi: 1.000.000 |

### Margin
Tagihan jasa dan biaya 3.100.000 - biaya internal jam 1.000.000 - biaya material 1.000.000 = **1.100.000** (35,5% dari 3.100.000). Angka ini harus sama dengan `reports/project-progress` dan dengan selisih akun pendapatan dan beban proyek di buku besar. Jam yang sudah masuk faktur tidak bisa ditagih lagi (tombol tagih ulang menolak).
