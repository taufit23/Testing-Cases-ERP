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

## Rincian angka, akun, dan jurnal (dipakai saat menguji)
Akun bawaan (`manufacturing/config`, pemetaan jurnal produksi): 1410 Persediaan Barang Dagang, 1416 Persediaan Barang Dalam Proses, 5542 Tenaga Kerja Langsung Dibebankan, 5543 Overhead Pabrik Dibebankan. Bahan: Singkong, Minyak goreng, **Plastik kemasan** (barang pelengkap dari bab 3, harga modal 200).

| Langkah | Isi | Hitungan |
| --- | --- | --- |
| 1 Resep (BOM) **Keripik 100 g**, hasil 100 bungkus | Singkong 20 kg, Minyak goreng 4 liter, Plastik kemasan 100 pcs. Tenaga kerja dan overhead **0** untuk uji ini (isi biaya hanya bila ingin menguji akun 5542/5543) | 20 x 5.000 + 4 x 18.000 + 100 x 200 = 100.000 + 72.000 + 20.000 = **192.000**; 1.920 per bungkus |
| 2 Ubah resep | Minyak goreng 4 liter menjadi 5 liter (versi 2) lewat `manufacturing/bom-changes` | Versi 2 = 210.000 untuk 100 bungkus; perintah lama tetap 192.000 |
| 3 Perintah | PO produksi 100 bungkus memakai versi 1; keluarkan bahan | Dr 1416: 192.000 / Cr 1410: 192.000 (nilai bahan keluar) |
| 4 Kartu kerja | Operasi "Goreng": mulai 08.00, jeda 08.30 sampai 08.45, selesai 09.30 | Waktu kerja bersih 60 menit (jeda 15 menit tidak dihitung) |
| 5 Hasil | 95 baik, 5 rusak, susut di atas toleransi dibukukan ke akun kerugian produksi | Barang jadi: Dr 1410: 95 x 1.920 = **182.400**; kerugian: Dr akun kerugian produksi **9.600**; Cr 1416: 192.000. Saldo 1416 kembali 0 |
| 6 Hampers | Paket "Hampers" = 2 bungkus keripik + 1 dus air; rakit 2 paket lalu bongkar 1 | Stok komponen turun 4 bungkus + 2 dus saat rakit; bongkar 1 mengembalikan 2 bungkus + 1 dus dengan nilai harga pokok awal |

**Catatan untuk bab 8:** penjualan ke Toko Berkah butuh 200 bungkus. Setelah langkah 5 stok baru 95. **Buat perintah produksi kedua 120 bungkus tanpa susut** (bahan: singkong 24 kg, minyak 4,8 liter, plastik 120) sehingga stok 215 dan harga pokok tetap 1.920 per bungkus. Pastikan stok singkong dan minyak cukup (beli lagi di bab 5 bila perlu).

### Cek silang
Nilai bahan keluar 192.000 = nilai barang jadi 182.400 + kerugian 9.600 (bab 24). `reports/work-in-progress` kosong; `reports/production-variance` memuat selisih biaya bila ada.
