# Bab 23. Yang tidak boleh dilakukan tiap pemain

## Cerita
Bab sebelumnya membuktikan orang bisa bekerja. Bab ini membuktikan mereka tidak bisa melewati batas.

## Cara menguji
Untuk tiap baris, login sebagai pemain itu, lalu coba tiga jalan: **cari menunya**, **ketik alamatnya**, dan **buka halaman yang boleh dilihat lalu lihat tombolnya**.

**Harus:** menu tidak ada; alamat ditolak tanpa menampilkan data; tombol terlihat tetapi mati dengan alasan saat diarahkan.

| Pemain | Boleh | Coba, harus gagal | Hasil |
| --- | --- | --- | --- |
| Dewi (admin) | pengguna, peran, menu | memberi akses yang tidak ia punya; membuka `core/providers` | |
| Bimo (gudang) | stok | melihat slip gaji; menyetujui penyesuaiannya sendiri | |
| Citra (pembelian) | pesanan | melepas pembayarannya sendiri; mengubah saldo awal | |
| Eko (produksi) | perintah produksi | mengubah resep tanpa persetujuan; membuat jurnal | |
| Fajar (penjualan) | penawaran, pesanan | meloloskan pesanan lewat batas kredit; menghapus faktur terbit | |
| Gita (sales lapangan) | kunjungannya | melihat kunjungan sales lain; menyetujui klaimnya | |
| Hadi (supervisor) | timnya | melihat gaji tim; tim cabang lain | |
| Indah (kasir) | jual | void sendiri; melihat laporan laba | |
| Joko (kepala toko) | otorisasi kasir | menyetujui tindakannya sendiri; mengubah akun | |
| Kiki (pelayan) | pesanan meja | mengubah harga menu; refund | |
| Lala (koki) | layar dapur | membuka kas | |
| Mira (HR) | data karyawan | menyetujui cutinya sendiri; memposting jurnal | |
| Nanda (gaji) | proses gaji | memproses dan menyetujui sendirian | |
| Oka (karyawan) | halaman "milik saya" | membuka data orang lain lewat alamat | |
| Putra (umum) | barang kantor | membeli barang dagang | |
| Qori (proyek) | proyeknya | menagih jam yang belum disetujui | |
| Rudi (sewa) | pesanan sewa | mengubah jaminan setelah dibayar | |
| Sari (tambang) | catatan lapangan | mengubah tarif royalti | |
| Tono (kerjasama) | perjanjian | membayar tanpa persetujuan | |
| Uli (keuangan) | buku | mengubah periode terkunci tanpa membuka resmi | |
| Vino (akuntan luar) | baca, temuan | membuat, mengubah, atau menghapus apa pun | |

## Netralisasi
Setelah selesai, cabut akses tambahan yang kamu berikan untuk percobaan, supaya hasil uji berikutnya jujur.

## Bukti selesai
Setiap baris terisi. Satu saja yang berhasil menembus adalah temuan Parah.
