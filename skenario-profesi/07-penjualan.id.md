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

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [JL-01 Penawaran menjadi pesanan, sekali saja](kasus-uji/jual/JL-01-penawaran-jadi-pesanan.id.md)
- [JL-02 Kirim bertahap dari satu pesanan](kasus-uji/jual/JL-02-kirim-bertahap.id.md)
- [JL-03 Faktur, pajak keluaran, dan piutang](kasus-uji/jual/JL-03-faktur-dan-pajak.id.md)
- [JL-04 Terima pembayaran sebagian lalu lunas](kasus-uji/jual/JL-04-bayar-sebagian-dan-lunas.id.md)
- [JL-05 Batas kredit pelanggan](kasus-uji/jual/JL-05-batas-kredit.id.md)
- [JL-06 Retur sebagian setelah lunas](kasus-uji/jual/JL-06-retur-penjualan.id.md)
- [JL-07 Pemasok mengirim langsung ke pelanggan](kasus-uji/jual/JL-07-dropship.id.md)
- [JL-08 Harga yang benar untuk pelanggan yang benar](kasus-uji/jual/JL-08-harga-dan-daftar-harga.id.md)
- [JL-09 Persetujuan pesanan menurut nilai](kasus-uji/jual/JL-09-persetujuan-bertingkat.id.md)
- [JL-10 Menagih yang menunggak](kasus-uji/jual/JL-10-piutang-menunggak.id.md)
- [JL-11 Menjual dalam dolar](kasus-uji/jual/JL-11-valuta-asing.id.md)
- [JL-12 Komisi mengikuti penjualan nyata](kasus-uji/jual/JL-12-komisi-sales.id.md)
