# Bab 12. Maya menerima karyawan baru

## Target
- Dari lamaran sampai karyawan tanpa ketik ulang.
- Absensi jujur.
- Cuti sesuai saldo.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Struktur**<br>**SDM > Departemen**, **SDM > Posisi**, **SDM > Jabatan > Tambah Banyak**, **SDM > Jabatan > Ubah Banyak**, **SDM > Struktur Organisasi**, **SDM > Jenis Pekerja**, **SDM > Konfigurasi Sumber Daya Manusia**. | - |
| 2 | **Rekrut**<br>**SDM > Lowongan Kerja** (teks berformat), **SDM > Halaman Karier**; lamar dari ponsel; **SDM > Aplikasi**, **SDM > Wawancara Karyawan**, **SDM > Penawaran Pekerjaan**. | - |
| 3 | **Karyawan dan penyambutan**<br>**SDM > Karyawan**, **SDM > Siklus Hidup Karyawan**, **SDM > Perjalanan Saya**. | akun dengan sandi sementara tampil sekali; tugas penyambutan muncul pada penanggung jawabnya. Rinci: pilot HRD. |
| 4 | **Jadwal dan alat absen**<br>**SDM > Shift**, **SDM > Jadwal Kerja**, **SDM > Status Absensi**, **SDM > Mesin Absensi**, **SDM > Log Perangkat Absen**. | - |
| 5 | **Absensi**<br>Okta: **SDM > Kehadiran Saya** dengan selfie dan lokasi, **SDM > Penyesuaian Absensi Saya**; HR: **SDM > Attendances**, **SDM > Foto Kehadiran**, **SDM > Penyesuaian Kehadiran**, **SDM > Rekap Absensi**. | - |
| 6 | **Cuti**<br>**SDM > Jenis Cuti**, **SDM > Saldo Cuti**, **SDM > Pengajuan Izin**, **SDM > Pengajuan Cuti Saya**. Saldo 12: ajukan 6 dua kali lalu 1. | - |
| 7 | **Tautan kalender**<br>**Pengaturan > Kalender**, **SDM > Koneksi Kalender**: tambahkan ke Google Calendar atau ponsel. | shift, cuti, tenggat tugas muncul; cabut tautan, langganan mati. |
| 8 | **Perubahan status**<br>**SDM > Perubahan Status Karyawan**, **SDM > Perubahan Status Karyawan > Perjalanan Karier**, **SDM > Mutasi Karyawan**. | - |
| 9 | **Pengumuman dan surat**<br>**SDM > Announcements**, **SDM > Pengumuman Saya**, **SDM > Templat Surat SDM**, **SDM > Surat-surat SDM**, **SDM > Surat Saya**. | nomor surat berulang menurut aturan; sasaran pengumuman tepat. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Lamar dua kali email sama | ditolak |
| Okta membuka data karyawan lain | ditolak |
| Absen di luar area | ditolak, kecuali ditandai boleh di mana saja |
| Hapus jabatan terpakai | ditolak |
| Karyawan tanpa tautan data mencoba absen lapangan | pesan jelas cara memperbaikinya |

## Cek laporan dan dasbor
**Dasbor > Hrm**, **Laporan > Corong Perekrutan**, **Laporan > perjanjian kerja**, **Laporan > Penggunaan Cuti**, **Laporan > Kewajiban Cuti**, **Laporan > Lembur dan Keterlambatan**, **Laporan > Tanggal Kadaluwarsa Lisensi**.

## Bukti akhir
Operator baru bisa login, absen, mengajukan cuti, dan muncul di rekap.

## Rincian angka dan nilai (dipakai saat menguji)
Bab ini tidak menjurnal uang; yang diuji data dan aturan. Nilai di bawah dipakai juga di bab 13.

| Langkah | Isi |
| --- | --- |
| 1 Struktur | Departemen: Produksi, Toko, Keuangan. Jabatan: Operator Produksi (Produksi), Kasir (Toko), Staf Keuangan. Jenis kerja: Tetap, Kontrak |
| 2 Rekrut | Lowongan "Operator Produksi", 1 posisi, gaji 6.000.000, ditutup 30 hari lagi. Tiga pelamar (Okta, dua lainnya) dari ponsel; lamar kedua dengan email Okta ditolak. Wawancara satu orang; penawaran ke Okta gaji pokok 6.000.000 |
| 3 Karyawan | Okta diterima: nomor karyawan otomatis, departemen Produksi, jabatan Operator Produksi, mulai tanggal 1 bulan ini, status PTKP **TK/0**, rekening bank gaji diisi. Akun masuk dengan sandi sementara tampil **sekali**; tugas penyambutan (laptop, seragam, pengenalan) muncul ke penanggung jawab |
| 4 Jadwal | Shift Pagi 08.00 sampai 16.00, toleransi terlambat 10 menit, hari kerja Senin sampai Sabtu |
| 5 Absensi | Okta masuk 08.25 (terlambat 25 menit) dengan selfie di lokasi toko; satu percobaan dari luar area ditolak. Koreksi absensi diajukan Okta, disetujui HR |
| 6 Cuti | Jenis "Tahunan", saldo 12 hari: ajukan 6 (disetujui), ajukan 6 (disetujui), ajukan 1 harus **ditolak** karena saldo 0 |
| 8 Perubahan status | Kontrak menjadi tetap tanggal 1 bulan depan; riwayat karier menampilkan dua baris |
| 9 Surat | Templat "Surat Keterangan Kerja" bernomor SK/001/tahun; terbit untuk Okta |

Nomor surat berurutan tidak melompat; pengumuman "Libur bersama" dengan sasaran departemen Produksi hanya terlihat oleh anggota Produksi.

### Cek silang
**Laporan > Penggunaan Cuti** Okta 12 hari terpakai; **Laporan > perjanjian kerja** memuat Okta; **Laporan > Lembur dan Keterlambatan** menunjukkan terlambat 25 menit.
