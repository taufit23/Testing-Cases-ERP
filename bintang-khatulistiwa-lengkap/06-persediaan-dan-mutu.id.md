# Bab 6. Bayu menjaga gudang

Akun: Bayu (gudang), Dian (admin). Syarat: bab 3 dan 5 selesai (stok air di Gudang Pusat = 1.400 + 480 = 1.880 botol, harga modal 2.000).

## Target
- Stok sistem sama dengan fisik.
- Barang belum lulus periksa tidak bisa keluar.
- Setiap selisih punya nama dan sebab.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 0 | **Persediaan > Konfigurasi Persediaan** (Dian) | Metode harga pokok **Rata-rata** (bukan FIFO); standar akuntansi bawaan; penyelesaian konsinyasi **Manual**; penambahan otomatis saat stok mencapai titik pesan: **permintaan pembelian draf** **nyala**, **transfer stok draf** mati; departemen bawaan permintaan pembelian dari stok penyangga: **Keuangan**; alur persetujuan **Penyesuaian Stok** nyala (setuju oleh orang lain) dan **Transfer Stok** nyala. Pemetaan jurnal: Persediaan **1410**, Selisih stok/Kerugian **5630**, Barang dalam perjalanan **1415**; catat nomor sebenarnya bila beda. | Tersimpan; bab ini memakai rata-rata untuk semua hitungan harga pokok. |
| 1 | **Persediaan > Transfer Stok** | Dari **Gudang Pusat** ke **Gudang Toko**: Air mineral **5 dus = 120 botol**. Kirim 120. Di Gudang Toko terima dulu **96 botol (4 dus)**. Lihat juga **Persediaan > Sumber Persediaan Gudang**. | Di jalan 24 botol (24 × 2.000 = **48.000**) tampil di **Laporan > Transfer Dalam Transit**. Jurnal kirim Dr 1415 / Cr 1410; terima Dr 1410 / Cr 1415. Terima sisa 24: 1415 bersaldo 0. Total perusahaan tetap. |
| 2 | **Persediaan > Alasan Penyesuaian Stok**, **Penyesuaian Stok** | Buat alasan **Pecah**. Penyesuaian di Gudang Toko: Air mineral **−4 botol**, alasan **Pecah**. Setujui. Gudang **Gudang Toko**, tanggal **hari ini**, catatan **Botol pecah di rak**. Hasil: stok air di Gudang Toko berkurang 4 dan jurnal kerugian **8.000** (4 × 2.000). | Stok Toko turun 4; jurnal Dr 5911 Kerugian Persediaan **8.000** / Cr 1410 8.000. |
| 3 | **Persediaan > Stok Opname** | Gudang Toko, hitung fisik Air mineral **4 botol lebih sedikit** dari sistem (sambil kasir menjual satu botol). Selesaikan opname. Coba buka opname kedua di gudang yang sama. | Selisih −4 botol = −8.000 dijurnal seperti penyesuaian. Satu gudang hanya satu opname aktif; barang belum dihitung harus diputuskan. |
| 4 | **Persediaan > Penyesuaian Stok** (alasan **Selisih Lebih**), **Lot Stok**, **Nomor Seri Stok** | Tambah Obat batuk ke Gudang Pusat: lot **OB-001** **30 botol**, kedaluwarsa **3 bulan dari hari ini**; lot **OB-002** **10 botol**, kedaluwarsa **bulan lalu**. (Selisih lebih ini menambah 1410 dan 4502 sebesar 40 × 12.000 = **480.000**.) | **Laporan > Stok Kedaluwarsa** menandai OB-002 sudah lewat; **Laporan > Pelacakan Lot** menunjukkan asal lot. |
| 5 | **Persediaan > Konfigurasi Kualitas**, **Templat Berkualitas**, **Pemeriksaan Kualitas**, **Laporan Ketidaksesuaian** | Nyalakan pemeriksaan mutu untuk penerimaan. Templat **Singkong masuk**: parameter **Berat bersih** (angka, min 0) dan **Kadar air %** (**kritis**, maksimum **14**). Terima singkong 10 kg tambahan (PO uji), periksa dengan kadar air **16**. | Pemeriksaan **gagal**; barang masuk karantina, tidak bisa dijual atau dipindah. Parameter kritis gagal tidak bisa diluluskan. Ketidaksesuaian tercatat. |
| 6 | **Persediaan > Penyelesaian Konsinyasi** | Terima titipan dari mitra **Mitra Keripik Lokal**: Keripik 100 g **50 bungkus**, harga titip **6.000**. Kasir menjual **20**. Selesaikan konsinyasi. | Utang timbul hanya atas yang terjual: 20 × 6.000 = **120.000**. |
| 7 | **Persediaan > Stok Cadangan**, **Stok Penyangga > Ubah Banyak** | Air mineral minimum **100**, maksimum **480** botol; ubah massal juga Singkong minimum **50**, maksimum **300** kg. Turunkan stok air di bawah 100 untuk uji. | Muncul usulan pesan ulang saat stok di bawah 100. (Kembalikan stok air.) |
| 8 | **Persediaan > Penilaian > Metode Eceran**, **Tutup Selisih Harga Beli** | Hitung tangan harga pokok Air mineral (semua pembelian 2.000, metode rata-rata: **2.000**). Buka Metode Eceran dan Tutup Selisih Harga Beli sebagai uji buka layar. | Angka tangan sama dengan **Laporan > Penilaian Stok**. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Keluarkan Air mineral lebih dari stok lewat transfer, penyesuaian, dan penjualan | Semua ditolak |
| Opname kedua di gudang yang sama | Ditolak |
| Terima transfer **130** padahal dikirim 120 | Minta konfirmasi tegas atau ditolak |
| Dua perangkat mengambil barang terakhir bersamaan | Hanya satu berhasil |
| Dua pesanan penjualan memperebutkan stok yang sama | Bawaan: tidak ada reservasi (catat). Nyalakan **Setup Cabang > Reservasi stok** dengan kebijakan kekurangan **blokir**: pesanan kedua yang melebihi sisa ditolak. Dengan **peringatan**: hanya diperingatkan. |

## Periksa laporan dan dasbor
**Persediaan > Riwayat Stok**, **Dasbor > Persediaan**, **Laporan > Kartu Stok, Ringkasan Stok, Ringkasan Pergerakan Stok, Penuaan Stok, Analisis ABC, Integritas Stok, Varians Stok Opname, Rekonsiliasi Inventaris, Saran Pemesanan Ulang, Status Konsinyasi, Cacat Kualitas, Tingkat Kelulusan Kualitas** (dua laporan obat: Perubahan Obat Terkendali dan Penjualan Resep, hanya untuk usaha obat).

## Bukti akhir
**Laporan > Integritas Stok** bersih; **Laporan > Rekonsiliasi Inventaris** selisih nol; **Laporan > Penilaian Stok** total = saldo 1410 + 1415 (1415 = 0 bila semua transfer sudah diterima).
