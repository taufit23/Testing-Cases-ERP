# Bab 5. Citra belanja

## Cerita
Air mineral menipis, singkong dan minyak dibutuhkan pabrik. Citra harus membeli dengan harga wajar dan membayar hanya yang benar-benar diterima.

## Target
- [ ] Satu rantai penuh: permintaan sampai lunas.
- [ ] Faktur cocok dengan pesanan dan penerimaan.
- [ ] Harga pokok memuat ongkos angkut.

## Langkah

### 1. Aturan pembelian
- **Kerjakan:** `purchasing/purchase-configs`: pencocokan faktur, anggaran, mode jurnal, tahan barang untuk diperiksa.

### 2. Pesan ulang otomatis (**BARU**)
- **Kenapa ada:** stok habis sering karena lupa, bukan karena tidak mampu beli.
- **Kerjakan:** `purchasing/reorder-rules` (air: titik 100 botol, isi sampai 480), `purchasing/reorder-suggestions`.
- **Harus:** usulan muncul saat stok di bawah titik; dijalankan dua kali tidak menggandakan. [BL-09](../skenario-profesi/kasus-uji/beli/BL-09-isi-ulang-otomatis.id.md)

### 3. Permintaan
- **Kerjakan:** `purchasing/purchase-requests`: 20 dus air, 100 kg singkong, 40 liter minyak.
- **Harus:** menunggu persetujuan; ada nomor berawalan PST.

### 4. Tanya harga serentak (**BARU**)
- **Kerjakan:** `purchasing/rfq-batches` ke 3 pemasok, isi jawaban di `purchasing/purchase-quotations`.
- **Harus:** perbandingan per barang; satu barang satu pemenang. [BL-02](../skenario-profesi/kasus-uji/beli/BL-02-rfq-dan-pemenang.id.md)

### 5. Pesanan, kontrak, jadwal
- **Kerjakan:** `purchasing/purchase-orders`; `purchasing/blanket-agreements` untuk air setahun; `purchasing/recurring-schedules` bulanan.
- **Harus:** rilis melebihi kuota ditolak. [BL-08](../skenario-profesi/kasus-uji/beli/BL-08-kontrak-payung.id.md)

### 6. Barang datang
- **Kerjakan:** `purchasing/purchase-receipts`: singkong datang 90, rusak 5; air datang penuh; obat batuk dengan lot dan kedaluwarsa.
- **Harus:** stok bertambah hanya sebanyak yang diterima baik; sisa pesanan terbuka. [BL-03](../skenario-profesi/kasus-uji/beli/BL-03-terima-sebagian-tolak.id.md)

### 7. Faktur dan pencocokan
- **Kerjakan:** `purchasing/purchase-invoices`. Coba tagih 100 untuk 90 yang diterima.
- **Harus:** ditahan atau diperingatkan sesuai pengaturan. [BL-04](../skenario-profesi/kasus-uji/beli/BL-04-cocokkan-tiga-dokumen.id.md)

### 8. Bayar bertahap
- **Kerjakan:** `purchasing/purchase-payment-bills` dua termin; transfer bank dilepas orang lain.
- **Harus:** pembuat tidak bisa melepas sendiri. [BL-05](../skenario-profesi/kasus-uji/beli/BL-05-bayar-termin.id.md)

### 9. Ongkos angkut
- **Kerjakan:** `purchasing/purchase-charge-configs`, `purchasing/purchase-charge-inbox`, `purchasing/purchase-charge-invoices` 300.000.
- **Harus:** harga pokok per unit naik; `reports/landed-cost` cocok. [BL-07](../skenario-profesi/kasus-uji/beli/BL-07-biaya-mendarat.id.md)

### 10. Retur
- **Kerjakan:** `purchasing/purchase-returns` 3 kg.
- **Harus:** stok, utang, dan pajak turun bersama. [BL-06](../skenario-profesi/kasus-uji/beli/BL-06-retur-pembelian.id.md)

## Coba salah
| Coba | Harus |
| --- | --- |
| Terima lebih dari dipesan | ditolak |
| Faktur pemasok yang sama dua kali | dicegah atau muncul di `reports/duplicate-invoices` |
| Bayar sebelum faktur disetujui | ditolak |
| Retur lebih dari diterima | ditolak |
| Tekan simpan dua kali dengan jaringan lambat | satu dokumen [KT-01](../skenario-profesi/kasus-uji/ketahanan/KT-01-dobel-klik.id.md) |
| Bertanggal di bulan yang sudah ditutup | ditolak [SK-10](../skenario-profesi/kasus-uji/stok/SK-10-transaksi-bertanggal-mundur.id.md) |

## Sapu halaman
`dashboard/purchasing`, `reports/open-purchase-orders`, `reports/purchase-analysis`, `reports/purchase-price-history`, `reports/purchase-return-analysis`, `reports/received-not-invoiced`, `reports/procurement-lead-time`, `reports/procurement-tracker`, `reports/supplier-performance`, `reports/supplier-ledger`, `reports/ap-aging`, `reports/logistics-payables`: tiap angka harus bisa ditelusuri ke dokumen di atas.

## Bukti selesai
`reports/supplier-ledger` CV Sumber Air = faktur - bayar - retur, dan sama dengan akun utang.
