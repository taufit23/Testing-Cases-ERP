# JL-08 Harga yang benar untuk pelanggan yang benar

**Peran:** supervisor penjualan · **Sumbu:** fleksibilitas · **Teknik:** tabel keputusan

## Cerita
Grosir dapat 38.000, eceran 40.000, member diskon tambahan.

## Kenapa ini ada
Harga salah berarti rugi diam-diam atau pelanggan kecewa. Aplikasi harus memilih harga tanpa bergantung ingatan sales.

| Pelanggan | Jumlah | Promo aktif | Harga yang diharapkan |
| --- | --- | --- | --- |
| Eceran | 1 | tidak | 40.000 |
| Grosir | 1 | tidak | 38.000 |
| Grosir | 100 | beli 10 gratis 1 | catat: apakah promo ikut di penjualan atau hanya POS |
| Eceran | 1 | diskon kode | sesuai aturan penggabungan |

Atur di `client-master/price-lists` dan `client-master/promotions`.

## Kalau tidak ideal
- Dua harga aktif untuk satu barang di satu daftar: **Harus** ditolak.
- Harga aktif nol: **Harus** ditolak.
- Daftar harga kedaluwarsa kemarin: catat harga yang terpakai.
- Sales mengubah harga manual: **Idealnya** butuh izin khusus dan tercatat.

## Lulus kalau
Setiap baris tabel menghasilkan harga yang bisa kamu jelaskan sumbernya.
