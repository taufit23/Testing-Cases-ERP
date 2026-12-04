# Pemilik usaha

> Seperti pemilik rumah kos: tidak perlu menyapu, tapi harus tahu kamar mana kosong dan siapa menunggak.

**Bagian tubuh:** Otak: memutuskan mau ke mana, dan tahu kalau tubuhnya sakit.

## Siapa lu
Modal lu yang dipertaruhkan. Lu jarang mengetik transaksi, lu membaca dan memutuskan.

**Yang menilai lu:** Diri sendiri, keluarga, pemberi pinjaman.

**Serah terima:** Menerima laporan dari semua bagian; menyerahkan keputusan dan batas wewenang.

**Irama kerja:** Harian: uang masuk dan kejanggalan. Bulanan: untung rugi. Tahunan: tutup buku dan rencana.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Tahu kondisi usaha hari ini dalam dua menit | keputusan terlambat mahal | Ada | `today`<br>`dashboard/sales`<br>`reports/day-book` | [PN-01](../../kasus-uji/peran/PN-01-hari-pertama-tanpa-diajari.id.md) [PN-04](../../kasus-uji/peran/PN-04-pekerjaan-hari-ini.id.md) |
| 2 | Tahu untung atau rugi dan dari cabang mana | omzet besar bisa tetap rugi | Ada | `reports/income-statement`<br>`reports/income-by-business-unit` | [LP-01](../../kasus-uji/laporan/LP-01-angka-sama-di-semua-tempat.id.md) |
| 3 | Tahu kas cukup sampai bulan depan | usaha mati karena kas, bukan karena rugi | Ada | `reports/cash-forecast`<br>`reports/cash-flow-statement` | - |
| 4 | Membatasi siapa boleh memutuskan berapa | mencegah satu orang menghabiskan uang | Ada | `client-master/approval-amount-thresholds`<br>`client-master/approval-workflow-configs` | [JL-09](../../kasus-uji/jual/JL-09-persetujuan-bertingkat.id.md) |
| 5 | Melihat kejanggalan tanpa harus curiga ke semua orang | kebocoran kecil berulang | Sebagian | `reports/pos-void-refund-audit`<br>`reports/expense-exceptions`<br>`client-master/branch-logs` | [KS-02](../../kasus-uji/kasir/KS-02-void-dan-refund.id.md) [AM-09](../../kasus-uji/keamanan/AM-09-jejak-audit.id.md) |
| 6 | Mencatat dan memantau pinjaman bank serta dividen | menyangkut modal dan kewajiban | Belum | - | - |

## Godaan dan risiko
Meminta akses penuh lalu memakai akun itu untuk mengetik, sehingga jejak siapa berbuat apa kabur. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Lu bisa menjawab "untung berapa, kas berapa, siapa menunggak" tanpa menelepon siapa pun.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
