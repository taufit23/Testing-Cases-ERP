# Bab 11. Kania dan Laras di dapur

Akun: Kania (pelayan), Laras (koki; beri peran Restoran), Dian (admin). Sandi **Bintang#2026**. Cabang **Toko dan Dapur**. Syarat: bab 3 selesai (resep Es kopi susu; stok kopi 10.000 g, susu 50.000 ml, gula 40.000 g).

## Target
- Tidak ada pesanan hilang atau dobel.
- Bahan berkurang sesuai resep.
- Uang platform pesan antar cocok.

Biaya resep: Es kopi susu = 18 g kopi (@200) + 150 ml susu (@20) + 20 g gula (@15) = 3.600 + 3.000 + 300 = **6.900 per porsi**; jual 22.000. Tambahan shot kopi = 18 g kopi = 3.600, harga tambahan 5.000.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Restoran > Konfigurasi** (Dian) | Pemetaan jurnal: kas/kliring restoran **1102** (kas) dan **1427** (QRIS), penjualan **4001**, pajak keluaran **2190**, biaya bahan **5010**, persediaan **1410**. Periksa dan catat bila kas mengarah ke induk 1101. Pajak restoran **11%**, layanan **0%**. Tab **Layanan dan Tutup**: jenis pesanan bawaan **Makan di Tempat**; biaya layanan **5%**; target waktu penyajian **15 menit**; bebaskan meja otomatis saat pesanan ditutup **nyala**; pesanan mandiri lewat QR **wajib dikonfirmasi pelayan** **nyala**. Mode jurnal penutupan penjualan **Otomatis**, jurnal butuh persetujuan **mati**. | Tersimpan. |
| 2 | **Restoran > Lantai**, **Area**, **Meja**, **Denah Lantai**, **Stasiun Dapur** | Lantai **Lantai 1**. Area **Dalam** (meja **M1, M2, M3, M4**) dan **Teras** (meja **T1, T2**). Stasiun dapur **Bar**. | Denah tampil enam meja. |
| 3 | **Restoran > Menu**, **Menu Makanan** | Menu **Es kopi susu** (produk BK-ESK-001, stasiun Bar, harga 22.000) dengan pilihan **Tambah shot kopi (+5.000)**. | Menu tampil di terminal. |
| 4 | **Restoran > Meja > Cetak QR** | Cetak kartu QR untuk 6 meja. Pilih semua meja **M1 sampai M6** lalu cetak; tiap kartu QR menampilkan nomor meja. | Kartu berukuran tetap **5 × 10 cm**. |
| 5 | **Restoran > Pemesanan** | Booking **M2**, jam **12.00**, **4 orang**, atas nama **Bu Ani**. Tamu tidak datang: tandai **tidak hadir**. Hasil: booking tidak hadir berstatus **Tidak hadir** dan meja M2 kembali bebas. | Meja bebas kembali. **Laporan > Reservasi Tidak Hadir** memuat 1. |
| 6 | Terminal POS (satu pintu), lalu **Restoran > Pesanan**, **Item Pesanan** | Buka meja **M1**: **4 porsi Es kopi susu**, satu porsi dengan **Tambah shot kopi**. Lalu coba pilih M1 lagi untuk meja baru. | Total **4 × 22.000 + 5.000 = 93.000** sebelum pajak. Meja terpakai tidak bisa dipilih lagi. |
| 7 | Pindai QR meja **T1** dari ponsel | Pesan **2 porsi Es kopi susu**. Pelayan konfirmasi dari terminal. Setelah tampil di dapur, **batalkan sebelum diproses**. | Menunggu konfirmasi pelayan; setelah dibatalkan bahan tidak keluar. |
| 8 | **Restoran > KDS** (Laras) | Tiket M1 tercetak di stasiun Bar. Tandai **siap**, antar. Tekan **Selesai** dua kali cepat. Tiket Bar berisi Es kopi susu; tombol **Selesai** kedua kali tidak boleh membuat tiket ganda. | Layar dapur, denah, dan kasir berubah seketika; dua kali Selesai tidak mengantar dobel. Bahan keluar M1: kopi 4×18 + 18 = **90 g**, susu 4×150 = **600 ml**, gula 4×20 = **80 g**; harga pokok 4 × 6.900 + 3.600 = **31.200**. |
| 9 | Terminal POS (bayar meja M1) | Pindahkan satu porsi ke meja M3, lalu **pecah tagihan M1 menjadi dua**: satu **tunai**, satu **QRIS**. Hasil: M1 berisi dua tagihan, tunai dan QRIS, total sama dengan tagihan awal. | Meja yang sudah dilayani bisa dibayar; total sama dengan **93.000** + pajak. |
| 10 | **Restoran > Koneksi Pesan Antar Makanan**, **Pesanan Makanan**, **Penyelesaian Pembayaran Makanan** | Sambungkan satu platform mode uji. Terima **2 pesanan × 22.000 = 44.000**; komisi platform **20%**. Kirim ulang pesanan yang sama. Selesaikan pembayaran. | Komisi **8.800**; pencairan **35.200**; pesanan yang sama tidak masuk dua kali. Jurnal pencairan: Dr Bank 35.200 + biaya komisi 8.800 / Cr kliring platform 44.000. |
| 11 | **Restoran > Ingredient Stocks**, **Pengaturan Perkiraan Bahan**, **Prakiraan Bahan**, **Ingredient Variances** | Lihat stok bahan. Biarkan pesanan meja M3 belum dibayar lalu buka Prakiraan Bahan. Pengaturan Perkiraan Bahan: periode **7 hari**, metode **rata-rata penjualan**. Hasil: kebutuhan kopi bubuk, susu, gula tampil menurut resep × porsi terjual. | Sisa porsi dibatasi susu: setelah M1 dan platform (49.400 − 300 = **49.100 ml**) ≈ **327 porsi**; perkiraan habis memperhitungkan pesanan meja belum dibayar. |

### Jurnal meja M1
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Penjualan M1 (tunai + QRIS) sebesar total tagihan | 1102 / 1427 | 4001 (dasar), 2190 (pajak) |
| Harga pokok bahan **31.200** | 5010: 31.200 | 1410: 31.200 |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Staf membuka pesanan dari halaman lama | Diarahkan ke terminal |
| Hitung biaya resep memakai barang milik klien lain | Ditolak |
| Bahan kopi dihabiskan saat blokir stok aktif, lalu pesan Es kopi susu | Menu tidak bisa dipesan |
| Menu beresep dengan stok hidangan 0 | Tetap bisa dijual |

## Periksa laporan dan dasbor
**Dasbor > Restoran**, **Laporan > Penjualan Restoran Berdasarkan Menu**, **Pajak Restoran** (sama dengan akun pajak keluaran bagian restoran), **Biaya Makanan** (biaya bahan M1 = 31.200 = 33,5% dari penjualan 93.000), **Waktu Persiapan Dapur**, **Perputaran Meja**, **Reservasi Tidak Hadir**.

## Bukti akhir
Penjualan menu × takaran = bahan keluar: kopi 90 g, susu 600 ml, gula 80 g; selisihnya terjelaskan.
