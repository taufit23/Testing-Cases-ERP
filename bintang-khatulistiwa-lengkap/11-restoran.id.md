# Bab 11. Kania dan Laras di dapur

## Target
- Tidak ada pesanan hilang atau dobel.
- Bahan berkurang sesuai resep.
- Uang platform pesan antar cocok.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Denah dan dapur**<br>**Restoran > Konfigurasi**, **Restoran > Lantai**, **Restoran > Area**, **Restoran > Tabel**, **Restoran > Denah Lantai**, **Restoran > Stasiun Dapur**, **Restoran > Menu**, **Restoran > Menu Makanan**, **Restoran > Meja > Cetak QR**. | kartu QR berukuran tetap 5 x 10 cm. |
| 2 | **Reservasi**<br>**Restoran > Pemesanan**; satu tamu tidak datang. | penandaan tidak hadir benar (perbaikan **BARU**). |
| 3 | **Pesanan di terminal**<br>dari terminal POS (satu pintu, **BARU**): buka meja, 4 menu dengan pilihan topping; **Restoran > Pesanan**, **Restoran > Item Pesanan**. | meja terpakai tidak bisa dipilih lagi. |
| 4 | **Pesan sendiri lewat QR**<br>pindai dari ponsel. | menunggu konfirmasi pelayan dari terminal. |
| 5 | **Dapur**<br>**Restoran > Kds**; tiket tercetak per stasiun; tandai siap lalu antar. | layar dapur, denah, dan kasir berubah seketika; dua kali "Selesai" tidak mengantar dobel. |
| 6 | **Pindah, pecah, bayar**<br> | meja yang sudah dilayani bisa dibayar. |
| 7 | **Pesan antar**<br>**Restoran > Koneksi Pesan Antar Makanan**, **Restoran > Pesanan Makanan**, **Restoran > Penyelesaian Pembayaran Makanan**. | komisi dan pencairan cocok; pesanan sama tidak masuk dua kali. |
| 8 | **Bahan dan perkiraan**<br>**Restoran > Ingredient Stocks**, **Restoran > Pengaturan Perkiraan Bahan**, **Restoran > Prakiraan Bahan**, **Restoran > Ingredient Variances**. | sisa porsi dan perkiraan waktu habis masuk akal, termasuk pesanan meja yang belum dibayar. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Staf membuka pesanan dari halaman lama | diarahkan ke terminal |
| Hitung biaya resep dengan barang klien lain | ditolak (perbaikan keamanan **BARU**) |
| Bahan habis saat blokir aktif | menu tidak bisa dipesan |
| Menu beresep dengan stok hidangan nol | tetap bisa dijual |

## Cek laporan dan dasbor
**Dasbor > Restoran**, **Laporan > Penjualan Restoran Berdasarkan Menu**, **Laporan > Pajak Restoran**, **Laporan > Biaya Makanan**, **Laporan > Waktu Persiapan Dapur**, **Laporan > Perputaran Meja**, **Laporan > Reservasi Tidak Hadir**.

## Bukti akhir
Penjualan menu x takaran = bahan keluar, selisihnya terjelaskan.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (**Restoran > Konfigurasi** pemetaan jurnal): kas atau kliring kas restoran, penjualan restoran, diskon penjualan, pajak restoran (keluaran), biaya bahan (HPP restoran), persediaan bahan. Pemetaan bawaan umumnya mengarah ke 4001 Penjualan, 2190 Utang Pajak, 5010 Beban Pokok Penjualan, 1410 Persediaan; **periksa dulu**, dan catat bila akun kas mengarah ke induk `1101`.

### Resep dan biaya (dari bab 3)
Es kopi susu = 18 g Kopi bubuk (@200) + 150 ml Susu cair (@20) + 20 g Gula pasir (@15) = 3.600 + 3.000 + 300 = **6.900 per porsi**; harga jual 22.000 (margin 15.100). Tambahan shot kopi = 18 g Kopi bubuk = 3.600, harga tambahan 5.000.

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 1 Denah | Lantai 1, area Dalam (meja M1-M4) dan Teras (T1-T2); stasiun Bar | Kartu QR 5 x 10 cm tercetak untuk 6 meja |
| 2 Reservasi | Booking M2 jam 12.00 untuk 4 orang; tamu tidak datang, tandai tidak hadir | Meja bebas kembali; laporan **Laporan > Reservasi Tidak Hadir** memuat 1 |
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
Penjualan menu x takaran = bahan keluar: 4 porsi + 1 shot memakai kopi 90 g, susu 600 ml, gula 80 g; **Laporan > Biaya Makanan** biaya bahan = 31.200 dan persen terhadap penjualan 93.000 = 33,5%. **Laporan > Pajak Restoran** sama dengan akun pajak keluaran bagian restoran.
