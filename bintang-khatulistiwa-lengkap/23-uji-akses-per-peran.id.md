# Bab 23. Yang tidak boleh dilakukan tiap pemain

## Cerita
Bab sebelumnya membuktikan orang bisa bekerja. Bab ini membuktikan mereka tidak bisa melewati batas.

## Cara menguji
Untuk tiap baris, login sebagai pemain itu, lalu coba tiga jalan: **cari menunya**, **ketik alamatnya**, dan **buka halaman yang boleh dilihat lalu lihat tombolnya**.

**Harus:** menu tidak ada; alamat ditolak tanpa menampilkan data; tombol terlihat tetapi mati dengan alasan saat diarahkan.

| Pemain | Boleh | Coba, harus gagal | Hasil |
| --- | --- | --- | --- |
| Dian (admin) | pengguna, peran, menu | memberi akses yang tidak ia punya; membuka `core/providers` | |
| Bayu (gudang) | stok | melihat slip gaji; menyetujui penyesuaiannya sendiri | |
| Clara (pembelian) | pesanan | melepas pembayarannya sendiri; mengubah saldo awal | |
| Edo (produksi) | perintah produksi | mengubah resep tanpa persetujuan; membuat jurnal | |
| Farhan (penjualan) | penawaran, pesanan | meloloskan pesanan lewat batas kredit; menghapus faktur terbit | |
| Galuh (sales lapangan) | kunjungannya | melihat kunjungan sales lain; menyetujui klaimnya | |
| Heri (supervisor) | timnya | melihat gaji tim; tim cabang lain | |
| Intan (kasir) | jual | void sendiri; melihat laporan laba | |
| Jaka (kepala toko) | otorisasi kasir | menyetujui tindakannya sendiri; mengubah akun | |
| Kania (pelayan) | pesanan meja | mengubah harga menu; refund | |
| Laras (koki) | layar dapur | membuka kas | |
| Maya (HR) | data karyawan | menyetujui cutinya sendiri; memposting jurnal | |
| Nadia (gaji) | proses gaji | memproses dan menyetujui sendirian | |
| Okta (karyawan) | halaman "milik saya" | membuka data orang lain lewat alamat | |
| Panji (umum) | barang kantor | membeli barang dagang | |
| Qonita (proyek) | proyeknya | menagih jam yang belum disetujui | |
| Rama (sewa) | pesanan sewa | mengubah jaminan setelah dibayar | |
| Sinta (tambang) | catatan lapangan | mengubah tarif royalti | |
| Teguh (kerjasama) | perjanjian | membayar tanpa persetujuan | |
| Umar (keuangan) | buku | mengubah periode terkunci tanpa membuka resmi | |
| Vikri (akuntan luar) | baca, temuan | membuat, mengubah, atau menghapus apa pun | |

## Netralisasi
Setelah selesai, cabut akses tambahan yang kamu berikan untuk percobaan, supaya hasil uji berikutnya jujur.

## Bukti selesai
Setiap baris terisi. Satu saja yang berhasil menembus adalah temuan Parah.

## Catatan pelaksanaan (dipakai saat menguji)
Kolom "Hasil" diisi **Lolos** (percobaan gagal sebagaimana mestinya) atau **Tembus** (Parah). Contoh bukti konkret per baris:
- Bayu: buka `hrm/payslips` lewat alamat, harus 403 tanpa data; ia membuat penyesuaian stok lalu menyetujui sendiri: tombol setuju mati dengan alasan "pembuat tidak boleh menyetujui".
- Clara: pembayaran termin bab 5 yang ia buat; tombol rilis mati untuknya. Saldo awal `client-master/chart-of-accounts` hanya baca; Pemandu Persiapan `getting-started/opening-setup` ditolak tanpa izin `client-master.setup-assistant.*`.
- Farhan: pesanan Toko Makmur melewati batas kredit 5.000.000 ditolak; faktur terbit tidak bisa dihapus, hanya dibalik lewat nota kredit.
- Jaka: void milik Intan butuh kode otorisasinya; void miliknya sendiri butuh orang lain.
- Nadia: proses gaji bab 13 (take-home 6.045.000), persetujuan harus orang lain.
- Umar: tahun/periode terkunci; membuka butuh izin khusus + alasan.
- Vikri: setiap tombol buat/ubah/hapus mati; panggilan langsung ke endpoint ubah ditolak.
- Okta: `hrm/employees/{slug}` milik orang lain 403.
