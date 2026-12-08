# Bab 14. Panji mengurus kantor

## Target
- Tahu barang dipegang siapa.
- Tidak ada izin yang lewat tanpa peringatan.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Pengaturan**<br>**Urusan Umum > Pengaturan**, **GA > Item**, **GA > Kategori kesalahan**, **GA > Aturan kapitalisasi**, **GA > Kuota**, **GA > Kebijakan penyelesaian**, **GA > Program**. | - |
| 2 | **Pengadaan dan stok kantor**<br>**GA > Permintaan Pengadaan**, **GA > Tanda Terima**, **GA > Stok**, **GA > Unit**. | barang kantor tidak muncul di daftar barang dagang. |
| 3 | **Permintaan dan serah terima**<br>**GA > Permintaan Saya**, **GA > Permintaan**, **GA > Masalah**, **GA > Pengembalian**. | - |
| 4 | **Pemesanan ruang dan kendaraan**<br>**GA > Pemesanan**; coba jam beririsan. | - |
| 5 | **Perawatan dan kedaluwarsa**<br>**GA > Rencana Pemeliharaan**, **GA > Kedaluwarsa**. | - |
| 6 | **Rusak, ganti rugi, bebas tanggungan**<br>**GA > Penyelesaian**, **GA > Izin**, **GA > Jurnal yang Ditahan**. | kehilangan bisa menjadi pelanggaran (bab 13). |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Lebih dari jatah | ditolak atau butuh izin |
| Pensiunkan unit yang dipegang | ditolak |
| Hapus unit yang pernah diserahkan | ditolak |
| Karyawan keluar masih memegang barang | bebas tanggungan tertahan |

## Cek laporan dan dasbor
**Dasbor > Ga**, **Laporan > Ga Consumption**, **Laporan > Ga Custody**, **Laporan > Ga Program Budget**, **Laporan > Ga Settlements**.

## Bukti akhir
Semua unit punya pemegang atau lokasi.

## Rincian angka dan nilai (dipakai saat menguji)
| Langkah | Isi |
| --- | --- |
| 1 Pengaturan | Barang kantor: Laptop (nilai 9.000.000), ATK Pulpen (nilai 3.000), Printer (nilai 2.000.000). Aturan kapitalisasi: nilai **di atas 5.000.000** menjadi aset tetap, di bawahnya beban. Jatah: pulpen 2 per orang per bulan. Kategori kerusakan: Elektronik, Kendaraan |
| 2 Pengadaan | Permintaan pengadaan 1 Laptop 9.000.000 dan 20 pulpen. Penerimaan memasukkan Laptop sebagai unit berseri dan **membuat aset tetap** (nilai 9.000.000, bukan beban); pulpen jadi stok kantor beban atau persediaan kantor sesuai pemetaan. Laptop **tidak** muncul di daftar barang dagang |
| 3 Serah terima | Laptop diserahkan ke Okta (bab 12); Okta meminta 3 pulpen (jatah 2): ditolak atau butuh izin sesuai kebijakan; kembalikan laptop lewat **GA > Pengembalian** |
| 4 Pemesanan | Ruang rapat 10.00 sampai 11.00; pesanan kedua 10.30 sampai 11.30 ditolak (beririsan); mobil sales untuk Galuh 13.00 sampai 17.00 diterima |
| 5 Perawatan | Mobil sales: servis tiap 5.000 km; STNK kedaluwarsa 30 hari lagi memunculkan peringatan di **GA > Kedaluwarsa** |
| 6 Rusak | Printer rusak karena kelalaian; ganti rugi 50% x 2.000.000 = **1.000.000** dipotong lewat gaji atau tunai; bebas tanggungan karyawan keluar tertahan selama masih memegang barang |

Jurnal (periksa **Urusan Umum > Pengaturan** pemetaan): kapitalisasi Laptop Dr aset tetap 9.000.000 / Cr utang usaha atau kas; ganti rugi Dr piutang karyawan atau kas 1.000.000 / Cr beban kerusakan 1.000.000. Kehilangan barang dapat menjadi draf pelanggaran (bab 13).

### Cek silang
**Laporan > Ga Custody**: tiap unit punya pemegang atau lokasi; **Laporan > Daftar Aset Tetap** memuat Laptop 9.000.000 (bab 19).
