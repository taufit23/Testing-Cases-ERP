# Staf kontrol stok

> Seperti detektif kecil: mencari ke mana perginya yang tidak ada.

**Bagian tubuh:** Mulut, lambung, dan kaki: memasukkan, menyimpan, mengantar.

## Siapa lu
Menganalisis selisih, titik pesan, barang lambat.

**Yang menilai lu:** Kepala gudang dan keuangan.

**Serah terima:** Menerima data gerak; menyerahkan usulan.

**Irama kerja:** Harian: anomali. Mingguan: hitung sebagian.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Stok tidak pernah minus | tanda pencatatan rusak | Ada | `reports/stock-integrity` | [SK-03](../../kasus-uji/stok/SK-03-stok-tidak-boleh-minus.id.md) |
| 2 | Titik pesan masuk akal | habis atau menumpuk | Ada | `purchasing/reorder-rules`<br>`inventory/buffer-stock` | [BL-09](../../kasus-uji/beli/BL-09-isi-ulang-otomatis.id.md) |
| 3 | Nilai persediaan sama dengan buku | dua kebenaran tidak boleh ada | Ada | `reports/inventory-reconciliation` | [AK-10](../../kasus-uji/akuntansi/AK-10-sub-buku-sama-dengan-buku-besar.id.md) |
| 4 | Hitung bergilir terjadwal | opname penuh menghentikan usaha | Belum | - | - |
| 5 | Barang titipan terpisah | bukan aset sendiri | Ada | `inventory/consignment-settlements`<br>`reports/consignment-status` | [SK-09](../../kasus-uji/stok/SK-09-konsinyasi.id.md) |

## Godaan dan risiko
Menyesuaikan supaya laporan bersih tanpa mencari sebab. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap selisih punya sebab, bukan sekadar koreksi.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
