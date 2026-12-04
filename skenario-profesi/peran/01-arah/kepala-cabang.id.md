# Kepala cabang

> Seperti kepala rumah tangga: aturan pusat dipakai, dapurnya diurus sendiri.

**Bagian tubuh:** Otak: memutuskan mau ke mana, dan tahu kalau tubuhnya sakit.

## Siapa lu
Bertanggung jawab atas satu cabang: orang, kas, stok, penjualan.

**Yang menilai lu:** Direksi, pelanggan setempat.

**Serah terima:** Menerima kebijakan pusat; menyerahkan laporan cabang.

**Irama kerja:** Harian: tutup kas. Bulanan: laba cabang dan opname.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Tutup hari tanpa selisih tak dijelaskan | selisih menumpuk jadi kebiasaan | Ada | `reports/pos-daily-closing`<br>`client-master/cashier-deposits` | [KS-01](../../kasus-uji/kasir/KS-01-satu-shift-hitung-uang.id.md) |
| 2 | Mengatur yang berbeda dari pusat | tiap cabang punya kondisi | Ada | `client-master/business-features`<br>`client-master/branch-menu` | [KF-02](../../kasus-uji/konfigurasi/KF-02-dua-cabang-beda-aturan.id.md) |
| 3 | Hanya melihat cabangnya | data cabang lain bukan urusannya | Ada | `client-master/branch-logs` | [AM-02](../../kasus-uji/keamanan/AM-02-isolasi-antar-cabang.id.md) |
| 4 | Meminta barang dari gudang pusat | cabang tidak membeli semua sendiri | Ada | `inventory/stock-transfers`<br>`inventory/warehouse-supply-sources` | [SK-04](../../kasus-uji/stok/SK-04-transfer-dalam-perjalanan.id.md) |

## Godaan dan risiko
Menahan pencatatan sampai angka terlihat bagus. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Angka cabang di layar lu sama dengan di layar pusat.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
