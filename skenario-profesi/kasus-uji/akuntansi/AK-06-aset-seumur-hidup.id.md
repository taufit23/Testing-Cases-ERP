# AK-06 Aset dari beli sampai dijual

**Peran:** akuntan · **Sumbu:** akurasi, integrasi · **Teknik:** alur

## Data
Kulkas 12.000.000, umur 4 tahun, garis lurus, nilai sisa 0. Dijual setelah 12 bulan seharga 8.000.000.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Daftarkan, pilih akun lawan | jurnal perolehan |
| 2 | Penyusutan bulanan | 250.000 |
| 3 | Jalankan bulan sama dua kali | ditolak |
| 4 | Setelah 12 kali | nilai buku 9.000.000 |
| 5 | Lepas, jual 8.000.000 | rugi 1.000.000 |
| 6 | Penyusutan bulan berikutnya | aset ini tidak ikut |

## Kalau tidak ideal
- Aset dibeli lewat faktur pembelian **dan** didaftarkan dengan jurnal perolehan: periksa apakah nilainya tercatat dua kali. Sambungan otomatis tidak ditemukan.
- Ubah umur setelah disusutkan: harus lewat Ubah Estimasi.
- Pindah cabang atau pemegang aset: catat caranya.

## Lulus kalau
Setelah dilepas, saldo aset dan akumulasi penyusutannya nol.
