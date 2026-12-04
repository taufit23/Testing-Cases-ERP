# AM-05 Ganti kata sandi harus mengusir sesi lain

**Peran:** pengguna dengan dua perangkat · **Sumbu:** ketahanan · **Teknik:** tebak salah

## Cerita
Ponsel hilang. Kamu mengganti kata sandi dari laptop.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Login di dua perangkat | |
| 2 | Ganti sandi di perangkat 1 | berhasil |
| 3 | Perangkat 2: muat halaman lain | diminta login ulang |

## Yang diperkirakan terjadi
Pengendali ganti sandi tidak mencabut token lain, jadi perangkat 2 kemungkinan tetap masuk sampai token habis. Berat **Parah**. Jalan memutar sementara: admin mencabut sesi pengguna dari halaman pengguna.
