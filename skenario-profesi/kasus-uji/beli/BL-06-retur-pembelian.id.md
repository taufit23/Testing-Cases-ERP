# BL-06 Mengembalikan barang ke pemasok

**Peran:** gudang, pembelian · **Sumbu:** akurasi · **Teknik:** perpindahan status

## Sebelum mulai
Sudah terima 175 dan difakturkan.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `purchasing/purchase-returns`: 3 dus | Harus: stok -3 |
| 2 | Retur 200 | Harus: ditolak |
| 3 | Cek utang | Idealnya: berkurang 3 x 29.000 x 1,11 = 96.570 |
| 4 | Cek PPN masukan | Idealnya: berkurang 9.570 |
| 5 | Kalau sudah dibayar lunas | Idealnya: tercatat sebagai kredit di pemasok, bisa dipakai faktur berikutnya |

## Kalau tidak ideal
- Barang sudah terjual semua: retur **Harus** ditolak karena stok tidak ada.
- Pemasok mengganti barang, bukan uang: catat bagaimana penerimaan penggantinya dibuat.

## Lulus kalau
Stok, utang, dan pajak terbalik bersama.
