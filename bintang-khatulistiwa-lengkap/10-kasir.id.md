# Bab 10. Intan di meja kasir

## Target
- Uang laci cocok.
- Tetap berjualan saat jaringan putus.
- Pembatalan selalu berizin dan berjejak.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Wizard mulai berjualan**<br>**Kasir > Mulai Berjualan**: kasir sederhana, impor dari aplikasi kasir lain. Lalu **Point of Sale > Konfigurasi POS**. | bisa menjual dalam beberapa menit tanpa membaca manual. |
| 2 | **Perangkat**<br>**Point of Sale > Perangkat Titik Penjualan**, **Kasir > Layar Pelanggan**: printer USB, Bluetooth, atau serial; laci; pemindai. | pindai barcode masuk tanpa fokus di kolom; antrean cetak terlihat bila printer mati. |
| 3 | **Buka sesi**<br>**Point of Sale > Sesi Uang Tunai** modal 200.000. | gudang terkunci dijelaskan di formulir. |
| 4 | **Berjualan**<br>**Point of Sale > Transaksi POS**: tunai, QRIS, campur; member dengan kartu; diskon kode; promo bertumpuk; produk jasa tanpa stok. | stok turun; poin atau cashback benar. |
| 5 | **Struk**<br>cetak; kirim struk digital lewat QR, WhatsApp, email di **Point of Sale > Pengiriman Struk**; isi penilaian, lihat **Point of Sale > Umpan Balik Struk**. | tautan hanya menampilkan struk itu; bisa dicabut. |
| 6 | **Kas masuk keluar dan setoran**<br>keluar 20.000; **Manajemen Cabang > Deposit Kasir**. | - |
| 7 | **Void dan refund**<br> | kasir tidak bisa sendiri; atasan tidak bisa menyetujui tindakannya sendiri. |
| 8 | **Internet mati**<br>nyalakan mode offline; jual 3 transaksi; muat ulang; sambungkan. | terkirim sekali. |
| 9 | **Dua kasir, satu barang**<br> | stok tidak pernah minus. |
| 10 | **Tutup sesi**<br>Data: 200.000 + tunai 350.000 - keluar 20.000 - setor 300.000 = 230.000. Hitung 225.000. | selisih -5.000 bernama. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Ambil kas melebihi isi laci | ditolak |
| Jual setelah sesi ditutup | ditolak |
| Dua sesi untuk satu mesin | ditolak |
| Kode promo habis kuota | ditolak |
| Kasir membuka laporan keuntungan | ditolak |

## Cek laporan dan dasbor
**Dasbor > Pos**, **Laporan > Penutupan Harian Pos**, **Laporan > Ringkasan Penjualan POS**, **Laporan > Penjualan POS Berdasarkan Toko**, **Laporan > Penjualan POS Berdasarkan Waktu**, **Laporan > Kinerja Produk POS**, **Laporan > Kinerja Kasir Pos**, **Laporan > Pergerakan Kas POS**, **Laporan > Varian Kas Pos**, **Laporan > Rekonsiliasi Pembayaran Pos**, **Laporan > Pajak Pos**, **Laporan > Audit Pengembalian Dana Pembatalan POS**, **Laporan > Tinjauan Void dan Refund di POS**, **Laporan > Audit Pos Override**, **Laporan > Audit Event POS**, **Laporan > Pesanan Tertahan**, **Laporan > KPI Keranjang**, **Laporan > Buku Harian**, **Laporan > Deposit Kasir**.

## Bukti akhir
Penjualan = uang laci + nontunai + setoran, dan jurnal penjualannya ada.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (**Point of Sale > Konfigurasi POS** pemetaan jurnal kasir): kas kasir, 1427 Kliring Pembayaran Online (QRIS), 4001 Penjualan, 2190 Utang Pajak (PPN Keluaran), 5010 Beban Pokok Penjualan, 1410 Persediaan Barang Dagang, 5541 Selisih Kas (Lebih/Kurang), 2113 Utang Deposit Kasir. **Periksa pemetaan dulu**; bila akun kas kasir memakai `1101 Kas dan Setara Kas` (induk) catat sebagai temuan. Angka memakai harga eceran yang **sudah termasuk PPN 11%** (atur di **Point of Sale > Konfigurasi POS**); bila harga belum termasuk pajak, tambahkan 11% dan hitung ulang kolom jurnal.

### Satu shift Intan (ikuti persis agar kunci jawaban bab 24 cocok)
| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 3 Buka sesi | Modal awal 200.000 | |
| 4 Penjualan tunai | Air mineral 20 botol @2.500 = 50.000; Keripik 25 bungkus @8.000 = 200.000; Jasa pasang 0,5 jam @200.000 = 100.000 | **350.000** tunai |
| 4 Penjualan QRIS | Air mineral 60 botol @2.500 | **150.000** QRIS |
| 4 Member | Satu transaksi atas nama member Silver (bab 3) | Poin atau cashback sesuai aturan yang diisi di bab 3 |
| 6 Kas keluar | Beli es batu | 20.000 |
| 6 Setoran | Setor ke pemilik | 300.000 |
| 10 Tutup | Uang di laci dihitung 225.000 | Seharusnya 200.000 + 350.000 - 20.000 - 300.000 = **230.000**; selisih **-5.000** |

### Jurnal yang harus terbentuk (saat sesi ditutup atau per transaksi sesuai mode)
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Penjualan 500.000 (tunai 350.000 + QRIS 150.000), dasar 450.450 + PPN 49.550 | Kas kasir 350.000; 1427: 150.000 | 4001: 450.450; 2190: 49.550 |
| Harga pokok: air 80 x 2.000 + keripik 25 x 1.920 = 208.000 (jasa tanpa stok) | 5010: 208.000 | 1410: 208.000 |
| Kas keluar 20.000 | Beban sesuai alasan (mis. 5322 Beban Umum dan Administrasi) | Kas kasir |
| Setoran 300.000 | Bank atau kas besar | Kas kasir |
| Selisih -5.000 | 5541 Selisih Kas: 5.000 | Kas kasir: 5.000 |

### Cek silang
**Laporan > Penutupan Harian Pos**: penjualan 500.000 = tunai 350.000 + nontunai 150.000; laci seharusnya 230.000; selisih -5.000. Stok air turun 80, keripik turun 25. Pada langkah 8, tiga transaksi offline senilai bebas masuk **sekali** (ID transaksi unik).
