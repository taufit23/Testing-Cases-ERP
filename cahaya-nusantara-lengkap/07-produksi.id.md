# Bab 7. Eko membuat keripik

## Cerita
Pesanan keripik datang. Singkong harus berubah jadi bungkusan, dengan biaya yang diketahui.

## Target
- [ ] Biaya per bungkus bisa dihitung ulang.
- [ ] Waktu kerja tercatat.
- [ ] Produk gagal tidak lolos.

## Data
100 bungkus = 20 kg singkong @5.000 + 4 liter minyak @18.000 + 100 plastik @200 = **192.000**.

## Langkah

### 1. Pusat kerja, urutan, resep
- **Kerjakan:** `manufacturing/config`, `manufacturing/work-centers`, `manufacturing/routings`, `manufacturing/boms`, `manufacturing/boms/report`.
- **Harus:** BOM bertingkat dan berversi (**BARU**); laporan biaya 1.920 per bungkus sebelum susut.

### 2. Ubah resep dengan resmi (**BARU**)
- **Kerjakan:** `manufacturing/bom-changes`: ganti takaran minyak.
- **Harus:** perlu persetujuan; produksi lama tetap memakai versi lama.

### 3. Perintah produksi
- **Kerjakan:** `manufacturing/production-orders` 100 bungkus; keluarkan bahan; coba bahan pengganti (**BARU**).
- **Harus:** stok bahan turun persis; barang dalam proses 192.000.

### 4. Kartu kerja di lantai
- **Kerjakan:** `manufacturing/job-cards`, `manufacturing/job-cards/operator` dari tablet: mulai, jeda, selesai.
- **Harus:** waktu jeda tidak dihitung. [PR-04](../skenario-profesi/kasus-uji/produksi/PR-04-kartu-kerja.id.md)

### 5. Hasil dan susut
- **Kerjakan:** hasil 95 baik, 5 rusak; toleransi susut ke Kerugian Produksi (**BARU**).
- **Harus:** stok jadi +95; barang dalam proses nol. [PR-01](../skenario-profesi/kasus-uji/produksi/PR-01-bom-sampai-barang-jadi.id.md)

### 6. Rakit dan bongkar (**BARU**)
- **Kerjakan:** `manufacturing/kit-orders`: buat paket hampers, lalu bongkar.
- **Harus:** stok komponen kembali dengan nilai yang masuk akal.

## Coba salah
| Coba | Harus |
| --- | --- |
| Keluarkan bahan melebihi stok | ditolak |
| BOM berputar (A butuh A) | ditolak |
| Batalkan perintah saat bahan sudah keluar | ditolak atau bahan dikembalikan dulu |
| Perintah besar dengan bahan kurang | diperingatkan; perhitungan kebutuhan otomatis belum ada [PR-02](../skenario-profesi/kasus-uji/produksi/PR-02-bahan-kurang-di-tengah.id.md) |

## Sapu halaman
`dashboard/manufacturing`, `reports/completed-production`, `reports/work-in-progress`, `reports/production-variance`, `reports/scrap-and-yield`, `reports/job-card-productivity`, `reports/work-center-utilization`.

## Bukti selesai
Nilai bahan keluar = nilai barang jadi + kerugian tercatat.
