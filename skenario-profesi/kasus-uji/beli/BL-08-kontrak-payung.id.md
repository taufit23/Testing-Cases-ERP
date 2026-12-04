# BL-08 Kontrak setahun dengan kuota

**Peran:** manajer pembelian · **Sumbu:** logika · **Teknik:** nilai batas

## Sebelum mulai
`purchasing/blanket-agreements`: 1.000 dus @28.000, berlaku 12 bulan.

| Rilis | Harus |
| --- | --- |
| 400 | lolos, sisa 600 |
| 600 | lolos, sisa 0 |
| 1 | ditolak |
| setelah masa berlaku habis | ditolak |
| harga 29.000 | ditolak atau terkunci 28.000 |

## Kalau tidak ideal
- Pesanan rilis dibatalkan: kuota **Idealnya** kembali.
- Jadwal berulang (`purchasing/recurring-schedules`) berjalan saat kuota habis: harus berhenti dengan pemberitahuan, bukan gagal diam-diam.
- Jadwal yang sama dipicu dua kali: tidak boleh menghasilkan dua pesanan.

## Lulus kalau
Sisa kuota selalu sama dengan 1.000 dikurangi rilis yang masih berlaku.
