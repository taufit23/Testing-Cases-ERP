# Bab 20. Pak Hendra ingin tahu keadaannya

## Cerita
"Bulan ini untung berapa, kas berapa, siapa nunggak?"

## Target
- [ ] Tiga pertanyaan itu terjawab dalam dua menit.
- [ ] Satu angka sama di semua layar.

## Langkah
### 1. Jawab tiga pertanyaan
- **Kerjakan:** `today`, `reports/income-statement`, `reports/cash-forecast`, `reports/ar-aging`. Catat waktunya.
### 2. Cocokkan satu angka
- **Kerjakan:** omzet dari dasbor, laporan, buku besar, Excel, PDF. [LP-01](../skenario-profesi/kasus-uji/laporan/LP-01-angka-sama-di-semua-tempat.id.md)
### 3. Saringan
- **Kerjakan:** tanggal tepi, kosong, terbalik; saringan tanggal di dasbor (**BARU**). [LP-02](../skenario-profesi/kasus-uji/laporan/LP-02-saringan-dan-batas-tanggal.id.md)
### 4. Pilih kolom dan simpan tampilan (**BARU**)
- **Kerjakan:** simpan satu tampilan, bagikan ke cabang.
- **Harus:** orang tanpa izin data itu tidak ikut melihat isinya.
### 5. Laporan buatan sendiri dan terjadwal (**BARU**)
- **Kerjakan:** `reports/custom`, `reports/custom/builder`; jadwalkan ke emailmu.
- **Harus:** PDF terkirim; hanya data yang boleh kamu lihat.

## Coba salah
| Coba | Harus |
| --- | --- |
| Peran tanpa hak gaji membuat laporan gaji sendiri | kolomnya tidak tersedia |
| Pengguna cabang Toko meminta data cabang lain | ditolak |
| Jadwal milik karyawan yang sudah keluar | berhenti |

## Sapu halaman
Setiap dasbor: `dashboard`, `dashboard/sales`, `dashboard/purchasing`, `dashboard/inventory`, `dashboard/accounting`, `dashboard/hrm`. Laporan lain sudah disapu di tiap bab; halaman berandanya `index` harus mengarahkan sesuai peran.

## Bukti selesai
Pak Hendra menjawab sendiri tanpa bertanya.

## Rincian angka dan pencocokan (dipakai saat menguji)
Bab ini membaca angka dari bab 5-19. Semua angka harus sama dengan [24-angka-acuan](24-angka-acuan.id.md); bila bab sebelumnya dilewati, angkanya ikut berbeda dan itu bukan temuan.

| Pertanyaan Pak Hendra | Layar | Harus |
| --- | --- | --- |
| Untung bulan ini | `reports/income-statement` | Pendapatan = penjualan bersih bab 8, 10, 15, 16 (tanpa PPN); laba = pendapatan - HPP - beban. Sama dengan `dashboard/accounting` |
| Kas berapa | `reports/cash-forecast`, `reports/cash-flow` | Saldo kas+bank awal = bank 20.000.000 + kas 5.000.000 (bab 3), ditambah mutasi bab 5-19 |
| Siapa nunggak | `reports/ar-aging` | Termasuk faktur awal bab 3 (bila diisi lewat Pemandu Persiapan); jumlah = saldo 1121; Toko Makmur sesuai bab 8 |
| Piutang pihak (uang muka/lebih bayar) | `reports/ar-aging`, buku besar | Uang muka pihak muncul sebagai kredit, bukan mengurangi faktur lain tanpa alokasi |

Pencocokan omzet (LP-01): angka yang sama dari `today`, dasbor, laporan, buku besar akun 4001, Excel, PDF. Selisih satu rupiah = Ringan; beda ribuan = Sedang.
Saringan (LP-02): 1 Jan - 31 Des penuh; tanggal akhir sebelum awal ditolak dengan pesan jelas; rentang kosong menampilkan nol, bukan galat.
Hak data: laporan buatan sendiri tidak pernah menambah akses; PDF terjadwal hanya berisi yang boleh dilihat pemilik jadwal.
