# Target 1: Karyawan baru siap bekerja di hari pertama

## Cerita
Senin depan **Rina** mulai bekerja sebagai apoteker. Atasannya bertanya: "Sudah siap semua? Dia bisa absen kan?" Anda yang bertanggung jawab.

## Target (semuanya harus "ya")
- [ ] Rina tercatat di departemen dan jabatan yang benar.
- [ ] Rina bisa masuk ke aplikasi dengan akunnya sendiri.
- [ ] Rina hanya melihat yang memang urusannya.
- [ ] Rina punya jatah cuti.
- [ ] Rina bisa absen masuk.

## Bekal
Cabang aktif, modul SDM menyala, Anda masuk sebagai orang yang boleh mengelola SDM. Siapkan satu alamat email uji yang belum pernah dipakai.

## Langkah

### 1. Buat departemen
- **Apa ini:** kelompok kerja, misalnya "Apotek".
- **Kenapa ada:** menentukan Rina anggota tim mana, dan sering menentukan siapa yang menyetujui pengajuannya.
- **Kerjakan:** buka `/hrm/departments`, tambah `Apotek`.
- **Yang terjadi:** departemen bisa dipilih saat membuat jabatan dan karyawan.

### 2. Buat jabatan
- **Apa ini:** nama pekerjaan, misalnya "Apoteker".
- **Kenapa ada:** jabatan dapat membawa **peran** (daftar halaman yang boleh dibuka). Cukup diatur sekali, berlaku untuk semua yang berjabatan sama.
- **Kerjakan:** buka `/hrm/positions`, tambah `Apoteker` di departemen Apotek. Pilih perannya bila sudah ada.
- **Yang terjadi:** karyawan berjabatan ini bisa otomatis mendapat peran tersebut.

### 3. Periksa jenis hubungan kerja
- **Apa ini:** tetap (PKWTT, tanpa tanggal akhir) atau kontrak (PKWT, ada tanggal akhir).
- **Kenapa ada:** kontrak yang lewat tanpa disadari menimbulkan masalah hukum.
- **Kerjakan:** buka `/hrm/employment-types`, pastikan jenis yang Anda pakai ada.
- **Yang terjadi:** jenis kontrak akan meminta tanggal akhir di data karyawan.

### 4. Masukkan data Rina
- **Apa ini:** berkas induk karyawan.
- **Kenapa ada:** absensi, cuti, gaji, pajak, dan surat semuanya mengambil dari sini. Salah di sini, salah di mana-mana.
- **Kerjakan:** buka `/hrm/employees`, tambah satu karyawan. Isi nama, email uji, jabatan, departemen, tanggal masuk, jenis kontrak, **status PTKP** (status tanggungan untuk hitung pajak, misalnya TK/0 = lajang tanpa tanggungan), gaji pokok, dan rekening. Centang pembuatan akun login.
- **Yang terjadi:** data tersimpan dan muncul daftar akun berisi **kata sandi sementara**. Kata sandi ini **hanya tampil sekali**, jadi salin dulu.

### 5. Siapkan jatah cuti
- **Apa ini:** jenis cuti (aturannya) dan saldo cuti (sisa hari milik tiap orang).
- **Kenapa ada:** tanpa saldo, pengajuan tidak punya patokan sah atau tidaknya.
- **Kerjakan:** di `/hrm/leave-types` pastikan `Cuti Tahunan` ada. Di `/hrm/leave-balances` isi saldo Rina untuk tahun ini.
- **Yang terjadi:** Rina terlihat punya sisa cuti.
- **Catatan:** karyawan baru umumnya belum berhak cuti tahunan sebelum 12 bulan. Isi sesuai aturan perusahaan Anda, dan catat apakah aplikasi membantu mengingatkan soal ini.

### 6. Siapkan status kehadiran
- **Apa ini:** label per hari: hadir, terlambat, sakit, cuti, alpha.
- **Kenapa ada:** rekap dan gaji membaca label ini.
- **Kerjakan:** buka `/hrm/attendance-statuses`, pastikan label dasar ada.
- **Yang terjadi:** absensi bisa diberi status.

### 7. (Pilihan) Daftar tugas penyambutan
- **Apa ini:** daftar langkah masuk: email, perangkat, seragam, dokumen.
- **Kenapa ada:** supaya tidak ada yang lupa dan jelas siapa penanggung jawabnya.
- **Kerjakan:** buka `/hrm/employee-lifecycles`, mulai onboarding untuk Rina.
- **Yang terjadi:** tugas muncul pada penanggung jawabnya. Otomatis-mulai mati secara bawaan.

### 8. Jadi Rina
- **Apa ini:** pemeriksaan dari sisi karyawan.
- **Kenapa ada:** yang terlihat beres di layar HRD belum tentu bisa dipakai karyawan.
- **Kerjakan:** buka jendela penyamaran, masuk dengan akun Rina, ganti kata sandi bila diminta. Buka dasbor karyawan, lihat sisa cuti, lalu absen masuk (izinkan lokasi).
- **Yang terjadi:** jam yang tercatat adalah jam server. Bila area absensi diaktifkan dan Anda di luar radius, tombol absen terkunci.

## Coba salah (aplikasi harus menolak dengan jelas)
| Coba lakukan | Kenapa orang bisa melakukannya | Yang seharusnya |
| --- | --- | --- |
| Tambah karyawan dengan email Rina lagi | Salah salin | Ditolak, disebut sebabnya |
| Minta akun login tanpa mengisi email | Lupa | Pilihan akun tidak bisa dicentang |
| Hapus jabatan Apoteker yang sedang dipakai Rina | Ingin merapikan | Ditolak |
| Absen masuk dua kali | Tidak yakin sudah terkirim | Ditolak |
| Sebagai Rina, buka `/hrm/payroll-periods` | Penasaran gaji orang | Tidak bisa dibuka |
| Sebagai Rina, buka data karyawan lain | Sama | Tidak bisa |

Dua baris terakhir paling penting. Kalau tembus, hentikan pengujian dan laporkan.

## Bukti tercapai
1. `/hrm/employees`: Rina aktif, jabatan dan departemen benar.
2. `/hrm/leave-balances`: ada baris saldo Rina.
3. `/hrm/attendances`: ada absen masuk Rina hari ini.
4. Dasbor karyawan Rina menampilkan data miliknya saja.

## Lembar hasil
| Hal | Isi |
| --- | --- |
| Tanggal uji | |
| Semua target tercapai? | |
| Langkah yang gagal (halaman dan jam) | |
| Yang tidak error tapi membingungkan | |
| Istilah yang tidak dimengerti | |
| Yang menurut saya kurang sebagai HRD | |
