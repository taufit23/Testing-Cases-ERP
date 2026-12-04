# Bab 11. Kiki dan Lala di dapur

## Cerita
Jam makan siang. Tamu memesan dari meja, dari QR, dan dari aplikasi pesan antar sekaligus.

## Target
- [ ] Tidak ada pesanan hilang atau dobel.
- [ ] Bahan berkurang sesuai resep.
- [ ] Uang platform pesan antar cocok.

## Langkah

### 1. Denah dan dapur
- **Kerjakan:** `restaurant/config`, `restaurant/floors`, `restaurant/areas`, `restaurant/tables`, `restaurant/floor-plan`, `restaurant/kitchen-stations`, `restaurant/menu`, `restaurant/food-menus`, `restaurant/tables/print-qr`.
- **Harus:** kartu QR berukuran tetap 5 x 10 cm.

### 2. Reservasi
- **Kerjakan:** `restaurant/bookings`; satu tamu tidak datang.
- **Harus:** penandaan tidak hadir benar (perbaikan **BARU**).

### 3. Pesanan di terminal
- **Kerjakan:** dari terminal POS (satu pintu, **BARU**): buka meja, 4 menu dengan pilihan topping; `restaurant/orders`, `restaurant/order-items`.
- **Harus:** meja terpakai tidak bisa dipilih lagi.

### 4. Pesan sendiri lewat QR
- **Kerjakan:** pindai dari ponsel.
- **Harus:** menunggu konfirmasi pelayan dari terminal. [RS-03](../skenario-profesi/kasus-uji/restoran/RS-03-pesanan-mandiri-qr.id.md)

### 5. Dapur
- **Kerjakan:** `restaurant/kds`; tiket tercetak per stasiun (**BARU**); tandai siap lalu antar.
- **Harus:** layar dapur, denah, dan kasir berubah seketika (**BARU**); dua kali "Selesai" tidak mengantar dobel.

### 6. Pindah, pecah, bayar
- **Harus:** meja yang sudah dilayani bisa dibayar. [RS-01](../skenario-profesi/kasus-uji/restoran/RS-01-meja-sampai-bayar.id.md)

### 7. Pesan antar (**BARU**)
- **Kerjakan:** `restaurant/food-connections`, `restaurant/food-orders`, `restaurant/food-settlements`.
- **Harus:** komisi dan pencairan cocok; pesanan sama tidak masuk dua kali. [RS-04](../skenario-profesi/kasus-uji/restoran/RS-04-pesan-antar.id.md)

### 8. Bahan dan perkiraan (**BARU**)
- **Kerjakan:** `restaurant/ingredient-stocks`, `restaurant/ingredient-forecast-configs`, `restaurant/ingredient-forecasts`, `restaurant/ingredient-variances`.
- **Harus:** sisa porsi dan perkiraan waktu habis masuk akal, termasuk pesanan meja yang belum dibayar. [RS-02](../skenario-profesi/kasus-uji/restoran/RS-02-resep-dan-biaya-bahan.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Staf membuka pesanan dari halaman lama | diarahkan ke terminal |
| Hitung biaya resep dengan barang klien lain | ditolak (perbaikan keamanan **BARU**) |
| Bahan habis saat blokir aktif | menu tidak bisa dipesan |
| Menu beresep dengan stok hidangan nol | tetap bisa dijual |

## Sapu halaman
`dashboard/restaurant`, `reports/restaurant-sales-by-menu`, `reports/restaurant-tax`, `reports/food-cost`, `reports/kitchen-prep-time`, `reports/table-turnover`, `reports/reservation-no-show`.

## Bukti selesai
Penjualan menu x takaran = bahan keluar, selisihnya terjelaskan.
