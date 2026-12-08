# Bab 16. Rama menyewakan genset

Akun: Rama (admin sewa, **rama@bintang.test**; beri peran Sewa), Dian (admin). Sandi **Bintang#2026**. Cabang **Lapangan**. PPN **11%**. Syarat: bab 3 selesai (barang Genset 5 kVA ada).

## Target
- Unit tidak dijanjikan dua kali.
- Jaminan habis dengan benar.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Sewa > Konfigurasi Sewa** (Dian) | Pemetaan jurnal: Piutang **1121**, Pendapatan sewa **4002**, PPN Keluaran **2190**, Utang jaminan sewa pelanggan **2107**, bank **1103** (bukan induk 1101). Denda keterlambatan **50% dari tarif harian per hari**. Nyalakan **Setup Cabang > Ketersediaan sewa menurut tanggal**. Tab **Konfigurasi Sewa**: sewa banyak unit identik dari satu aset **nyala**; alur persetujuan penawaran, pesanan, faktur, tagihan, dan pengembalian **mati** (supaya uji tidak tertahan); mode jurnal faktur, tagihan, dan pengembalian **Otomatis**. | Tersimpan. |
| 2 | **Sewa > Aset** | Aset **Genset 5 kVA** (barang BK-GNS-001), tarif **500.000 per hari**. Kelompok **Kursi**: **50 unit**, tarif **5.000 per hari per kursi**. | Dua aset tersimpan. |
| 3 | **Sewa > Penawaran**, **Pesanan**, **Item Pesanan** (Rama) | Pelanggan **CV Mata Air** menyewa **Genset 5 kVA 7 hari mulai hari ini**; jaminan **1.000.000**; PPN 11%. Jadikan penawaran lalu pesanan. | 7 × 500.000 = **3.500.000**; PPN **385.000**; total **3.885.000**. |
| 4 | **Sewa > Faktur**, **Tagihan Pembayaran** | Faktur sewa **3.885.000**, bayar penuh transfer BCA. Terima **jaminan 1.000.000** terpisah. Faktur: pesanan sewa, pajak 11%, jatuh tempo **7 hari**. Tagihan: metode **Transfer BCA**, jumlah **3.885.000**. Jaminan: dibuat sebagai deposit terpisah **1.000.000**, tidak masuk pendapatan. | Jaminan **bukan pendapatan**: dicatat sebagai utang 2107. Jurnal: Dr 1121 3.885.000 / Cr 4002 3.500.000, Cr 2190 385.000; bayar Dr 1103 / Cr 1121; jaminan Dr 1103 1.000.000 / Cr 2107 1.000.000. |
| 5 | **Sewa > Entri Penggunaan**, **Pengembalian** | Catat pemakaian 7 hari. Kembalikan **terlambat 2 hari** dengan lecet: kerusakan **300.000**; denda 2 × 250.000 = **500.000**. Potong keduanya dari jaminan. | Jaminan dipakai Dr 2107 1.000.000 / Cr pendapatan kerusakan 300.000 + denda 500.000; **refund sisa 200.000** ke pelanggan. Saldo 2107 pelanggan = **0**. |
| 6 | **Sewa > Pesanan** (bentrok) | Saat genset sedang keluar, pesan **Genset yang sama untuk hari ke-3 sampai ke-5** (beririsan). Lalu pesan untuk **mulai hari ke-9** (setelah kembali). | Yang pertama **ditolak** (saklar menyala); yang kedua **diterima**. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Sewa **51 kursi** dari 50 | Ditolak |
| Kembalikan **8 hari** padahal disewa 7 | Ditolak |
| Hapus aset yang pernah disewa | Ditolak |

## Periksa laporan dan dasbor
**Dasbor > Sewa**, **Laporan > Pemanfaatan Sewa** (Genset 7 hari terpakai), **Pengembalian Jatuh Tempo Rental**, **Deposit Sewa** (= saldo 2107), **Kerusakan Sewa** (memuat 300.000).

## Bukti akhir
Saldo jaminan pelanggan **nol** dan tiap potongan (300.000 kerusakan, 500.000 denda) berdokumen; refund **200.000**.
