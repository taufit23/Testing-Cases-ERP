# Petugas stockpile dan pengapalan

> Seperti kepala dermaga: apa naik kapal, berapa, milik siapa.

**Bagian tubuh:** Tangan kerja khusus dan telinga: pekerjaan sektor dan suara pelanggan.

## Siapa lu
Mengelola tumpukan dan muatan.

**Yang menilai lu:** Pembeli dan penjualan.

**Serah terima:** Menerima angkutan; menyerahkan muatan dan dokumen.

**Irama kerja:** Per kapal.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Pencampuran tercatat | mutu gabungan menentukan harga | Ada | `mining/process-orders`<br>`mining/stockpiles` | [TB-02](../../kasus-uji/tambang/TB-02-harga-mengikuti-mutu.id.md) |
| 2 | Muatan sesuai kontrak | denda | Ada | `mining/shipments`<br>`mining/sales-contracts` | [TB-02](../../kasus-uji/tambang/TB-02-harga-mengikuti-mutu.id.md) |
| 3 | Royalti dihitung | kewajiban negara | Ada | `mining/royalties`<br>`reports/mining-royalty` | [TB-01](../../kasus-uji/tambang/TB-01-tonase-seimbang.id.md) |
| 4 | Biaya tunggu kapal (demurrage) | mahal bila luput | Belum | - | - |

## Godaan dan risiko
Memuat lebih dan mencatat sesuai kontrak. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Stok turun sama dengan muatan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
