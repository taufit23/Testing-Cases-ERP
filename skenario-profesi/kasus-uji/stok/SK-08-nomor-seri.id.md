# SK-08 Satu unit satu nomor seri

**Peran:** gudang, kasir · **Sumbu:** logika · **Teknik:** perpindahan status

| Coba | Harus / Idealnya |
| --- | --- |
| Terima 3 unit dengan 2 nomor seri | ditolak |
| Dua unit nomor seri sama | ditolak |
| Jual seri yang belum diterima | ditolak |
| Jual seri yang sudah terjual | ditolak |
| Retur seri milik penjualan lain | ditolak |
| Transfer, lalu cari posisi seri | gudang tujuan |
| Garansi: cari pembeli dari nomor seri | idealnya bisa; modul garansi tidak ditemukan |

## Lulus kalau
Riwayat satu nomor seri terbaca dari terima sampai jual.
