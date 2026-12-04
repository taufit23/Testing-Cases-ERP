# 09. Staf keuangan (kas, bank, utang, piutang)

**Kamu adalah** pemegang uang. **Yang dikejar:** saldo di aplikasi sama dengan rekening koran, tagihan dibayar dan ditagih tepat waktu, setiap pengeluaran punya bukti.

**Bekal:** berkas 02, 04, 07.

## T1. Rekening dan pengelompokan biaya

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `finance/bank-accounts`, `client-master/payment-methods` | Rekening BCA dan Kas Toko | Terhubung ke akun kas atau bank |
| `finance/cost-centers` | Pusat biaya Toko dan Kantor | Bisa ditempel ke transaksi |
| `expense/expense-categories`, `client-master/expense-categories` | Pohon kategori biaya | Dipakai saat mencatat |

## T2. Biaya harian

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `expense/expenses`, `client-master/expenses` | Catat listrik dengan lampiran. Dua halaman ini mirip: catat apakah keduanya masih perlu | Kas berkurang, jurnal sesuai |
| `reports/expense-analysis`, `reports/expense-exceptions` | Catat biaya di atas Rp1 juta | Masuk daftar tinjauan |

## T3. Cocokkan dengan bank

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `finance/bank-statement-imports` | Unggah mutasi, lalu unggah lagi | Baris lama tidak masuk dua kali |
| `finance/bank-rules` | Aturan untuk biaya admin | Baris dikenali otomatis |
| `finance/bank-reconciliations` | Cocokkan satu per satu lalu selesaikan | Selisih nol |
| `reports/bank-reconciliations`, `reports/bank-unmatched` | Periksa sisa | Yang belum cocok terdaftar |

## T4. Uang masuk dari penyedia pembayaran

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `finance/online-payments`, `finance/payment-settlements` | Catat pencairan dan biayanya | Akun kliring bersih |
| `reports/gateway-reconciliation`, `reports/payout-report` | Cocokkan | Pembayaran keluar butuh orang kedua |

## T5. Rencana kas

Buka `reports/ar-aging`, `reports/ap-aging`, `reports/cash-forecast`, `reports/day-book`. **Pertanyaan:** minggu depan uang cukup untuk membayar? **Harus** bisa dijawab dari jatuh tempo yang ada.

## Coba salah

1. Cocokkan satu baris bank dua kali. **Harus** ditolak.
2. Total pencocokan tidak sama. **Harus** ditolak.
3. Lepas transfer yang kamu siapkan sendiri. **Harus** ditolak.
4. Rekonsiliasi periode yang tumpang tindih. **Harus** ditolak.

## Lulus kalau

Saldo akhir rekening di aplikasi sama dengan mutasi bank uji, dan setiap selisih punya nama.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Kas kecil dengan sistem isi ulang (imprest) sebagai alur tersendiri.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [AK-05 Rekonsiliasi bank dengan kejanggalan](kasus-uji/akuntansi/AK-05-rekonsiliasi-bank.id.md)
- [JL-04 Terima pembayaran sebagian lalu lunas](kasus-uji/jual/JL-04-bayar-sebagian-dan-lunas.id.md)
- [BL-05 Membayar pemasok dua termin](kasus-uji/beli/BL-05-bayar-termin.id.md)
