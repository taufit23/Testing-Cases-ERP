# JL-04 Terima pembayaran sebagian lalu lunas

**Peran:** keuangan · **Sumbu:** akurasi, ketahanan · **Teknik:** batas

## Cerita
Pelanggan mentransfer 2.000.000 dulu, sisanya minggu depan.

## Kenapa ini ada
Piutang harus berkurang tepat sebesar uang yang masuk, bukan dianggap lunas atau diabaikan.

## Sebelum mulai
Faktur 4.440.000 dari JL-03.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `sales/sales-payment-bills`: terima 2.000.000 | Harus: sisa 2.440.000 |
| 2 | Cek status faktur | Harus: dibayar sebagian |
| 3 | Coba terima 2.440.001 | Harus: ditolak |
| 4 | Terima 2.440.000 | Harus: lunas, hilang dari umur piutang |
| 5 | Coba ubah pembayaran yang sudah diterima | Harus: ditolak |

## Cocokkan angka
Dua jurnal: debit bank, kredit piutang. Total 4.440.000. Saldo piutang faktur ini nol.

## Kalau tidak ideal
- Pelanggan terlanjur mentransfer 5.000.000: **Idealnya** kelebihan 560.000 dicatat sebagai uang muka yang bisa dipakai faktur berikutnya. Lihat temuan uang muka pelanggan di analisis kekurangan.
- Satu transfer untuk tiga faktur: **Idealnya** bisa dialokasikan sekali.
- Bukti bayar wajib menurut pengaturan: **Harus** ditolak tanpa lampiran.
- Dobel klik simpan: **Harus** tidak tercatat dua kali.

## Lulus kalau
Uang masuk di rekening sama dengan pengurangan piutang.
