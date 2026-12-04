# Kepala toko

> Seperti tuan rumah warung: dari buka pintu sampai kunci laci.

**Bagian tubuh:** Wajah dan tangan kerja: tempat pelanggan bertemu perusahaan.

## Siapa lu
Mengatur toko, kasir, stok rak.

**Yang menilai lu:** Pelanggan dan kepala cabang.

**Serah terima:** Menerima barang dan promo; menyerahkan setoran dan permintaan.

**Irama kerja:** Harian: buka, tutup. Bulanan: opname.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Kas tiap sesi cocok | uang tunai paling rawan | Ada | `pos/cash-sessions`<br>`reports/pos-cash-variance` | [KS-01](../../kasus-uji/kasir/KS-01-satu-shift-hitung-uang.id.md) |
| 2 | Pembatalan diawasi | modus kecurangan utama | Ada | `reports/pos-override-audit` | [KS-02](../../kasus-uji/kasir/KS-02-void-dan-refund.id.md) |
| 3 | Rak tidak kosong | penjualan hilang tak tercatat | Ada | `purchasing/reorder-suggestions` | [BL-09](../../kasus-uji/beli/BL-09-isi-ulang-otomatis.id.md) |
| 4 | Setoran ke bank terlacak | uang di jalan | Ada | `client-master/cashier-deposits`<br>`reports/cashier-deposits` | - |
| 5 | Jadwal jaga | toko tidak boleh kosong | Ada | `hrm/shifts`<br>`hrm/work-schedules` | - |

## Godaan dan risiko
Meminjamkan kode atasan ke kasir. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Uang di laporan = di bank + di laci.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
