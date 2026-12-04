# SK-07 Menjual yang lebih dulu kedaluwarsa

**Peran:** gudang, apotek · **Sumbu:** logika · **Teknik:** nilai batas

## Sebelum mulai
Lot A kedaluwarsa besok, lot B bulan depan, lot C kemarin.

| # | Lakukan | Harus / Idealnya |
| --- | --- | --- |
| 1 | `reports/expiring-stock` | Harus: A dan C muncul |
| 2 | Jual 1 | Idealnya: A diambil dulu |
| 3 | Pilih lot C | Idealnya: ditolak atau diperingatkan |
| 4 | Alokasi lot tidak sama dengan jumlah kirim | Harus: ditolak |
| 5 | `reports/lot-trace` lot A | Harus: menunjukkan semua dokumen keluar |

## Kalau tidak ideal
- Penarikan produk lot B: bisakah kamu mendapat daftar pelanggan penerimanya dalam 5 menit?
- Retur pelanggan: kembali ke lot asalnya, bukan lot baru.

## Lulus kalau
Untuk satu lot, kamu tahu dari mana datangnya dan ke mana perginya.
