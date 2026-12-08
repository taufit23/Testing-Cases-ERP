# Bab 7. Edo membuat keripik

Akun: Edo (produksi dan mutu; beri peran Produksi bila perlu), Dian (admin). Syarat: bab 3 dan 5 selesai (stok singkong ≥ 60 kg, minyak ≥ 15 liter, plastik kemasan ≥ 300).

## Target
- Biaya per bungkus bisa dihitung ulang.
- Waktu kerja tercatat.
- Produk gagal tidak lolos.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Produksi > Konfigurasi** (Dian) | Pemetaan jurnal: Persediaan **1410**, Barang dalam proses **1416 Persediaan Barang Dalam Proses**, Tenaga kerja langsung **5542**, Overhead **5543**. Periksa dan catat bila beda. Aturan produksi: gudang bahan baku bawaan **Gudang Dapur**, gudang barang jadi bawaan **Gudang Dapur**; boleh mengeluarkan bahan melebihi kebutuhan **mati**; kelebihan produksi maksimum **10%**; reject yang masih wajar sebelum dianggap kerugian produksi **3%**; keluarkan sisa bahan otomatis saat selesai **mati**; perubahan resep (BOM) perlu persetujuan **nyala**; kartu kerja harus urut operasi **nyala**; saat stok bahan kurang **blokir**; metode pembagian biaya **per nilai**; mode jurnal **Otomatis**. | Tersimpan. |
| 2 | **Produksi > Pusat Kerja**, **Rute Produksi** | Pusat kerja **Dapur Goreng** (kapasitas 8 jam). Rute **Keripik**: operasi **Goreng**, pusat kerja Dapur Goreng. | Tersimpan. |
| 3 | **Produksi > Resep Produksi (BOM)** | BOM **Keripik 100 g**, hasil **100 bungkus**: **Singkong 20 kg**, **Minyak goreng 4 liter**, **Plastik kemasan 100 pcs**. Tenaga kerja dan overhead **0**. Buka **Resep Produksi > Laporan**. | Biaya: 20×5.000 + 4×18.000 + 100×200 = 100.000 + 72.000 + 20.000 = **192.000**, yaitu **1.920 per bungkus** sebelum susut. |
| 4 | **Produksi > Perubahan Resep Produksi** | Ubah Minyak goreng **4 liter → 5 liter** (versi 2). Setujui. Isi alasan perubahan **Resep disesuaikan**, tanggal berlaku **hari ini**. Resep versi 1 tetap terbaca untuk pesanan lama. | Versi 2 = **210.000** per 100 bungkus. Perintah lama tetap memakai versi 1 (192.000). |
| 5 | **Produksi > Pesanan Produksi** | Pesanan: **Keripik 100 g**, **100 bungkus**, memakai **versi 1**. Keluarkan bahan. Coba juga memilih bahan pengganti (Minyak goreng diganti produk lain) lalu batalkan. | Stok bahan turun persis (singkong −20, minyak −4, plastik −100). Jurnal Dr 1416 **192.000** / Cr 1410 192.000. |
| 6 | **Produksi > Kartu Pekerjaan**, **Kartu Kerja > Layar Operator** (tablet) | Operasi **Goreng**: **Mulai 08.00**, **Jeda 08.30**, **Lanjut 08.45**, **Selesai 09.30**. Satu pesanan produksi **100 bungkus**; pada kartu pekerjaan tekan tombol berurutan sesuai jam di kolom ini. Total waktu kerja bersih = **(08.30−08.00)+(09.30−08.45) = 105 menit**. | Waktu kerja bersih **60 menit** (jeda 15 menit tidak dihitung). |
| 7 | **Produksi > Pesanan Produksi** (hasil) | Catat hasil: **95 baik**, **5 rusak**. Susut di atas toleransi masuk akun **Kerugian Produksi**. Selesaikan. Toleransi susut di konfigurasi **3%**; 5 dari 100 = 5% (di atas toleransi), kelebihan 2 bungkus jadi kerugian **9.600**. | Stok keripik **+95**. Jurnal: Dr 1410 95 × 1.920 = **182.400**; Dr Kerugian Produksi **9.600**; Cr 1416 192.000. Saldo 1416 kembali **0**. |
| 8 | **Produksi > Pesanan Produksi** (kedua) | Pesanan kedua **Keripik 100 g**, **120 bungkus**, versi 1, **tanpa susut** (bahan: singkong 24 kg, minyak 4,8 liter, plastik 120). Selesaikan dengan hasil 120 baik. | Stok keripik **215** (95 + 120), harga pokok tetap **1.920**. Cukup untuk penjualan 200 bungkus di bab 8. |
| 9 | **Produksi > Pesanan Kit** | Tambah barang **Hampers** (SKU **BK-HMP-001**, satuan unit, jual **80.000**). Paket: **2 bungkus Keripik 100 g + 1 dus Air mineral**. **Rakit 2 paket**, lalu **bongkar 1 paket**. | Rakit: komponen turun 4 bungkus + 2 dus (48 botol). Bongkar 1: 2 bungkus + 1 dus kembali dengan nilai harga pokok awal. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Keluarkan **Singkong 5.000 kg** (melebihi stok) | Ditolak |
| BOM berputar (Keripik butuh Keripik) | Ditolak |
| Batalkan pesanan saat bahan sudah keluar | Ditolak atau bahan dikembalikan dulu |
| Pesanan **10.000 bungkus** dengan bahan kurang | Diperingatkan (perhitungan kebutuhan otomatis belum ada) |

## Periksa laporan dan dasbor
**Dasbor > Produksi**, **Laporan > Produksi Selesai**, **Barang dalam Proses** (kosong), **Varian Produksi**, **Sisa Bahan Dan Hasil**, **Produktivitas Kartu Pekerjaan**, **Pemanfaatan Pusat Kerja**.

## Bukti akhir
Nilai bahan keluar **192.000** = barang jadi **182.400** + kerugian **9.600**.
