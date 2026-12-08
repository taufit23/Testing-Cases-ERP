# Bab 2. Dian menyiapkan rumah

Login sebagai Pak Hendra (**hendra@mail.com**) untuk membuat akun Dian dan para pemain lain. Data cabang di bawah dipakai seterusnya.

## Target
- Tiga cabang siap dengan aturannya masing-masing.
- Tiap pemain punya akun dan hanya melihat urusannya.
- Menu tidak membingungkan.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Mulai Cepat** | Setelah login kamu mendarat di Mulai Cepat. Kerjakan langkah dari atas ke bawah, jangan melompat ke menu lain. Ulangi satu tur terpandu dari langkah yang sudah selesai. | Tidak ada langkah yang meminta data yang belum bisa dibuat. Catat setiap kali mentok. Klien baru mulai dengan kemajuan rendah. |
| 2 | **Mulai Cepat > Paket usaha** | Jenis usaha **Perdagangan umum**, pasang master siap pakai. Pasang lagi sekali. Pilih paket **Perdagangan umum**, centang **Pasang master siap pakai**, klik Terapkan. Terapkan lagi: tidak boleh ada data ganda (kategori, satuan, pajak tidak dobel). | Data muncul sekali; pasang ulang tidak menggandakan. |
| 3 | **Manajemen Cabang > Kelola Cabang** | Tambah cabang: **Toko dan Dapur** (alamat **Jl. Melati No. 5, Bandung**) dan **Lapangan** (alamat **Jl. Industri No. 12, Bekasi**). Cabang **Pusat** sudah ada. | Tiga cabang tampil. |
| 4 | **Manajemen Cabang > Fitur yang Dipakai** (di cabang Toko dan Dapur) | Matikan fitur **Tambang**. Cabang lain biarkan. Buka daftar fitur, geser **Tambang** ke mati, simpan. Menu **Penambangan** hilang dari sidebar cabang Toko dan Dapur dan tetap ada di cabang yang tidak dimatikan. | Menu tambang hilang hanya di Toko dan Dapur. |
| 5 | **Manajemen Cabang > Setup Cabang** (per cabang) | Awalan dokumen: Pusat **PST**, Toko dan Dapur **TKO**, Lapangan **LPG**. Kolom yang diubah: awalan Faktur Penjualan (mis. **TKO-INV**), Pesanan Penjualan (**TKO-SO**), Pesanan Pembelian (**TKO-PO**). Simpan lalu buat satu dokumen: nomornya diawali awalan itu. | Dokumen pertama tiap cabang memakai awalannya; nomor yang sama boleh ada di cabang berbeda. |
| 6 | **Manajemen Cabang > Tata Letak PDF** | Nama usaha di kop **Grup Bintang Khatulistiwa**, alamat sesuai cabang, simpan, cetak satu dokumen. Isi juga: ukuran kertas **A4**, margin **15 mm**, tampilkan logo, teks kaki **Terima kasih telah berbelanja**. | Kop tampil di PDF. |
| 7 | **Manajemen Cabang > Peran** | Buat peran: **Admin Sistem**, **Pembelian**, **Penjualan**, **Kasir**, **Gudang**, **SDM**, **Keuangan**. Beri tiap peran izin sesuai namanya. | Tujuh peran tersimpan. |
| 8 | **Manajemen Cabang > Pengguna** | Tambah pengguna (sandi semua **Bintang#2026**): Dian **dian@bintang.test** peran Admin Sistem; Bayu **bayu@bintang.test** Gudang; Clara **clara@bintang.test** Pembelian; Farhan **farhan@bintang.test** Penjualan; Intan **intan@bintang.test** Kasir; Maya **maya@bintang.test** SDM; Umar **umar@bintang.test** Keuangan. | Tujuh akun bisa login; tiap orang melihat menu berbeda. |
| 9 | **SDM > Posisi** | Buat posisi **Kepala Toko** dengan templat peran Kasir. Tetapkan ke satu karyawan. Isi Nama posisi **Kepala Toko**, departemen **Toko**, templat peran **Kasir**; lalu di **SDM > Karyawan > Intan > Ubah**, ganti posisi menjadi Kepala Toko dan simpan. | Karyawan itu mendapat akses peran. Orang yang tidak memegang suatu akses tidak bisa memberikannya lewat posisi. |
| 10 | **Manajemen Cabang > Menu Cabang** dan **Tata Letak Menu** | Mode pohon: buat sub-grup tiga tingkat, mis. **Operasional > Gudang > Stok Opname**; ganti nama satu grup menjadi **Urusan Gudang**. | Sidebar langsung berubah; pencarian menu tetap menemukan; susunan bertahan setelah keluar masuk. |
| 11 | **Pengaturan > Tampilan** dan **Pengaturan > Keamanan** | Bahasa **Inggris** lalu kembali **Indonesia**; tema **gelap**; baris per halaman **50**; ganti sandi **Bintang#2026** menjadi **Bintang#2027**. | Bahasa dan tanggal ikut berubah; pilihan bertahan setelah keluar; sesi di perangkat lain **tidak** ikut keluar saat sandi diganti. |
| 12 | **Manajemen Cabang > Translasikan Cabang** | Ubah istilah **Faktur** menjadi **Nota**. Cari kata kunci **Faktur**, isi terjemahan Indonesia **Nota**, simpan, buka **Penjualan > Faktur Penjualan**: judul halaman berganti menjadi Nota. Kembalikan ke **Faktur** setelah uji. | Berubah hanya di cabangmu. |
| 13 | **Aktivasi fitur** (Chat dan Asisten AI) | Nyalakan chat dan asisten AI hanya di cabang Pusat. Di **Obrolan > Pengaturan** nyalakan saklar **Obrolan aktif** untuk cabang Pusat; di pengaturan asisten AI nyalakan **Asisten AI aktif**, pilih penyedia yang disiapkan pemilik. Di cabang Toko dan Dapur biarkan mati: menu Obrolan tidak muncul. | Syaratnya disebut jelas (paket, modul, saklar). |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Tambah pengguna kedua dengan email **dian@bintang.test** | Ditolak |
| Login pengguna Toko dan Dapur, ketik alamat data cabang Pusat | Ditolak |
| Hapus cabang yang sudah punya transaksi | Ditolak dengan sebab |
| Hapus peran yang sedang dipakai | Ditolak |
| Admin mencabut aksesnya sendiri sampai tidak ada admin | Dicegah atau diperingatkan |

## Periksa halaman
**Manajemen Cabang > Integrasi, Penggunaan Integrasi** (sambungkan satu penyedia mode uji, lihat pemakaiannya); **Kemajuan Tutorial AI**; **Setup Cabang** tidak boleh bisa dibuka klien biasa; **Jenis Kegiatan**, **Jenis Jurnal Umum** (data bawaan ada, bisa ditambah); **SDM > Log Aktivitas**, **Manajemen Cabang > Log Cabang**, **Log Pribadi** (tiap perubahan di atas tercatat dengan nilai lama dan baru).

## Bukti akhir
Setiap pemain bisa login dan melihat menu yang berbeda, dan halaman **Hari Ini** tidak galat.
