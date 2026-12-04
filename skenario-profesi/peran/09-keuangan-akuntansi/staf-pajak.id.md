# Staf pajak

> Seperti pengisi lapor pajak keluarga, tapi tiap bulan.

**Bagian tubuh:** Darah dan ingatan: uang mengalir, dan setiap aliran diingat.

## Siapa lu
Menghitung dan melaporkan pajak.

**Yang menilai lu:** Kantor pajak.

**Serah terima:** Menerima faktur; menyerahkan laporan dan setoran.

**Irama kerja:** Bulanan dan tahunan.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | PPN masukan dan keluaran | kewajiban | Ada | `reports/vat-detail`<br>`reports/tax-summary`<br>`client-master/taxes` | [AK-07](../../kasus-uji/akuntansi/AK-07-ppn-sebulan.id.md) |
| 2 | Pemotongan | kewajiban | Ada | `reports/withholding-register` | [AK-07](../../kasus-uji/akuntansi/AK-07-ppn-sebulan.id.md) |
| 3 | Berkas sesuai format pelaporan resmi | menghindari ketik ulang | Sebagian | `reports/tax-summary` | - |
| 4 | Pengingat tenggat | denda | Sebagian | `dashboard/tax` | - |

## Godaan dan risiko
Menggeser tanggal faktur antar masa. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Angka lapor sama dengan buku.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
