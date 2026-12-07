# Bab 19. Umar menutup bulan

## Cerita
Semua kejadian di bab sebelumnya bermuara di buku Umar. Ia harus membuktikan angkanya, lalu menguncinya.

## Target
- [ ] Semua transaksi berjurnal.
- [ ] Rincian sama dengan buku besar.
- [ ] Periode terkunci.

## Langkah

### 1. Jurnal
- **Kerjakan:** `accounting/journals`, `accounting/journals/create-bulk`, `accounting/journals/edit-bulk`, `accounting/general-ledger`. [AK-02](../skenario-profesi/kasus-uji/akuntansi/AK-02-jurnal-dan-pembalikan.id.md)
- **Harus:** yang terposting hanya bisa dibalik.

### 2. Jurnal berulang (**BARU**)
- **Kerjakan:** `accounting/recurring-journals`: sewa dibayar di muka 12.000.000 untuk 12 bulan (1.000.000 per bulan). [AK-08](../skenario-profesi/kasus-uji/akuntansi/AK-08-jurnal-berulang-dan-amortisasi.id.md)

### 3. Biaya operasional
- **Kerjakan:** `expense/expenses`.

### 4. Bank
- **Kerjakan:** `finance/bank-statement-imports` (templat Excel, **BARU**), `finance/bank-rules`, `finance/bank-reconciliations`, `finance/payment-settlements`. [AK-05](../skenario-profesi/kasus-uji/akuntansi/AK-05-rekonsiliasi-bank.id.md)

### 5. Anggaran
- **Kerjakan:** `accounting/budgets`, `reports/budget-vs-actual`.

### 6. Aset tetap
- **Kerjakan:** `fixed-assets/assets`, `fixed-assets/depreciation-runs`: metode baru, ubah estimasi, revaluasi, susut massal (**BARU**), lalu lepas satu aset. [AK-06](../skenario-profesi/kasus-uji/akuntansi/AK-06-aset-seumur-hidup.id.md)

### 7. Mata uang asing (**BARU**)
- **Kerjakan:** `accounting/currency-revaluations`, `reports/foreign-currency-position`.

### 8. Pajak
- **Kerjakan:** `reports/vat-detail`, `reports/tax-summary`, `reports/withholding-register`, `dashboard/tax`. [AK-07](../skenario-profesi/kasus-uji/akuntansi/AK-07-ppn-sebulan.id.md)

### 9. Cocokkan semua rincian
- **Kerjakan:** daftar [AK-10](../skenario-profesi/kasus-uji/akuntansi/AK-10-sub-buku-sama-dengan-buku-besar.id.md).

### 10. Tutup dan kunci
- **Kerjakan:** `client-master/accounting-period`, lalu coba transaksi bertanggal mundur dari semua modul. [AK-03](../skenario-profesi/kasus-uji/akuntansi/AK-03-periode-tutup-kunci.id.md) [SK-10](../skenario-profesi/kasus-uji/stok/SK-10-transaksi-bertanggal-mundur.id.md)

### 11. Konsolidasi tiga cabang (**BARU**)
- **Kerjakan:** `accounting/consolidation-groups`, `accounting/consolidation-runs`. [AK-09](../skenario-profesi/kasus-uji/akuntansi/AK-09-konsolidasi.id.md)

### 12. Akuntan luar (**BARU**)
- **Kerjakan:** `accounting/external-accountants` undang Vikri; Vikri membaca, mencatat temuan di `accounting/accountant-findings`, mengunduh paket akhir tahun; cabut aksesnya.
- **Harus:** Vikri tidak bisa mengubah apa pun; aksesnya tercatat; setelah dicabut langsung tertutup.

### 13. Tutup tahun
- **Kerjakan:** `client-master/fiscal-year` (paling akhir, di data uji). [AK-04](../skenario-profesi/kasus-uji/akuntansi/AK-04-tutup-tahun.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Posting tidak seimbang | ditolak |
| Penyusutan bulan sama dua kali | ditolak |
| Kunci periode yang belum ditutup | ditolak |
| Akun klien lain di isian | ditolak, isiannya disebut (**BARU**) |

## Sapu halaman
`dashboard/accounting`, `dashboard/fixed-assets`, `reports/trial-balance`, `reports/balance-sheet`, `reports/income-statement`, `reports/cash-flow-statement`, `reports/equity-changes`, `reports/statement-notes`, `reports/comparative-balance-sheet`, `reports/comparative-income-statement`, `reports/income-by-business-unit`, `reports/income-by-cost-center`, `reports/expense-analysis`, `reports/journal-audit`, `reports/cash-forecast`, `reports/bank-reconciliations`, `reports/bank-unmatched`, `reports/gateway-reconciliation`, `reports/payout-report`, `reports/fixed-asset-register`, `reports/depreciation-schedule`.

## Bukti selesai
Neraca seimbang, laporan bulan terkunci tidak berubah seminggu kemudian.

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun yang dipakai (kode dari buku akun klien; periksa ada): 1102 Kas Kecil, 1103 Bank, 1121 Piutang Usaha, 1410 Persediaan Barang Dagang, 1421 Beban Dibayar di Muka, 1530 Akumulasi Penyusutan - Aset Tetap Lainnya, 2102 Utang Usaha, 2190 Utang Pajak, 5314 Beban Penyusutan dan Amortisasi, 5315 Beban Sewa, 5322 Beban Umum dan Administrasi, 4511 Pendapatan Bunga, 5405 Kerugian Penjualan Aset selain Persediaan.

| Langkah | Isi | Hitungan dan jurnal |
| --- | --- | --- |
| 1 Jurnal manual | Beban listrik yang belum ditagih 750.000 | Dr 5322: 750.000 / Cr 2195 Beban yang Masih Harus Dibayar: 750.000; balik di bulan depan; coba jurnal tidak seimbang (ditolak) |
| 2 Berulang | Sewa dibayar di muka 12.000.000 (Dr 1421 / Cr 1103) lalu jurnal berulang bulanan | Tiap bulan Dr 5315 Beban Sewa 1.000.000 / Cr 1421 1.000.000; dijalankan dua kali bulan yang sama tidak menggandakan |
| 3 Biaya | `expense/expenses` pulsa kantor 200.000 tunai | Dr 5322: 200.000 / Cr 1102: 200.000 |
| 4 Bank | Impor koran: -649.350 (bayar termin pemasok, bab 5), +1.526.250 (Toko Makmur, bab 8), -15.000 (biaya admin), +5.000 (bunga). Aturan bank: "biaya admin" otomatis ke 5322, "bunga" ke 4511 | Saldo koran = 20.000.000 - 649.350 + 1.526.250 - 15.000 + 5.000 = **20.866.900**; setelah rekonsiliasi selisih 0 (sesuaikan bila pembayaran bab 5 dan 8 Anda tidak lewat bank) |
| 5 Anggaran | Anggaran Beban Umum bulan ini 1.000.000 | Realisasi 5322 = 750.000 + 200.000 + 15.000 = 965.000 (96,5%) |
| 6 Aset tetap | Laptop 9.000.000 (bab 14), 4 tahun garis lurus, residu 1.000.000: (9.000.000 - 1.000.000)/48 = **166.667** per bulan. Genset 12.000.000, 8 tahun, residu 0: 12.000.000/96 = **125.000** per bulan | Susut bulan ini 291.667: Dr 5314 / Cr 1530. Jalankan dua kali bulan sama: ditolak. Jual Laptop 6.000.000 sesudah 1 bulan: nilai buku 9.000.000 - 166.667 = 8.833.333; rugi 2.833.333 ke 5405 |
| 7 Valas | Faktur kedua 50 USD kurs 16.000 (belum dibayar); revaluasi akhir bulan kurs 16.300 | Selisih belum terealisasi 50 x 300 = **15.000** (keuntungan); jurnal dibalik di awal bulan depan |
| 8 Pajak | `reports/vat-detail`: keluaran = penjualan Toko Makmur 302.500 - retur 4.400 + kasir 49.550 + proyek 341.000 + sewa 385.000; masukan = 105.600 + 128.700 - 1.650 | Keluaran **1.073.650**; masukan **232.650**; kurang bayar **841.000** |
| 10 Tutup | Tutup periode bulan ini lalu coba transaksi bertanggal bulan itu dari tiap modul | Semua ditolak; buka kembali butuh izin khusus dan alasan |
| 11 Konsolidasi | Grup Bintang Khatulistiwa: Pusat, Toko, Pabrik. Penjualan antar cabang 1.000.000 (Pabrik ke Toko) | Dieliminasi: penjualan dan pembelian antar perusahaan 1.000.000 hilang dari laporan konsolidasi |
| 12 Akuntan luar | Vikri diundang, hanya baca | Semua tombol ubah mati; unduh paket akhir tahun sukses; setelah dicabut akses ditolak |

Angka PPN di atas mengasumsikan semua bab 5, 8, 10, 15, 16 dikerjakan persis; bila ada yang dilewati, hitung ulang dan catat. Pembulatan beda satu rupiah = temuan Ringan.

### Pencocokan akhir (AK-10)
| Rincian | Harus sama dengan |
| --- | --- |
| `reports/ar-aging` (termasuk faktur awal bab 3) | saldo 1121 |
| `reports/ap-aging` (termasuk faktur awal bab 3) | saldo 2102 |
| `reports/stock-valuation` | saldo 1410 + 1415 |
| `reports/fixed-asset-register` | akun aset dan 1530 |
| `reports/trial-balance` | debit = kredit; 3103 Ekuitas Saldo Awal = 0 |
