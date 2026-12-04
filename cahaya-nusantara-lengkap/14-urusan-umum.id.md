# Bab 14. Putra mengurus kantor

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
