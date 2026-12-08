# Bab 12. Maya menerima karyawan baru

Akun: Maya (SDM, **maya@bintang.test**), Okta (calon operator, **okta@bintang.test**; akun dibuat otomatis di langkah 5). Sandi pemain lain **Bintang#2026**. Cabang **Pusat**. Nilai di sini dipakai lagi di bab 13.

## Target
- Dari lamaran sampai karyawan tanpa ketik ulang.
- Absensi jujur.
- Cuti sesuai saldo.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **SDM > Departemen**, **Posisi**, **Jenis Pekerja**, **Konfigurasi Sumber Daya Manusia** | Departemen: **Produksi**, **Toko**, **Keuangan**. Posisi: **Operator Produksi** (Produksi), **Kasir** (Toko), **Staf Keuangan** (Keuangan). Jenis pekerja: **Tetap**, **Kontrak**. Coba **Jabatan > Tambah Banyak** (dua posisi uji) lalu **Ubah Banyak**, hapus keduanya. Lihat **Struktur Organisasi**. | Semua tersimpan; struktur organisasi menampilkan tiga departemen. |
| 2 | **SDM > Lowongan Kerja**, **Halaman Karier** | Lowongan **Operator Produksi**: 1 posisi, gaji **6.000.000**, ditutup **30 hari lagi**, deskripsi dengan teks berformat (huruf tebal, daftar). Buka Halaman Karier dan **lamar dari ponsel** sebagai tiga orang: **Okta** (okta@bintang.test), **Rudi** (rudi@mail.com), **Sari** (sari@mail.com). Lamar sekali lagi memakai email Okta. | Tiga lamaran masuk **SDM > Aplikasi**; lamaran kedua dengan email Okta **ditolak**. |
| 3 | **SDM > Wawancara Karyawan**, **Penawaran Pekerjaan** | Wawancara Okta: tanggal besok jam 10.00, hasil **Lulus**. Penawaran ke Okta: gaji pokok **6.000.000**, mulai tanggal **1 bulan ini**. | Penawaran tersimpan dan diterima. |
| 4 | **SDM > Karyawan**, **Siklus Hidup Karyawan** | Jadikan Okta karyawan: nomor karyawan otomatis, departemen **Produksi**, posisi **Operator Produksi**, jenis **Kontrak**, mulai **tanggal 1 bulan ini**, status PTKP **TK/0**, rekening bank gaji **BCA 5550001111** atas nama Okta. | Akun masuk dengan sandi sementara tampil **sekali**; tugas penyambutan (**laptop, seragam, pengenalan**) muncul pada penanggung jawabnya. Okta bisa melihat **Perjalanan Saya**. |
| 5 | **SDM > Shift**, **Jadwal Kerja**, **Status Absensi**, **Mesin Absensi** | Shift **Pagi**: **08.00–16.00**, toleransi terlambat **10 menit**, hari kerja **Senin–Sabtu**. Jadwalkan Okta ke Shift Pagi bulan ini. Status absensi bawaan: Hadir, Terlambat, Izin, Sakit, Alfa. Daftarkan satu mesin absensi uji; lihat **Log Perangkat Absen**. | Jadwal Okta tampil; log perangkat terbaca. |
| 6 | **SDM > Kehadiran Saya** (Okta), **Penyesuaian Absensi Saya** | Absen masuk **08.25** dengan selfie di lokasi toko; coba absen dari luar area (ditolak). Ajukan koreksi absensi: pulang **16.00**, alasan **Lupa absen pulang**. Maya menyetujui di **SDM > Penyesuaian Kehadiran**. Lihat juga **Foto Kehadiran** dan **Rekap Absensi**. | Terlambat **25 menit** tercatat; absen luar area ditolak; koreksi disetujui. |
| 7 | **SDM > Jenis Cuti**, **Saldo Cuti**, **Pengajuan Cuti Saya**, **Pengajuan Izin** | Jenis **Tahunan**, saldo **12 hari**. Okta mengajukan **6 hari** (disetujui), lalu **6 hari** (disetujui), lalu **1 hari**. Ajukan juga satu **izin** setengah hari. | Pengajuan ketiga **ditolak** karena saldo 0. |
| 8 | **Pengaturan > Kalender**, **SDM > Koneksi Kalender** (Okta) | Buat tautan kalender, tambahkan ke **Google Calendar** atau ponsel. Lalu cabut tautan. | Shift, cuti, tenggat tugas muncul di kalender; setelah dicabut, langganan mati. |
| 9 | **SDM > Perubahan Status Karyawan**, **Perjalanan Karier**, **Mutasi Karyawan** | Ubah Okta dari **Kontrak** menjadi **Tetap** berlaku **tanggal 1 bulan depan**. Buat satu mutasi uji lalu batalkan. | Riwayat karier menampilkan **dua baris** (Kontrak, Tetap). |
| 10 | **SDM > Announcements**, **Pengumuman Saya**, **Templat Surat SDM**, **Surat-surat SDM**, **Surat Saya** | Pengumuman **Libur bersama**, sasaran departemen **Produksi**. Templat surat **Surat Keterangan Kerja** bernomor **SK/001/2026**. Terbitkan satu surat untuk Okta, lalu satu lagi. | Hanya anggota Produksi melihat pengumuman; nomor surat berurutan **SK/001, SK/002**, tidak melompat. |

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
