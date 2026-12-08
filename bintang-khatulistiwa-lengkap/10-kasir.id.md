# Bab 10. Intan di meja kasir

Akun: Intan (kasir, **intan@bintang.test**), Jaka (kepala toko, peran supervisor), Dian (admin). Sandi **Bintang#2026**. Cabang **Toko dan Dapur**. Syarat: bab 3 selesai; harga eceran **sudah termasuk PPN 11%** (atur di **Point of Sale > Konfigurasi POS**).

## Target
- Uang laci cocok.
- Tetap berjualan saat jaringan putus.
- Pembatalan selalu berizin dan berjejak.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Kasir > Mulai Berjualan**, **Point of Sale > Konfigurasi POS** (Dian) | Ikuti wizard kasir sederhana (coba juga impor dari aplikasi kasir lain dengan berkas contoh). Pemetaan jurnal: Kas kasir **1102 Kas Kecil**, QRIS **1427 Kliring Pembayaran Online**, Penjualan **4001**, PPN **2190**, Beban pokok **5010**, Persediaan **1410**, Selisih kas **5541**, Deposit kasir **2113**. Jangan pakai induk 1101 (catat bila bawaan memakainya). Tab **Pengaturan POS**: mode offline **nyala**; pindai barcode kamera **nyala**; tampilan layar pelanggan **nyala**, warna aksen **biru**; cetak otomatis setelah bayar **nyala**, salinan struk **1**, teks kaki struk **Terima kasih, sampai jumpa**, kolom telepon pelanggan diminta **nyala**; struk digital tersedia **nyala**, masa berlaku **30 hari**; diskon transaksi diizinkan sampai **20%**; tutup sesi wajib hitung uang **nyala**; jurnal otomatis butuh persetujuan **mati**. | Bisa menjual dalam beberapa menit tanpa membaca manual. |
| 2 | **Point of Sale > Perangkat Titik Penjualan**, **Kasir > Layar Pelanggan** | Daftarkan printer (USB atau Bluetooth), laci kas, dan pemindai barcode. Buka layar pelanggan di jendela kedua. | Pindai barcode masuk tanpa fokus di kolom; antrean cetak terlihat bila printer dimatikan. |
| 3 | **Point of Sale > Sesi Uang Tunai** (Intan) | Buka sesi: kasir **Kasir 1**, gudang **Gudang Toko**, modal awal **200.000**. Hasil: sesi berstatus **Terbuka**, kas modal **200.000** tercatat di jurnal kas kecil. | Sesi terbuka; gudang terkunci dijelaskan di formulir. |
| 4 | **Point of Sale > Transaksi POS** | Tunai: **Air mineral 20 botol × 2.500 = 50.000**; **Keripik 100 g 25 bungkus × 8.000 = 200.000**; **Jasa pasang 0,5 jam × 200.000 = 100.000** (jasa tanpa stok) → **350.000** tunai. QRIS: **Air mineral 60 botol × 2.500 = 150.000**. Satu transaksi atas nama **member Silver**. Coba kode diskon dan dua promo bertumpuk (Air Hemat bab 3 dan Diskon Akhir Pekan). | Stok air turun **80**, keripik turun **25**; poin atau cashback sesuai aturan bab 3. Total penjualan **500.000**. |
| 5 | **Point of Sale > Pengiriman Struk**, **Umpan Balik Struk** | Cetak struk satu transaksi. Kirim struk digital via QR, WhatsApp, email (**emailmu**). Isi penilaian **5 bintang**, komentar **Bagus**. | Tautan hanya menampilkan struk itu; bisa dicabut. Penilaian muncul di Umpan Balik Struk. |
| 6 | **Point of Sale > Sesi Uang Tunai** (kas keluar dan setoran), **Manajemen Cabang > Deposit Kasir** | Kas keluar **20.000** alasan **Beli es batu**. Setoran ke pemilik **300.000**. Catat satu deposit kasir **50.000** lalu batalkan. | Kas keluar dijurnal sebagai beban; setoran Dr bank/kas besar, Cr kas kasir. |
| 7 | **Point of Sale > Transaksi POS** (void dan refund) | Buat transaksi uji **Air mineral 1 botol 2.500** lalu **void**: Intan mencoba sendiri (ditolak), Jaka (supervisor) menyetujui. Buat transaksi uji **Keripik 1 bungkus 8.000** lalu **refund**; Jaka mencoba menyetujui refund buatannya sendiri. | Kasir tidak bisa void sendiri; atasan tidak bisa menyetujui tindakannya sendiri; keduanya berjejak di **Laporan > Audit Pengembalian Dana Pembatalan POS**. Penjualan bersih tetap 500.000. |
| 8 | **Point of Sale > Transaksi POS** (dua kasir) | Buka **Kasir 2** di Gudang Toko (perangkat kedua). Dua kasir menjual **botol air terakhir** bersamaan (stok uji 1 botol). | Hanya satu berhasil; stok tidak pernah minus. |
| 9 | **Point of Sale > Sesi Uang Tunai** (tutup) | Uang di laci dihitung **225.000**. Tutup sesi. Selisih = 225.000 − (200.000 + penjualan tunai − kas keluar) sesuai kolom hasil yang kamu catat; selisih dicatat **−5.000** sebagai kerugian selisih kas. | Seharusnya 200.000 + 350.000 − 20.000 − 300.000 = **230.000**; selisih **−5.000** dengan nama pada akun 5541. |
| 10 | **Point of Sale > Transaksi POS** (offline, sesi baru) | Buka sesi baru modal **100.000**. Nyalakan mode offline. Jual **3 transaksi**, masing-masing **Air mineral 2 botol = 5.000** tunai. Muat ulang halaman, lalu sambungkan internet. | Tiga transaksi terkirim **sekali** (ID unik). (Di luar angka shift Intan.) Tutup sesi: uang seharusnya 115.000. |

### Jurnal shift Intan yang harus terbentuk (sesi langkah 3 sampai 9)
Penjualan 500.000 sudah termasuk PPN: dasar **450.450** + PPN **49.550**.

| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Penjualan 500.000 (tunai 350.000 + QRIS 150.000) | 1102: 350.000; 1427: 150.000 | 4001: 450.450; 2190: 49.550 |
| Harga pokok: air 80 × 2.000 + keripik 25 × 1.920 = **208.000** (jasa tanpa stok) | 5010: 208.000 | 1410: 208.000 |
| Kas keluar 20.000 | Beban umum (mis. 5322) 20.000 | 1102: 20.000 |
| Setoran 300.000 | Bank atau kas besar 300.000 | 1102: 300.000 |
| Selisih −5.000 | 5541: 5.000 | 1102: 5.000 |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Ambil kas keluar **500.000** (melebihi isi laci) | Ditolak |
| Jual setelah sesi ditutup | Ditolak |
| Buka dua sesi untuk satu mesin kasir | Ditolak |
| Pakai kode promo yang kuotanya sudah habis | Ditolak |
| Intan membuka **Laporan > Margin Kotor** | Ditolak |

## Periksa laporan dan dasbor
**Dasbor > POS**, **Laporan > Penutupan Harian POS** (penjualan 500.000 = tunai 350.000 + nontunai 150.000; laci seharusnya 230.000; selisih −5.000), **Ringkasan Penjualan POS, Penjualan POS Berdasarkan Toko, Penjualan POS Berdasarkan Waktu, Kinerja Produk POS, Kinerja Kasir POS, Pergerakan Kas POS, Varian Kas POS, Rekonsiliasi Pembayaran POS, Pajak POS, Audit Pengembalian Dana Pembatalan POS, Tinjauan Void dan Refund di POS, Audit POS Override, Audit Event POS, Pesanan Tertahan, KPI Keranjang, Buku Harian, Deposit Kasir**.

## Bukti akhir
Penjualan = uang laci + nontunai + setoran, dan jurnal penjualannya ada. Stok air turun 80, keripik turun 25.
