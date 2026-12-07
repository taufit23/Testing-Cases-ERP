# Bab 14. Panji mengurus kantor

## Cerita
Laptop untuk operator baru, ATK menipis, STNK mobil sales hampir habis, dan satu printer rusak.

## Target
- [ ] Tahu barang dipegang siapa.
- [ ] Tidak ada izin yang lewat tanpa peringatan.

## Langkah

### 1. Pengaturan
- **Kerjakan:** `ga/configs`, `ga/items`, `ga/fault-categories`, `ga/capitalization-rules`, `ga/quotas`, `ga/settlement-policies`, `ga/programs`.

### 2. Pengadaan dan stok kantor
- **Kerjakan:** `ga/procurement-requests`, `ga/receipts`, `ga/stock`, `ga/units`.
- **Harus:** barang kantor tidak muncul di daftar barang dagang.

### 3. Permintaan dan serah terima
- **Kerjakan:** `ga/my-requests`, `ga/requests`, `ga/issues`, `ga/returns`. [GA-01](../skenario-profesi/kasus-uji/gudang-umum/GA-01-pegang-dan-kembalikan.id.md)

### 4. Pemesanan ruang dan kendaraan
- **Kerjakan:** `ga/bookings`; coba jam beririsan. [GA-02](../skenario-profesi/kasus-uji/gudang-umum/GA-02-jatah-dan-kedaluwarsa.id.md)

### 5. Perawatan dan kedaluwarsa
- **Kerjakan:** `ga/maintenance-plans`, `ga/expiry`.

### 6. Rusak, ganti rugi, bebas tanggungan
- **Kerjakan:** `ga/settlements`, `ga/clearances`, `ga/held-journals`.
- **Harus:** kehilangan bisa menjadi pelanggaran (bab 13).

## Coba salah
| Coba | Harus |
| --- | --- |
| Lebih dari jatah | ditolak atau butuh izin |
| Pensiunkan unit yang dipegang | ditolak |
| Hapus unit yang pernah diserahkan | ditolak |
| Karyawan keluar masih memegang barang | bebas tanggungan tertahan |

## Sapu halaman
`dashboard/ga`, `reports/ga-consumption`, `reports/ga-custody`, `reports/ga-program-budget`, `reports/ga-settlements`.

## Bukti selesai
Semua unit punya pemegang atau lokasi.

## Rincian angka dan nilai (dipakai saat menguji)
| Langkah | Isi |
| --- | --- |
| 1 Pengaturan | Barang kantor: Laptop (nilai 9.000.000), ATK Pulpen (nilai 3.000), Printer (nilai 2.000.000). Aturan kapitalisasi: nilai **di atas 5.000.000** menjadi aset tetap, di bawahnya beban. Jatah: pulpen 2 per orang per bulan. Kategori kerusakan: Elektronik, Kendaraan |
| 2 Pengadaan | Permintaan pengadaan 1 Laptop 9.000.000 dan 20 pulpen. Penerimaan memasukkan Laptop sebagai unit berseri dan **membuat aset tetap** (nilai 9.000.000, bukan beban); pulpen jadi stok kantor beban atau persediaan kantor sesuai pemetaan. Laptop **tidak** muncul di daftar barang dagang |
| 3 Serah terima | Laptop diserahkan ke Okta (bab 12); Okta meminta 3 pulpen (jatah 2): ditolak atau butuh izin sesuai kebijakan; kembalikan laptop lewat `ga/returns` |
| 4 Pemesanan | Ruang rapat 10.00 sampai 11.00; pesanan kedua 10.30 sampai 11.30 ditolak (beririsan); mobil sales untuk Galuh 13.00 sampai 17.00 diterima |
| 5 Perawatan | Mobil sales: servis tiap 5.000 km; STNK kedaluwarsa 30 hari lagi memunculkan peringatan di `ga/expiry` |
| 6 Rusak | Printer rusak karena kelalaian; ganti rugi 50% x 2.000.000 = **1.000.000** dipotong lewat gaji atau tunai; bebas tanggungan karyawan keluar tertahan selama masih memegang barang |

Jurnal (periksa `ga/configs` pemetaan): kapitalisasi Laptop Dr aset tetap 9.000.000 / Cr utang usaha atau kas; ganti rugi Dr piutang karyawan atau kas 1.000.000 / Cr beban kerusakan 1.000.000. Kehilangan barang dapat menjadi draf pelanggaran (bab 13).

### Cek silang
`reports/ga-custody`: tiap unit punya pemegang atau lokasi; `reports/fixed-asset-register` memuat Laptop 9.000.000 (bab 19).
