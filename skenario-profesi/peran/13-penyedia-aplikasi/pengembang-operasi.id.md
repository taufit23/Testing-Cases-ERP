# Pengembang dan operasi server

> Seperti teknisi gedung yang bekerja saat penghuni tidur.

**Bagian tubuh:** Pengelola gedung apartemen: banyak penghuni, satu gedung, dinding tidak boleh bocor.

## Siapa lu
Merilis, memantau, mencadangkan.

**Yang menilai lu:** Pemilik dan klien.

**Serah terima:** Menerima cacat; menyerahkan rilis.

**Irama kerja:** Harian: log. Bulanan: uji pulih.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Rilis tanpa merusak | kepercayaan | Sebagian | `core/changelogs` | [KT-05](../../kasus-uji/ketahanan/KT-05-pekerjaan-latar.id.md) |
| 2 | Cadangan bisa dipulihkan | bencana | Sebagian | - | [KT-07](../../kasus-uji/ketahanan/KT-07-pulihkan-dari-cadangan.id.md) |
| 3 | Tahu galat sebelum klien melapor | reputasi | Sebagian | `core/fail-logs`<br>`core/login-logs` | [AM-04](../../kasus-uji/keamanan/AM-04-login-dan-sesi.id.md) |
| 4 | Pekerjaan terjadwal terpantau | gagal diam-diam | Sebagian | - | [KT-05](../../kasus-uji/ketahanan/KT-05-pekerjaan-latar.id.md) |

## Godaan dan risiko
Mengubah data produksi langsung tanpa catatan. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Pemulihan pernah dilatih dengan waktu tercatat.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
