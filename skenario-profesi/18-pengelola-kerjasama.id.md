# 18. Pengelola kerjasama (reseller, bagi hasil, waralaba)

**Yang dikejar:** perjanjian tidak lewat masa berlaku, kewajiban dipenuhi, tagihan periodik benar.

**Bekal:** berkas 02, 07. Variasi data: [penjualan-sewa-aplikasi](../penjualan-sewa-aplikasi/).

| Target | Buka | Lakukan | Harus terjadi |
| --- | --- | --- | --- |
| Aturan | `partnerships/config`, `partnerships/types`, `partnerships/rate-cards` | Tipe bagi hasil dan paket | Dipakai di penawaran |
| Menawarkan | `partnerships/proposals` | Penawaran berversi, diterima | Jadi perjanjian sekali |
| Mengikat | `partnerships/agreements` | Perjanjian dan sub-perjanjian | Rantai tersambung |
| Melayani | `partnerships/work-requests` | Permintaan kerja di luar paket | Masuk antrean |
| Menagih | `partnerships/settlements` | Rekap periode | Dihitung dari model nilai |
| Memantau | `partnerships/dashboard`, `dashboard/partnerships`, `reports/partnership-settlements` | Cari yang segera berakhir | Angka tiga halaman sama |

**Kenapa ada:** pendapatan dari mitra tidak berasal dari faktur penjualan biasa, jadi perlu dihitung dari perjanjiannya.

## Coba salah

1. Tanggal akhir sebelum mulai. **Harus** ditolak.
2. Rekap periode yang sama dua kali. **Harus** ditolak.
3. Hapus perjanjian yang punya anak. **Harus** ditolak.
4. Selesaikan kewajiban wajib bukti tanpa bukti. **Harus** ditolak.

## Lulus kalau

Nilai rekap bisa kamu hitung ulang dari paket dan pemakaian, lalu muncul sebagai tagihan.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Tanda tangan elektronik perjanjian.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [KL-03 Bagi hasil mitra](kasus-uji/kolaborasi/KL-03-kerjasama-bagi-hasil.id.md)
