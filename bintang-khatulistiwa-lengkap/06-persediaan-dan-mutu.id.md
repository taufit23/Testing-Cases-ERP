# Bab 6. Bayu menjaga gudang

## Target
- Stok sistem sama dengan fisik.
- Barang belum lulus periksa tidak bisa keluar.
- Setiap selisih punya nama dan sebab.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Pindah antar gudang**<br>**Persediaan > Transfer Stok** 5 dus Pusat ke Toko; kirim, terima 4 dulu. **Persediaan > Sumber Persediaan Gudang**. | barang di jalan terlihat di **Laporan > Transfer Dalam Transit**; total perusahaan tetap. |
| 2 | **Penyesuaian**<br>**Persediaan > Alasan Penyesuaian Stok**, **Persediaan > Penyesuaian Stok** (pecah 4 botol). | stok berubah setelah disetujui; terjurnal ke beban susut. |
| 3 | **Opname**<br>**Persediaan > Stok Opname**, sambil kasir menjual. | satu gudang satu opname aktif; item belum dihitung harus diputuskan. |
| 4 | **Lot, kedaluwarsa, nomor seri**<br>**Persediaan > Lot Stok**, **Persediaan > Nomor Seri Stok**. | **Laporan > Stok Kedaluwarsa**, **Laporan > Pelacakan Lot** benar. |
| 5 | **Pemeriksaan mutu dan karantina**<br>**Persediaan > Konfigurasi Kualitas**, **Persediaan > Templat Berkualitas**, **Persediaan > Pemeriksaan Kualitas**, **Persediaan > Laporan Ketidaksesuaian**. | barang karantina tidak bisa dijual atau dipindah; parameter kritis gagal tidak bisa diluluskan. |
| 6 | **Konsinyasi**<br>terima titipan, jual sebagian, **Persediaan > Penyelesaian Konsinyasi**. | utang timbul hanya untuk yang terjual. |
| 7 | **Stok penyangga**<br>**Persediaan > Stok Cadangan**, **Persediaan > Stok Penyangga > Ubah Banyak**. | - |
| 8 | **Harga pokok dan penilaian**<br>hitung tangan satu barang menurut metodenya; **Persediaan > Penilaian > Metode Eceran**, **Persediaan > Penilaian > Tutup Selisih Harga Beli**. | angka sama dengan **Laporan > Penilaian Stok**. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Keluarkan lebih dari stok dari tiap pintu | semua ditolak |
| Opname kedua di gudang sama | ditolak |
| Terima transfer lebih dari dikirim | minta konfirmasi tegas atau ditolak |
| Dua perangkat mengambil barang terakhir bersamaan | hanya satu berhasil |
| Dua pesanan memperebutkan stok sama | bawaan: tidak ada reservasi (catat). Nyalakan `stock_reservation_enabled` di Setup Cabang: pesanan kedua yang melebihi stok tersisa ditolak (`stock_reservation_shortage_policy` = block) atau diperingatkan (warn) |

## Cek laporan dan dasbor
**Persediaan > Riwayat Stok**, **Dasbor > Persediaan**, **Laporan > Kartu Stok**, **Laporan > Ringkasan Stok**, **Laporan > Ringkasan Pergerakan Stok**, **Laporan > Penuaan Stok**, **Laporan > Analisis ABC**, **Laporan > Integritas Stok**, **Laporan > Varians Stok Opname**, **Laporan > Rekonsiliasi Inventaris**, **Laporan > Saran Pemesanan Ulang**, **Laporan > Status Konsinyasi**, **Laporan > Cacat Kualitas**, **Laporan > Tingkat Kelulusan Kualitas**, **Laporan > Perubahan Obat Terkendali**, **Laporan > Penjualan Resep** (dua terakhir hanya untuk usaha obat).

## Bukti akhir
**Laporan > Integritas Stok** bersih dan **Laporan > Rekonsiliasi Inventaris** selisih nol.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (periksa di **Persediaan > Konfigurasi Persediaan** dan pemetaan jurnal persediaan): 1410 Persediaan Barang Dagang, 1415 Persediaan Dalam Perjalanan, 5911 Kerugian Persediaan, 4502 Pendapatan Selisih Persediaan. Stok awal toko diasumsikan hasil bab 3 (Air mineral di Gudang Pusat) ditambah bab 5.

| Langkah | Isi | Hasil dan jurnal |
| --- | --- | --- |
| 1 Pindah | Air mineral 5 dus (= 120 botol) Pusat ke Toko; kirim 120, terima 96 (4 dus) dulu | Di perjalanan 24 botol senilai 24 x 2.000 = 48.000 (Dr 1415 / Cr 1410 saat kirim; saat terima Dr 1410 / Cr 1415). Setelah sisa diterima, 1415 bersaldo 0 |
| 2 Penyesuaian | Pecah 4 botol (selisih -4) alasan "Pecah" | Dr 5911 Kerugian Persediaan 8.000 / Cr 1410 8.000 setelah disetujui |
| 3 Opname | Gudang Toko, hitung air mineral fisik 4 botol kurang dari sistem | Selisih -4 botol = -8.000, jurnal seperti penyesuaian |
| 4 Lot | Obat batuk lot OB-001 kedaluwarsa 3 bulan lagi (30 botol) dan lot OB-002 kedaluwarsa bulan lalu (10 botol) | **Laporan > Stok Kedaluwarsa** menandai OB-002 sudah lewat |
| 5 Mutu | Templat periksa "Singkong masuk": parameter berat bersih, kadar air (kritis, maks 14%) | Penerimaan singkong kadar air 16% gagal; barang karantina, tidak bisa dijual atau dipindah |
| 6 Konsinyasi | Titipan 50 bungkus keripik dari mitra; terjual 20 | Utang hanya atas 20 terjual (20 x harga titip) |
| 7 Penyangga | Air mineral minimum 100, maksimum 480 botol | Muncul usulan saat stok di bawah 100 |
| 8 Harga pokok | Hitung tangan harga pokok air mineral dari pembelian bab 5 (2.000) menurut metode barang (rata-rata atau FIFO) | Sama dengan **Laporan > Penilaian Stok** |

Catatan akun: **selisih lebih** pada penyesuaian atau opname masuk ke **4502 Pendapatan Selisih Persediaan**; hanya penyesuaian dengan alasan "Stok Awal" (`initial_stock`) yang dilawankan ke 3103 Ekuitas Saldo Awal.

### Cek silang
**Laporan > Penilaian Stok** total = saldo akun 1410 + 1415 (tidak ada barang di jalan bila semua sudah diterima). **Laporan > Rekonsiliasi Inventaris** selisih 0.
