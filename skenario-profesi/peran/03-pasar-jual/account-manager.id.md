# Pengelola pelanggan besar

> Seperti perawat taman: pelanggan lama lebih murah dirawat daripada diganti.

**Bagian tubuh:** Tangan: menjangkau orang di luar dan menariknya masuk.

## Siapa lu
Menjaga pelanggan utama: harga, kontrak, keluhan.

**Yang menilai lu:** Pelanggan dan manajer penjualan.

**Serah terima:** Menerima riwayat; menyerahkan kontrak dan permintaan khusus.

**Irama kerja:** Mingguan: kontak. Tahunan: perpanjangan.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Riwayat lengkap satu pelanggan di satu tempat | tidak bertanya ulang | Sebagian | `reports/customer-ledger`<br>`client-master/contacts` | - |
| 2 | Harga kontrak khusus | janji harus ditepati sistem | Ada | `client-master/price-lists` | [JL-08](../../kasus-uji/jual/JL-08-harga-dan-daftar-harga.id.md) |
| 3 | Kontrak jual berulang dan pengingat habis | pendapatan hilang karena lupa | Belum | - | - |
| 4 | Portal untuk pelanggan | mengurangi telepon | Ada | `client-master/portal-accounts`<br>`client-master/portal-requests` | [AM-11](../../kasus-uji/keamanan/AM-11-tautan-publik.id.md) |

## Godaan dan risiko
Menyimpan data pelanggan di ponsel pribadi. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Pengganti bisa meneruskan tanpa bertanya.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
