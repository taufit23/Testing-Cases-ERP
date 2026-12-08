# Bab 1. Pak Hendra menemukan aplikasi kita

## Target
- Orang asing bisa mendaftar sampai punya akun tanpa dibantu.
- Penyedia bisa mengatur paket, harga, modul, dan melihat siapa kesulitan.
- Menu penyedia tidak pernah muncul di klien.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Lihat halaman depan sebagai orang asing**<br>buka tanpa login di ponsel dan laptop. Ganti tema terang dan gelap, ganti bahasa. Kirim satu formulir minat. | tidak ada teks mentah `content.…`; kartu harga membuka uji coba; minatmu muncul di **Pemilik Platform > Prospek Landing**. |
| 2 | **Atur isi halaman depan (penyedia)**<br>ubah satu hal di tiap halaman: **Pemilik Platform > Pengaturan Landing**, **Pemilik Platform > Banner Landing**, **Pemilik Platform > Produk Landing**, **Pemilik Platform > Paket Harga Landing**, **Pemilik Platform > Testimoni Landing**, **Pemilik Platform > Klien Landing**, **Pemilik Platform > FAQ Landing**, **Pemilik Platform > Tim Landing**, **Pemilik Platform > Fitur Landing**, **Pemilik Platform > Profil Pemilik Landing**, **Pemilik Platform > Halaman SEO Landing**, **Pemilik Platform > Terjemahan Landing**. | perubahan tampil di halaman depan dalam dua bahasa; hapus satu banner, halaman tidak rusak. |
| 3 | **Atur paket dan harga**<br>**Pemilik Platform > Modul**, **Pemilik Platform > Paket Modul**, **Pemilik Platform > Paket Langganan**, **Pemilik Platform > Harga Tagihan**. Buat paket "Lengkap" (semua modul) dan "Mini". Coba harga berdasarkan jumlah karyawan, lalu lihat **Pemilik Platform > Jumlah Karyawan Klien**. | modul di luar paket tidak muncul di klien. Chat dan asisten AI hanya untuk paket yang menyebutnya. |
| 4 | **Pak Hendra mendaftar**<br>dari halaman depan, `subscribe`, lalu pantau di **halaman Status Langganan**. Pakai email milikmu dan kode ajakan. | pendaftaran masuk **Pemilik Platform > Onboarding Langganan**; persetujuannya diproses di antrean dengan status yang terlihat. |
| 5 | **Setujui dan aktifkan**<br>**Pemilik Platform > Daftarkan Klien** atau setujui pendaftaran; periksa **Pemilik Platform > Perusahaan Klien**, **Pemilik Platform > Aktivasi Klien**, **Pemilik Platform > Langganan**, **Pemilik Platform > Cabang**. | klien baru langsung punya data awal sesuai paketnya, termasuk data SDM dan katalog pelanggaran; nama dan logo benar. |
| 6 | **Klien melihat langganannya**<br>sebagai Pak Hendra: `subscription`, **Pengaturan > Langganan**. Tambah satu tagihan, bayar lewat mode uji. | sisa hari percobaan tampil; tagihan, status, dan potongan ajakan benar. |
| 7 | **Pantau klien baru**<br>**Pemilik Platform > Wawasan Aktivasi**, **Pemilik Platform > Pemantau Percobaan**. | terlihat langkah mana klien berhenti, tanpa menampilkan identitas orang. |
| 8 | **Program ajak klien**<br>**Pemilik Platform > Program Ajak Klien**; pakai kode Pak Hendra untuk mendaftarkan Warung Bu Sri. | potongan tampil di tagihan; program yang sudah dipakai tidak bisa dihapus. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Daftar dengan email yang sama | ditolak tanpa membocorkan data akun |
| Kirim formulir minat 30 kali | dibatasi |
| Sebagai klien, ketik alamat **Pemilik Platform > Perusahaan Klien** | ditolak |
| Sebagai klien, cari menu Kotak Masuk Dukungan, Setup Cabang, dasbor platform | **tidak ada** (perbaikan baru) |
| Sebagai klien, ubah izin yang terlihat semua klien | ditolak |
| Kode ajakan milik sendiri | ditolak |

## Cek laporan dan dasbor
| Halaman | Periksa |
| --- | --- |
| **Pemilik Platform > Setup Aplikasi**, **Pemilik Platform > Bahasa**, **Pemilik Platform > Terjemahan**, **Pemilik Platform > Mata Uang**, **Pemilik Platform > Bank**, **Pemilik Platform > Kode Gateway Bank**, **Pemilik Platform > Hubungan Keluarga** | master bersama: tambah satu, pakai di klien, hapus yang terpakai harus ditolak |
| **Pemilik Platform > Peran**, **Pemilik Platform > Hak Akses**, **Pemilik Platform > Pengguna Platform** | hanya penyedia |
| **Pemilik Platform > Templat Bagan Akun**, **Pemilik Platform > Templat Jenis Akun**, **Pemilik Platform > Templat Pajak**, **Pemilik Platform > Templat Metode Bayar**, **Pemilik Platform > Templat Daftar Harga**, **Pemilik Platform > Templat Kategori Produk**, **Pemilik Platform > Templat Satuan Produk**, **Pemilik Platform > Templat Jenis Pesanan**, **Pemilik Platform > Templat Jenis Biaya**, **Pemilik Platform > Templat Kontak**, **Pemilik Platform > Templat Jenis Pekerjaan**, **Pemilik Platform > Templat Status Absen**, **Pemilik Platform > Templat Status**, **Pemilik Platform > Templat Alasan Penyesuaian Stok**, **Pemilik Platform > Templat Label Proyek**, **Pemilik Platform > Templat Alur Persetujuan** | ubah satu templat, daftarkan klien baru, isinya ikut; klien lama tidak tertimpa |
| **Pemilik Platform > Templat Menu Cabang**, **Pemilik Platform > Paket Templat Menu** | susunan menu bawaan; susunan buatan klien tidak hilang saat templat diperbarui |
| **Pemilik Platform > Bantuan Halaman**, **Pemilik Platform > Catatan Perubahan**, `changelog` | bantuan dan catatan rilis tampil di klien |
| **Pemilik Platform > Konfigurasi Integrasi**, **Pemilik Platform > Akun Gateway Platform**, **Pemilik Platform > Pemakaian Integrasi**, **Pemilik Platform > Lisensi**, **Pemilik Platform > Lampiran** | kunci tersamar; bisa dicari dan difilter |
| **Pemilik Platform > Log Galat**, **Pemilik Platform > Log Masuk** | galat dan login tercatat; pindaian bot tidak memenuhi log |
| **Pemilik Platform > Mitra**, **Pemilik Platform > Ringkasan Mitra**, **Pemilik Platform > Laporan Mitra** | mitra rujukan melihat komisinya saja |
| **Dasbor > Platform**, **Dasbor > Langganan**, **Laporan > Pendapatan Langganan**, **Laporan > Umur Faktur Langganan**, **Laporan > Pemakaian AI**, **Dasbor > Ai Usage**, **Dasbor > Penguji AI**, **Dasbor > Presentasi AI** | angka cocok dengan tagihan yang dibuat |
| `getting-started`, `help`, **halaman Masuk**, `public` | bisa dibuka sesuai haknya |

## Bukti akhir
1. Klien Grup Bintang Khatulistiwa dan Warung Bu Sri aktif.
2. Tagihan, potongan ajakan, dan masa percobaan terlihat dari dua sisi.
3. Daftar menu klien tidak memuat satu pun menu penyedia.

Mendalam: , .
