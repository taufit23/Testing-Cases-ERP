# Bab 19. Uli menutup bulan

## Cerita
Semua kejadian di bab sebelumnya bermuara di buku Uli. Ia harus membuktikan angkanya, lalu menguncinya.

## Target
- [ ] Semua transaksi berjurnal.
- [ ] Rincian sama dengan buku besar.
- [ ] Periode terkunci.

## Langkah

### 1. Jurnal
- **Kerjakan:** `accounting/journals`, `accounting/journals/create-bulk`, `accounting/journals/edit-bulk`, `accounting/general-ledger`. [AK-02](../skenario-profesi/kasus-uji/akuntansi/AK-02-jurnal-dan-pembalikan.id.md)
- **Harus:** yang terposting hanya bisa dibalik.

### 2. Jurnal berulang (**BARU**)
- **Kerjakan:** `accounting/recurring-journals`: sewa 12.000.001 untuk 12 bulan. [AK-08](../skenario-profesi/kasus-uji/akuntansi/AK-08-jurnal-berulang-dan-amortisasi.id.md)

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
- **Kerjakan:** `accounting/external-accountants` undang Vino; Vino membaca, mencatat temuan di `accounting/accountant-findings`, mengunduh paket akhir tahun; cabut aksesnya.
- **Harus:** Vino tidak bisa mengubah apa pun; aksesnya tercatat; setelah dicabut langsung tertutup.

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
