# KT-04 Setahun kemudian

**Peran:** semua · **Sumbu:** ketahanan · **Teknik:** non-fungsional

Pada data uji besar (misal 20.000 produk, 100.000 transaksi) ukur waktu:

| Halaman | Wajar |
| --- | --- |
| Daftar transaksi halaman pertama | di bawah 3 detik |
| Pencarian produk di kasir | di bawah 1 detik |
| Neraca setahun | di bawah 15 detik |
| Ekspor 50.000 baris | selesai atau lewat antrean |
| Hitung gaji 500 karyawan | selesai tanpa kehabisan waktu |

Angka di atas usulan, sepakati sendiri. Jangan memuat data uji ke database produksi.
