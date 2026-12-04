# SK-05 Menghitung stok saat toko tetap buka

**Peran:** gudang · **Sumbu:** ketahanan · **Teknik:** tebak salah

## Cerita
Opname dimulai jam 9, kasir menjual pada jam 10, hasil dimasukkan jam 11.

| # | Lakukan | Catat |
| --- | --- | --- |
| 1 | Buka opname, stok sistem 100 | |
| 2 | Jual 10 lewat POS | diizinkan atau diblokir? |
| 3 | Isi hasil hitung 90 (rak memang 90) | idealnya selisih nol, bukan -10 |
| 4 | Selesaikan | stok akhir harus 90 |

## Kalau tidak ideal
- Opname kedua di gudang yang sama: harus ditolak.
- Barang belum dihitung: harus diminta memilih.
- Barang berlot atau berseri: hitung per lot.

**Idealnya** juga ada hitung bergilir (cycle count) terjadwal per kelompok barang.

## Lulus kalau
Stok akhir sama dengan isi rak walaupun ada penjualan di tengah.
