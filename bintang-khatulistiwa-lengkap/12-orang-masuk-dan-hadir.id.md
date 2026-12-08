# Bab 12. Maya menerima karyawan baru

Akun: Maya (SDM, **maya@bintang.test**), Okta (calon operator, **okta@bintang.test**; akun dibuat otomatis di langkah 9). Sandi pemain lain **Bintang#2026**. Cabang **Pusat**. Nilai di sini dipakai lagi di bab 13.

## Target
- Dari lamaran sampai karyawan tanpa ketik ulang.
- Absensi jujur.
- Cuti sesuai saldo.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **SDM > Konfigurasi Sumber Daya Manusia** (Dian) | Bagian **Karyawan**: nyalakan **Buat akun masuk otomatis untuk karyawan baru**, **Turunkan peran dari posisi karyawan**, **Mulai penyambutan otomatis**; Peran bawaan karyawan baru: **Karyawan**; **Rahasiakan data karyawan**: nyala. Bagian **Kehadiran**: jam hari kerja **8**, setengah hari pagi **4**, setengah hari siang **4**. Bagian **Cuti**: cuti harus disetujui: nyala; cuti yang diajukan SDM untuk orang lain langsung disetujui: mati. Bagian **Penggajian** (diisi di bab 13; di sini biarkan bawaan): siklus **bulan kalender**, pembulatan **tanpa pembulatan**. Bagian **Pengumuman dan Surat**: nyalakan keduanya; nomor surat mulai ulang **tiap tahun**. Simpan. | Tersimpan; pesan sukses. Bagian yang dimatikan tidak muncul sebagai menu aktif untuk karyawan. |
| 2 | **SDM > Departemen** | Tambah tiga: **Produksi**, **Toko**, **Keuangan** (status aktif). | Tiga departemen tampil di daftar. |
| 3 | **SDM > Jenis Pekerja** | Tambah **Tetap** (tanpa tanggal berakhir) dan **Kontrak** (ada tanggal berakhir). | Dua jenis tampil. |
| 4 | **SDM > Posisi** | Tambah: **Operator Produksi** (departemen Produksi, peran **Karyawan**), **Kasir** (Toko, peran **Kasir**), **Staf Keuangan** (Keuangan, peran **Keuangan**). Coba **Tambah Banyak**: dua posisi uji **Uji A** dan **Uji B**, lalu **Ubah Banyak** (ganti departemen ke Toko), lalu hapus keduanya. Buka **Struktur Organisasi**. | Tiga posisi tersimpan; struktur organisasi menampilkan tiga departemen dengan posisinya. |
| 5 | **SDM > Jenis Cuti**, **Status Absensi**, **Shift**, **Jadwal Kerja** | Jenis cuti **Tahunan**: kuota **12 hari**, berbayar, perlu persetujuan, izinkan setengah hari, buat saldo otomatis tiap **Januari**. Status absensi: **Hadir**, **Terlambat**, **Izin**, **Sakit**, **Alfa**. Shift **Pagi**: **08.00 sampai 16.00**, toleransi terlambat **10 menit**, hari kerja **Senin sampai Sabtu**. | Jenis cuti, lima status, dan shift tampil di daftar. |
| 6 | **SDM > Konfigurasi Sumber Daya Manusia**, bagian **Area Kehadiran** (Dian) | Titik pusat = lokasi cabang Toko dan Dapur, radius **100 meter**; nyalakan **Karyawan di luar radius tidak bisa absen**. | Tersimpan. Dipakai pada langkah absensi di bawah. |
| 7 | **SDM > Lowongan Kerja**, **Halaman Karier** | Lowongan **Operator Produksi**: 1 posisi, gaji **6.000.000**, ditutup **30 hari lagi**, deskripsi dengan teks berformat (huruf tebal, daftar). Buka Halaman Karier dan **lamar dari ponsel** sebagai tiga orang: **Okta** (okta@bintang.test), **Rudi** (rudi@mail.com), **Sari** (sari@mail.com). Lamar sekali lagi memakai email Okta. | Tiga lamaran masuk **SDM > Aplikasi**; lamaran kedua dengan email Okta **ditolak**. |
| 8 | **SDM > Wawancara Karyawan**, **Penawaran Pekerjaan** | Wawancara Okta: tanggal besok jam 10.00, hasil **Lulus**. Penawaran ke Okta: gaji pokok **6.000.000**, mulai tanggal **1 bulan ini**. | Penawaran tersimpan dan diterima. |
| 9 | **SDM > Karyawan > Tambah** (Maya) | **Okta (dari lamaran)**: dari lamaran yang diterima; Nama depan **Okta**, belakang **Pratama**, Email **okta@bintang.test**, Telepon **081200000001**, Jenis kelamin **Laki-laki**, Tempat lahir **Bandung**, Tanggal lahir **1998-04-12**, Agama **Islam**, Alamat **Jl. Merdeka 10 Bandung**. Pekerjaan: Departemen **Produksi**, Posisi **Operator Produksi**, Jenis **Kontrak**, Tanggal masuk **tanggal 1 bulan ini**, Akhir kontrak **1 tahun kemudian**, Gaji pokok **6.000.000**, PTKP **TK/0**, Atasan **kosong**. Bank **BCA**, nomor **5550001111**, atas nama **Okta Pratama**. Sistem: nyalakan **Buat akun masuk**; lokasi absen **Harus absen di dalam area**. Simpan. **Tambah juga Intan**: Nama **Intan Lestari**, Email **intan@bintang.test**, Telepon **081200000002**, Perempuan, lahir **Bandung 2000-08-20**, Islam, Alamat **Jl. Cihampelas 5 Bandung**, Departemen **Toko**, Posisi **Kasir**, Jenis **Tetap**, masuk **tanggal 1 bulan ini**, Gaji pokok **4.500.000**, PTKP **TK/0**, Bank **BCA 5550002222** atas nama **Intan Lestari**; **jangan** buat akun baru, pilih **Hubungkan pengguna sistem** = pengguna Intan (akunnya sudah ada dari penyiapan klien). | Nomor karyawan otomatis; sandi sementara tampil **sekali** (salin); akun Okta dibuat dengan peran dari posisinya; Intan terhubung ke akun yang sudah ada. Tugas penyambutan (**laptop, seragam, pengenalan**) muncul pada penanggung jawabnya. Okta melihat **Perjalanan Saya**. Menyimpan tanpa nama depan atau tanggal masuk ditolak. |
| 10 | **SDM > Jadwal Kerja**, **Mesin Absensi**, **Log Perangkat Absen** | Jadwalkan **Okta** dan **Intan** ke shift **Pagi** untuk bulan ini. Daftarkan satu mesin absensi uji: nama **Mesin Pintu Depan**, kode **MSN-01**, lokasi **Toko dan Dapur**. Buka **Log Perangkat Absen**. | Jadwal Okta dan Intan tampil di kalender jadwal; log perangkat terbaca tanpa galat. |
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
