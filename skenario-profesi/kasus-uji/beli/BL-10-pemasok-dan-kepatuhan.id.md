# BL-10 Data pemasok bisa dipercaya

**Peran:** pembelian, keuangan · **Sumbu:** ketahanan, peran · **Teknik:** tebak salah

## Kenapa ini ada
Pemasok fiktif dan rekening palsu adalah jalur kecurangan paling sering.

| # | Coba | Idealnya |
| --- | --- | --- |
| 1 | Dua pemasok dengan NPWP sama | diperingatkan |
| 2 | Nama mirip ("CV Sumber Air", "CV. Sumber Air ") | diperingatkan |
| 3 | Dokumen izin kedaluwarsa, buat pesanan | diperingatkan (`client-master/supplier-compliance`) |
| 4 | Satu orang membuat pemasok, memesan, menerima, dan membayar | bisa dicegah lewat peran |
| 5 | Ubah rekening pemasok | tercatat di `client-master/branch-logs` dengan nilai lama |

## Lulus kalau
Kamu bisa menyusun peran sehingga satu orang tidak bisa menyelesaikan seluruh rantai sendirian.
