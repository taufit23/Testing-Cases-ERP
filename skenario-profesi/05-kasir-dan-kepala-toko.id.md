# 05. Kasir dan kepala toko

**Kasir mengejar:** transaksi cepat dan benar, laci tidak selisih. **Kepala toko mengejar:** penjualan tercapai, rak tidak kosong, kecurangan ketahuan.

**Bekal:** berkas 02 dan 03 (stok di Gudang Toko).

## T1. Toko siap buka (kepala toko)

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `pos/pos-setup` | Ikuti panduan | Daftar kesiapan hijau |
| `pos/pos-configs`, `pos/pos-devices` | Struk, printer, layar pelanggan | Struk sesuai pengaturan |
| `client-master/cash-registers`, `client-master/sales-channels`, `client-master/order-types`, `client-master/cash-denominations` | Kasir 1, kanal toko, pecahan uang | Bisa dipilih di POS |

## T2. Satu shift (kasir)

- **Apa:** sesi kas membungkus satu giliran: modal awal, penjualan, hitung akhir.
- **Kenapa:** kalau uang kurang, jelas giliran siapa.
- **Akibat:** penjualan tanpa sesi ditolak.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `pos/cash-sessions` | Buka dengan modal Rp200.000 | Sesi terbuka atas namamu |
| `pos/pos-transactions`, `pos/customer-display` | Jual 3 barang, bayar tunai dan non-tunai | Stok turun; pelanggan melihat total |
| `pos/receipt-deliveries`, `pos/receipt-feedback` | Kirim struk digital atas permintaan pelanggan | Status kirim tercatat |
| `client-master/cashier-deposits` | Setor sebagian uang ke brankas | Kas laci berkurang |
| `pos/cash-sessions` | Tutup, sengaja kurang Rp5.000 | Selisih tercatat |

## T3. Promo dan pelanggan setia

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/discounts`, `client-master/product-sku-promotions`, `client-master/promotions` | Diskon kode dan beli 2 gratis 1 | Terpasang otomatis atau lewat kode |
| `client-master/member-tiers`, `client-master/cashback-rules` | Member Silver dapat cashback 2% | Saldo bertambah setelah transaksi |
| `reports/promo-effectiveness`, `reports/discount-analysis`, `reports/cashback-liability` | Periksa | Angka sesuai transaksi |

## T4. Mengawasi (kepala toko)

| Buka | Pertanyaan yang harus bisa dijawab |
| --- | --- |
| `dashboard/pos`, `reports/pos-sales-summary`, `reports/pos-daily-closing`, `reports/pos-sales-by-store`, `reports/pos-sales-by-time` | Hari ini laku berapa dan jam berapa ramai? |
| `reports/pos-product-performance`, `reports/basket-kpis`, `reports/gross-margin` | Barang apa laku dan untung? |
| `reports/pos-cashier-performance`, `reports/pos-cash-variance`, `reports/pos-cash-movements`, `reports/cashier-deposits` | Siapa selisih dan ke mana uang keluar? |
| `reports/pos-void-refund-audit`, `reports/pos-void-review`, `reports/pos-override-audit`, `reports/pos-event-audit`, `reports/held-orders` | Ada pembatalan mencurigakan? |
| `reports/pos-payment-reconciliation`, `reports/pos-tax` | Non-tunai cair semua? Pajaknya berapa? |

Setelah itu pastikan penjualan sampai ke akuntansi sesuai cara posting yang dipilih (berkas 10).

## Coba salah

1. Jual sebelum sesi dibuka. **Harus** ditolak.
2. Jual melebihi stok. **Harus** ditolak.
3. Bayar kurang dari total. **Harus** ditolak.
4. Refund melebihi yang dibeli. **Harus** ditolak.
5. Setujui pembatalanmu sendiri. **Harus** ditolak.
6. Buka sesi milik kasir lain tanpa hak manajer. **Harus** ditolak.

## Lulus kalau

Modal + penjualan tunai - setoran - kas keluar = uang hitunganmu + selisih tercatat, dan angkanya sama di laporan penutupan.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Target penjualan khusus toko atau kasir POS.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [KS-01 Satu shift dan hitungan laci](kasus-uji/kasir/KS-01-satu-shift-hitung-uang.id.md)
- [KS-02 Pembatalan dan pengembalian uang](kasus-uji/kasir/KS-02-void-dan-refund.id.md)
- [KS-03 Internet mati saat antrean panjang](kasus-uji/kasir/KS-03-offline-lalu-tersambung.id.md)
- [KS-04 Bayar campur dan QRIS yang menggantung](kasus-uji/kasir/KS-04-bayar-campur-dan-gateway.id.md)
- [KS-05 Promo yang bertabrakan](kasus-uji/kasir/KS-05-promo-bertumpuk.id.md)
- [KS-06 Dua kasir menjual barang terakhir](kasus-uji/kasir/KS-06-dua-kasir-satu-barang.id.md)
