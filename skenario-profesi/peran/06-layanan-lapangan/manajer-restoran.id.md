# Manajer restoran

> Seperti sutradara pertunjukan tiap malam.

**Bagian tubuh:** Wajah dan tangan kerja: tempat pelanggan bertemu perusahaan.

## Siapa lu
Mengatur lantai, dapur, biaya.

**Yang menilai lu:** Tamu dan pemilik.

**Serah terima:** Menerima reservasi dan bahan; menyerahkan laporan.

**Irama kerja:** Harian: layanan. Mingguan: biaya bahan.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Meja dan reservasi tertata | meja kosong adalah uang hilang | Ada | `restaurant/floor-plan`<br>`restaurant/bookings`<br>`reports/table-turnover` | [RS-01](../../kasus-uji/restoran/RS-01-meja-sampai-bayar.id.md) |
| 2 | Biaya bahan terhadap penjualan | margin tipis | Ada | `reports/food-cost`<br>`restaurant/ingredient-variances` | [RS-02](../../kasus-uji/restoran/RS-02-resep-dan-biaya-bahan.id.md) |
| 3 | Perkiraan bahan | kurangi habis dan buang | Ada | `restaurant/ingredient-forecasts` | - |
| 4 | Pesan antar dicairkan penuh | selisih platform sering luput | Ada | `restaurant/food-orders`<br>`restaurant/food-settlements` | [RS-04](../../kasus-uji/restoran/RS-04-pesan-antar.id.md) |
| 5 | Jadwal staf mengikuti jam ramai | biaya tenaga | Sebagian | `hrm/work-schedules` | - |

## Godaan dan risiko
Menghapus pesanan yang sudah dimakan. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Penjualan, bahan keluar, dan uang cocok.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
