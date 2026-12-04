# Koki dan kepala dapur

> Seperti peracik obat: takaran menentukan rasa dan biaya.

**Bagian tubuh:** Wajah dan tangan kerja: tempat pelanggan bertemu perusahaan.

## Siapa lu
Memasak dan menjaga bahan.

**Yang menilai lu:** Tamu dan manajer.

**Serah terima:** Menerima tiket; menyerahkan masakan.

**Irama kerja:** Harian: persiapan dan tutup dapur.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Antrean masak jelas | urutan salah membuat komplain | Ada | `restaurant/kds`<br>`restaurant/kitchen-stations`<br>`reports/kitchen-prep-time` | [RS-01](../../kasus-uji/restoran/RS-01-meja-sampai-bayar.id.md) |
| 2 | Bahan tercatat masuk dan terbuang | tahu pemborosan | Ada | `restaurant/ingredient-stocks` | [RS-02](../../kasus-uji/restoran/RS-02-resep-dan-biaya-bahan.id.md) |
| 3 | Menandai menu habis | tamu tidak memesan yang tidak ada | Sebagian | `restaurant/menu` | [RS-03](../../kasus-uji/restoran/RS-03-pesanan-mandiri-qr.id.md) |
| 4 | Masak setengah jadi dalam jumlah besar | dapur nyata bekerja begitu | Sebagian | `manufacturing/production-orders` | - |

## Godaan dan risiko
Memakai bahan di luar resep tanpa catat. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Selisih bahan mingguan wajar.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
