# SK-10 Dokumen stok bertanggal bulan lalu yang sudah ditutup

**Peran:** gudang, akuntan · **Sumbu:** ketahanan, akurasi · **Teknik:** tebak salah

## Kenapa ini diuji khusus
Dari pembacaan kode, kunci periode ditegakkan saat **jurnal** dibuat, tetapi tidak ditemukan pemeriksaan periode di pengendali dokumen stok, penjualan, dan pembelian. Artinya ada kemungkinan stok bergerak sementara jurnalnya gagal.

## Sebelum mulai
Tutup dan kunci bulan lalu. Catat nilai persediaan dan saldo akun persediaan.

| Dokumen bertanggal bulan lalu | Idealnya |
| --- | --- |
| Penyesuaian stok | ditolak sebelum stok berubah |
| Transfer | ditolak |
| Penerimaan pembelian | ditolak |
| Pengiriman penjualan | ditolak |
| Penjualan POS offline yang baru tersinkron | masuk periode berjalan dengan catatan |

Setelah tiap percobaan, bandingkan `reports/inventory-reconciliation`.

## Lulus kalau
Tidak ada percobaan yang membuat stok dan akun persediaan berbeda.

## Kalau gagal
Berat **Parah**.
