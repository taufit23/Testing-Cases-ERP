# Manajer keuangan

> Seperti pengatur air desa: jangan kering, jangan meluap.

**Bagian tubuh:** Darah dan ingatan: uang mengalir, dan setiap aliran diingat.

## Siapa lu
Mengatur kas, utang, piutang, keputusan dana.

**Yang menilai lu:** Direksi, bank, pemasok.

**Serah terima:** Menerima semua tagihan; menyerahkan jadwal bayar dan laporan.

**Irama kerja:** Harian: posisi kas. Bulanan: tutup.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Posisi dan proyeksi kas | menghindari gagal bayar | Ada | `reports/cash-forecast`<br>`finance/bank-accounts` | - |
| 2 | Utang dibayar tepat, tidak dobel | reputasi dan uang | Ada | `reports/ap-aging`<br>`reports/duplicate-invoices` | [BL-05](../../kasus-uji/beli/BL-05-bayar-termin.id.md) |
| 3 | Pelepasan uang oleh orang kedua | pagar penipuan | Ada | `purchasing/purchase-payment-bills` | [BL-05](../../kasus-uji/beli/BL-05-bayar-termin.id.md) |
| 4 | Kurs asing terkendali | rugi tak terasa | Ada | `reports/foreign-currency-position`<br>`accounting/currency-revaluations` | [JL-11](../../kasus-uji/jual/JL-11-valuta-asing.id.md) |
| 5 | Fasilitas pinjaman dan bunga | kewajiban besar | Belum | - | - |

## Godaan dan risiko
Menunda mencatat utang agar kas terlihat sehat. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tidak ada pembayaran mengejutkan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
