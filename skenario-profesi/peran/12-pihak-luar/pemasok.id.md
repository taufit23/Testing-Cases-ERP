# Pemasok

> Seperti tetangga pemasok sayur: ingin dibayar tepat waktu.

**Bagian tubuh:** Dunia di luar tubuh: disentuh, tidak bisa diperintah.

## Siapa lu
Menerima pesanan, mengirim, menagih.

**Yang menilai lu:** Dirinya.

**Serah terima:** Menerima pesanan; menyerahkan barang dan faktur.

**Irama kerja:** Per pesanan.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Menanggapi pesanan lewat portal (terima atau minta ubah tanggal) | mengurangi telepon | Ada | `portal/login`<br>`client-master/portal-requests` | - |
| 2 | Mengisi harga penawaran sendiri lewat portal | penawaran cepat | Ada | `portal/login`<br>`client-master/portal-settings` | [BL-02](../../kasus-uji/beli/BL-02-rfq-dan-pemenang.id.md) |
| 3 | Mengirim faktur lewat portal | tidak hilang di jalan | Ada | `portal/login`<br>`client-master/portal-requests` | [BL-04](../../kasus-uji/beli/BL-04-cocokkan-tiga-dokumen.id.md) |
| 4 | Tahu status pembayaran | hubungan baik | Sebagian | `client-master/portal-accounts` | - |

## Godaan dan risiko
Mengirim faktur ganda. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tidak perlu menanyakan yang bisa dilihat sendiri.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
