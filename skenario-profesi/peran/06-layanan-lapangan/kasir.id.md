# Kasir

> Seperti penjaga gerbang tol: cepat, tepat, tiap rupiah terhitung.

**Bagian tubuh:** Wajah dan tangan kerja: tempat pelanggan bertemu perusahaan.

## Siapa lu
Melayani pembayaran.

**Yang menilai lu:** Pelanggan dan kepala toko.

**Serah terima:** Menerima barang di meja; menyerahkan struk dan setoran.

**Irama kerja:** Per sesi.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Transaksi cepat | antrean mengusir pelanggan | Ada | `pos/pos-transactions` | [PN-01](../../kasus-uji/peran/PN-01-hari-pertama-tanpa-diajari.id.md) |
| 2 | Tetap jualan saat internet mati | usaha tidak boleh berhenti | Sebagian | `pos/pos-transactions` | [KS-03](../../kasus-uji/kasir/KS-03-offline-lalu-tersambung.id.md) |
| 3 | Bayar campur dan nontunai | kebiasaan pelanggan | Ada | `client-master/payment-methods`<br>`finance/online-payments` | [KS-04](../../kasus-uji/kasir/KS-04-bayar-campur-dan-gateway.id.md) |
| 4 | Modal awal dan hitung akhir jelas | melindungi kasir sendiri | Ada | `client-master/cash-denominations` | [KS-01](../../kasus-uji/kasir/KS-01-satu-shift-hitung-uang.id.md) |
| 5 | Struk digital | hemat kertas | Ada | `pos/receipt-deliveries` | [AM-11](../../kasus-uji/keamanan/AM-11-tautan-publik.id.md) |

## Godaan dan risiko
Terima uang lalu batalkan transaksi. Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Selisih sesi nol atau dijelaskan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
