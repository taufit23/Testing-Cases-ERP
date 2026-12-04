# 13. Staf urusan umum (GA)

**Kamu adalah** pengurus barang kantor dan fasilitas. **Yang dikejar:** tahu siapa memegang apa, perlengkapan tidak habis, kendaraan dan izin tidak lewat masa berlaku.

**Bekal:** berkas 02, 11 (karyawan), gudang khusus urusan umum.

## T1. Aturan dan daftar barang

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `ga/configs`, `ga/capitalization-rules`, `ga/quotas` | Gudang GA, batas jatah | Membatasi permintaan |
| `ga/items`, `ga/units` | ATK (habis pakai) dan laptop (dipinjam) | Laptop punya unit bertanda |
| `ga/fault-categories`, `ga/settlement-policies` | Aturan ganti rugi | Dipakai saat hilang atau rusak |

## T2. Minta, keluarkan, kembalikan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `ga/receipts`, `ga/stock` | Terima 50 pulpen | Stok naik |
| `ga/my-requests`, `ga/requests`, `ga/issues` | Karyawan minta, kamu serahkan | Stok turun, pemegang tercatat |
| `ga/procurement-requests` | Stok kurang, minta beli | Tersambung ke pengadaan |
| `ga/returns`, `ga/bookings` | Kembalikan laptop; pinjam mobil bersama | Jadwal tidak bentrok |

## T3. Perawatan dan program

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `ga/maintenance-plans`, `ga/expiry` | Servis mobil, STNK | Yang terlambat ditandai atau diblokir |
| `ga/programs`, `reports/ga-program-budget` | Pembagian seragam beranggaran | Tidak boleh lewat anggaran |

## T4. Hilang, rusak, karyawan keluar

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `ga/settlements`, `reports/ga-settlements` | Laptop rusak, cicil | Potong gaji sesuai kebijakan |
| `ga/clearances` | Karyawan keluar masih memegang barang | Belum bisa bebas tanggungan |
| `ga/held-journals` | Mode jurnal manual | Jurnal tertahan bisa dilepas |
| `dashboard/ga`, `reports/ga-custody`, `reports/ga-consumption` | Periksa | Cocok dengan penyerahan |

## Coba salah

1. Serahkan melebihi stok. **Harus** ditolak.
2. Pensiunkan unit yang masih dipegang. **Harus** ditolak.
3. Hapus barang berriwayat. **Harus** ditolak.
4. Pesan unit yang sudah dipesan pada jam itu. **Harus** ditolak.

## Lulus kalau

Untuk satu karyawan, kamu bisa menyebut semua barang yang dipegang dan kewajibannya.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Pengelolaan perjalanan kendaraan (odometer dan BBM) khusus urusan umum.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [GA-01 Laptop kantor](kasus-uji/gudang-umum/GA-01-pegang-dan-kembalikan.id.md)
- [GA-02 Jatah ATK dan izin yang habis](kasus-uji/gudang-umum/GA-02-jatah-dan-kedaluwarsa.id.md)
