# 04. Staf pembelian

**Kamu adalah** pembeli perusahaan. **Yang dikejar:** barang datang tepat waktu dan sesuai, harga wajar, tidak ada pembayaran tanpa barang atau dibayar dua kali.

**Bekal:** berkas 02 dan 03.

## Rantainya

Permintaan, penawaran, pesanan, penerimaan, faktur, pembayaran. Tiap mata rantai ada supaya orang berikutnya tidak percaya buta: faktur dicocokkan dengan barang yang diterima, barang dicocokkan dengan pesanan.

## T1. Aturan main

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `purchasing/purchase-configs` | Atur persetujuan dan penegakan anggaran | Menentukan status awal dokumen |
| `client-master/contacts`, `client-master/contact-addresses`, `client-master/contact-bank-accounts` | Buat pemasok "CV Sumber Air" lengkap | Bisa dipilih dan dibayar |
| `client-master/supplier-compliance` | Isi NPWP dan izin dengan masa berlaku | Diingatkan saat mau habis |
| `client-master/charge-types`, `client-master/payment-methods` | Biaya ongkir; metode transfer | Bisa dipilih di dokumen |

## T2. Dari kebutuhan sampai pesanan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `purchasing/purchase-requests` | Minta 200 pcs | Menunggu persetujuan |
| `purchasing/rfq-batches`, `purchasing/purchase-quotations` | Minta harga ke 3 pemasok, pilih pemenang | Satu barang satu pemenang |
| `purchasing/purchase-orders` | Buat pesanan dari pemenang | Harga terkunci dari penawaran |
| `reports/open-purchase-orders`, `reports/procurement-tracker`, `dashboard/purchasing` | Pantau | Pesanan terlihat belum diterima |

## T3. Barang datang

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `purchasing/purchase-receipts` | Terima 180, tolak 5 | Stok naik 175; pesanan masih sebagian |
| `purchasing/purchase-returns`, `reports/purchase-return-analysis` | Retur 3 yang rusak | Stok turun, utang atau kredit menyesuaikan |
| `reports/received-not-invoiced` | Periksa | Penerimaan belum ditagih muncul |

## T4. Ditagih dan dibayar

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `purchasing/purchase-invoices` | Catat faktur, setujui | Utang diakui |
| `purchasing/purchase-payment-bills` | Bayar dua termin | Sisa utang berkurang tepat |
| `reports/duplicate-invoices`, `reports/ap-aging`, `reports/supplier-ledger` | Masukkan faktur yang mirip | Dicurigai ganda |

## T5. Ongkir dan biaya impor masuk harga pokok

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `purchasing/purchase-charge-configs`, `purchasing/purchase-charge-invoices` | Catat tagihan forwarder, alokasikan ke barang | Harga pokok barang naik |
| `purchasing/purchase-charge-inbox` | Periksa tagihan yang masuk lewat WhatsApp | Bisa dijadikan tagihan biaya |
| `reports/landed-cost`, `reports/logistics-payables` | Cocokkan | Biaya terbagi sesuai metode |

## T6. Belanja rutin otomatis

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `purchasing/blanket-agreements`, `purchasing/recurring-schedules` | Kontrak setahun, jadwal bulanan | Pesanan terbentuk, kuota berkurang |
| `purchasing/reorder-rules`, `purchasing/reorder-suggestions` | Aturan isi ulang saat di bawah 50 | Muncul saran atau draf |

## T7. Menilai pemasok dan harga

Buka `reports/supplier-performance`, `reports/procurement-lead-time`, `reports/purchase-price-history`, `reports/purchase-analysis`. Jawab: pemasok mana sering terlambat, harga mana naik. **Harus** cocok dengan transaksi T2 sampai T4.

## Coba salah

1. Catat penerimaan pada pesanan belum disetujui. **Harus** ditolak.
2. Bayar melebihi sisa. **Harus** ditolak.
3. Ubah pembayaran yang sudah dibayar. **Harus** ditolak.
4. Rilis melebihi kuota kontrak. **Harus** ditolak.
5. Tolak lebih banyak daripada yang diterima. **Harus** ditolak.

## Lulus kalau

Satu pembelian bisa ditelusuri dari permintaan sampai jurnalnya, dan sisa utang di `reports/ap-aging` cocok dengan hitunganmu.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Penilaian berkala pemasok dengan skor dan catatan evaluasi.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [BL-01 Permintaan pembelian dan batas anggaran](kasus-uji/beli/BL-01-permintaan-dan-anggaran.id.md)
- [BL-02 Membandingkan tiga pemasok](kasus-uji/beli/BL-02-rfq-dan-pemenang.id.md)
- [BL-03 Barang datang kurang dan ada yang rusak](kasus-uji/beli/BL-03-terima-sebagian-tolak.id.md)
- [BL-04 Cocokkan pesanan, penerimaan, dan faktur](kasus-uji/beli/BL-04-cocokkan-tiga-dokumen.id.md)
- [BL-05 Membayar pemasok dua termin](kasus-uji/beli/BL-05-bayar-termin.id.md)
- [BL-06 Mengembalikan barang ke pemasok](kasus-uji/beli/BL-06-retur-pembelian.id.md)
- [BL-07 Ongkir menjadi bagian harga barang](kasus-uji/beli/BL-07-biaya-mendarat.id.md)
- [BL-08 Kontrak setahun dengan kuota](kasus-uji/beli/BL-08-kontrak-payung.id.md)
- [BL-09 Stok menipis memicu pembelian](kasus-uji/beli/BL-09-isi-ulang-otomatis.id.md)
- [BL-10 Data pemasok bisa dipercaya](kasus-uji/beli/BL-10-pemasok-dan-kepatuhan.id.md)
- [BL-11 Pesanan berubah setelah disetujui](kasus-uji/beli/BL-11-pesanan-berubah.id.md)
