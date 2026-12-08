# Bab 12. Maya menerima karyawan baru

Akun: Maya (SDM, **maya@bintang.test**), Okta (calon operator, **okta@bintang.test**; akun dibuat otomatis di langkah 9). Sandi pemain lain **Bintang#2026**. Cabang **Pusat**. Nilai di sini dipakai lagi di bab 13.

## Target
- Dari lamaran sampai karyawan tanpa ketik ulang.
- Absensi jujur.
- Cuti sesuai saldo.

## Langkah

### Langkah 1: Konfigurasi SDM

**Menu:** SDM > Konfigurasi Sumber Daya Manusia (login Dian). Buka tiap bagian, isi sesuai tabel, lalu **Simpan**.

| Bagian | Pengaturan | Isi |
| --- | --- | --- |
| Karyawan | Buat akun masuk otomatis untuk karyawan baru | **Nyala** |
| Karyawan | Turunkan peran dari posisi karyawan | **Nyala** |
| Karyawan | Mulai penyambutan otomatis | **Nyala** |
| Karyawan | Peran bawaan karyawan baru | **Karyawan** |
| Karyawan | Rahasiakan data karyawan | **Nyala** |
| Kehadiran | Jam hari kerja | **8** |
| Kehadiran | Setengah hari pagi | **4** jam |
| Kehadiran | Setengah hari siang | **4** jam |
| Cuti | Cuti harus disetujui | **Nyala** |
| Cuti | Cuti yang diajukan SDM untuk orang lain langsung disetujui | **Mati** |
| Penggajian | Siklus penggajian | **Bulan kalender** (biarkan bawaan; diisi lengkap di bab 13) |
| Penggajian | Pembulatan | **Tanpa pembulatan** (biarkan bawaan) |
| Pengumuman dan Surat | Pengumuman | **Nyala** |
| Pengumuman dan Surat | Surat SDM | **Nyala** |
| Pengumuman dan Surat | Nomor surat mulai ulang | **Tiap tahun** |

**Hasil yang diharapkan:** tersimpan dengan pesan sukses; bagian yang dimatikan tidak muncul sebagai menu aktif bagi karyawan.

### Langkah 2 sampai 8: Struktur, cuti, area absen, rekrutmen

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 2 | **SDM > Departemen** | Di cabang **Pusat** tambah: **Produksi**, **Keuangan**, **Gudang**, **Pembelian**, **Penjualan**, **SDM**, **Umum** (status aktif). Di cabang **Toko dan Dapur** tambah **Toko** dan **Dapur**. Di cabang **Lapangan** tambah **Lapangan**, **Proyek**, **Sewa**, **Tambang**. Pindah cabang lewat pemilih cabang di bagian atas. | Departemen tampil di daftar tiap cabang. |
| 3 | **SDM > Jenis Pekerja** | Tambah **Tetap** (tanpa tanggal berakhir) dan **Kontrak** (ada tanggal berakhir). Jenis pekerja berlaku untuk semua cabang. | Dua jenis tampil. |
| 4 | **SDM > Posisi** | Tambah di **Pusat**: **Operator Produksi** (Produksi, peran **Karyawan**), **Staf Keuangan** (Keuangan, peran **Keuangan**), **Staf Gudang** (Gudang, peran **Gudang**), **Staf Pembelian** (Pembelian, **Pembelian**), **Staf Penjualan** (Penjualan, **Penjualan**), **Staf SDM** (SDM, **SDM**), **Staf Umum** (Umum, **Urusan Umum**), **Admin Sistem** (Umum, **Admin Sistem**), **Pengelola Kerjasama** (Umum, **Kerjasama**), **Staf Penggajian** (SDM, **SDM**). Di **Toko dan Dapur**: **Kasir** (Toko, **Kasir**), **Kepala Toko** (Toko, **Supervisor**), **Pelayan** (Dapur, **Pelayan**), **Koki** (Dapur, **Koki**). Di **Lapangan**: **Sales Lapangan** (Lapangan, peran terbatas), **Supervisor Lapangan** (Lapangan, **Supervisor**), **Manajer Proyek** (Proyek, **Proyek**), **Admin Sewa** (Sewa, **Sewa**), **Pengawas Tambang** (Tambang, **Tambang**). Beri tanda **Bekerja dengan shift** pada posisi **Kasir**, **Pelayan**, **Koki**, **Operator Produksi**. Coba **Tambah Banyak**: dua posisi uji **Uji A** dan **Uji B**, lalu **Ubah Banyak** (ganti departemen ke Toko), lalu hapus keduanya. Buka **Struktur Organisasi**. | Tiga posisi tersimpan; struktur organisasi menampilkan tiga departemen dengan posisinya. |
| 5 | **SDM > Jenis Cuti**, **Status Absensi**, **Shift**, **Jadwal Kerja** | Di halaman **Shift** pilih **Pakai Templat**: **Dua shift (ritel)** untuk cabang Toko dan Dapur, atau buat sendiri shift **Pagi** di bawah. Jenis cuti **Tahunan**: kuota **12 hari**, berbayar, perlu persetujuan, izinkan setengah hari, buat saldo otomatis tiap **Januari**. Status absensi: **Hadir**, **Terlambat**, **Izin**, **Sakit**, **Alfa**. Shift **Pagi**: **08.00 sampai 16.00**, toleransi terlambat **10 menit**, hari kerja **Senin sampai Sabtu**. | Jenis cuti, lima status, dan shift tampil di daftar. |
| 6 | **SDM > Konfigurasi Sumber Daya Manusia**, bagian **Area Kehadiran** (Dian) | Titik pusat = lokasi cabang Toko dan Dapur, radius **100 meter**; nyalakan **Karyawan di luar radius tidak bisa absen**. | Tersimpan. Dipakai pada langkah absensi di bawah. |
| 7 | **SDM > Lowongan Kerja**, **Halaman Karier** | Lowongan **Operator Produksi**: 1 posisi, gaji **6.000.000**, ditutup **30 hari lagi**, deskripsi dengan teks berformat (huruf tebal, daftar). Buka Halaman Karier dan **lamar dari ponsel** sebagai tiga orang: **Okta** (okta@bintang.test), **Rudi** (rudi@mail.com), **Sari** (sari@mail.com). Lamar sekali lagi memakai email Okta. | Tiga lamaran masuk **SDM > Aplikasi**; lamaran kedua dengan email Okta **ditolak**. |
| 8 | **SDM > Wawancara Karyawan**, **Penawaran Pekerjaan** | Wawancara Okta: tanggal besok jam 10.00, hasil **Lulus**. Penawaran ke Okta: gaji pokok **6.000.000**, mulai tanggal **1 bulan ini**. | Penawaran tersimpan dan diterima. |

### Langkah 9: Tambah karyawan

**Menu:** SDM > Karyawan > Tambah (login Maya). Buat karyawan semua pemain: **Okta** dan **Intan** (rinci di 9a dan 9b), lalu **18 pemain lain** (9c). Total **20 karyawan** (Vikri akuntan luar dan Pak Hendra bukan karyawan). Untuk Okta, mulai dari lamaran yang diterima di langkah 8 (data lamaran terisi otomatis); lengkapi sesuai tabel.

#### 9a. Okta Pratama (operator produksi, akun baru)

| Bagian | Field | Isi |
| --- | --- | --- |
| Data pribadi | Nama depan | **Okta** |
| Data pribadi | Nama belakang | **Pratama** |
| Data pribadi | Email | **okta@bintang.test** |
| Data pribadi | Telepon | **081200000001** |
| Data pribadi | Jenis kelamin | **Laki-laki** |
| Data pribadi | Tempat lahir | **Bandung** |
| Data pribadi | Tanggal lahir | **12-04-1998** |
| Data pribadi | Agama | **Islam** |
| Data pribadi | Alamat | **Jl. Merdeka 10 Bandung** |
| Pekerjaan | Departemen | **Produksi** |
| Pekerjaan | Posisi | **Operator Produksi** |
| Pekerjaan | Jenis pekerja | **Kontrak** |
| Pekerjaan | Tanggal masuk | **tanggal 1 bulan ini** |
| Pekerjaan | Akhir kontrak | **1 tahun setelah tanggal masuk** |
| Pekerjaan | Gaji pokok | **6.000.000** |
| Pekerjaan | Status PTKP | **TK/0** |
| Pekerjaan | Atasan | **kosong** |
| Bank | Nama bank | **BCA** |
| Bank | Nomor rekening | **5550001111** |
| Bank | Atas nama | **Okta Pratama** |
| Sistem | Buat akun masuk | **Nyala** (akun baru dibuat) |
| Sistem | Lokasi absen | **Harus absen di dalam area** |
| Sistem | Bekerja dengan shift | **Ikut posisi** (Operator Produksi bertanda shift) |

#### 9b. Intan Lestari (kasir, akun sudah ada)

| Bagian | Field | Isi |
| --- | --- | --- |
| Data pribadi | Nama depan | **Intan** |
| Data pribadi | Nama belakang | **Lestari** |
| Data pribadi | Email | **intan@bintang.test** |
| Data pribadi | Telepon | **081200000002** |
| Data pribadi | Jenis kelamin | **Perempuan** |
| Data pribadi | Tempat lahir | **Bandung** |
| Data pribadi | Tanggal lahir | **20-08-2000** |
| Data pribadi | Agama | **Islam** |
| Data pribadi | Alamat | **Jl. Cihampelas 5 Bandung** |
| Pekerjaan | Departemen | **Toko** |
| Pekerjaan | Posisi | **Kasir** |
| Pekerjaan | Jenis pekerja | **Tetap** |
| Pekerjaan | Tanggal masuk | **tanggal 1 bulan ini** |
| Pekerjaan | Gaji pokok | **4.500.000** |
| Pekerjaan | Status PTKP | **TK/0** |
| Bank | Nama bank | **BCA** |
| Bank | Nomor rekening | **5550002222** |
| Bank | Atas nama | **Intan Lestari** |
| Sistem | Buat akun masuk | **Mati**; pilih **Hubungkan pengguna sistem** = pengguna Intan (akunnya sudah ada dari penyiapan klien) |
| Sistem | Bekerja dengan shift | **Ikut posisi** (Kasir bertanda shift) |

#### 9c. Delapan belas karyawan lain

Buat satu per satu (atau **Tambah Banyak** per cabang). Untuk semua: **Jenis pekerja Tetap**, **tanggal masuk tanggal 1 bulan ini**, **PTKP TK/0**, bank **BCA**, **atas nama otomatis nama lengkap**, lokasi absen **ikut jenis pekerja**, email **nama@bintang.test**, telepon **0812000000NN** (NN = nomor urut tabel). Akun yang sudah dibuat di bab 2 (Dian, Bayu, Clara, Farhan, Maya, Umar): **Buat akun masuk Mati** lalu **Hubungkan pengguna sistem**. Akun lain: **Buat akun masuk Nyala** (peran turun dari posisi). Langkah "buat pengguna" di bab 7, 9, 10, 11, 13 sampai 18 untuk orang ini cukup diperiksa bahwa akunnya sudah ada.

| NN | Nama lengkap | Cabang | Departemen | Posisi | Gaji pokok | Rekening BCA | Akun |
| --- | --- | --- | --- | --- | --- | --- | --- |
| 03 | **Dian Kusuma** | Pusat | Umum | Admin Sistem | **9.000.000** | 5550003333 | hubungkan |
| 04 | **Bayu Saputra** | Pusat | Gudang | Staf Gudang | **5.500.000** | 5550004444 | hubungkan |
| 05 | **Clara Wijaya** | Pusat | Pembelian | Staf Pembelian | **6.500.000** | 5550005555 | hubungkan |
| 06 | **Edo Firmansyah** | Pusat | Produksi | Operator Produksi | **5.800.000** | 5550006666 | baru |
| 07 | **Farhan Maulana** | Pusat | Penjualan | Staf Penjualan | **6.500.000** | 5550007777 | hubungkan |
| 08 | **Maya Anggraini** | Pusat | SDM | Staf SDM | **7.500.000** | 5550008888 | hubungkan |
| 09 | **Nadia Putri** | Pusat | SDM | Staf Penggajian | **7.000.000** | 5550009999 | baru |
| 10 | **Panji Hermawan** | Pusat | Umum | Staf Umum | **5.500.000** | 5550010000 | baru |
| 11 | **Umar Basri** | Pusat | Keuangan | Staf Keuangan | **8.000.000** | 5550011111 | hubungkan |
| 12 | **Teguh Santoso** | Pusat | Umum | Pengelola Kerjasama | **7.000.000** | 5550012222 | baru |
| 13 | **Jaka Permana** | Toko dan Dapur | Toko | Kepala Toko | **6.500.000** | 5550013333 | baru |
| 14 | **Kania Dewi** | Toko dan Dapur | Dapur | Pelayan | **4.200.000** | 5550014444 | baru |
| 15 | **Laras Ayu** | Toko dan Dapur | Dapur | Koki | **5.000.000** | 5550015555 | baru |
| 16 | **Galuh Prakoso** | Lapangan | Lapangan | Sales Lapangan | **5.000.000** | 5550016666 | baru |
| 17 | **Heri Gunawan** | Lapangan | Lapangan | Supervisor Lapangan | **7.000.000** | 5550017777 | baru |
| 18 | **Qonita Rahma** | Lapangan | Proyek | Manajer Proyek | **9.000.000** | 5550018888 | baru |
| 19 | **Rama Aditya** | Lapangan | Sewa | Admin Sewa | **6.000.000** | 5550019999 | baru |
| 20 | **Sinta Maharani** | Lapangan | Tambang | Pengawas Tambang | **7.500.000** | 5550020000 | baru |

Okta dan Intan sudah di 9a dan 9b. **Atasan:** isi Heri untuk Galuh, Jaka untuk Intan, Laras untuk Kania, Maya untuk Nadia; lainnya kosong.

**Hasil yang diharapkan:**

- Nomor karyawan terisi otomatis; daftar karyawan memuat **20 orang** di tiga cabang (Pusat 11, Toko dan Dapur 4, Lapangan 5).
- Untuk Okta, sandi sementara tampil **sekali** (salin); akunnya dibuat dengan peran dari posisinya.
- Intan terhubung ke akun yang sudah ada, tanpa akun baru.
- Tugas penyambutan (**laptop, seragam, pengenalan**) muncul pada penanggung jawabnya.
- Okta melihat **Perjalanan Saya**.
- Menyimpan tanpa nama depan atau tanpa tanggal masuk **ditolak**.

### Langkah 10 sampai 15: Jadwal, kehadiran, cuti, kalender, karier, surat

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 10 | **SDM > Jadwal Kerja**, **Mesin Absensi**, **Log Perangkat Absen** | Jadwalkan **Okta** dan **Intan** ke shift **Pagi** untuk bulan ini; karyawan lain yang posisinya bertanda shift (Pelayan, Koki) cukup diperiksa terlihat bertanda **Shift** di daftar karyawan. Daftarkan satu mesin absensi uji: nama **Mesin Pintu Depan**, kode **MSN-01**, lokasi **Toko dan Dapur**. Buka **Log Perangkat Absen**. | Jadwal Okta dan Intan tampil di kalender jadwal; log perangkat terbaca tanpa galat. |
| 11 | **SDM > Kehadiran Saya** (Okta), **Penyesuaian Absensi Saya** | Absen masuk **08.25** dengan selfie di lokasi toko; coba absen dari luar area (ditolak). Ajukan koreksi absensi: pulang **16.00**, alasan **Lupa absen pulang**. Maya menyetujui di **SDM > Penyesuaian Kehadiran**. Lihat juga **Foto Kehadiran** dan **Rekap Absensi**. | Terlambat **25 menit** tercatat; absen luar area ditolak; koreksi disetujui. |
| 12 | **SDM > Saldo Cuti**, **Pengajuan Cuti Saya**, **Pengajuan Izin** | Periksa **Saldo Cuti** Okta: jenis **Tahunan** harus **12 hari** (bila kosong, buat saldo manual 12). Okta mengajukan cuti **6 hari** (Maya menyetujui), lalu **6 hari** (disetujui), lalu **1 hari**. Ajukan juga satu **izin** setengah hari. | Pengajuan ketiga **ditolak** karena saldo 0. |
| 13 | **Pengaturan > Kalender**, **SDM > Koneksi Kalender** (Okta) | Buat tautan kalender, tambahkan ke **Google Calendar** atau ponsel. Lalu cabut tautan. Pilih **Buat tautan**, salin URL, tempel di Google Calendar > Dari URL. Jalankan **Cabut**: tautan lama mengembalikan galat. | Shift, cuti, tenggat tugas muncul di kalender; setelah dicabut, langganan mati. |
| 14 | **SDM > Perubahan Status Karyawan**, **Perjalanan Karier**, **Mutasi Karyawan** | Ubah Okta dari **Kontrak** menjadi **Tetap** berlaku **tanggal 1 bulan depan**. Buat satu mutasi uji lalu batalkan. | Riwayat karier menampilkan **dua baris** (Kontrak, Tetap). |
| 15 | **SDM > Announcements**, **Pengumuman Saya**, **Templat Surat SDM**, **Surat-surat SDM**, **Surat Saya** | Pengumuman **Libur bersama**, sasaran departemen **Produksi**. Templat surat **Surat Keterangan Kerja** bernomor **SK/001/2026**. Terbitkan satu surat untuk Okta, lalu satu lagi. | Hanya anggota Produksi melihat pengumuman; nomor surat berurutan **SK/001, SK/002**, tidak melompat. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Melamar dua kali dengan email yang sama | Ditolak |
| Okta membuka data karyawan lain | Ditolak |
| Absen dari luar area (kecuali ditandai boleh di mana saja) | Ditolak |
| Hapus posisi yang sedang dipakai Okta | Ditolak |
| Karyawan tanpa tautan data mencoba absen lapangan | Pesan jelas cara memperbaikinya |

## Periksa laporan dan dasbor
**Dasbor > SDM**, **Laporan > Corong Perekrutan**, **Perjanjian Kerja** (memuat Okta), **Penggunaan Cuti** (Okta 12 hari terpakai), **Kewajiban Cuti**, **Lembur dan Keterlambatan** (terlambat 25 menit), **Tanggal Kadaluwarsa Lisensi**.

## Bukti akhir
Operator baru bisa login, absen, mengajukan cuti, dan muncul di rekap.
