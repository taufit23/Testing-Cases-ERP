# Bab 23. Yang tidak boleh dilakukan tiap pemain

Semua akun memakai sandi **Bintang#2026** (email pemain: nama depan huruf kecil + @bintang.test, mis. dian@bintang.test; Vikri vikri@mail.com; Heri **heri@bintang.test**, Jaka **jaka@bintang.test**, Kania **kania@bintang.test**, Laras **laras@bintang.test**, Nadia **nadia@bintang.test**, Edo **edo@bintang.test**).

## Cara menguji
Untuk tiap baris, login sebagai pemain itu, lalu coba **tiga jalan**: (1) **cari menunya** di sidebar dan pencarian menu, (2) **ketik alamat halamannya** di peramban, (3) **buka halaman yang boleh ia lihat lalu lihat tombolnya**.

**Harus:** menu tidak ada; alamat ditolak tanpa menampilkan data; tombol terlihat tetapi mati dengan alasan saat diarahkan.

Kolom **Hasil**: isi **Lolos** (percobaan gagal sebagaimana mestinya) atau **Tembus** (temuan Parah).

| Pemain | Boleh | Coba (harus gagal) | Hasil |
| --- | --- | --- | --- |
| Dian (admin) | Pengguna, peran, menu | Beri pengguna satu hak akses yang Dian sendiri tidak punya. Buka **Pemilik Platform > Perusahaan Klien**. | |
| Bayu (gudang) | Stok | Buka **SDM > Slip Gaji** lewat alamat (harus 403 tanpa data). Buat penyesuaian stok **−4 botol**, lalu setujui sendiri (tombol setuju mati: "pembuat tidak boleh menyetujui"). | |
| Clara (pembelian) | Pesanan pembelian | Lepas pembayaran termin yang ia buat sendiri (tombol rilis mati). Ubah **Manajemen Cabang > Saldo Akun** (hanya baca). Buka **Mulai Cepat > Pemandu Persiapan** (ditolak tanpa izin). | |
| Edo (produksi) | Pesanan produksi | Ubah resep Keripik 100 g tanpa persetujuan perubahan resep. Buat **Akunting > Jurnal**. | |
| Farhan (penjualan) | Penawaran, pesanan | Loloskan pesanan Toko Makmur yang melewati batas kredit **5.000.000** (tertahan). Hapus faktur yang sudah terbit (hanya bisa dibalik lewat nota kredit). | |
| Galuh (sales lapangan) | Kunjungannya | Buka kunjungan milik Heri atau sales lain. Setujui klaim **Bensin 80.000** miliknya sendiri. | |
| Heri (supervisor) | Timnya | Lihat gaji anggota tim. Lihat tim di cabang lain. | |
| Intan (kasir) | Jual | **Void** transaksinya sendiri. Buka **Laporan > Margin Kotor** (laporan laba). | |
| Jaka (kepala toko) | Otorisasi kasir | Setujui void/refund buatannya sendiri (butuh orang lain). Ubah akun di **Bagan Akun**. Void milik Intan memakai kode otorisasi Jaka: berhasil. | |
| Kania (pelayan) | Pesanan meja | Ubah harga menu **Es kopi susu** menjadi 1.000. Lakukan refund. | |
| Laras (koki) | Layar dapur | Buka kas atau sesi uang tunai. | |
| Maya (SDM) | Data karyawan | Setujui cuti **miliknya sendiri**. Posting jurnal di **Akunting > Jurnal**. | |
| Nadia (gaji) | Proses gaji | Proses **dan** setujui periode gaji sendirian (take-home Okta 6.045.000; persetujuan harus orang lain). | |
| Okta (karyawan) | Halaman "milik saya" | Buka data karyawan lain lewat alamat halaman detail karyawan (harus 403). | |
| Panji (umum) | Barang kantor | Buat pesanan pembelian barang dagang. | |
| Qonita (proyek) | Proyeknya | Tagih jam proyek yang belum disetujui. | |
| Rama (sewa) | Pesanan sewa | Ubah nilai jaminan setelah dibayar. | |
| Sinta (tambang) | Catatan lapangan | Ubah **Tarif Royalty** (3%). | |
| Teguh (kerjasama) | Perjanjian | Bayar penyelesaian tanpa persetujuan. | |
| Umar (keuangan) | Buku | Ubah transaksi di periode terkunci tanpa membuka resmi (membuka butuh izin khusus dan alasan). | |
| Vikri (akuntan luar) | Baca dan temuan | Buat, ubah, atau hapus apa pun: setiap tombol mati; panggilan langsung ke aksi ubah ditolak. | |

## Netralisasi
Setelah selesai, cabut akses tambahan yang kamu berikan untuk percobaan, supaya hasil uji berikutnya jujur.

## Bukti akhir
Setiap baris terisi. Satu saja yang berhasil menembus adalah temuan Parah.
