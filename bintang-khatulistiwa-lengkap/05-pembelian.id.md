# Bab 5. Clara belanja

Akun: Clara (pembelian, buat dokumen), Umar (keuangan, setujui dan lepas pembayaran), Bayu (gudang, terima barang). PPN **11%**. Syarat: bab 3 selesai.

## Target
- Satu rantai penuh: permintaan sampai lunas.
- Faktur cocok dengan pesanan dan penerimaan.
- Harga pokok memuat ongkos angkut.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Pembelian > Aturan Pembelian** (Dian) | Pencocokan faktur **tiga arah** (pesanan, penerimaan, faktur), toleransi **0%**; mode jurnal **GR/IR**; tahan barang untuk diperiksa **hidup**; anggaran **mati**. Periksa pemetaan jurnal di **Pembelian > Aturan Pembelian > Pemetaan Jurnal**: Persediaan 1410, Barang diterima belum ditagih 2105, PPN Masukan 1424, Utang 2102, Bank 1103, Biaya perolehan ditangguhkan 1425. Catat bila beda. | Tersimpan; pemetaan sesuai atau perbedaannya tercatat. |
| 2 | **Pembelian > Aturan Pengurutan Ulang**, **Saran Pemesanan Ulang** | Aturan untuk **Air mineral**: titik pesan **100 botol**, isi sampai **480 botol**, pemasok CV Mata Air. Kurangi stok air hingga di bawah 100 (penyesuaian stok −1.320), buka Saran Pemesanan Ulang, jalankan dua kali. | Usulan muncul saat stok di bawah titik; dijalankan dua kali tidak menggandakan. (Kembalikan stok air dengan penyesuaian +1.320.) |
| 3 | **Pembelian > Permintaan Pembelian** (Clara) | Satu permintaan, tiga baris: **Air mineral 20 dus** (= 480 botol), **Singkong 100 kg**, **Minyak goreng 40 liter**. Ajukan; Umar menyetujui. | Menunggu persetujuan lalu disetujui; nomor berawalan PST. |
| 4 | **Pembelian > Batch RFQ**, **Penawaran Pembelian** | Batch RFQ untuk tiga barang di atas ke **CV Mata Air**, **PT Tani Sejahtera**, **UD Minyak Jaya**. Isi jawaban per pemasok (harga per satuan): CV Mata Air air **2.000**, singkong **5.200**, minyak **18.500**; PT Tani Sejahtera air **2.200**, singkong **5.000**, minyak **19.000**; UD Minyak Jaya air **2.100**, singkong **5.500**, minyak **18.000**. Pilih pemenang termurah per barang. | Perbandingan per barang; pemenang: air CV Mata Air, singkong PT Tani Sejahtera, minyak UD Minyak Jaya. Satu barang satu pemenang. |
| 5 | **Pembelian > Pesanan Pembelian** (Clara) | **PO-1** pemasok CV Mata Air: Air mineral **480 botol × 2.000**, PPN 11%, gudang Gudang Pusat. **PO-2** pemasok PT Tani Sejahtera: Singkong **100 kg × 5.000** dan Minyak goreng **40 liter × 18.000**, PPN 11%. **PO-3** pemasok PT Tani Sejahtera: Obat batuk **100 botol × 12.000**, PPN 11%. Setujui semuanya. | PO-1: 960.000 + PPN 105.600 = **1.065.600**. PO-2: 1.220.000 + PPN 134.200 = **1.354.200**. PO-3: 1.200.000 + 132.000 = **1.332.000**. |
| 6 | **Pembelian > Perjanjian Induk**, **Jadwal Berulang** | Perjanjian induk **CV Mata Air** untuk Air mineral: kuota **2.000 botol**, harga **2.000**, berlaku 01-01-2026 s.d. 31-12-2026. Rilis satu pesanan **500 botol**, lalu coba rilis **1.600 botol**. Jadwal berulang: Air mineral **480 botol** tiap **tanggal 1** setiap bulan. | Rilis 500 diterima; rilis 1.600 (total 2.100 > kuota 2.000) **ditolak**. Jadwal membuat usulan bulanan. |
| 7 | **Pembelian > Penerimaan Pembelian** (Bayu) | Terima PO-1: air **480** penuh. Terima PO-2: singkong **95 datang, 5 rusak ditolak, 90 diterima baik**; minyak **40**. Terima PO-3: obat batuk **100**, **Lot LOT-OBT-2026-01**, kedaluwarsa **31-12-2027**. | Stok bertambah hanya sebanyak yang diterima baik (singkong +90); sisa pesanan singkong terbuka (10). Nilai masuk: air 960.000; singkong + minyak 90×5.000 + 40×18.000 = **1.170.000**; obat 1.200.000. |
| 8 | **Pembelian > Faktur Pembelian** (Clara) | Faktur air: nomor pemasok **INV-MA-001**, **1.065.600**. Faktur PO-2 atas yang diterima: nomor **INV-TS-001**, singkong 90 + minyak 40 = 1.170.000 + PPN **128.700** = **1.298.700**. Coba dulu tagih singkong **100** (bukan 90). Faktur obat: **INV-TS-002**, **1.332.000**. | Tagih 100 untuk 90 yang diterima ditahan atau diperingatkan sesuai aturan; faktur benar diterima. Setujui semua faktur. |
| 9 | **Pembelian > Tagihan Pembayaran Pembelian** (Clara buat, Umar lepas) | Faktur INV-TS-001 dua termin dari rekening **BCA** (transfer): termin 1 **50% = 649.350**, termin 2 sisanya **649.350**. Clara membuat; **Umar** melepas transfer. | Pembuat tidak bisa melepas sendiri. Utang berkurang 649.350 setelah termin 1. |
| 10 | **Pembelian > Konfigurasi Biaya Pembelian**, **Kotak Masuk Biaya Pembelian**, **Faktur Biaya Pembelian** | Tambah kontak pemasok **CV Ekspedisi Cepat**. Faktur biaya: **300.000** (jenis biaya Ongkos Angkut), dialokasikan ke singkong dan minyak menurut nilai (singkong 450.000, minyak 720.000). | Harga pokok naik: singkong +**115.385** (≈ 6.282 per kg), minyak +**184.615**. **Laporan > Biaya Landed** cocok. |
| 11 | **Pembelian > Retur Pembelian** | Retur **3 kg singkong** dari faktur INV-TS-001: 3 × 5.000 = **15.000** + PPN **1.650** = **16.650**. | Stok, utang, dan pajak turun bersama. Utang INV-TS-001 setelah retur dan termin 1: 1.298.700 − 16.650 = **1.282.050** total; sisa dibayar 632.700. |

### Jurnal yang harus terbentuk (mode GR/IR)
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Terima air 480 | 1410: 960.000 | 2105: 960.000 |
| Terima singkong 90 + minyak 40 | 1410: 1.170.000 | 2105: 1.170.000 |
| Terima obat batuk 100 | 1410: 1.200.000 | 2105: 1.200.000 |
| Faktur air | 2105: 960.000; 1424: 105.600 | 2102: 1.065.600 |
| Faktur singkong + minyak | 2105: 1.170.000; 1424: 128.700 | 2102: 1.298.700 |
| Faktur obat | 2105: 1.200.000; 1424: 132.000 | 2102: 1.332.000 |
| Bayar termin 1 | 2102: 649.350 | 1103: 649.350 |
| Faktur ongkos angkut 300.000 | 1410 naik 300.000 (langsung atau lewat 1425) | 2102: 300.000 |
| Retur 3 kg | 2102: 16.650 | 1410: 15.000; 1424: 1.650 |

Nilai persediaan 1410 yang bertambah dari bab ini (di luar saldo awal bab 3): 960.000 + 1.170.000 + 1.200.000 + 300.000 − 15.000 = **3.615.000**.

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Terima air **500** padahal dipesan 480 | Ditolak |
| Masukkan faktur pemasok **INV-MA-001** dua kali | Dicegah atau muncul di **Laporan > Duplikasikan Faktur** |
| Bayar faktur yang belum disetujui | Ditolak |
| Retur **100 kg** padahal diterima 90 | Ditolak |
| Tekan Simpan dua kali dengan jaringan lambat | Satu dokumen saja |
| Buat faktur bertanggal di bulan yang sudah ditutup | Ditolak |

## Periksa laporan dan dasbor
**Dasbor > Pembelian**, **Laporan > Pesanan Pembelian Terbuka**, **Analisis Pembelian**, **Riwayat Harga Pembelian**, **Analisis Retur Pembelian**, **Diterima Tidak Ditagih** (kosong setelah semua faktur masuk; 2105 bersaldo 0), **Lead Time Pengadaan**, **Pelacak Pengadaan**, **Kinerja Pemasok**, **Buku Besar Pemasok**, **Umur Utang**, **Utang Logistik**: tiap angka bisa ditelusuri ke dokumen di atas.

## Bukti akhir
**Laporan > Buku Besar Pemasok** CV Mata Air = faktur − bayar − retur dan sama dengan akun utang; untuk PT Tani Sejahtera saldo faktur INV-TS-001 = **1.282.050 − 649.350 = 632.700** setelah termin 1.
