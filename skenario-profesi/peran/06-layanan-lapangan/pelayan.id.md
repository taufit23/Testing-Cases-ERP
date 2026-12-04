# Pelayan

> Seperti penerjemah antara tamu dan dapur.

**Bagian tubuh:** Wajah dan tangan kerja: tempat pelanggan bertemu perusahaan.

## Siapa lu
Menerima pesanan dan mengantar.

**Yang menilai lu:** Tamu.

**Serah terima:** Menerima keinginan tamu; menyerahkan ke dapur dan kasir.

**Irama kerja:** Per giliran.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Pesanan lengkap dengan catatan | alergi dan selera | Ada | `restaurant/orders`<br>`client-master/product-modifier-groups` | [RS-01](../../kasus-uji/restoran/RS-01-meja-sampai-bayar.id.md) |
| 2 | Tahu kapan siap diantar | makanan dingin | Ada | `restaurant/order-items` | [PN-03](../../kasus-uji/peran/PN-03-layar-kecil.id.md) |
| 3 | Pindah meja dan pecah tagihan | permintaan umum | Ada | `restaurant/tables` | [RS-01](../../kasus-uji/restoran/RS-01-meja-sampai-bayar.id.md) |
| 4 | Konfirmasi pesanan mandiri tamu | mencegah pesanan iseng | Ada | `restaurant/orders` | [RS-03](../../kasus-uji/restoran/RS-03-pesanan-mandiri-qr.id.md) |

## Godaan dan risiko
Menerima tunai di meja tanpa mencatat. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tidak ada piring keluar tanpa tiket.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
