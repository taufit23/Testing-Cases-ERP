# Petugas integrasi

> Seperti penyambung pipa antar rumah.

**Bagian tubuh:** Saraf: kalau putus, organ sehat pun tidak bergerak.

## Siapa lu
Menghubungkan penyedia pembayaran, pesan antar, bank.

**Yang menilai lu:** Keuangan dan operasional.

**Serah terima:** Menerima kunci penyedia; menyerahkan sambungan hidup.

**Irama kerja:** Saat pasang dan saat gagal.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Sambungan pembayaran | uang otomatis | Ada | `client-master/integrations`<br>`client-master/payment-routes` | [KT-06](../../kasus-uji/ketahanan/KT-06-pihak-ketiga-mati.id.md) |
| 2 | Tahu pemakaian dan kegagalan | gagal diam-diam | Ada | `client-master/integration-usage` | [KT-06](../../kasus-uji/ketahanan/KT-06-pihak-ketiga-mati.id.md) |
| 3 | Sambungan toko daring dan lokapasar | stok dan pesanan satu | Belum | - | - |
| 4 | Sambungan keluar untuk sistem lain | ekosistem | Sebagian | `projects/webhooks` | - |

## Godaan dan risiko
Menyimpan kunci di tempat terbuka. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Satu kegagalan terlihat di hari yang sama.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
