# JL-01 Penawaran menjadi pesanan, sekali saja

**Peran:** admin penjualan · **Sumbu:** logika, integrasi · **Teknik:** perpindahan status

## Cerita
Toko Berkah bertanya harga 100 dus air mineral. Mereka setuju dua hari kemudian.

## Kenapa ini ada
Penawaran adalah janji harga dengan masa berlaku. Tanpanya, sales dan pelanggan bisa berbeda ingatan soal harga. Setelah diterima, ia menjadi dasar pesanan sehingga tidak ada yang mengetik ulang.

## Sebelum mulai
Pelanggan "Toko Berkah"; SKU air mineral harga 40.000 per dus; pajak 11%.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `sales/quotations`: 100 dus, berlaku 7 hari | Harus: subtotal 4.000.000, pajak 440.000, total 4.440.000 |
| 2 | Cek stok sebelum dan sesudah | Harus: tidak berubah |
| 3 | Cek `accounting/general-ledger` | Harus: tidak ada jurnal |
| 4 | Tandai diterima, ubah jadi pesanan | Harus: baris, harga, dan pajak sama persis |
| 5 | Ubah lagi penawaran yang sama menjadi pesanan | Harus: ditolak |

## Kalau tidak ideal
- Penawaran berlaku kemarin lalu dikonversi: **Harus** ditolak.
- Konversi sebelum diterima: **Harus** ditolak.
- Baris tanpa harga atau SKU dobel: **Harus** ditolak.
- Dobel klik tombol konversi, atau dua tab menekan bersamaan: **Idealnya** hanya satu pesanan.
- Harga daftar berubah setelah penawaran terbit: **Idealnya** pesanan tetap memakai harga penawaran.

## Lulus kalau
Ada tepat satu pesanan 4.440.000 yang bisa ditelusuri balik ke penawarannya.
