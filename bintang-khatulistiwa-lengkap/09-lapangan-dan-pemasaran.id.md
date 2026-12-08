# Bab 9. Galuh di jalan, Heri memantau

## Target
- Barang dibawa = terjual + kembali.
- Kunjungan terbukti.
- Prospek baru berubah jadi pelanggan.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Wilayah, rute, kebijakan**<br>**Canvassing > Wilayah Survei**, **Canvassing > Rute Survei** (optimasi urutan, **BARU**), **Canvassing > Bagian**, **Canvassing > Penetapan Segmen**, **Canvassing > Kebijakan Kerja**, **Canvassing > Hasil Kunjungan**, **Canvassing > Tujuan Berhenti**, **Canvassing > Templat Audit Toko**, **Canvassing > Pengaturan Pelacakan Lapangan**, **Canvassing > Pengaturan Klaim**, **Canvassing > Kebijakan Klaim**, **Canvassing > Komponen Klaim**. | daftar wilayah dan rute tidak kosong setelah diisi (perbaikan **BARU**). |
| 2 | **Periksa kendaraan dan muat barang**<br>**Canvassing > Inspeksi Kendaraan**, **Canvassing > Penitipan Stok Penjualan** 5 dus. | dijurnal ke persediaan titipan; **Canvassing > Penitipan Stok Penjualan > Saldo** benar. |
| 3 | **Seharian di ponsel**<br>**Canvassing > Survei Lapangan** (layar disederhanakan, **BARU**), **Canvassing > Kunjungan Canvassing**: check-in, foto bercap lokasi dan alamat, audit toko, pesanan, tagih, check-out. Matikan internet di tengah. | antrean offline terkirim sekali; waktu perangkat tercatat. |
| 4 | **Bukti dan temuan pasar**<br>**Canvassing > Laporan Foto**, **Canvassing > Audit Toko**, **Canvassing > Pesaing**, **Canvassing > Harga Pesaing**. | - |
| 5 | **Penyelesaian harian**<br>**Canvassing > Koleksi Survei**, **Canvassing > Penyelesaian Stok**, **Canvassing > Klaim**. | disetujui orang lain; batalkan kunjungan berfungsi. |
| 6 | **Kepemilikan pelanggan**<br>**Canvassing > Prospek** (kolam prospek), **Canvassing > Kepemilikan** (transfer, deteksi kembar). | - |
| 7 | **Target**<br>**Canvassing > Target Penjualan**, **Canvassing > Target Penjualan > Pencapaian**. | - |
| 8 | **Pantau**<br>**Canvassing > Pelacakan Langsung**, **Canvassing > Sesi Kerja**, **Dasbor > Canvassing**. | - |
| 9 | **Cari prospek lewat email**<br>**Penjangkauan > Pengaturan**, **Penjangkauan > Pengirim**, **Penjangkauan > Industri**, **Penjangkauan > tepat**, **Penjangkauan > Calon Pelanggan > Impor**, **Penjangkauan > Calon Pelanggan > Cari Area** (per daerah dari OpenStreetMap), **Penjangkauan > Template** (bantuan AI), **Penjangkauan > Kampanye** (persetujuan, pratinjau audiens), **Penjangkauan > Supresi**. | kirim hanya ke emailmu; berhenti langganan dihormati; batas kirim bekerja. |
| 10 | **Dari prospek ke uang**<br>jadikan satu prospek pelanggan dan jual.<br>Catat: aplikasi belum bisa menyebut omzet per kampanye. | - |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Check-in jauh dari toko | ditolak atau wajib alasan |
| Foto dari galeri saat dilarang | ditolak |
| Sales lain membuka kunjunganmu | ditolak |
| Ubah kampanye yang berjalan | ditolak |
| Kata terlarang di pesan | ditahan sebelum dijadwalkan |

## Cek laporan dan dasbor
**Laporan > Aktivitas Harian di Lapangan**, **Laporan > Koleksi Lapangan**, **Laporan > Jarak Lapangan Per Penjualan**, **Laporan > Klaim Lapangan Vs Jarak**, **Laporan > Pemberhentian Tidak Terkait Lapangan**, **Laporan > Pengecualian Lapangan**, **Laporan > Kepatuhan Geofencing**, **Laporan > Efektivitas Kunjungan**, **Laporan > Biaya Klaim Per Lead**, **Laporan > Tren Harga Pesaing**, **Laporan > Performa Kampanye Jangkauan**, **Dasbor > Pemakaian Penjangkauan**.

## Bukti akhir
Penyelesaian harian tanpa selisih yang tidak bernama.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Nilai uji untuk satu hari kerja Galuh (Sales: akun lapangan dengan izin terbatas, bukan pemilik).

| Langkah | Isi | Hitungan dan jurnal |
| --- | --- | --- |
| 1 Wilayah | Wilayah "Kota Utara"; rute Senin berisi 4 toko (Toko Makmur dan tiga pelanggan lain dari bab 3) | Urutan hasil optimasi terlihat di peta |
| 2 Muat | Titipan 5 dus Air mineral (120 botol) dari Gudang Pusat ke mobil Galuh | 120 x 2.000 = 240.000 pindah dari 1410 ke persediaan titipan (akun sesuai pemetaan kanvas); `balance` 120 botol |
| 3 Hari kerja | Check-in 4 toko; jual tunai 3 dus ke dua toko (72 botol x 2.500 = 180.000); tagih Toko Makmur 500.000 tunai; satu toko tutup; matikan internet saat toko ke-3 lalu nyalakan | Antrean offline terkirim satu kali; tidak ada dokumen ganda |
| 5 Penyelesaian | Uang disetor 180.000 + 500.000 = **680.000**; barang kembali 2 dus (48 botol); terjual 72 | Harus: bawa 120 = terjual 72 + kembali 48; selisih uang 0 |
| 7 Target | Target bulan ini 3.000.000 penjualan | Capaian 180.000 = 6% |
| 9 Prospek | Prospek "Toko Melati" diimpor, kampanye email berisi 1 penerima = email Anda sendiri | Kirim hanya ke emailmu; berhenti langganan menahan pengiriman berikutnya |
| 10 Prospek jadi uang | Jadikan "Toko Melati" pelanggan, jual 1 dus air | 1 x 60.000 (eceran 2.500 x 24); aplikasi belum menyebut omzet per kampanye (catat) |

### Cek silang
Persediaan titipan akhir = 0 setelah penyelesaian; stok Gudang Pusat turun 72 botol (yang terjual) dan 48 botol kembali. Uang setor 680.000 masuk kas/bank sesuai pemetaan; **Laporan > Koleksi Lapangan** memuat 500.000.
