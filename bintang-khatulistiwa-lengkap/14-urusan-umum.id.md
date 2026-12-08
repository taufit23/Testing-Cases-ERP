# Bab 14. Panji mengurus kantor

Akun: Panji (urusan umum, **panji@bintang.test**; beri peran Urusan Umum), Okta (karyawan), Galuh (sales). Sandi **Bintang#2026**. Syarat: bab 12 selesai.

## Target
- Tahu barang dipegang siapa.
- Tidak ada izin yang lewat tanpa peringatan.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Urusan Umum > Pengaturan** | Pemetaan jurnal: Persediaan kantor, Beban kerusakan, Piutang karyawan, Aset tetap (periksa dan catat bila beda). Isi pemetaan: Persediaan kantor **1411**, Beban kerusakan **5620**, Piutang karyawan **1141**, Aset tetap **1510**. Bila nomor akun di sistemmu beda, catat nomornya lalu pakai yang itu. Tab **Pengaturan GA**: GA aktif **nyala**; karyawan boleh meminta barang **nyala**; permintaan perlu persetujuan **nyala**; boleh mengeluarkan barang tanpa permintaan **mati**; pengadaan perlu persetujuan **nyala** dan lewat **Pembelian** **mati**; penyelesaian perlu persetujuan **nyala**; penegakan kuota **Tolak**; gudang GA **Buat gudang baru** bernama **Gudang Umum**; jurnal GA **nyala**. | Tersimpan. |
| 2 | **GA > Item**, **Kategori Kesalahan**, **Aturan Kapitalisasi**, **Kuota** | Barang kantor: **Laptop** (nilai **9.000.000**, berseri), **ATK Pulpen** (nilai **3.000**), **Printer** (nilai **2.000.000**). Kategori kerusakan: **Elektronik**, **Kendaraan**. Aturan kapitalisasi: nilai **di atas 5.000.000** menjadi aset tetap, di bawahnya beban. Kuota: pulpen **2 per orang per bulan**. | Tersimpan. |
| 3 | **GA > Kebijakan Penyelesaian**, **Program** | Kebijakan: ganti rugi kelalaian **50%** dari nilai barang. Program **Kantor Pusat 2026**, anggaran **10.000.000**. | Tersimpan. |
| 4 | **GA > Permintaan Pengadaan**, **Tanda Terima**, **Stok**, **Unit** | Permintaan pengadaan: **1 Laptop × 9.000.000** dan **20 pulpen × 3.000**. Terima keduanya. Tanda terima: tanggal **hari ini**, penerima **Gudang Pusat**; setelah diterima, stok Laptop 1 dan pulpen 20. | Laptop masuk sebagai **unit berseri** dan **membuat aset tetap** 9.000.000 (bukan beban); pulpen jadi stok kantor. Laptop **tidak** muncul di daftar barang dagang. Jurnal: Dr aset tetap 9.000.000 / Cr utang usaha atau kas. |
| 5 | **GA > Permintaan Saya** (Okta), **Permintaan**, **Masalah**, **Pengembalian** (Panji) | Serahkan Laptop ke Okta. Okta meminta **3 pulpen** (jatah 2). Lalu kembalikan laptop lewat **Pengembalian**. Hasil: Laptop berstatus **Dipegang Okta** lalu **Tersedia** setelah dikembalikan; permintaan 3 pulpen > jatah 2 butuh persetujuan atau ditolak. | Permintaan 3 pulpen ditolak atau butuh izin sesuai kebijakan. Laptop kembali ke stok. Serahkan lagi ke Okta untuk langkah 8. |
| 6 | **GA > Pemesanan** | Ruang rapat **10.00–11.00**; pesanan kedua **10.30–11.30** untuk ruang yang sama. Mobil sales untuk Galuh **13.00–17.00**. | Pesanan kedua **ditolak** (beririsan); mobil Galuh diterima. |
| 7 | **GA > Rencana Pemeliharaan**, **Kedaluwarsa** | Mobil sales: servis tiap **5.000 km**. STNK kedaluwarsa **30 hari lagi**. Rencana pemeliharaan: aset **Mobil sales**, pemicu **jarak 5.000 km**. Kedaluwarsa: dokumen **STNK**, tanggal **30 hari lagi**, ingatkan **14 hari** sebelumnya. | Peringatan muncul di **GA > Kedaluwarsa**. |
| 8 | **GA > Penyelesaian**, **Izin**, **Jurnal yang Ditahan** | **Printer rusak karena kelalaian** Okta: ganti rugi 50% × 2.000.000 = **1.000.000**, dipotong lewat gaji atau tunai. Tandai Okta keluar kerja saat masih memegang laptop. | Jurnal: Dr piutang karyawan atau kas 1.000.000 / Cr beban kerusakan 1.000.000. Bebas tanggungan Okta **tertahan** selama masih memegang laptop. Kehilangan barang bisa menjadi draf pelanggaran (bab 13). |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Minta **5 pulpen** (jatah 2) | Ditolak atau butuh izin |
| Pensiunkan unit Laptop yang sedang dipegang Okta | Ditolak |
| Hapus unit yang pernah diserahkan | Ditolak |
| Karyawan keluar masih memegang barang | Bebas tanggungan tertahan |

## Periksa laporan dan dasbor
**Dasbor > GA**, **Laporan > Konsumsi GA**, **Kustodian GA** (tiap unit punya pemegang atau lokasi), **Anggaran Program GA**, **Penyelesaian GA**, **Laporan > Daftar Aset Tetap** (memuat Laptop 9.000.000; dipakai di bab 19).

## Bukti akhir
Semua unit punya pemegang atau lokasi.
