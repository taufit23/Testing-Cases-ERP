# 20. Pihak luar: pelanggan, pemasok, pelamar, tamu

**Yang dikejar:** menyelesaikan urusan tanpa akun karyawan, dan **tidak bisa melihat apa pun selain miliknya**.

**Bekal:** berkas 02 (portal dinyalakan). Pakai jendela penyamaran.

| Peran | Buka | Lakukan | Harus terjadi |
| --- | --- | --- | --- |
| Pelanggan | `portal/login`, `portal` | Masuk lewat tautan, lihat faktur, bayar, ajukan retur | Hanya dokumen miliknya |
| Pemasok | `portal/login`, `portal` | Jawab penawaran, konfirmasi pesanan, kirim faktur | Masuk ke `client-master/portal-requests`, belum jadi dokumen otomatis |
| Calon pembeli | `public/quotations/request` | Minta penawaran | Masuk ke tim penjualan |
| Pelamar | Halaman karier dari `hrm/career-pages` | Lamar | Muncul di `hrm/applications`; lamar dua kali ditolak |
| Tamu restoran | QR dari `restaurant/tables/print-qr` | Pesan sendiri | Menunggu konfirmasi pelayan |
| Pembeli toko | Struk digital | Isi umpan balik, berhenti dikirimi | Muncul di `pos/receipt-feedback` |
| Calon klien | `index`, `subscribe`, `subscribe/status` | Daftar | Lihat berkas 01 |

## Coba salah

1. Pakai tautan masuk portal dua kali. **Harus** ditolak.
2. Ubah nomor di alamat untuk melihat dokumen orang lain. **Harus** ditolak.
3. Cabut akses lalu muat ulang. **Harus** keluar.

## Lulus kalau

Semua urusan selesai dan percobaan mengintip selalu gagal.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Pelacakan status pengiriman barang untuk pelanggan.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [AM-11 Tautan yang bisa dibuka tanpa login](kasus-uji/keamanan/AM-11-tautan-publik.id.md)
- [RS-03 Tamu memesan lewat QR](kasus-uji/restoran/RS-03-pesanan-mandiri-qr.id.md)
