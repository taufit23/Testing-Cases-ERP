# 07. Admin dan supervisor penjualan

**Kamu adalah** pengawal pesanan dari penawaran sampai lunas. **Yang dikejar:** tidak ada pesanan tercecer, tidak kirim ke pelanggan yang menunggak, piutang tertagih.

**Bekal:** berkas 02 dan 03.

## T1. Aturan jual

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `sales/sales-configs` | Pilih urutan kirim, tagih, bayar | Menentukan apa yang boleh dilakukan duluan |
| `client-master/contacts` | Pelanggan "Toko Berkah", batas kredit Rp5 juta | Dipakai saat pesanan |
| `client-master/price-lists`, `client-master/taxes` | Harga grosir | Terisi otomatis |

## T2. Satu penjualan utuh

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `sales/quotations` | Tawarkan 100 pcs, tandai diterima | Bisa dijadikan pesanan sekali saja |
| `sales/sales-orders` | Buat dari penawaran | Stok belum berkurang |
| `sales/sales-deliveries` | Kirim 60, lalu 40 | Stok turun tiap pengiriman disetujui |
| `sales/sales-invoices` | Tagih, kirim tautan bayar | Piutang muncul |
| `sales/sales-payment-bills` | Terima sebagian lalu lunas | Piutang nol |
| `sales/sales-returns` | Retur 5 | Stok kembali, tagihan menyesuaikan |
| `sales/dropships` | Baris yang dikirim langsung pemasok | Tidak mengurangi gudangmu |

## T3. Menjaga piutang

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `reports/ar-aging`, `reports/customer-ledger` | Cari yang lewat jatuh tempo | Sesuai faktur |
| `reports/open-sales-orders`, `reports/delivery-performance` | Cari pesanan terlambat | Dihitung dari tanggal janji |

## T4. Menilai penjualan (supervisor)

Buka `dashboard/sales`, `reports/sales-analysis`, `reports/quotation-conversion`, `reports/sales-return-analysis`, `reports/gross-margin`, `reports/salesperson-performance`, `reports/sales-target-realization`. Jawab: siapa pelanggan terbesar, barang mana sering diretur, berapa penawaran jadi pesanan.

## T5. Komisi

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `hrm/commission-rules`, `hrm/commissions`, `reports/commission-payouts` | Komisi 1% dari penjualan | Terhitung untuk salesnya |

## Coba salah

1. Pesanan melewati batas kredit. **Harus** tersimpan tetapi butuh persetujuan tambahan.
2. Kirim melebihi sisa pesanan. **Harus** ditolak.
3. Konversi penawaran yang sama dua kali. **Harus** ditolak.
4. Hapus pesanan yang sudah ada pengiriman. **Harus** ditolak.
5. Tautan bayar untuk faktur belum disetujui. **Harus** ditolak.

## Lulus kalau

Satu pesanan bisa ditelusuri sampai jurnal, stok berkurang sebanyak yang dikirim dikurangi retur, dan piutang nol.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Alur penagihan bertahap (pengingat 1, 2, 3) untuk piutang penjualan.
