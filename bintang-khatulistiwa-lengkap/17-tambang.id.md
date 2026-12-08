# Bab 17. Sinta di konsesi (rantai batubara)

Akun: Sinta (pengawas tambang, **sinta@bintang.test**; beri peran Tambang), Dian (admin). Sandi **Bintang#2026**. Cabang **Lapangan** (fitur **Tambang** menyala). PPN **11%**.

## Target
- Tonase seimbang dari pit sampai kapal.
- Harga mengikuti mutu.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Manajemen Cabang > Satuan Produk**, **Produk** (Dian) | Tambah satuan **ton** (jenis barang) dan **liter** (sudah ada). Tambah barang **Batubara** (SKU **BK-BTB-001**, satuan ton, kategori Bahan baku, modal 0, jual 0) dan **Solar** (SKU **BK-SLR-001**, satuan liter, beli **12.000**). Isi stok Solar **8.000 liter** lewat **Persediaan > Penyesuaian Stok** alasan **Selisih Lebih** (menambah 1410 dan 4502 sebesar 96.000.000; catat). | Dua barang ada; stok Solar 8.000 liter. |
| 2 | **Penambangan > Konfigurasi** | Pemetaan jurnal: Persediaan batubara **1410**, Biaya produksi tambang dibebankan **5544**, Beban royalti **5545**, Utang royalti **2112**, bank **1103**. Penjualan memakai pemetaan penjualan (1121, 4001, 2190). Aturan tambang: komoditas bawaan **Batubara**; blokir log produksi yang melampaui cadangan pit **nyala**; blokir penerimaan melebihi kapasitas stockpile **nyala**; log produksi harus diverifikasi sebelum stok bertambah **nyala**; peringatan susut proses di atas **5%**; toleransi pengiriman **2%**; dasar pengiriman **FOB, CIF**; kategori produk bahan bakar **Bahan baku**; cek kuota solar **nyala**; penyesuaian harga menurut mutu **nyala**; jurnal tambang butuh persetujuan **mati**. | Tersimpan. |
| 3 | **Penambangan > Situs**, **Pit**, **Gudang**, **Peralatan**, **Cost Categories**, **Parameter Kualitas**, **Tarif Royalty** | Situs **Konsesi Utara**. Pit **P1** dan **P2**. Gudang/tumpukan **Pit-A** (jenis tambang) dan **Pelabuhan-1** (jenis pelabuhan). Peralatan **Excavator 01**. Kategori biaya **Bahan Bakar**. Parameter mutu **Kalori** (GAR, kcal/kg), **Abu** (%), **Sulfur** (%). Tarif royalti **3%** dari nilai penjualan. | Master tersimpan. |
| 4 | **Penambangan > Rencana Produksi**, **Log Produksi**, **Catatan Peralatan** | Rencana bulan ini **1.000 ton**. Log produksi **P1** hari ini **1.000 ton**, kalori **5.000**, ke tumpukan Pit-A. Catatan peralatan Excavator 01: **8 jam**. | Stok Pit-A **1.000 ton**. |
| 5 | **Penambangan > Perintah Kerja**, **Pengeluaran Material** | Perintah kerja perbaikan **Excavator 01**. Pengeluaran Solar **5.000 liter × 12.000 = 60.000.000** untuk alat berat. Kuota solar bulan ini **6.000 liter**; coba pengeluaran kedua **2.000 liter**. | Pengeluaran pertama berhasil; yang kedua (total 7.000 > 6.000) diperingatkan atau diblokir. |
| 6 | **Penambangan > Pengangkutan**, **Order Proses**, **Kualitas Stok**, **Rekonsiliasi Survei** | Angkut **950 ton** dari Pit-A ke Pelabuhan-1. Order proses: campur dua tumpukan dalam satu perintah. Survei pit menemukan sisa **50 ton**. | Tonase pit 1.000 = pelabuhan **950** + sisa pit **50**; selisih survei (bila ada) menjadi draf penyesuaian stok. |
| 7 | **Penambangan > Kontrak Penjualan**, **Pengiriman** | Kontrak: pembeli **PT Pembeli Daya**, kalori **5.000**, harga **800.000 per ton**. Aturan mutu: tiap **100 kalori di bawah 5.000 harga turun 2%**. Kapal **MV-01** memuat **900 ton** dari Pelabuhan-1. | Penjualan 900 × 800.000 = **720.000.000**; sisa di pelabuhan 950 − 900 = **50 ton**. |
| 8 | **Penambangan > Nota Kredit Kualitas** | Hasil lab **4.900 kalori**. Buat faktur dari kontrak lalu nota kredit mutu. Nota kredit mutu = selisih kalori vs kontrak × tonase × tarif; hasil yang diharapkan sesuai tabel mutu di bab ini. | Kredit mutu 2% × 720.000.000 = **14.400.000**; tagihan bersih **705.600.000** (sebelum PPN). |
| 9 | **Penambangan > Proses Costing**, **Royalti**, **Jurnal yang Ditahan** | Jalankan costing run: biaya solar 60.000.000 dialokasikan ke 1.000 ton = **60.000 per ton**. Jalankan royalti **dua kali**. | Royalti hanya atas **900 ton** yang dikapalkan: 3% × 720.000.000 = **21.600.000**, sekali walau dijalankan dua kali. |

### Jurnal
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Biaya produksi dialokasi ke stok | 1410 (batubara) 60.000.000 | 5544: 60.000.000 |
| Faktur 900 ton | 1121: 720.000.000 + PPN | 4001: 720.000.000; 2190: PPN |
| Nota kredit mutu | 4001 (potongan) 14.400.000 + PPN | 1121 |
| Royalti 900 ton | 5545: 21.600.000 | 2112: 21.600.000 |
| Harga pokok 900 ton | 5010 | 1410 |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Angkut **1.200 ton** padahal stok tumpukan 1.000 | Ditolak |
| Terima angkutan yang belum berangkat | Ditolak |
| Susut 100 ton tanpa alasan | Ditolak |
| Hapus pit atau situs yang dirujuk dokumen | Ditolak |

## Periksa laporan dan dasbor
**Dasbor > Penambangan**, **Laporan > Produksi Pertambangan**, **Pengangkutan Tambang**, **Kualitas Penambangan**, **Royalti Pertambangan** (21.600.000), **Pemanfaatan Peralatan Pertambangan**, **Rekonsiliasi Survei Penambangan**.

## Bukti akhir
Produksi 1.000 = kapal 900 + stok pelabuhan 50 + stok pit 50 (tanpa susut tak bernama).
