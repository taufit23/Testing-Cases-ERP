# PR-01 Biaya satu bungkus keripik

**Peran:** PPIC, operator, akuntan · **Sumbu:** akurasi · **Teknik:** alur

## Data
Untuk 100 bungkus: singkong 20 kg @5.000, minyak 4 liter @18.000, plastik 100 @200. Bahan 192.000.

| # | Lakukan | Harus |
| --- | --- | --- |
| 1 | Perintah 100, rilis, keluarkan bahan | stok bahan turun persis |
| 2 | Barang dalam proses | 192.000 |
| 3 | Hasil 95 baik, 5 rusak | stok jadi 95 |
| 4 | Biaya per bungkus | catat: 2.021 (rusak dibebankan ke yang baik) atau 1.920 + rugi terpisah |
| 5 | Barang dalam proses setelah tutup | nol |

## Kalau tidak ideal
- Keluar bahan lebih dari kebutuhan: sesuai pengaturan.
- Sisa bahan dikembalikan: tidak boleh lebih dari yang keluar.
- Batalkan pesanan dengan bahan di luar: ditolak.

## Lulus kalau
Nilai bahan keluar = nilai barang jadi + kerugian yang tercatat.
