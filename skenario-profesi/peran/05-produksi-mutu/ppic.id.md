# Perencana produksi (PPIC)

> Seperti penyusun jadwal dapur hajatan: matang tepat saat tamu datang.

**Bagian tubuh:** Otot: mengubah bahan menjadi tenaga, dan harus dirawat.

## Siapa lu
Menentukan apa dibuat, kapan, dengan bahan apa.

**Yang menilai lu:** Penjualan dan produksi.

**Serah terima:** Menerima pesanan; menyerahkan perintah produksi dan kebutuhan beli.

**Irama kerja:** Harian: jadwal. Mingguan: kebutuhan bahan.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Perintah produksi dibuat sesuai kebutuhan | membuat yang diperlukan saja | Ada | `manufacturing/production-orders`<br>`manufacturing/kit-orders` | [PR-01](../../kasus-uji/produksi/PR-01-bom-sampai-barang-jadi.id.md) |
| 2 | Tahu bahan kurang sebelum mulai | produksi berhenti di tengah | Sebagian | `manufacturing/production-orders` | [PR-02](../../kasus-uji/produksi/PR-02-bahan-kurang-di-tengah.id.md) |
| 3 | Hitung kebutuhan dari semua pesanan (MRP) | menghindari lupa beli | Belum | - | [PR-02](../../kasus-uji/produksi/PR-02-bahan-kurang-di-tengah.id.md) |
| 4 | Kapasitas mesin dan orang | jadwal mustahil pasti gagal | Sebagian | `manufacturing/work-centers`<br>`reports/work-center-utilization` | - |

## Godaan dan risiko
Memproduksi berlebih supaya terlihat sibuk. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tidak ada perintah berhenti karena bahan yang tidak diketahui.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
