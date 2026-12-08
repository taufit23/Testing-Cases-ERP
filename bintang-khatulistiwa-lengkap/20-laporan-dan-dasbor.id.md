# Bab 20. Pak Hendra ingin tahu keadaannya

## Target
- Tiga pertanyaan itu terjawab dalam dua menit.
- Satu angka sama di semua layar.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Jawab tiga pertanyaan**<br>`today`, **Laporan > Laporan Laba Rugi**, **Laporan > Prakiraan Kas**, **Laporan > Umur Piutang**. Catat waktunya. | - |
| 2 | **Cocokkan satu angka**<br>omzet dari dasbor, laporan, buku besar, Excel, PDF. | - |
| 3 | **Saringan**<br>tanggal tepi, kosong, terbalik; saringan tanggal di dasbor. | - |
| 4 | **Pilih kolom dan simpan tampilan**<br>simpan satu tampilan, bagikan ke cabang. | orang tanpa izin data itu tidak ikut melihat isinya. |
| 5 | **Laporan buatan sendiri dan terjadwal**<br>**Laporan > Laporan Kustom**, **Laporan > Laporan Kustom > Pembuat Laporan**; jadwalkan ke emailmu. | PDF terkirim; hanya data yang boleh kamu lihat. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Peran tanpa hak gaji membuat laporan gaji sendiri | kolomnya tidak tersedia |
| Pengguna cabang Toko meminta data cabang lain | ditolak |
| Jadwal milik karyawan yang sudah keluar | berhenti |

## Cek laporan dan dasbor
Setiap dasbor: `dashboard`, **Dasbor > Penjualan**, **Dasbor > Pembelian**, **Dasbor > Persediaan**, **Dasbor > Akunting**, **Dasbor > Hrm**. Laporan lain sudah disapu di tiap bab; halaman berandanya `index` harus mengarahkan sesuai peran.

## Bukti akhir
Pak Hendra menjawab sendiri tanpa bertanya.

## Rincian angka dan pencocokan (dipakai saat menguji)
Bab ini membaca angka dari bab 5-19. Semua angka harus sama dengan 24-angka-acuan; bila bab sebelumnya dilewati, angkanya ikut berbeda dan itu bukan temuan.

| Pertanyaan Pak Hendra | Layar | Harus |
| --- | --- | --- |
| Untung bulan ini | **Laporan > Laporan Laba Rugi** | Pendapatan = penjualan bersih bab 8, 10, 15, 16 (tanpa PPN); laba = pendapatan - HPP - beban. Sama dengan **Dasbor > Akunting** |
| Kas berapa | **Laporan > Prakiraan Kas**, **Laporan > Arus Kas** | Saldo kas+bank awal = bank 20.000.000 + kas 5.000.000 (bab 3), ditambah mutasi bab 5-19 |
| Siapa nunggak | **Laporan > Umur Piutang** | Termasuk faktur awal bab 3 (bila diisi lewat Pemandu Persiapan); jumlah = saldo 1121; Toko Makmur sesuai bab 8 |
| Piutang pihak (uang muka/lebih bayar) | **Laporan > Umur Piutang**, buku besar | Uang muka pihak muncul sebagai kredit, bukan mengurangi faktur lain tanpa alokasi |

Pencocokan omzet (LP-01): angka yang sama dari `today`, dasbor, laporan, buku besar akun 4001, Excel, PDF. Selisih satu rupiah = Ringan; beda ribuan = Sedang.
Saringan (LP-02): 1 Jan - 31 Des penuh; tanggal akhir sebelum awal ditolak dengan pesan jelas; rentang kosong menampilkan nol, bukan galat.
Hak data: laporan buatan sendiri tidak pernah menambah akses; PDF terjadwal hanya berisi yang boleh dilihat pemilik jadwal.
