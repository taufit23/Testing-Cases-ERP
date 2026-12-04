# 15. Pengawas tambang, petugas stockpile, dan pengapalan

**Yang dikejar:** tonase tercapai, jumlah dan mutu tumpukan jelas, tagihan sesuai mutu yang dikirim, royalti benar.

**Bekal:** berkas 02, 03.

## T1. Menyiapkan lokasi

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `mining/config`, `mining/sites`, `mining/pits`, `mining/stockpiles` | Satu site, satu pit, stockpile tambang dan pelabuhan | Saling terkait |
| `mining/equipment`, `mining/quality-parameters`, `mining/cost-categories`, `mining/royalty-rates` | Alat, kalori dan abu, kategori biaya, tarif | Dipakai di bawah |

## T2. Satu shift

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `mining/production-plans`, `mining/work-orders` | Target dan kuota BBM | Realisasi bisa dibandingkan |
| `mining/production-logs`, `mining/equipment-logs`, `mining/material-issues` | Hasil, jam alat, BBM keluar | Stok BBM turun |
| `mining/haulings` | Timbang kotor dan kosong | Berat bersih terhitung, stockpile bertambah |
| `mining/stock-qualities`, `mining/process-orders` | Campur dua mutu | Mutu rata-rata tertimbang benar |

## T3. Menjual dan menagih

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `mining/sales-contracts` | Harga dasar, spesifikasi, batas tolak | Dipakai menyesuaikan harga |
| `mining/shipments` | Data tongkang dan draft survey | Satu pengiriman satu kapal |
| `mining/quality-credit-notes` | Hasil lab lebih rendah | Piutang berkurang |
| `mining/royalties` | Hitung periode | Sekali per muatan |

## T4. Mencocokkan dan menghitung biaya

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `mining/survey-reconciliations` | Bandingkan survei | Selisih terlihat |
| `mining/costing-runs`, `mining/held-journals` | Biaya per ton | Persediaan dinilai ulang |
| `dashboard/mining`, `reports/mining-production`, `reports/mining-hauling`, `reports/mining-quality`, `reports/mining-royalty`, `reports/mining-survey-reconciliation`, `reports/mining-equipment-utilization` | Periksa | Cocok dengan T2 |

## Coba salah

1. Pit dari site lain. **Harus** ditolak.
2. Ambil melebihi stok stockpile. **Harus** ditolak.
3. Berangkatkan berat bersih nol. **Harus** ditolak.
4. Hitung royalti periode yang sama dua kali. **Harus** ditolak.
5. Posting biaya per ton sebelum survei akhir final. **Harus** ditolak.

## Lulus kalau

Produksi - pengapalan = stok stockpile, dan selisih dengan survei bisa dijelaskan.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Pelaporan keselamatan kerja (K3) dan pelaporan wajib ke kementerian.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [TB-01 Tonase dari pit sampai kapal](kasus-uji/tambang/TB-01-tonase-seimbang.id.md)
- [TB-02 Mutu menentukan harga](kasus-uji/tambang/TB-02-harga-mengikuti-mutu.id.md)
