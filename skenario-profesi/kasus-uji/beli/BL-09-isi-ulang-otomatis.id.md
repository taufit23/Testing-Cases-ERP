# BL-09 Stok menipis memicu pembelian

**Peran:** gudang, pembelian · **Sumbu:** integrasi, fleksibilitas · **Teknik:** nilai batas

## Sebelum mulai
`purchasing/reorder-rules`: titik pesan 50, isi sampai 200.

| Stok | Pesanan berjalan | Saran yang diharapkan |
| --- | --- | --- |
| 51 | 0 | tidak ada |
| 50 | 0 | ada (catat bila tidak) |
| 20 | 0 | 180 |
| 20 | 180 | tidak ada |

Coba tiap cara tindak: saran saja, draf permintaan, draf pesanan, RFQ, transfer antar gudang.

## Kalau tidak ideal
- Dua aturan untuk cakupan yang sama: **Harus** ditolak.
- Barang tanpa pemasok pilihan: **Harus** memberi tahu, bukan membuat dokumen kosong.
- Aturan dijalankan dua kali sehari: tidak boleh menumpuk draf.

## Lulus kalau
Tidak ada pembelian ganda dan tidak ada barang habis tanpa saran.
