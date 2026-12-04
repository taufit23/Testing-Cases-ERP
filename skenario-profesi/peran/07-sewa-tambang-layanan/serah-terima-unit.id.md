# Petugas serah terima unit sewa

> Seperti pemeriksa mobil rental: catat lecet sebelum dan sesudah.

**Bagian tubuh:** Tangan kerja khusus dan telinga: pekerjaan sektor dan suara pelanggan.

## Siapa lu
Menyerahkan dan menerima kembali unit.

**Yang menilai lu:** Penyewa dan admin sewa.

**Serah terima:** Menerima pesanan; menyerahkan catatan kondisi.

**Irama kerja:** Per unit.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Kondisi tercatat saat keluar dan masuk | dasar tagihan rusak | Sebagian | `rental/returns` | [SW-01](../../kasus-uji/sewa/SW-01-siklus-sewa.id.md) |
| 2 | Jam atau jarak pakai | dasar tagihan | Ada | `rental/usage-entries` | - |
| 3 | Foto dan tanda tangan penyewa | bukti sengketa | Sebagian | `rental/returns` | - |
| 4 | Unit rusak masuk perawatan | jangan disewakan lagi | Ada | `rental/assets` | [SW-01](../../kasus-uji/sewa/SW-01-siklus-sewa.id.md) |

## Godaan dan risiko
Menyatakan baik tanpa memeriksa. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap tagihan kerusakan punya bukti.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
