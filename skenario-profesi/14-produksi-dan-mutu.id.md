# 14. PPIC, supervisor produksi, operator, dan pemeriksa mutu

**Yang dikejar:** produksi sesuai rencana, bahan cukup, barang cacat tidak lolos, biaya produksi diketahui.

**Bekal:** berkas 03 dan 04. Produk contoh: keripik kemasan dari singkong, minyak, bumbu, plastik.

## T1. Resep dan jalur kerja

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `manufacturing/config` | Gudang bawaan, persetujuan | Menentukan alur |
| `manufacturing/work-centers`, `manufacturing/routings` | Kupas, goreng, kemas | Urutan operasi |
| `manufacturing/boms`, `manufacturing/boms/report` | BOM 100 bungkus dengan susut | Kebutuhan bahan terhitung |
| `manufacturing/bom-changes` | Usul ganti takaran | Versi lama tetap utuh sampai disetujui |

## T2. Menyiapkan mutu

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `inventory/quality-configs`, `inventory/quality-templates` | Gudang karantina dan tolak; parameter kadar air | Barang ditahan sesuai tahap |

## T3. Menjalankan produksi

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `manufacturing/production-orders` | Perintah 500 bungkus, rilis, keluarkan bahan | Stok bahan turun |
| `manufacturing/job-cards`, `manufacturing/job-cards/operator` | Operator mulai, jeda, selesai di tablet | Waktu dan hasil tercatat |
| `inventory/quality-inspections`, `inventory/non-conformance-reports` | Gagalkan sebagian, tulis akar masalah | Barang gagal tidak bisa dijual |
| `manufacturing/production-orders` | Selesaikan dengan 480 baik | Stok jadi naik 480, biaya terhitung |
| `manufacturing/kit-orders` | Rakit paket hampers, lalu bongkar | Biaya ikut berpindah |

## T4. Mengevaluasi

Buka `dashboard/manufacturing`, `reports/completed-production`, `reports/work-in-progress`, `reports/production-variance`, `reports/scrap-and-yield`, `reports/job-card-productivity`, `reports/work-center-utilization`, `reports/quality-pass-rate`, `reports/quality-defects`, `reports/lot-trace`. Jawab: mengapa 500 jadi 480, dan stasiun mana paling lambat.

## Coba salah

1. BOM yang komponennya produk itu sendiri. **Harus** ditolak.
2. Keluarkan bahan sebelum dirilis. **Harus** ditolak.
3. Tutup pesanan sebelum bahan keluar dan operasi selesai. **Harus** ditolak.
4. Pakai barang karantina. **Harus** ditolak.
5. Loloskan parameter kritis yang gagal. **Harus** ditolak.

## Lulus kalau

Biaya per bungkus bisa kamu hitung dari bahan yang keluar, dan lot jadi bisa ditelusuri ke lot bahan.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Perencanaan kebutuhan bahan (MRP) dari ramalan permintaan dan jadwal produksi berbentuk kalender.
