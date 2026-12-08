# Bab 15. Qonita mengerjakan proyek pemasangan

## Target
- Setiap jam ditagih tepat sekali.
- Margin proyek diketahui.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Pengaturan**<br>**Proyek dan tugas > Konfigurasi**, **Proyek dan tugas > Peran**, **Proyek dan tugas > Jenis tugas**, **Proyek dan tugas > Alur kerja**, **Proyek dan tugas > Kolom Kustom**, **Proyek dan tugas > Label** (templat dan dua bahasa, **BARU**), **Proyek dan tugas > Kartu Tarif**, **Proyek dan tugas > Kebijakan SLA**, **Proyek dan tugas > Template**, **Proyek dan tugas > Aturan Otomasi**, **Proyek dan tugas > Webhook**, **Proyek dan tugas > Koneksi SCM**. | - |
| 2 | **Rencana**<br>**Proyek dan tugas > Proyek**, **Proyek dan tugas > Tugas**, **Proyek dan tugas > Papan**, **Proyek dan tugas > Linimasa**, **Proyek dan tugas > Kalender**, **Proyek dan tugas > Rilis**, **Proyek dan tugas > Alokasi**, **Proyek dan tugas > Beban kerja**. | - |
| 3 | **Kerja dan waktu**<br>**Proyek > Tugas Saya**, **Proyek dan tugas > Catatan waktu**, **Proyek > Catatan Waktu > Mingguan**; ajukan dan setujui. | - |
| 4 | **Tagih**<br>jam minimum per entri, lembur, markup per kategori, tagih ulang biaya, tambahan anggaran, jurnal pekerjaan dalam proses, persetujuan klien lewat portal proyek.<br>Data: 10 jam x 200.000 = 2.000.000; biaya 1.000.000 + markup 10% = 1.100.000. | total 3.100.000 sebelum pajak; jam yang sudah ditagih tidak bisa ditagih lagi. |
| 5 | **Peringatan dan jurnal**<br>lampaui anggaran jam; **Proyek dan tugas > Jurnal yang Ditahan**. | peringatan muncul. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Ketergantungan berputar | ditolak |
| Ubah waktu yang sudah disetujui | ditolak |
| Faktur proyek mata uang asing | ditolak bila belum didukung |
| Hapus status atau orang yang dipakai | ditolak |

## Cek laporan dan dasbor
**Proyek > Dasbor**, **Proyek dan tugas > Laporan**, **Dasbor > Proyek**, **Laporan > Kemajuan Proyek**, **Laporan > Umur Penagihan Proyek**, **Laporan > Beban Kerja Tugas**.

## Bukti akhir
Margin = tagihan - biaya, dan cocok dengan buku besar.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (**Proyek dan tugas > Konfigurasi** dan pemetaan jurnal): 1121 Piutang Usaha, pendapatan jasa (4001 Penjualan atau akun jasa yang dipetakan), 2190 Utang Pajak (PPN Keluaran), pekerjaan dalam proses bila dinyalakan. **Periksa pemetaan dulu.**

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
Tagihan jasa dan biaya 3.100.000 - biaya internal jam 1.000.000 - biaya material 1.000.000 = **1.100.000** (35,5% dari 3.100.000). Angka ini harus sama dengan **Laporan > Kemajuan Proyek** dan dengan selisih akun pendapatan dan beban proyek di buku besar. Jam yang sudah masuk faktur tidak bisa ditagih lagi (tombol tagih ulang menolak).
