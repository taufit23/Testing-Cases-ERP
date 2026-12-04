# PR-03 Barang gagal tidak boleh lolos

**Peran:** pemeriksa mutu, gudang · **Sumbu:** logika · **Teknik:** tabel keputusan

| Hasil | Keputusan | Harus |
| --- | --- | --- |
| semua lulus | lulus | pindah ke gudang jadi |
| parameter biasa gagal | lulus bersyarat | wajib alasan |
| parameter kritis gagal | lulus | ditolak sistem |
| parameter kritis gagal | tolak | ke gudang tolak |

Lalu coba jual, transfer, dan pakai sebagai bahan barang yang masih di karantina: semua harus ditolak. Ulangi untuk barang dari **penerimaan pembelian**. Cek juga: apakah barang bisa diperiksa sebelum **dikirim** ke pelanggan (pemeriksaan keluar tidak ditemukan).

## Lulus kalau
Tidak ada jalan bagi barang belum lulus keluar dari karantina.
