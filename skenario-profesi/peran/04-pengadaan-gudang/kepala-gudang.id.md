# Kepala gudang

> Seperti pengurus lemari milik orang banyak: semua boleh minta, tidak semua boleh ambil.

**Bagian tubuh:** Mulut, lambung, dan kaki: memasukkan, menyimpan, mengantar.

## Siapa lu
Menjaga barang, orang, dan alur gudang.

**Yang menilai lu:** Penjualan, produksi, keuangan.

**Serah terima:** Menerima dari pembelian; menyerahkan ke penjualan dan produksi.

**Irama kerja:** Harian: masuk keluar. Bulanan: opname.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Stok sistem sama dengan fisik | semua rencana bersandar padanya | Ada | `inventory/stock-takes`<br>`reports/stock-take-variance` | [SK-05](../../kasus-uji/stok/SK-05-opname-sambil-berjualan.id.md) |
| 2 | Barang keluar selalu berdokumen | tanpa dokumen berarti hilang | Ada | `reports/stock-card`<br>`inventory/stock-history` | [SK-03](../../kasus-uji/stok/SK-03-stok-tidak-boleh-minus.id.md) |
| 3 | Selisih disetujui orang lain | penyesuaian bisa menutupi pencurian | Ada | `inventory/stock-adjustments` | [SK-06](../../kasus-uji/stok/SK-06-penyesuaian-dan-persetujuan.id.md) |
| 4 | Barang punya alamat rak | mencari memakan waktu | Belum | - | - |
| 5 | Barang terjanji tidak diambil pesanan lain | janji ke pelanggan | Belum | - | [SK-11](../../kasus-uji/stok/SK-11-pemenuhan-pesanan-ramai.id.md) |

## Godaan dan risiko
Membuat penyesuaian untuk menutup selisih sendiri. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Opname acak sepuluh barang cocok semua.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
