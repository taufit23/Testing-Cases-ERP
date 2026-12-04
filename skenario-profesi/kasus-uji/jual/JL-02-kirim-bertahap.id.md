# JL-02 Kirim bertahap dari satu pesanan

**Peran:** admin penjualan, gudang · **Sumbu:** integrasi, akurasi · **Teknik:** alur, batas

## Cerita
Pesanan 100 dus, truk hanya muat 60.

## Kenapa ini ada
Barang keluar tidak selalu sekaligus. Sisa yang belum dikirim adalah utang janji ke pelanggan dan harus terlihat.

## Sebelum mulai
Pesanan dari JL-01; stok 150 dus; harga pokok 30.000.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `sales/sales-deliveries`: kirim 60, setujui | Harus: stok 90 |
| 2 | Lihat status pesanan | Harus: terkirim sebagian |
| 3 | `reports/open-sales-orders` | Harus: sisa 40 muncul |
| 4 | Coba kirim 41 | Harus: ditolak |
| 5 | Kirim 40 | Harus: stok 50, pesanan tuntas terkirim |
| 6 | `reports/stock-card` | Harus: dua keluaran, 60 dan 40 |

## Cocokkan angka
Harga pokok keluar: 100 x 30.000 = 3.000.000. Pola jurnal: debit harga pokok, kredit persediaan. Pendapatan belum diakui sebelum ada faktur.

## Kalau tidak ideal
- Stok tinggal 30 saat menyetujui kiriman 40: **Harus** ditolak.
- Pelanggan membatalkan sisa 40: **Idealnya** pesanan bisa ditutup sebagian tanpa mengubah yang terkirim (ERPNext menyebutnya "Closed"). Catat apakah ada tombolnya.
- Dua petugas membuat kiriman 40 pada waktu sama: **Harus** tidak melebihi sisa.

## Lulus kalau
Pesan 100 = kirim 100, stok turun tepat 100, harga pokok 3.000.000.
