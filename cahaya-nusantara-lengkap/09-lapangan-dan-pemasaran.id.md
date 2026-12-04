# Bab 9. Gita di jalan, Hadi memantau

## Cerita
Gita membawa mobil berisi barang, berkeliling, menjual, menagih. Sementara itu tim pemasaran mencari toko baru.

## Target
- [ ] Barang dibawa = terjual + kembali.
- [ ] Kunjungan terbukti.
- [ ] Prospek baru berubah jadi pelanggan.

## Langkah

### 1. Wilayah, rute, kebijakan
- **Kerjakan:** `canvassing/territories`, `canvassing/routes` (optimasi urutan, **BARU**), `canvassing/segments`, `canvassing/segment-assignments`, `canvassing/work-policies`, `canvassing/visit-outcomes`, `canvassing/stop-purposes`, `canvassing/store-audit-templates`, `canvassing/field-tracking-configs`, `canvassing/claim-configs`, `canvassing/claim-policies`, `canvassing/claim-components`.
- **Harus:** daftar wilayah dan rute tidak kosong setelah diisi (perbaikan **BARU**).

### 2. Periksa kendaraan dan muat barang
- **Kerjakan:** `canvassing/vehicle-inspections`, `canvassing/sales-stock-custodies` 5 dus.
- **Harus:** dijurnal ke persediaan titipan (**BARU**); `canvassing/sales-stock-custodies/balance` benar.

### 3. Seharian di ponsel
- **Kerjakan:** `canvassing/field` (layar disederhanakan, **BARU**), `canvassing/visits`: check-in, foto bercap lokasi dan alamat (**BARU**), audit toko, pesanan, tagih, check-out. Matikan internet di tengah.
- **Harus:** antrean offline terkirim sekali; waktu perangkat tercatat. [KT-03](../skenario-profesi/kasus-uji/ketahanan/KT-03-putus-di-tengah.id.md)

### 4. Bukti dan temuan pasar
- **Kerjakan:** `canvassing/photo-reports`, `canvassing/store-audits`, `canvassing/competitors`, `canvassing/competitor-prices`.

### 5. Penyelesaian harian
- **Kerjakan:** `canvassing/collections`, `canvassing/stock-settlements`, `canvassing/claims`.
- **Harus:** disetujui orang lain; batalkan kunjungan berfungsi.

### 6. Kepemilikan pelanggan (**BARU**)
- **Kerjakan:** `canvassing/leads` (kolam prospek), `canvassing/ownerships` (transfer, deteksi kembar). [PM-03](../skenario-profesi/kasus-uji/pemasaran/PM-03-kepemilikan-pelanggan.id.md)

### 7. Target
- **Kerjakan:** `canvassing/sales-targets`, `canvassing/sales-targets/achievement`.

### 8. Pantau
- **Kerjakan:** `canvassing/live-tracking`, `canvassing/work-sessions`, `dashboard/canvassing`.

### 9. Cari prospek lewat email (**BARU**)
- **Kerjakan:** `outreach/configs`, `outreach/senders`, `outreach/industries`, `outreach/prospects`, `outreach/prospects/import`, `outreach/prospects/area-search` (per daerah dari OpenStreetMap), `outreach/templates` (bantuan AI), `outreach/campaigns` (persetujuan, pratinjau audiens), `outreach/suppressions`.
- **Harus:** kirim hanya ke emailmu; berhenti langganan dihormati; batas kirim bekerja. [PM-02](../skenario-profesi/kasus-uji/pemasaran/PM-02-persetujuan-dan-berhenti.id.md)

### 10. Dari prospek ke uang
- **Kerjakan:** jadikan satu prospek pelanggan dan jual. [PM-01](../skenario-profesi/kasus-uji/pemasaran/PM-01-dari-prospek-ke-uang.id.md)
- **Catat:** aplikasi belum bisa menyebut omzet per kampanye.

## Coba salah
| Coba | Harus |
| --- | --- |
| Check-in jauh dari toko | ditolak atau wajib alasan |
| Foto dari galeri saat dilarang | ditolak |
| Sales lain membuka kunjunganmu | ditolak |
| Ubah kampanye yang berjalan | ditolak |
| Kata terlarang di pesan | ditahan sebelum dijadwalkan |

## Sapu halaman
`reports/field-daily-activity`, `reports/field-collections`, `reports/field-distance-per-sales`, `reports/field-claim-vs-distance`, `reports/field-unrelated-stops`, `reports/field-exceptions`, `reports/geofence-compliance`, `reports/visit-effectiveness`, `reports/claim-cost-per-lead`, `reports/competitor-price-trend`, `reports/outreach-campaign-performance`, `dashboard/outreach-usage`.

## Bukti selesai
Penyelesaian harian tanpa selisih yang tidak bernama.
