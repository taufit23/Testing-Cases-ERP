# BL-02 Membandingkan tiga pemasok

**Peran:** staf pembelian · **Sumbu:** logika · **Teknik:** alur

## Kenapa ini ada
Tanpa pembanding, harga ditentukan kebiasaan atau kedekatan.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `purchasing/rfq-batches` ke 3 pemasok | Harus: ditolak bila kurang dari jumlah minimum |
| 2 | Isi harga 30.000, 29.000, dan "tidak tersedia" | Harus: tiap barang berharga atau ditandai |
| 3 | Bandingkan, pilih 29.000 | Harus: satu barang satu pemenang |
| 4 | Pilih yang lebih mahal | Idealnya: wajib alasan |
| 5 | Buat pesanan | Harus: harga terkunci 29.000 |

## Kalau tidak ideal
- Jawaban masuk setelah batas waktu: catat apakah diterima.
- Ongkir pemasok termurah lebih mahal: **Idealnya** perbandingan memperhitungkan total biaya.
- Buka batch kedua untuk permintaan yang sama: **Harus** ditolak.

## Lulus kalau
Alasan memilih pemenang bisa dibaca orang lain tiga bulan kemudian.
