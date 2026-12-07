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

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`mining/config` pemetaan jurnal): 1410 Persediaan Barang Dagang (stok batubara), 5544 Biaya Produksi Tambang Dibebankan, 5545 Beban Royalti, 2112 Utang Royalti, kas atau bank untuk bayar royalti. Penjualan memakai pemetaan penjualan (1121 Piutang Usaha, 4001 Penjualan, 2190 Utang Pajak). Buat barang **Batubara** (ton) dan **Solar** (liter, beli 12.000) khusus bab ini.

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 1 Master | Site Konsesi Utara; pit P1 dan P2; tumpukan Pit-A (tambang) dan Pelabuhan-1; parameter mutu Kalori (GAR, kcal/kg), Abu, Sulfur; tarif royalti **3%** dari nilai penjualan | |
| 2 Produksi | Log produksi P1 hari ini 1.000 ton, kalori 5.000 | Stok Pit-A 1.000 ton |
| 3 Bahan bakar | Pengeluaran Solar 5.000 liter @12.000 untuk alat berat | 60.000.000; kuota 6.000 liter, pengeluaran kedua 2.000 liter diperingatkan atau diblokir |
| 4 Angkut | Hauling 950 ton Pit-A ke Pelabuhan-1; campur dua tumpukan dalam satu perintah proses; survei menemukan 1.000 - 950 = 50 ton belum terkirim | Tonase pit 1.000 = pelabuhan 950 + sisa pit 50 (bila selisih survei, menjadi draf penyesuaian stok) |
| 5 Kapal | Kontrak: pembeli PT Pembeli Energi, kalori 5.000, 800.000 per ton; kapal MV-01 memuat 900 ton | 900 x 800.000 = **720.000.000**; sisa di pelabuhan 950 - 900 = **50 ton** |
| 6 Mutu | Hasil lab 4.900 kalori. Aturan kontrak (nilai uji): setiap 100 kalori di bawah 5.000 harga turun 2% | Kredit mutu 2% x 720.000.000 = **14.400.000**; tagihan bersih 705.600.000 |
| 7 Biaya dan royalti | Costing run: biaya solar 60.000.000 dialokasi ke 1.000 ton = 60.000 per ton; royalti hanya atas 900 ton yang dikapalkan | Royalti 3% x 720.000.000 = **21.600.000** |

### Jurnal yang harus terbentuk
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Biaya produksi dialokasi ke stok | 1410 (batubara) 60.000.000 | 5544: 60.000.000 |
| Faktur 900 ton | 1121: 720.000.000 + PPN | 4001: 720.000.000; 2190: PPN |
| Nota kredit mutu | 4001 (retur/potongan) 14.400.000 + PPN | 1121 |
| Royalti 900 ton | 5545: 21.600.000 | 2112: 21.600.000 |
| Harga pokok 900 ton | 5010 | 1410 |

### Cek silang
Produksi 1.000 = kapal 900 + stok pelabuhan 50 + stok pit 50 (tidak ada susut tak bernama). `reports/mining-royalty` 21.600.000, sekali walau dijalankan dua kali.
