# Bab 15. Qonita mengerjakan proyek pemasangan

Akun: Qonita (manajer proyek, **qonita@bintang.test**; beri peran Proyek), Okta (teknisi), Galuh (anggota), dua staf lain (pakai Bayu dan Edo). Sandi **Bintang#2026**. Cabang **Lapangan** atau Pusat.

## Target
- Setiap jam ditagih tepat sekali.
- Margin proyek diketahui.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Proyek dan tugas > Konfigurasi**, **Proyek dan tugas > Peran**, **Kartu Tarif** | Pemetaan jurnal: Piutang **1121**, Pendapatan jasa **4001**, PPN Keluaran **2190** (periksa dan catat bila beda). Peran: **Teknisi**, **Penyelia**. Kartu tarif: Teknisi tarif tagih **200.000 per jam**, tarif biaya internal **100.000 per jam**; jam minimum per entri **0,5 jam**; markup biaya **10%**. Tab **Aturan Proyek**: proyek aktif butuh manajer dan anggota **nyala**; tugas selesai bila semua sub-tugas selesai **nyala**; catatan waktu untuk tanggal mendatang **mati**; persetujuan catatan waktu per minggu **nyala**; tagih biaya proyek ke klien **nyala**; tutup proyek butuh persetujuan **nyala**; selesaikan proyek dengan tugas terbuka **ditolak**. | Tersimpan. |
| 2 | **Proyek dan tugas > Jenis Tugas**, **Alur Kerja**, **Label**, **Kebijakan SLA**, **Template** | Jenis tugas **Pemasangan**. Alur kerja **Baru → Dikerjakan → Selesai**. Label **Mendesak** (id) / **Urgent** (en). SLA **Respons 4 jam**. Templat proyek **Instalasi Standar**. (Kolom Kustom, Aturan Otomasi, Webhook, Koneksi SCM: buka layarnya, tambah satu contoh bila mau, tidak wajib.) | Tersimpan; label tampil dua bahasa. |
| 3 | **Proyek dan tugas > Proyek**, **Tugas**, **Alokasi** | Proyek **Pemasangan Instalasi Toko Makmur**: klien **Toko Makmur**, durasi **2 bulan**, anggaran **60 jam**. Anggota: **Okta, Galuh, Bayu, Edo**. Tugas **A** (**4 jam**), tugas **B** (**6 jam**) dengan **B bergantung pada A**. Alokasikan Okta ke kedua tugas. Lihat **Papan**, **Linimasa**, **Kalender**, **Rilis**, **Beban Kerja**. | Tugas B baru bisa dimulai setelah A selesai; papan dan linimasa tampil. |
| 4 | **Proyek > Tugas Saya**, **Catatan Waktu**, **Catatan Waktu > Mingguan** (Okta, lalu Qonita) | Okta mencatat **4 jam di tugas A** dan **6 jam di tugas B**, ajukan; Qonita (penyelia) **menyetujui**. Hasil: catatan waktu berstatus **Disetujui** hanya setelah Qonita menyetujui; total jam Okta 10. | Total **10 jam**. |
| 5 | **Proyek dan tugas > Faktur Proyek** (tagih) | Tagih jam: **10 × 200.000 = 2.000.000**. Tagih ulang biaya material **1.000.000 + markup 10% = 1.100.000**. Kirim ke klien lewat portal proyek untuk persetujuan. PPN 11%. | Subtotal **3.100.000**; PPN **341.000**; total **3.441.000**. Jam yang sudah ditagih tidak bisa ditagih lagi (tombol tagih ulang menolak). |
| 6 | **Proyek dan tugas > Catatan Waktu**, **Jurnal yang Ditahan** | Catat **52 jam** tambahan (total 62 jam). Lihat Jurnal yang Ditahan. Catat 52 jam pada tugas yang sama atas nama Okta; Jurnal yang Ditahan menampilkan biaya proyek yang menunggu persetujuan sebelum diposting. | Peringatan **melewati anggaran 60 jam** muncul. |

### Jurnal
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Faktur proyek | 1121: 3.441.000 | Pendapatan jasa 3.100.000; 2190: 341.000 |
| Biaya jam internal (bila jurnal pekerjaan dalam proses menyala) | Pekerjaan dalam proses atau beban: 10 × 100.000 = 1.000.000 | Alokasi beban gaji: 1.000.000 |

### Margin
Tagihan jasa dan biaya **3.100.000** − biaya internal jam **1.000.000** − biaya material **1.000.000** = **1.100.000** (35,5% dari 3.100.000). Harus sama dengan **Laporan > Kemajuan Proyek** dan dengan selisih akun pendapatan dan beban proyek di buku besar.

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Buat ketergantungan berputar (A butuh B, B butuh A) | Ditolak |
| Ubah catatan waktu yang sudah disetujui | Ditolak |
| Faktur proyek berkurs asing (USD) | Ditolak bila belum didukung |
| Hapus status alur kerja atau anggota yang sedang dipakai | Ditolak |

## Periksa laporan dan dasbor
**Proyek > Dasbor**, **Proyek dan tugas > Laporan**, **Dasbor > Proyek**, **Laporan > Kemajuan Proyek**, **Umur Penagihan Proyek**, **Beban Kerja Tugas**.

## Bukti akhir
Margin proyek **1.100.000** = tagihan − biaya, dan cocok dengan buku besar.
