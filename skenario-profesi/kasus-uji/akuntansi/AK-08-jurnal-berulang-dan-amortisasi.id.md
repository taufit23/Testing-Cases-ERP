# AK-08 Sewa dibayar setahun di muka

**Peran:** akuntan · **Sumbu:** logika · **Teknik:** nilai batas

## Data
12.000.001 untuk 12 bulan (sengaja tidak habis dibagi).

| # | Periksa | Harus |
| --- | --- | --- |
| 1 | Tiap bulan | sekitar 1.000.000 |
| 2 | Total 12 kali | tepat 12.000.001 |
| 3 | Sisa pembulatan | di salah satu bulan, tidak hilang |
| 4 | Jadwal melewati periode terkunci | ditolak |
| 5 | Ubah jadwal setelah 3 kejadian | ditolak |
| 6 | Hapus templat yang sudah membuat jurnal | ditolak |
| 7 | Posting otomatis (bawaan) | mati, hasilnya draf |

## Lulus kalau
Akun dibayar di muka nol setelah bulan ke-12.
