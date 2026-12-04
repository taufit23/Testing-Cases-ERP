# Bab 18. Tono dan mitra bagi hasil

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
