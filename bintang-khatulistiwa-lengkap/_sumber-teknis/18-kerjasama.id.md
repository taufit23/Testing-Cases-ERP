# Bab 18. Teguh dan mitra bagi hasil

## Cerita
Seorang rekan menanam modal untuk dapur kedua dan minta 30% laba.

## Target
- [ ] Perjanjian jelas dan hitungan terbuka.

## Langkah
### 1. Jenis, tarif, pengaturan
- **Kerjakan:** `partnerships/config`, `partnerships/types`, `partnerships/rate-cards`.
### 2. Usulan sampai perjanjian
- **Kerjakan:** `partnerships/proposals`, `partnerships/agreements`, `partnerships/work-requests`.
- **Harus:** jenis yang butuh penerimaan tertulis tidak bisa aktif tanpanya.
### 3. Penyelesaian
- **Kerjakan:** `partnerships/settlements`, `partnerships/dashboard`. Laba 10.000.000, bagian 3.000.000.
- **Harus:** berjurnal; ditolak bila pemetaan akun belum lengkap (**BARU**). [KL-03](../skenario-profesi/kasus-uji/kolaborasi/KL-03-kerjasama-bagi-hasil.id.md)
### 4. Terlambat bayar
- **Kerjakan:** lewati jatuh tempo.
- **Harus:** ditandai atau ditangguhkan sesuai aturan, dengan tenggang yang dicatat.

## Coba salah
| Coba | Harus |
| --- | --- |
| Porsi total lebih dari 100% | ditolak |
| Hitung periode sama dua kali | ditolak |
| Mitra membuka milik mitra lain | ditolak |

## Sapu halaman
`dashboard/partnerships`, `reports/partnership-settlements`.

## Bukti selesai
Mitra bisa menghitung ulang bagiannya sendiri.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Pemetaan jurnal kerjasama (`partnerships/config`) bawaan **kosong**; isi dulu atau penyelesaian ditolak (itu perilaku yang diuji). Isi: beban bagi hasil (5399 Beban Usaha Lainnya) dan utang bagi hasil (2228 Liabilitas Jangka Pendek Lainnya).

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 1 Jenis dan tarif | Jenis "Bagi hasil usaha"; tarif porsi mitra 30%; wajib penerimaan tertulis | |
| 2 Usulan sampai perjanjian | Mitra "Ibu Wati" (kontak baru), modal 50.000.000 untuk Dapur 2; usulan disetujui; perjanjian aktif **hanya setelah** penerimaan tertulis diunggah | |
| 3 Penyelesaian | Periode bulan ini laba dapur 10.000.000 | Bagian mitra 30% x 10.000.000 = **3.000.000**; bagian kita 7.000.000 |
| 4 Terlambat | Jatuh tempo bayar 14 hari, tenggang 3 hari; lewati 20 hari | Ditandai terlambat setelah hari ke-17; tenggang tercatat |

Jurnal penyelesaian: Dr 5399 Beban bagi hasil 3.000.000 / Cr 2228 Utang bagi hasil 3.000.000; pembayaran Dr 2228 / Cr bank 1103 3.000.000.

### Cek silang
`reports/partnership-settlements` bagian mitra 3.000.000; mitra dapat menghitung ulang: 30% x 10.000.000. Periode yang sama dihitung dua kali ditolak.
