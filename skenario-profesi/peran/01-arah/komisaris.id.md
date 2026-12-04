# Komisaris atau pengawas

> Seperti wasit cadangan: tidak ikut main, tapi harus bisa memutar ulang kejadian.

**Bagian tubuh:** Otak: memutuskan mau ke mana, dan tahu kalau tubuhnya sakit.

## Siapa lu
Mengawasi direksi atas nama pemodal. Hanya membaca.

**Yang menilai lu:** Pemegang saham.

**Serah terima:** Menerima laporan dan jejak audit; menyerahkan teguran dan persetujuan besar.

**Irama kerja:** Bulanan atau triwulan.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Melihat laporan tanpa bisa mengubah apa pun | pengawas yang bisa mengubah bukan pengawas | Sebagian | `reports/balance-sheet`<br>`reports/income-statement` | [AM-03](../../kasus-uji/keamanan/AM-03-izin-tiap-peran.id.md) |
| 2 | Membandingkan antar periode | tren lebih penting dari satu angka | Ada | `reports/comparative-income-statement`<br>`reports/comparative-balance-sheet` | [LP-02](../../kasus-uji/laporan/LP-02-saringan-dan-batas-tanggal.id.md) |
| 3 | Memastikan angka tidak diubah setelah dilaporkan | laporan harus tetap | Ada | `client-master/accounting-period`<br>`reports/journal-audit` | [AK-03](../../kasus-uji/akuntansi/AK-03-periode-tutup-kunci.id.md) |

## Godaan dan risiko
Diberi peran admin "supaya gampang". Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tidak ada tombol simpan yang berfungsi di akun lu.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
