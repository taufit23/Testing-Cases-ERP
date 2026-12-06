# Kekurangan ERP kita dibanding referensi

> **Sudah dijadikan rencana:** temuan di folder ini dipindahkan ke `erpApiServices/docs/plan/celah-kompetitor/37-kontrol-inti-dan-ketahanan-dari-analisis-uji.id.md` (2026-12-06), digabung dengan rencana celah kompetitor. Perkembangan dicatat di sana. Catatan: pemeriksaan mutu sudah ada (rencana 30), jadi baris itu di bidang 2 usang.

## Cara membaca

- **Sumber pembanding:** Dynamics 365, ERPNext, silabus ISTQB, panduan OWASP. Rincian di [catatan riset](99-catatan-riset.id.md).
- **Bukti** berasal dari pencarian dan pembacaan kode tanggal 2026-12-04. **Bukan** hasil menjalankan aplikasi.
- **Yakin:** *Terbaca* = terlihat langsung di kode. *Tidak ditemukan* = pencarian kosong; bisa saja ada dengan nama lain.
- **Prioritas** adalah usulan gue, berdasarkan risiko uang, data, dan seberapa sering dialami. Keputusanmu yang menentukan.

## Dahulukan

| Urut | Kekurangan | Kenapa | Yakin | Buktikan dengan |
| --- | --- | --- | --- | --- |
| 1 | Ganti sandi tidak mengusir sesi lain | akun tetap bisa dipakai pencuri | Terbaca | [AM-05](../kasus-uji/keamanan/AM-05-ganti-sandi-sesi-lain.id.md) |
| 2 | Dokumen bertanggal mundur ke periode tertutup mungkin lolos | stok dan buku bisa berbeda | Tidak ditemukan | [SK-10](../kasus-uji/stok/SK-10-transaksi-bertanggal-mundur.id.md) |
| 3 | Tidak ada anti-ganda umum saat simpan | pembayaran dobel | Tidak ditemukan | [KT-01](../kasus-uji/ketahanan/KT-01-dobel-klik.id.md) |
| 4 | Tidak ada penguncian versi | simpanan orang lain tertimpa | Tidak ditemukan | [KT-02](../kasus-uji/ketahanan/KT-02-dua-orang-satu-dokumen.id.md) |
| 5 | Uang muka pelanggan dan pemasok | praktik harian, sekarang tidak punya tempat | Tidak ditemukan | [JL-04](../kasus-uji/jual/JL-04-bayar-sebagian-dan-lunas.id.md) |
| 6 | Reservasi stok | janji ke pelanggan terambil orang lain | Tidak ditemukan | [SK-11](../kasus-uji/stok/SK-11-pemenuhan-pesanan-ramai.id.md) |
| 7 | Pengingat piutang | uang lambat masuk | Tidak ditemukan | [JL-10](../kasus-uji/jual/JL-10-piutang-menunggak.id.md) |

## Per bidang

1. [Penjualan dan pelanggan](01-penjualan-dan-pelanggan.id.md)
2. [Pembelian, gudang, produksi](02-pembelian-gudang-produksi.id.md)
3. [Keuangan, akuntansi, aset](03-keuangan-akuntansi-aset.id.md)
4. [Orang dan layanan](04-orang-dan-layanan.id.md)
5. [Keamanan dan ketahanan](05-keamanan-dan-ketahanan.id.md)
6. [Menurut enam sumbu prinsip](06-menurut-enam-sumbu.id.md)

## Saran urutan kerja

Tutup nomor 1 sampai 4 sebelum menambah fitur. Keempatnya soal kendali, bukan jumlah modul, sesuai [prinsip ERP ideal](../../PRINSIP-ERP-IDEAL.id.md).
