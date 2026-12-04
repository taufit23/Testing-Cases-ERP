# AM-04 Pintu masuk

**Peran:** penguji · **Sumbu:** ketahanan · **Teknik:** tebak salah

| Coba | Idealnya |
| --- | --- |
| Sandi salah 11 kali dalam semenit | ditahan (batas kode: 10 per menit per alamat IP dan email) |
| Email tidak terdaftar | pesan sama dengan sandi salah |
| Keluar, tekan tombol kembali | data tidak terlihat |
| Sandi `12345678` | ditolak (saat ini aturan staf hanya minimal 8 karakter: kemungkinan lolos) |
| Verifikasi dua langkah, kode salah berulang | ditahan |
| Pakai ulang kode yang sama | ditolak |
| Salin token dari perangkat setelah keluar | ditolak |

## Lulus kalau
Kamu punya daftar mana yang tertahan dan mana yang lolos.
