# Admin sewa

> Seperti petugas rental motor: siapa bawa apa, kapan kembali, jaminannya mana.

**Bagian tubuh:** Tangan kerja khusus dan telinga: pekerjaan sektor dan suara pelanggan.

## Siapa lu
Mengurus penawaran, pesanan, tagihan sewa.

**Yang menilai lu:** Penyewa dan keuangan.

**Serah terima:** Menerima permintaan; menyerahkan unit ke petugas serah terima.

**Irama kerja:** Harian: yang jatuh tempo.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Unit tidak dijanjikan dua kali | pelanggan datang, unit tidak ada | Sebagian | `rental/assets`<br>`rental/orders` | [SW-02](../../kasus-uji/sewa/SW-02-bentrok-jadwal.id.md) |
| 2 | Deposit tercatat sebagai utang | bukan pendapatan | Ada | `reports/rental-deposits` | [SW-01](../../kasus-uji/sewa/SW-01-siklus-sewa.id.md) |
| 3 | Keterlambatan kembali disorot | unit tertahan | Ada | `reports/rental-due-returns` | [SW-01](../../kasus-uji/sewa/SW-01-siklus-sewa.id.md) |
| 4 | Perpanjang masa sewa | sering terjadi | Sebagian | `rental/orders` | - |
| 5 | Kalender ketersediaan | menjawab pelanggan langsung | Belum | - | [SW-02](../../kasus-uji/sewa/SW-02-bentrok-jadwal.id.md) |

## Godaan dan risiko
Menerima sewa tunai di luar sistem. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap unit keluar punya pesanan aktif.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
