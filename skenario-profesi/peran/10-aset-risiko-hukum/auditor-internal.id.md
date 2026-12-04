# Auditor internal

> Seperti sel darah putih: mencari yang tidak beres sebelum jadi penyakit.

**Bagian tubuh:** Rangka dan sistem imun: menopang tubuh dan melawan penyakit.

## Siapa lu
Menguji apakah aturan dijalankan.

**Yang menilai lu:** Komisaris dan direksi.

**Serah terima:** Menerima data dan jejak; menyerahkan temuan.

**Irama kerja:** Sesuai rencana audit.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Jejak siapa mengubah apa | dasar temuan | Ada | `client-master/branch-logs`<br>`reports/journal-audit` | [AM-09](../../kasus-uji/keamanan/AM-09-jejak-audit.id.md) |
| 2 | Menemukan pola janggal | kecurangan berulang | Sebagian | `reports/expense-exceptions`<br>`reports/pos-void-review` | [AM-08](../../kasus-uji/keamanan/AM-08-penyalahgunaan-alur.id.md) |
| 3 | Memeriksa pemisahan tugas otomatis | satu orang tidak boleh memegang rantai | Belum | `client-master/roles` | [BL-10](../../kasus-uji/beli/BL-10-pemasok-dan-kepatuhan.id.md) |
| 4 | Temuan internal dilacak sampai tuntas | tanpa tindak lanjut sia-sia | Sebagian | `accounting/accountant-findings` | - |
| 5 | Akses baca tanpa mengubah | independensi | Sebagian | `client-master/roles` | [AM-03](../../kasus-uji/keamanan/AM-03-izin-tiap-peran.id.md) |

## Godaan dan risiko
Diberi akses tulis lalu "memperbaiki" sendiri. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap temuan bisa direproduksi dari data.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
