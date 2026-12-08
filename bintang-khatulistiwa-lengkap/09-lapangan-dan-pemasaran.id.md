# Bab 9. Galuh di jalan, Heri memantau

Akun: Galuh (sales lapangan, peran terbatas, **galuh@bintang.test**), Heri (supervisor, **heri@bintang.test**), Dian (admin). Sandi **Bintang#2026**. Syarat: bab 3 selesai; cabang **Lapangan** atau Pusat dengan modul Canvassing menyala. Ponsel dipakai untuk langkah 3.

## Target
- Barang dibawa = terjual + kembali.
- Kunjungan terbukti.
- Prospek baru berubah jadi pelanggan.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Canvassing > Wilayah Survei**, **Rute Survei**, **Bagian**, **Penetapan Segmen** (Dian) | Wilayah **Kota Utara**. Rute **Senin** berisi 4 toko: **Toko Makmur, Warung Sari, Toko Berkah, CV Maju Jaya**; jalankan optimasi urutan. Bagian **Toko Kecil** berisi Warung Sari dan Toko Berkah. Tetapkan Galuh ke wilayah Kota Utara. | Daftar wilayah dan rute tidak kosong; urutan hasil optimasi terlihat di peta. |
| 2 | **Canvassing > Kebijakan Kerja**, **Hasil Kunjungan**, **Tujuan Berhenti**, **Templat Audit Toko**, **Pengaturan Pelacakan Lapangan**, **Pengaturan Klaim**, **Kebijakan Klaim**, **Komponen Klaim** | Kebijakan kerja: radius check-in **100 meter**, foto wajib dari kamera. Hasil kunjungan: **Order, Tagih, Tutup, Tidak ada orang**. Tujuan berhenti: **Makan siang, Isi bensin**. Templat audit **Audit Rak**: pertanyaan **Rak bersih?** (ya/tidak). Komponen klaim **Bensin** (maks **100.000** per hari). | Semua tersimpan. |
| 3 | **Canvassing > Inspeksi Kendaraan** (Galuh) lalu **Penitipan Stok Penjualan** (Bayu) | Inspeksi mobil lengkap (ban, rem baik). Titip ke mobil Galuh dari Gudang Pusat: **Air mineral 5 dus = 120 botol**. | Dijurnal pindah dari 1410 ke persediaan titipan: 120 × 2.000 = **240.000**. **Penitipan Stok Penjualan > Saldo**: 120 botol. |
| 4 | **Canvassing > Survei Lapangan**, **Kunjungan Canvassing** (ponsel Galuh) | Check-in di 4 toko. Toko 1 dan 2: jual tunai **3 dus = 72 botol × 2.500 = 180.000** (dua toko). Toko Makmur: **tagih 500.000 tunai**. Satu toko **tutup** (hasil Tutup). Foto bercap lokasi, audit rak, lalu check-out. **Matikan internet** saat di toko ke-3, lanjutkan kerja, lalu nyalakan lagi. | Antrean offline terkirim **satu kali**; waktu perangkat tercatat; tidak ada dokumen ganda. |
| 5 | **Canvassing > Laporan Foto**, **Audit Toko**, **Pesaing**, **Harga Pesaing** | Tambah pesaing **Toko Pesaing A**; harga pesaing Air mineral botol **2.700**. Lihat foto dan audit hari ini. Pesaing: Nama **Toko Pesaing A**, alamat **Jl. Braga 12 Bandung**. Harga pesaing: produk **Air mineral botol**, harga **2.700**, tanggal **hari ini**. | Tampil; tren harga pesaing terbentuk. |
| 6 | **Canvassing > Koleksi Survei**, **Penyelesaian Stok**, **Klaim** (Galuh ajukan, Heri setujui) | Setor uang **180.000 + 500.000 = 680.000**. Barang kembali **48 botol (2 dus)**, terjual **72**. Klaim Bensin **80.000**. Coba batalkan satu kunjungan. | Bawa 120 = terjual 72 + kembali 48; **selisih uang 0**. Klaim disetujui orang lain (bukan pengaju). Pembatalan kunjungan berfungsi. |
| 7 | **Canvassing > Prospek**, **Kepemilikan** | Tambah prospek **Toko Melati**, alamat Jl. Kenanga 3, telepon 0811000111. Transfer kepemilikan pelanggan Warung Sari dari Galuh ke Heri. Tambah prospek kedua bernama sama untuk uji kembar. | Kolam prospek terisi; transfer tercatat; deteksi kembar memperingatkan. |
| 8 | **Canvassing > Target Penjualan > Pencapaian** | Target Galuh bulan ini **3.000.000**. Isi Pegawai **Galuh**, periode **bulan ini**, target penjualan **3.000.000**. Setelah transaksi Galuh, buka Pencapaian: persen = penjualan Galuh ÷ 3.000.000. | Capaian **180.000 = 6%**. |
| 9 | **Canvassing > Pelacakan Langsung**, **Sesi Kerja**, **Dasbor > Canvassing** (Heri) | Pantau posisi Galuh dan sesi kerjanya. Pelacakan Langsung: titik Galuh bergerak sesuai kunjungan; Sesi Kerja menampilkan jam mulai, jam selesai, dan jarak tempuh; Dasbor Canvassing menampilkan jumlah kunjungan hari ini. | Posisi dan sesi tampil. |
| 10 | **Penjangkauan > Pengaturan**, **Pengirim**, **Industri**, **Calon Pelanggan > Impor**, **Calon Pelanggan > Cari Area**, **Template**, **Kampanye**, **Supresi** (Dian) | Pengirim: nama **Bintang Khatulistiwa**, email = **emailmu**. Industri **Ritel**. Impor satu prospek **Toko Melati** dengan email **emailmu**. Cari Area: **Bandung Kota** (OpenStreetMap). Templat dengan bantuan AI: subjek **Penawaran Air Mineral**. Kampanye **Promo Air**: audiens 1 penerima (**emailmu**), ajukan persetujuan, pratinjau audiens, kirim. Setelah terkirim klik berhenti langganan, lalu kirim ulang. | Hanya emailmu yang menerima; berhenti langganan menahan pengiriman berikutnya; batas kirim bekerja. |
| 11 | **Canvassing > Prospek**, **Penjualan > Pesanan Penjualan** | Jadikan **Toko Melati** pelanggan, jual **1 dus Air mineral = 24 botol × 2.500 = 60.000** (harga eceran). Pada prospek **Toko Melati** pilih **Jadikan pelanggan**, lalu buat pesanan penjualan: 1 dus Air mineral. | Penjualan **60.000** tercatat. Catat: aplikasi belum menyebut omzet per kampanye. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Check-in dari jarak **5 km** dari toko | Ditolak atau wajib alasan |
| Foto dari galeri saat dilarang | Ditolak |
| Galuh membuka kunjungan milik sales lain | Ditolak |
| Ubah kampanye yang sedang berjalan | Ditolak |
| Pesan kampanye mengandung kata terlarang **GRATIS UANG** | Ditahan sebelum dijadwalkan |

## Periksa laporan dan dasbor
**Laporan > Aktivitas Harian di Lapangan, Koleksi Lapangan** (memuat 500.000), **Jarak Lapangan Per Penjualan, Klaim Lapangan Vs Jarak, Pemberhentian Tidak Terkait Lapangan, Pengecualian Lapangan, Kepatuhan Geofencing, Efektivitas Kunjungan, Biaya Klaim Per Lead, Tren Harga Pesaing, Performa Kampanye Jangkauan**; **Dasbor > Pemakaian Penjangkauan**.

## Bukti akhir
Penyelesaian harian tanpa selisih yang tidak bernama: persediaan titipan akhir **0**; stok Gudang Pusat turun 72 botol (terjual) dan 48 kembali; setoran **680.000** masuk kas/bank.
