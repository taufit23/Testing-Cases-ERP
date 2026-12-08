# Bab 2. Dian menyiapkan rumah

## Target
- Tiga cabang siap dengan aturannya masing-masing.
- Tiap pemain punya akun dan hanya melihat urusannya.
- Menu tidak membingungkan.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Ikuti Mulai Cepat**<br>login akun utama. Kamu harus mendarat di `getting-started`. Kerjakan berurutan tanpa melompat ke menu lain. Ulangi satu tur dari langkah yang sudah selesai. | tidak ada langkah yang meminta sesuatu yang belum bisa dibuat. Setiap kali mentok, catat. |
| 2 | **Pasang paket usaha**<br>pilih jenis usaha dan pasang master siap pakai. | data muncul sekali; dipasang ulang tidak menggandakan. |
| 3 | **Cabang dan fitur yang dipakai**<br>**Manajemen Cabang > Kelola Cabang** buat tiga cabang. **Manajemen Cabang > Business Features**: matikan "tambang" di Toko dan Dapur. | menu tambang hilang hanya di cabang itu. |
| 4 | **Awalan nomor dan aturan cabang**<br>atur awalan PST, TKO, LPG di pengaturan cabang. **Manajemen Cabang > Tata Letak PDF** untuk kop. | dokumen pertama tiap cabang memakai awalannya; nomor sama boleh ada di cabang berbeda. |
| 5 | **Peran, pengguna, dan akses lewat posisi**<br>**Manajemen Cabang > Peran**, **Manajemen Cabang > Pengguna**, **Manajemen Cabang > Hak Akses**. Coba templat peran di **SDM > Posisi**: jabatan membawa akses. | karyawan berjabatan itu mendapat aksesnya. Orang yang tidak memegang suatu akses **tidak bisa** memberikannya lewat jabatan. |
| 6 | **Susun menu**<br>**Manajemen Cabang > Menu Cabang** mode pohon dan **Manajemen Cabang > Tata Letak Menu**. Buat sub-grup tiga tingkat, ganti nama satu grup. | sidebar langsung berubah; pencarian menu tetap menemukan; susunanmu bertahan setelah keluar masuk. |
| 7 | **Tampilan pribadi**<br>`settings`, **Pengaturan > Tampilan**, **Pengaturan > Keamanan**. Ganti bahasa, tema, jumlah baris per halaman, sandi. | bahasa ganti, tanggal ikut; pilihan tidak hilang setelah keluar. Pada **Pengaturan > Keamanan**, periksa apakah perangkat lain ikut keluar saat sandi diganti (diperkirakan **tidak**: ). |
| 8 | **Terjemahan dan istilah sendiri**<br>**Manajemen Cabang > Translasikan Cabang**: ubah satu istilah, misalnya "Faktur" menjadi "Nota". | hanya berubah di cabangmu. |
| 9 | **Aktivasi chat dan asisten AI**<br>buka halaman aktivasi fitur; nyalakan di satu cabang saja. | syaratnya disebut jelas (paket, modul, saklar). |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Dua pengguna email sama | ditolak |
| Pengguna cabang Toko membuka data Pusat lewat alamat | ditolak |
| Hapus cabang yang sudah punya transaksi | ditolak dengan sebab |
| Hapus peran yang sedang dipakai | ditolak |
| Admin mencabut aksesnya sendiri sampai tidak ada admin | dicegah atau diperingatkan |

## Cek laporan dan dasbor
| Halaman | Periksa |
| --- | --- |
| **Manajemen Cabang > Integrasi**, **Manajemen Cabang > Penggunaan Integrasi** | sambungkan satu penyedia mode uji, lihat pemakaian dan peringatannya |
| **Manajemen Cabang > Kemajuan Tutorial AI** | kemajuan tutorial asisten per pengguna |
| **Manajemen Cabang > Setup Cabang** | **tidak boleh** bisa dibuka klien |
| **Manajemen Cabang > Jenis Kegiatan**, **Manajemen Cabang > Jenis Jurnal Umum** | master bawaan ada dan bisa ditambah |
| **SDM > Log Aktivitas**, **Manajemen Cabang > Log Cabang**, **Manajemen Cabang > Log Pribadi** | tiap perubahan di atas tercatat dengan nilai lama dan baru |
| **Pengaturan > Kalender** | dibahas di bab 12 |
| `subscription-locked` | dibahas di bab 22 |

## Bukti akhir
Setiap pemain bisa login, melihat menu yang berbeda, dan halaman `today` tidak galat.

Mendalam: , , , di indeks kasus.
