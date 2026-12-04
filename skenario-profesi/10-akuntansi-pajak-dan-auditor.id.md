# 10. Staf akuntansi, staf pajak, manajer keuangan, dan akuntan luar

**Yang dikejar:** laporan keuangan benar dan seimbang, periode ditutup tepat waktu, pajak bisa dilaporkan.

**Bekal:** berkas 02. Paling bermakna **setelah** 04, 05, 07, 09 menghasilkan transaksi.

## T1. Pondasi buku

- **Apa:** bagan akun adalah daftar laci tempat setiap rupiah dimasukkan.
- **Kenapa:** laporan hanya menjumlahkan isi laci.
- **Akibat:** akun tanpa tipe tidak jelas letaknya di laporan.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/chart-of-account-type`, `client-master/chart-of-accounts` | Salin templat; tandai kas dan laba ditahan | Satu laba ditahan saja |
| `client-master/fiscal-year`, `client-master/accounting-period` | Tahun berjalan dan periode bulanan | Jurnal bisa diposting |
| `client-master/chart-of-accounts-balances` | Saldo awal | Debit sama dengan kredit |
| `client-master/general-journal-type` | Jenis Penyesuaian | Bisa dipilih |
| `sales/sales-journal-configuration`, `hrm/payroll-journal-configuration` | Petakan akun | Transaksi modul bisa menjadi jurnal |

## T2. Mencatat dan memeriksa

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `accounting/journals` | Buat, posting, lalu balik satu jurnal | Pembalikan menghapus dampaknya |
| `accounting/journals/create-bulk`, `accounting/journals/edit-bulk` | Beberapa sekaligus | Baris salah ditunjuk |
| `accounting/recurring-journals` | Amortisasi sewa 12 bulan | Jurnal terbentuk sesuai jadwal |
| `accounting/general-ledger`, `reports/trial-balance`, `reports/journal-audit` | Telusuri | Neraca saldo seimbang |
| `dashboard/accounting`, `reports/inventory-reconciliation` | Periksa yang menggantung | Selisih bisa dijelaskan |

## T3. Aset tetap

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `fixed-assets/assets` | Beli kulkas Rp12 juta | Jurnal perolehan |
| `fixed-assets/depreciation-runs` | Pratinjau lalu jalankan sebulan | Tidak bisa dua kali |
| `reports/fixed-asset-register`, `reports/depreciation-schedule`, `dashboard/fixed-assets` | Cocokkan | Nilai buku = perolehan - akumulasi |

## T4. Anggaran dan mata uang asing

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `accounting/budgets`, `reports/budget-vs-actual` | Anggaran biaya listrik | Realisasi dibandingkan |
| `accounting/currency-revaluations`, `reports/foreign-currency-position` | Nilai ulang utang USD | Selisih kurs terjurnal |

## T5. Tutup buku dan laporan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/accounting-period` | Tutup bulan (sisakan satu draf dulu) | Ditolak sampai draf beres |
| `reports/income-statement`, `reports/balance-sheet`, `reports/cash-flow-statement`, `reports/equity-changes`, `reports/statement-notes` | Susun | Aset = kewajiban + ekuitas |
| `reports/comparative-income-statement`, `reports/comparative-balance-sheet`, `reports/income-by-business-unit`, `reports/income-by-cost-center` | Bandingkan | Jumlah per unit sama dengan total |
| `accounting/consolidation-groups`, `accounting/consolidation-runs` | Gabungkan dua cabang | Saling utang tereliminasi |
| `client-master/fiscal-year` | Tutup tahun di data uji | Laba pindah ke laba ditahan |

## T6. Pajak

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `dashboard/tax`, `reports/tax-summary`, `reports/vat-detail`, `reports/withholding-register` | Cocokkan dengan faktur uji | PPN keluaran dikurangi masukan benar |
| `reports/pph21-recap`, `reports/pph21-annual`, `reports/bpjs-contributions` | Setelah penggajian (berkas 12) | Sama dengan slip |

## T7. Akuntan luar

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `accounting/external-accountants` | Undang dengan cakupan akuntansi dan masa berlaku | Hanya baca |
| `accounting/accountant-findings` | Login sebagai akuntan, buat temuan pada satu jurnal; tindak lanjuti | Temuan tertutup tidak bisa diubah |

## Coba salah

1. Posting jurnal tidak seimbang. **Harus** ditolak.
2. Ubah jurnal terposting. **Harus** ditolak.
3. Jurnal di periode tertutup. **Harus** ditolak.
4. Hapus akun yang sudah dipakai. **Harus** ditolak.
5. Akuntan luar mencoba membuat jurnal. **Harus** ditolak.

## Lulus kalau

Neraca seimbang, laba di laporan cocok dengan hitunganmu dari transaksi uji, dan periode tertutup tidak bisa diubah.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Daftar tugas tutup bulan dengan penanggung jawab. Pelaporan langsung ke sistem pajak pemerintah.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [AK-01 Pindah dari pembukuan lama](kasus-uji/akuntansi/AK-01-saldo-awal.id.md)
- [AK-02 Jurnal tidak boleh dihapus, hanya dibalik](kasus-uji/akuntansi/AK-02-jurnal-dan-pembalikan.id.md)
- [AK-03 Tutup, kunci, dan buka kembali periode](kasus-uji/akuntansi/AK-03-periode-tutup-kunci.id.md)
- [AK-04 Tutup tahun](kasus-uji/akuntansi/AK-04-tutup-tahun.id.md)
- [AK-05 Rekonsiliasi bank dengan kejanggalan](kasus-uji/akuntansi/AK-05-rekonsiliasi-bank.id.md)
- [AK-06 Aset dari beli sampai dijual](kasus-uji/akuntansi/AK-06-aset-seumur-hidup.id.md)
- [AK-07 PPN sebulan](kasus-uji/akuntansi/AK-07-ppn-sebulan.id.md)
- [AK-08 Sewa dibayar setahun di muka](kasus-uji/akuntansi/AK-08-jurnal-berulang-dan-amortisasi.id.md)
- [AK-09 Menggabungkan dua cabang](kasus-uji/akuntansi/AK-09-konsolidasi.id.md)
- [AK-10 Pemeriksaan silang akhir bulan](kasus-uji/akuntansi/AK-10-sub-buku-sama-dengan-buku-besar.id.md)
- [AK-11 Pembulatan dan desimal](kasus-uji/akuntansi/AK-11-pembulatan.id.md)
- [AM-09 Siapa mengubah apa](kasus-uji/keamanan/AM-09-jejak-audit.id.md)
- [LP-01 Satu angka, banyak layar](kasus-uji/laporan/LP-01-angka-sama-di-semua-tempat.id.md)
- [LP-02 Saringan laporan](kasus-uji/laporan/LP-02-saringan-dan-batas-tanggal.id.md)
