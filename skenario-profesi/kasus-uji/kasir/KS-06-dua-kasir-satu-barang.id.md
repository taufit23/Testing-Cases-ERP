# KS-06 Dua kasir menjual barang terakhir

**Peran:** dua kasir · **Sumbu:** ketahanan · **Teknik:** tebak salah

## Kenapa diuji
Catatan pengembangan menyebut perlombaan antar kasir di satu toko belum ditutup.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Stok 1; dua perangkat memasukkan barang itu | |
| 2 | Tekan bayar bersamaan | hanya satu berhasil |
| 3 | Ulangi 10 kali | stok tidak pernah -1 |
| 4 | Dua kasir memakai kode diskon sekali pakai bersamaan | satu ditolak |
| 5 | Dua kasir memakai saldo cashback member yang sama | tidak boleh terpakai dua kali |
| 6 | Nomor struk | tidak ada yang kembar |

## Lulus kalau
10 percobaan tanpa stok negatif. Satu saja gagal berarti **Parah**.
