# KT-06 Penyedia luar tidak menjawab

**Peran:** kasir, admin · **Sumbu:** ketahanan · **Teknik:** alur alternatif

| Gangguan | Harus |
| --- | --- |
| Penyedia pembayaran mati | tunai tetap jalan; transaksi menggantung bisa dicek |
| Webhook datang dua kali | diproses sekali |
| Webhook datang tidak berurutan | status tidak mundur |
| Webhook palsu tanpa tanda sah | ditolak |
| Server email mati | dokumen tetap tersimpan |
| Peta atau AI tidak tersedia | halaman lain normal |
