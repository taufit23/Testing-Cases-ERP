# Bab 11. Kania dan Laras di dapur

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

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`restaurant/config` pemetaan jurnal): kas atau kliring kas restoran, penjualan restoran, diskon penjualan, pajak restoran (keluaran), biaya bahan (HPP restoran), persediaan bahan. Pemetaan bawaan umumnya mengarah ke 4001 Penjualan, 2190 Utang Pajak, 5010 Beban Pokok Penjualan, 1410 Persediaan; **periksa dulu**, dan catat bila akun kas mengarah ke induk `1101`.

### Resep dan biaya (dari bab 3)
Es kopi susu = 18 g Kopi bubuk (@200) + 150 ml Susu cair (@20) + 20 g Gula pasir (@15) = 3.600 + 3.000 + 300 = **6.900 per porsi**; harga jual 22.000 (margin 15.100). Tambahan shot kopi = 18 g Kopi bubuk = 3.600, harga tambahan 5.000.

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 1 Denah | Lantai 1, area Dalam (meja M1-M4) dan Teras (T1-T2); stasiun Bar | Kartu QR 5 x 10 cm tercetak untuk 6 meja |
| 2 Reservasi | Booking M2 jam 12.00 untuk 4 orang; tamu tidak datang, tandai tidak hadir | Meja bebas kembali; laporan `reports/reservation-no-show` memuat 1 |
| 3 Pesanan terminal | Meja M1: 4 porsi Es kopi susu (satu pilihan "tambah shot kopi" pada 1 porsi, pedas tidak berlaku) | 4 x 22.000 + 5.000 = **93.000** sebelum pajak dan service |
| 4 Pesanan QR | Meja T1: 2 porsi lewat ponsel | Menunggu konfirmasi pelayan; setelah dikonfirmasi tampil di dapur |
| 5 Dapur | Tiket tercetak di stasiun Bar; tandai siap; antar | Bahan keluar untuk M1: kopi 4 x 18 + 18 = 90 g; susu 4 x 150 = 600 ml; gula 4 x 20 = 80 g = harga pokok 4 x 6.900 + 3.600 = **31.200** |
| 6 Bayar | Pecah tagihan M1 jadi dua; satu tunai, satu QRIS | Total sama dengan 93.000 + pajak/service sesuai konfigurasi |
| 7 Pesan antar | Dua pesanan platform @22.000 = 44.000; komisi platform 20% | Komisi 8.800; pencairan **35.200**; satu pesanan yang sama dikirim ulang tidak masuk dua kali |
| 8 Bahan | Stok awal bahan dapur dari bab 5 (isi bila belum): kopi 2.000 g, susu 10.000 ml, gula 3.000 g | Sisa porsi susu terbatas = 10.000 / 150 = 66 porsi; perkiraan habis memperhitungkan pesanan meja belum dibayar |

### Jurnal yang harus terbentuk
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Penjualan meja M1 (tunai + QRIS) sebesar total tagihan | Kas/kliring | Penjualan restoran (dasar), pajak keluaran, pendapatan service (bila ada) |
| Harga pokok bahan 31.200 | HPP restoran 31.200 | Persediaan 1410 31.200 |
| Pencairan platform | Bank 35.200; biaya komisi 8.800 | Piutang/kliring platform 44.000 |

### Cek silang
Penjualan menu x takaran = bahan keluar: 4 porsi + 1 shot memakai kopi 90 g, susu 600 ml, gula 80 g; `reports/food-cost` biaya bahan = 31.200 dan persen terhadap penjualan 93.000 = 33,5%. `reports/restaurant-tax` sama dengan akun pajak keluaran bagian restoran.
