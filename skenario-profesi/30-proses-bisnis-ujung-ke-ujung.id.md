# 12 proses bisnis ujung ke ujung

Berkas profesi menguji **satu orang**. Berkas ini menguji **serah terima antar orang**: di situlah data biasanya hilang, dobel, atau tidak sampai ke akuntansi.

Setiap langkah ditulis `profesi (berkas)`. Rincian halamannya ada di berkas profesi itu.

**Status dukungan** diperiksa dari daftar halaman dan pencarian di kode, **belum** dengan menjalankannya:

| Status | Arti |
| --- | --- |
| Didukung | Semua mata rantai punya halaman |
| Sebagian | Ada mata rantai yang tidak ditemukan; disebut di bagian "Putus di" |

## P01. Procure to Pay: dari butuh barang sampai pemasok dibayar. **Didukung**

- **Kenapa ada:** uang hanya keluar untuk barang yang diminta, dipesan, dan benar-benar datang.
- **Rantai:** minta (04) → penawaran dan pesanan (04) → setujui (02) → terima (03/04) → faktur (04) → bayar (04/09) → jurnal (10) → rekonsiliasi bank (09).
- **Periksa di tiap serah terima:** jumlah pesan, terima, dan tagih sama; stok naik sekali; utang muncul sekali lalu nol.
- **Bukti uang:** persediaan bertambah, utang timbul, kas berkurang.
- **Kondisi tidak normal:** terima sebagian, tolak, retur setelah faktur, bayar termin, ongkir menyusul.

## P02. Order to Cash: dari pesanan sampai uang diterima. **Didukung**

- **Kenapa ada:** barang keluar harus berujung uang masuk.
- **Rantai:** penawaran → pesanan (07) → kirim (07/03) → faktur → terima bayar (07) → penyelesaian penyedia (09) → jurnal (10).
- **Periksa:** stok turun sebanyak kiriman; piutang sama dengan faktur; harga pokok tercatat.
- **Bukti uang:** pendapatan, harga pokok, PPN keluaran, kas.
- **Tidak normal:** batas kredit terlampaui, kirim sebagian, retur setelah lunas.

## P03. Record to Report: dari transaksi sampai laporan. **Didukung**

- **Rantai:** transaksi semua profesi → jurnal (10) → rekonsiliasi (09) → revaluasi, penyusutan → tutup periode → laporan → konsolidasi (10).
- **Periksa:** neraca seimbang; setiap dokumen selesai punya jurnal; nilai stok sama dengan akun persediaan.
- **Tidak normal:** jurnal di periode tertutup, dokumen tanpa jurnal, buka kembali periode.

## P04. Hire to Retire: dari lamaran sampai keluar. **Didukung, cek penutupnya**

- **Rantai:** lowongan → lamaran → tawaran (11) → onboarding → absen dan cuti (11/12) → gaji, THR, pajak (12) → kinerja dan karier (11) → offboarding (11) → bebas tanggungan barang (13) → bukti potong (12).
- **Periksa:** data tidak diketik ulang antar tahap; setelah keluar, orang itu tidak ikut gaji berikutnya dan tidak bisa login.
- **Cek khusus:** jalankan offboarding di `hrm/employee-lifecycles`, lalu coba login dan proses gaji. Gue belum memastikan keduanya otomatis tertutup.

## P05. Plan to Produce: dari rencana sampai barang jadi. **Sebagian**

- **Rantai:** BOM (14) → beli bahan (04) → perintah produksi → kartu kerja → inspeksi → barang jadi (14) → jual (07).
- **Putus di:** tidak ditemukan perencanaan kebutuhan bahan dari ramalan permintaan (MRP). Rencananya kamu hitung sendiri.
- **Periksa:** bahan berkurang sesuai BOM; biaya jadi masuk harga pokok saat dijual.

## P06. Inventory to Fulfillment: dari stok sampai pesanan terpenuhi. **Sebagian**

- **Rantai:** stok dan batas minimum (03) → isi ulang (04) → pindah gudang (03) → pesanan → kirim (07) → opname (03).
- **Putus di:** tidak ditemukan halaman daftar ambil (picking), pengepakan, atau lokasi rak.
- **Periksa:** stok sama di setiap laporan setelah tiap langkah.

## P07. Acquire to Retire: aset dari beli sampai dilepas. **Sebagian**

- **Rantai:** beli (04) → daftar aset (10) → penyusutan bulanan → perawatan (13) → pelepasan lewat tombol di halaman detail aset (10).
- **Putus di:** tidak ditemukan sambungan otomatis dari faktur pembelian ke daftar aset; aset diisi terpisah.
- **Periksa:** perolehan **tidak** tercatat dua kali (dari faktur dan dari aset). Ini risiko utama proses ini.

## P08. Lead to Opportunity: dari prospek sampai peluang. **Sebagian**

- **Rantai:** impor atau cari prospek (08) → kampanye → calon lapangan → kunjungan → ubah jadi pelanggan (08).
- **Putus di:** tidak ditemukan tahap "peluang" dengan nilai perkiraan dan peluang menang (pipeline CRM). Calon langsung menjadi pelanggan.
- **Periksa:** orang yang sama tidak tercatat dua kali sebagai prospek, calon, dan pelanggan.

## P09. Quote to Order: dari penawaran sampai pesanan. **Didukung**

- **Rantai:** permintaan penawaran publik (20) atau manual → `sales/quotations` → diterima → pesanan (07).
- **Periksa:** harga dan pajak sama persis; satu penawaran satu pesanan.
- **Tidak normal:** kedaluwarsa, diubah setelah diterima.

## P10. Campaign to Revenue: dari kampanye sampai penjualan. **Sebagian**

- **Rantai:** kampanye (08) atau promo (05) → pelanggan membeli → POS atau penjualan → laporan.
- **Putus di:** tidak ditemukan penanda kampanye email pada dokumen penjualan, jadi pendapatan per kampanye email tidak bisa dihitung. Promo di kasir bisa diukur lewat `reports/promo-effectiveness`.

## P11. Project to Profit: dari proyek sampai untung rugi. **Didukung**

- **Rantai:** proyek (17) → tugas dan jam → persetujuan → faktur → bayar → margin.
- **Periksa:** pendapatan proyek berasal dari faktur bertanda proyek; biaya jam memakai kartu tarif; biaya lain (klaim, pembelian) benar-benar ikut atau tidak.

## P12. Subscription to Revenue: dari langganan sampai pendapatan. **Sebagian**

- **Rantai:** daftar (20) → onboarding → paket → tagihan → bayar → pantau (01).
- **Putus di:** tidak ditemukan pembuatan jurnal akuntansi dari tagihan langganan platform, juga pengakuan pendapatan bertahap. Pendapatan hanya terlihat di laporan langganan.
- **Tidak normal:** percobaan habis, telat bayar, naik dan turun paket.

## Lembar hasil

| Proses | Lulus / gagal / mentok | Putus di langkah | Angka uang cocok? |
| --- | --- | --- | --- |
