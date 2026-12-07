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

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Angka cerita (bukan angka di berkas kasus uji `skenario-profesi`, yang memakai contoh sendiri). PPN 11%. Akun diambil dari pemetaan jurnal bawaan (`purchasing/purchase-configs` dan `purchasing/purchase-config-journals`); **periksa pemetaan klien Anda dulu** dan catat bila berbeda.

| Fungsi | Akun bawaan |
| --- | --- |
| Persediaan | 1410 Persediaan Barang Dagang |
| Barang diterima belum ditagih (GR/IR) | 2105 Utang atas Barang Diterima (GR/IR Clearing) |
| PPN Masukan | 1424 PPN Masukan |
| Utang usaha | 2102 Utang Usaha |
| Bank untuk bayar | 1103 Bank |
| Biaya perolehan ditangguhkan | 1425 Biaya Perolehan Ditangguhkan (Landed Cost Clearing) |
| Retur pembelian | 5002 Retur Pembelian atau langsung ke 1410 (ikuti pemetaan) |

### Nilai yang diisi per langkah
| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 3 Permintaan | Air mineral 20 dus (= 480 botol), Singkong 100 kg, Minyak goreng 40 liter | |
| 4 RFQ | Kirim ke CV Sumber Air dan dua pemasok lain; harga pemenang air 2.000 per botol, singkong 5.000 per kg, minyak 18.000 per liter | |
| 5 Pesanan | PO-1 air 480 botol x 2.000; PO-2 singkong 100 kg x 5.000 dan minyak 40 liter x 18.000; PPN 11% | PO-1 960.000 + 105.600 = 1.065.600; PO-2 1.220.000 + 134.200 = 1.354.200 |
| 6 Penerimaan | Air 480 diterima penuh; singkong datang 90 (5 ditolak rusak); minyak 40 | Nilai masuk air 960.000; singkong+minyak 90 x 5.000 + 40 x 18.000 = 1.170.000 |
| 7 Faktur | Faktur air 1.065.600; faktur singkong+minyak atas yang diterima | 1.170.000 + PPN 128.700 = 1.298.700 |
| 8 Bayar | Termin 1 50% (649.350), termin 2 sisanya, dari rekening BCA | |
| 9 Ongkos angkut | Tagihan ekspedisi 300.000 dialokasikan ke singkong dan minyak menurut nilai | singkong 450.000/1.170.000 x 300.000 = 115.385; minyak 184.615 (mengikuti metode alokasi yang dipilih di konfigurasi) |
| 10 Retur | Retur 3 kg singkong | 3 x 5.000 = 15.000 + PPN 1.650 = 16.650 |

### Jurnal yang harus terbentuk (mode jurnal GR/IR; bila mode langsung, penerimaan tidak menjurnal dan faktur mendebit 1410)
| Kejadian | Debit | Kredit |
| --- | --- | --- |
| Penerimaan air 480 | 1410: 960.000 | 2105: 960.000 |
| Penerimaan singkong 90 + minyak 40 | 1410: 1.170.000 | 2105: 1.170.000 |
| Faktur air | 2105: 960.000; 1424: 105.600 | 2102: 1.065.600 |
| Faktur singkong + minyak | 2105: 1.170.000; 1424: 128.700 | 2102: 1.298.700 |
| Bayar termin 1 faktur singkong+minyak | 2102: 649.350 | 1103: 649.350 |
| Tagihan ongkos angkut 300.000 | 1410 naik 300.000 (langsung atau lewat 1425) | 2102: 300.000 (ditambah PPN bila ditagih) |
| Retur 3 kg | 2102: 16.650 | 1410: 15.000; 1424: 1.650 |

Setelah retur, utang faktur singkong+minyak = 1.298.700 - 16.650 = **1.282.050** (sama dengan bab 24). Nilai persediaan 1410 dari bab ini: 960.000 + 1.170.000 + 300.000 - 15.000 = **2.415.000** (di luar saldo awal bab 3).

### Cek silang
- `reports/ap-aging` CV Sumber Air dan pemasok singkong = saldo akun 2102 setelah dikurangi saldo awal pemasok (bab 3).
- `reports/received-not-invoiced` kosong setelah semua faktur masuk; akun 2105 bersaldo 0.
- `reports/landed-cost`: harga pokok singkong per kg = 5.000 + 115.385/90 = 6.282 (dibulatkan); catat selisih pembulatan.
