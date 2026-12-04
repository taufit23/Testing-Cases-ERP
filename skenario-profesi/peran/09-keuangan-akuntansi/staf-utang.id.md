# Staf utang

> Seperti pengurus tagihan rumah: bayar yang benar, sekali saja.

**Bagian tubuh:** Darah dan ingatan: uang mengalir, dan setiap aliran diingat.

## Siapa lu
Mencatat faktur pemasok dan menjadwalkan.

**Yang menilai lu:** Pemasok dan keuangan.

**Serah terima:** Menerima faktur; menyerahkan jadwal bayar.

**Irama kerja:** Harian. Bulanan: yang belum ditagih.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Faktur cocok dengan pesanan dan terima | tidak bayar yang tak diterima | Ada | `purchasing/purchase-invoices` | [BL-04](../../kasus-uji/beli/BL-04-cocokkan-tiga-dokumen.id.md) |
| 2 | Tidak dobel | uang hilang | Ada | `reports/duplicate-invoices` | [BL-04](../../kasus-uji/beli/BL-04-cocokkan-tiga-dokumen.id.md) |
| 3 | Diterima belum ditagih terpantau | utang tersembunyi | Ada | `reports/received-not-invoiced` | [AK-03](../../kasus-uji/akuntansi/AK-03-periode-tutup-kunci.id.md) |
| 4 | Koreksi harga pemasok (nota debit atau kredit) | selisih harga | Sebagian | `purchasing/purchase-returns` | [BL-06](../../kasus-uji/beli/BL-06-retur-pembelian.id.md) |

## Godaan dan risiko
Memasukkan faktur tanpa bukti terima. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Kartu utang sama dengan tagihan pemasok.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
