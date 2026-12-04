# SK-03 Mengambil lebih dari yang ada, dari semua pintu

**Peran:** semua · **Sumbu:** ketahanan, integrasi · **Teknik:** tebak salah

## Kenapa ini ada
Stok bisa keluar dari banyak pintu. Satu pintu yang lupa memeriksa sudah cukup merusak angka.

## Sebelum mulai
SKU dengan stok tepat 5.

| Pintu | Coba ambil 6 |
| --- | --- |
| Kasir POS | harus ditolak |
| Pengiriman penjualan | harus ditolak |
| Transfer gudang | harus ditolak |
| Penyesuaian keluar | harus ditolak |
| Retur pembelian | harus ditolak |
| Bahan produksi | harus ditolak |
| Pesanan restoran | sesuai saklar blokir stok kurang |
| Pengeluaran urusan umum / tambang | harus ditolak |

Lalu: dua perangkat mengambil 5 yang sama **bersamaan** (POS dan pengiriman). Harus hanya satu yang berhasil.

## Lulus kalau
`reports/stock-integrity` tidak menunjukkan satu pun stok negatif.
