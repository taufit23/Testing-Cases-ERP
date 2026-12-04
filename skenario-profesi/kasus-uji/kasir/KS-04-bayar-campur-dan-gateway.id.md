# KS-04 Bayar campur dan QRIS yang menggantung

**Peran:** kasir, keuangan · **Sumbu:** akurasi, ketahanan · **Teknik:** tabel keputusan

| Kasus | Harapan |
| --- | --- |
| Total 100.000: tunai 50.000 + QRIS 50.000 | dua metode tercatat |
| Total bayar 99.999 | ditolak |
| Tunai 150.000 | kembalian 50.000, yang masuk laci 100.000 |
| Cashback melebihi saldo | ditolak |
| QRIS dibayar tetapi aplikasi belum tahu | bisa dicek ulang, tidak ditagih dua kali |
| Pelanggan batal setelah QR muncul | transaksi tidak dianggap lunas |
| QR kedaluwarsa lalu dibayar | uang muncul di daftar perlu ditangani |

Cocokkan dengan `finance/online-payments` dan `reports/pos-payment-reconciliation`.

## Lulus kalau
Setiap rupiah dari penyedia punya pasangan transaksi.
