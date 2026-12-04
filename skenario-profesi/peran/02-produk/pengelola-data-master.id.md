# Pengelola data dasar

> Seperti pustakawan: buku salah rak dianggap hilang.

**Bagian tubuh:** DNA: kalau datanya salah, semua yang dibuat darinya ikut salah.

## Siapa lu
Menjaga barang, satuan, kontak, pajak, akun tetap bersih.

**Yang menilai lu:** Semua pemakai data.

**Serah terima:** Menerima permintaan data baru; menyerahkan data siap pakai.

**Irama kerja:** Harian: permintaan. Bulanan: bersih-bersih duplikat.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Satuan dan konversi benar | salah konversi merusak stok | Ada | `client-master/product-units` | [SK-01](../../kasus-uji/stok/SK-01-satuan-dan-konversi.id.md) |
| 2 | Tidak ada kontak kembar | utang piutang terpecah | Sebagian | `client-master/contacts` | [BL-10](../../kasus-uji/beli/BL-10-pemasok-dan-kepatuhan.id.md) |
| 3 | Penjaga hapus menolak data terpakai | aplikasi menghapus permanen | Ada | `client-master/products`<br>`client-master/chart-of-accounts` | [KT-08](../../kasus-uji/ketahanan/KT-08-hapus-master-terpakai.id.md) |
| 4 | Perubahan data peka terjaga | rekening pemasok sasaran penipuan | Sebagian | `client-master/branch-logs`<br>`client-master/contact-bank-accounts` | [BL-05](../../kasus-uji/beli/BL-05-bayar-termin.id.md) |
| 5 | Alat menggabung data kembar | memperbaiki tanpa kehilangan riwayat | Belum | - | - |

## Godaan dan risiko
Menimpa data lama alih-alih membuat baru, sehingga transaksi lama berubah arti. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Pencarian satu nama hanya menghasilkan satu catatan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
