# Bab 8. Farhan menjual ke Toko Makmur

## Target
- Penawaran sampai lunas tanpa ketik ulang.
- Batas kredit bekerja.
- Portal hanya menampilkan milik sendiri.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Aturan dan pemetaan jurnal**<br>**Penjualan > Konfigurasi Penjualan**, **Penjualan > Konfigurasi Jurnal Penjualan**. | - |
| 2 | **Penawaran**<br>**Penjualan > Penawaran**. 20 dus x 57.500 + 200 x 8.000 = 2.750.000; PPN 302.500; total 3.052.500. | setelah disetujui menunggu jawaban pelanggan (perbaikan **BARU**). Formulir minta penawaran publik (**halaman publik Minta Penawaran**) tidak galat untuk pemohon baru. |
| 3 | **Pesanan dan batas kredit**<br>**Penjualan > Pesanan Penjualan**; lalu pesanan kedua sampai total melewati 5.000.000. | tertahan untuk persetujuan. |
| 4 | **Kirim bertahap**<br>**Penjualan > Pengiriman Penjualan** 60% dulu. | sisa terlihat di **Laporan > Pesanan Penjualan Terbuka**. |
| 5 | **Dikirim langsung pemasok**<br>**Penjualan > Dropship** untuk satu baris. | stok gudang tidak bergerak. |
| 6 | **Faktur dan bayar**<br>**Penjualan > Faktur Penjualan**, **Penjualan > Tagihan Pembayaran Penjualan** dua kali; satu lewat tautan bayar (**Keuangan > Pembayaran Online**). | status sebagian lalu lunas; faktur total nol tidak bisa diajukan. |
| 7 | **Retur**<br>**Penjualan > Retur Penjualan** 5 bungkus. | nilai retur memuat PPN dengan benar (perbaikan **BARU**). |
| 8 | **Valuta asing**<br>faktur 100 USD, kurs berubah saat dibayar. | - |
| 9 | **Portal pelanggan dan pemasok**<br>**Manajemen Cabang > Akun Portal**, **Manajemen Cabang > Pengaturan Portal**; dari jendela lain **halaman Masuk Portal** lalu `portal` sebagai Toko Makmur: lihat tagihan, terima penawaran, pesan ulang, ajukan retur. Sebagai pemasok: tanggapi pesanan, isi harga penawaran, kirim faktur. Tangani di **Manajemen Cabang > Permohonan Portal**. | hanya data sendiri; setiap permintaan sampai ke staf dengan pemberitahuan. |
| 10 | **Komisi**<br>**SDM > Aturan Komisi**, **SDM > Komisi**. | - |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Terima bayaran lebih dari tagihan | bawaan ditolak (`overpayment_policy` = reject); bila diubah ke "uang muka", kelebihan tercatat sebagai uang muka pelanggan di **Keuangan > Uang Muka** |
| Pelanggan portal mengubah alamat ke tagihan pelanggan lain | tidak ditemukan |
| Tanggal sepakat sebelum tanggal penawaran | ditolak |
| Retur dua kali melebihi kiriman | ditolak |
| Dobel klik konversi penawaran | satu pesanan |

## Cek laporan dan dasbor
**Dasbor > Penjualan**, **Laporan > Analisis Penjualan**, **Laporan > Margin Kotor**, **Laporan > Analisis Diskon**, **Laporan > Efektivitas Promosi**, **Laporan > Konversi Penawaran**, **Laporan > Kinerja Tenaga Penjualan**, **Laporan > Realisasi Target Penjualan**, **Laporan > Analisis Retur Penjualan**, **Laporan > Buku Besar Pelanggan**, **Laporan > Umur Piutang**, **Laporan > Kinerja Pengiriman**, **Laporan > Pembayaran Komisi**, **Laporan > Kewajiban Cashback**.

## Bukti akhir
Saldo Toko Makmur di aplikasi sama dengan yang terlihat di portalnya.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (**Penjualan > Konfigurasi Jurnal Penjualan**): 1121 Piutang Usaha, 4001 Penjualan, 4012 Retur Penjualan, 2190 Utang Pajak (PPN Keluaran), 5010 Beban Pokok Penjualan, 1410 Persediaan Barang Dagang, selisih kurs ke akun yang dipetakan. **Periksa pemetaan klien dulu**; bila akun kas pemetaan penjualan mengarah ke `1101 Kas dan Setara Kas` (induk), catat sebagai temuan karena bab 3 melarang akun induk.

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 2 Penawaran | Toko Makmur; Air mineral 20 dus @57.500 (harga khusus yang diketik, sengaja beda dari daftar harga Grosir 2.300 x 24 = 55.200); Keripik 200 @8.000; PPN 11% | 1.150.000 + 1.600.000 = 2.750.000; PPN 302.500; **3.052.500** |
| 3 Batas kredit | Pesanan kedua 2.500.000 | 3.052.500 + 2.500.000 melewati batas 5.000.000: tertahan persetujuan |
| 4 Kirim | Pengiriman 1: 12 dus air + 120 bungkus (60%); pengiriman 2: sisanya | Dr 5010 / Cr 1410 sebesar harga pokok: air 480 x 2.000 = 960.000 + keripik 200 x 1.920 = 384.000 = **1.344.000** untuk seluruh pesanan |
| 6 Faktur | Faktur penuh atas yang terkirim | Dr 1121: 3.052.500; Cr 4001: 2.750.000; Cr 2190: 302.500 |
| 6 Bayar | Bayar 1: 1.526.250 tunai/transfer; Bayar 2 lewat tautan bayar: 1.526.250 | Dr 1103 Bank (atau kas); Cr 1121. Status sebagian lalu lunas |
| 7 Retur | 5 bungkus | 5 x 8.000 = 40.000 + PPN 4.400 = **44.400**: Dr 4012: 40.000; Dr 2190: 4.400; Cr 1121: 44.400; stok kembali Dr 1410 / Cr 5010: 9.600 |
| 8 Valuta | Faktur 100 USD kurs 16.000 (= 1.600.000); dibayar saat kurs 16.200 | Dibayar 1.620.000; selisih 20.000 ke akun keuntungan selisih kurs; piutang USD nol |

Tagihan bersih Toko Makmur setelah retur: 3.052.500 - 44.400 = **3.008.100** (bab 24). Jangan lupa: **stok keripik harus 215 sebelum langkah ini** (lihat catatan bab 7).

### Cek silang
**Laporan > Umur Piutang** Toko Makmur dan saldo piutang pelanggan = akun 1121 dikurangi saldo awal (bab 3: 4.000.000 piutang pelanggan lama). **Laporan > Buku Besar Pelanggan** sama dengan portal Toko Makmur.
