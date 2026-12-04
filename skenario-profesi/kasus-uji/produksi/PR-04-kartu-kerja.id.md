# PR-04 Waktu kerja di lantai produksi

**Peran:** operator, supervisor · **Sumbu:** peran · **Teknik:** perpindahan status

| Coba | Harus |
| --- | --- |
| Mulai, jeda, lanjut, selesai | waktu jeda tidak dihitung |
| Operator memulai kartu kedua | ditolak |
| Operasi 2 sebelum operasi 1 selesai | sesuai pengaturan urutan |
| Hasil melebihi toleransi | ditolak |
| Lupa menghentikan semalaman | bisa dikoreksi dengan jejak |
| Tablet mati di tengah | kartu tetap berjalan dengan waktu mulai benar |

## Lulus kalau
`reports/job-card-productivity` cocok dengan jam yang kamu catat.
