# HR-04 Satu slip dihitung tangan

**Peran:** penggajian · **Sumbu:** akurasi · **Teknik:** alur

## Data
Gaji pokok 6.000.000; tunjangan makan 500.000; cicilan pinjaman 300.000; klaim 150.000; komisi 40.000; status TK/0.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Proses periode | slip memuat semua komponen di atas |
| 2 | Cek dasar BPJS dan tarif dari `hrm/bpjs-settings` | hitung tangan sama |
| 3 | Cek PPh 21 dari `hrm/payroll-tax-reference` | kategori TER sesuai status |
| 4 | Bersih | pendapatan - potongan |
| 5 | Jurnal | beban = bersih + semua utang potongan + porsi perusahaan |
| 6 | Absen setelah proses | terkunci |

## Kalau tidak ideal
- Masuk tanggal 15: prorata bagaimana?
- Resign tanggal 10: dibayar sampai kapan?
- Potongan lebih besar dari gaji: bersih tidak boleh negatif tanpa peringatan.

## Lulus kalau
Selisih hitungan tangan nol rupiah, atau kamu tahu aturan pembulatannya.
