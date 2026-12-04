# Bab 17. Sari di konsesi (**BARU**: rantai batubara)

## Cerita
Batubara digali, diangkut ke pelabuhan, dicampur, dikapalkan, lalu ditagih sesuai hasil laboratorium.

## Target
- [ ] Tonase seimbang dari pit sampai kapal.
- [ ] Harga mengikuti mutu.

## Langkah

### 1. Master
- **Kerjakan:** `mining/config`, `mining/sites`, `mining/pits`, `mining/stockpiles`, `mining/equipment`, `mining/cost-categories`, `mining/quality-parameters`, `mining/royalty-rates`.

### 2. Rencana dan produksi
- **Kerjakan:** `mining/production-plans`, `mining/production-logs` 1.000 ton, `mining/equipment-logs`.

### 3. Bahan bakar dan perbaikan
- **Kerjakan:** `mining/work-orders`, `mining/material-issues`.
- **Harus:** lewat kuota diperingatkan atau diblokir.

### 4. Angkut dan campur
- **Kerjakan:** `mining/haulings` 950 ton, `mining/process-orders` campur dua tumpukan, `mining/stock-qualities`, `mining/survey-reconciliations`.
- **Harus:** selisih survei menjadi draf penyesuaian stok. [TB-01](../skenario-profesi/kasus-uji/tambang/TB-01-tonase-seimbang.id.md)

### 5. Kontrak dan kapal
- **Kerjakan:** `mining/sales-contracts` (kalori 5.000, 800.000 per ton), `mining/shipments` 900 ton.

### 6. Tagih sesuai mutu
- **Kerjakan:** faktur dari kontrak dan hasil lab; `mining/quality-credit-notes`. [TB-02](../skenario-profesi/kasus-uji/tambang/TB-02-harga-mengikuti-mutu.id.md)

### 7. Biaya dan royalti
- **Kerjakan:** `mining/costing-runs`, `mining/royalties`, `mining/held-journals`.
- **Harus:** royalti hanya untuk angkutan pelabuhan yang terkirim, sekali.

## Coba salah
| Coba | Harus |
| --- | --- |
| Angkut lebih dari stok tumpukan | ditolak |
| Terima angkutan yang belum berangkat | ditolak |
| Susut besar tanpa alasan | ditolak |
| Hapus master yang dirujuk dokumen | ditolak |

## Sapu halaman
`dashboard/mining`, `reports/mining-production`, `reports/mining-hauling`, `reports/mining-quality`, `reports/mining-royalty`, `reports/mining-equipment-utilization`, `reports/mining-survey-reconciliation`.

## Bukti selesai
Produksi = kapal + stok + susut tercatat.
