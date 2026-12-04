# AK-10 Pemeriksaan silang akhir bulan

**Peran:** akuntan, auditor · **Sumbu:** akurasi, integrasi · **Teknik:** daftar periksa

Setiap baris harus sama. Selisih berapa pun harus punya penjelasan.

| Rincian | Akun buku besar |
| --- | --- |
| `reports/ar-aging` | piutang usaha |
| `reports/ap-aging` | utang usaha |
| `reports/stock-valuation` | persediaan |
| `reports/fixed-asset-register` | aset dan akumulasi |
| `reports/employee-loan-balances` | piutang karyawan |
| `reports/cashback-liability` | utang cashback |
| `reports/received-not-invoiced` | utang belum ditagih |
| Saldo rekening bank | akun bank |
| `reports/payroll-register` | utang gaji, pajak, BPJS |

## Penyebab selisih yang dicari
Jurnal manual langsung ke akun kontrol; dokumen belum diekspor ke jurnal; jurnal tertahan; transaksi bertanggal mundur.

## Lulus kalau
Semua baris cocok, atau selisihnya tercatat sebagai temuan dengan nilai.
