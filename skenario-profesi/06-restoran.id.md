# 06. Manajer restoran, pelayan, dan kepala dapur

**Yang dikejar:** pesanan benar sampai dapur, tamu tidak menunggu lama, biaya bahan terkendali.

**Bekal:** berkas 03 (resep) dan 05 (kasir, karena bayar lewat terminal POS).

## T1. Menyiapkan ruang dan dapur

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `restaurant/config` | Atur aturan bayar dan penyajian | Menentukan alur di bawah |
| `restaurant/floors`, `restaurant/areas`, `restaurant/tables`, `restaurant/floor-plan` | Lantai 1, teras, 5 meja | Denah menampilkan status |
| `restaurant/tables/print-qr` | Cetak QR meja | Tamu bisa memesan sendiri |
| `restaurant/kitchen-stations`, `restaurant/menu` | Stasiun Bar dan Dapur; hubungkan menu | Tiap stasiun hanya melihat tiketnya |

## T2. Melayani tamu

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `restaurant/bookings` | Reservasi 4 orang | Meja terpesan pada jam itu |
| `restaurant/orders`, `restaurant/order-items` | Pesan, tambah, lalu pesan mandiri lewat QR | Pesanan mandiri menunggu konfirmasi |
| `restaurant/kds` | Dapur memasak lalu menandai siap | Status hidangan berubah di meja |
| `restaurant/orders` | Pecah tagihan, bayar di POS | Total pecahan sama; meja kosong lagi |

## T3. Bahan dan biaya

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `restaurant/ingredient-stocks` | Catat susu terbuang | Stok turun dengan alasan |
| `restaurant/ingredient-forecast-configs`, `restaurant/ingredient-forecasts` | Lihat sisa porsi | Turun seiring penjualan |
| `restaurant/ingredient-variances`, `reports/food-cost` | Bandingkan pemakaian teoretis dan nyata | Bahan terbuang menjelaskan selisih |

## T4. Pesan antar

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `restaurant/food-connections`, `restaurant/food-menus` | Satu platform, petakan semua menu | Menu dengan harga platform |
| `restaurant/food-orders` | Ketik pesanan manual | Stok dan penjualan tercatat |
| `restaurant/food-settlements` | Catat uang yang dibayar platform | Potongan dan margin terlihat |

## T5. Menilai kinerja

Buka `dashboard/restaurant`, `reports/restaurant-sales-by-menu`, `reports/table-turnover`, `reports/kitchen-prep-time`, `reports/reservation-no-show`, `reports/restaurant-tax`.

## Coba salah

1. Dua pesanan terbuka pada satu meja. **Harus** ditolak.
2. Reservasi melebihi kapasitas atau bentrok. **Harus** ditolak.
3. Catat bahan terbuang melebihi stok. **Harus** ditolak.
4. Catat penjualan pesan antar dengan menu belum dipetakan. **Harus** ditolak.

## Lulus kalau

Satu porsi terjual mengurangi bahan sesuai resep, dan `reports/food-cost` bisa kamu hitung ulang.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Jadwal giliran pelayan yang terhubung ke area meja.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [RS-01 Dari duduk sampai bayar](kasus-uji/restoran/RS-01-meja-sampai-bayar.id.md)
- [RS-02 Satu porsi, berapa modalnya](kasus-uji/restoran/RS-02-resep-dan-biaya-bahan.id.md)
- [RS-03 Tamu memesan lewat QR](kasus-uji/restoran/RS-03-pesanan-mandiri-qr.id.md)
- [RS-04 Pesanan platform dan pencairannya](kasus-uji/restoran/RS-04-pesan-antar.id.md)
