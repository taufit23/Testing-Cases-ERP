# Bab 1. Pak Hendra menemukan aplikasi kita

Pemain: kamu sebagai penyedia (akun pemilik platform) dan Pak Hendra (calon klien, email **hendra@mail.com**).

## Target
- Orang asing bisa mendaftar sampai punya akun tanpa dibantu.
- Penyedia bisa mengatur paket dan harga, lalu melihat siapa yang kesulitan.
- Menu penyedia tidak pernah muncul di klien.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | Halaman depan (belum login) | Buka di ponsel dan laptop. Ganti tema terang/gelap, ganti bahasa Indonesia/Inggris. Isi formulir minat: Nama **Hendra Wijaya**, Email **hendra@mail.com**, Telepon **081234567890**, Pesan **Ingin coba untuk usaha toko dan pabrik**. Kirim. | Tidak ada teks mentah seperti `content.…`; kartu harga membuka uji coba. Di **Pemilik Platform > Prospek Landing** muncul prospek Hendra Wijaya. |
| 2 | **Pemilik Platform > Banner Landing** | Tambah banner: Judul **Promo Uji Coba 30 Hari**, Teks **Gratis 30 hari, tanpa kartu kredit**. Simpan, cek halaman depan, lalu hapus banner itu. | Banner tampil di halaman depan dalam dua bahasa; setelah dihapus halaman depan tidak rusak. |
| 3 | **Pemilik Platform > FAQ Landing** | Tambah satu pertanyaan: **Apakah data saya aman?** Jawaban **Data tiap perusahaan terpisah dan dienkripsi.** Pertanyaan ditampilkan di halaman depan bagian FAQ, status aktif, urutan **1**. | Tampil di halaman depan bagian FAQ. |
| 4 | **Pemilik Platform > Paket Modul** | Buat paket **Lengkap**: centang semua modul. Buat paket **Mini**: hanya Penjualan, Persediaan, Akunting. Isi Nama paket, Kode (**LENGKAP** / **MINI**), harga bulanan **500.000** (Lengkap) dan **150.000** (Mini), masa langganan **1 bulan**, status aktif. | Dua paket tersimpan. |
| 5 | **Pemilik Platform > Paket Langganan** | Buat paket **Lengkap**: harga **1.500.000** per bulan, masa percobaan **30** hari, fitur Chat dan Asisten AI **dicentang**. Buat paket **Mini**: harga **300.000** per bulan, masa percobaan **14** hari, Chat dan Asisten AI **tidak dicentang**. | Modul di luar paket tidak muncul di klien. Chat dan asisten AI hanya untuk paket yang mencentangnya. |
| 6 | **Pemilik Platform > Harga Tagihan** | Tambah harga per jumlah karyawan: 1–10 karyawan **100.000**, 11–50 karyawan **250.000**. Lihat hasilnya di **Pemilik Platform > Jumlah Karyawan Klien**. | Tagihan mengikuti jumlah karyawan klien. |
| 7 | Halaman depan > Daftar | Daftar: Nama perusahaan **Grup Bintang Khatulistiwa**, Nama **Hendra Wijaya**, Email **hendra@mail.com**, Kata sandi **Bintang#2026**, Paket **Lengkap**, Kode ajakan **kosong** (dipakai di langkah 11). Lalu buka halaman Status Langganan. | Pendaftaran masuk **Pemilik Platform > Onboarding Langganan** dengan status terlihat. |
| 8 | **Pemilik Platform > Onboarding Langganan** | Pilih pendaftaran Hendra, klik **Setujui**. Tunggu status selesai, lalu buka **Pemilik Platform > Perusahaan Klien**, **Aktivasi Klien**, **Langganan**, **Cabang**. | Perusahaan, langganan, dan satu cabang bernama **Pusat** terbentuk; klien langsung punya data awal (bagan akun, pajak, satuan, katalog pelanggaran SDM). |
| 9 | Login sebagai Pak Hendra > **Pengaturan > Langganan** | Login **hendra@mail.com** / **Bintang#2026**. Buka Pengaturan > Langganan, tambah satu tagihan, bayar lewat mode uji. Setelah bayar, status langganan berubah **Aktif** dan tanggal berakhir bergeser **1 bulan**. | Sisa hari percobaan tampil; tagihan, status, dan potongan benar. |
| 10 | **Pemilik Platform > Wawasan Aktivasi** dan **Pemantau Percobaan** | Buka keduanya sebagai penyedia. Di Wawasan Aktivasi cari klien **Bintang Khatulistiwa**: lihat persen langkah Mulai Cepat selesai dan langkah terakhir yang dikerjakan. Di Pemantau Percobaan filter status **Percobaan**: lihat sisa hari percobaan. Tidak ada isian; hasilnya angka harus sesuai dengan yang kamu kerjakan di bab 2. | Terlihat langkah Mulai Cepat mana klien berhenti, tanpa identitas orang. |
| 11 | **Pemilik Platform > Program Ajak Klien** | Buat program: Nama **Ajak Teman**, Potongan **10%**. Salin kode milik Pak Hendra. Daftarkan klien kedua: Perusahaan **Warung Bu Sri**, Nama **Bu Sri**, Email **busri@mail.com**, Sandi **Warung#2026**, Paket **Mini**, Kode ajakan = kode Pak Hendra. Setujui seperti langkah 8. | Potongan 10% tampil di tagihan Bu Sri; program yang sudah dipakai tidak bisa dihapus. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Daftar lagi dengan email **hendra@mail.com** | Ditolak tanpa membocorkan data akun |
| Kirim formulir minat 30 kali berturut-turut | Dibatasi |
| Login Pak Hendra, ketik alamat halaman Perusahaan Klien di peramban | Ditolak |
| Login Pak Hendra, cari menu Setup Cabang, Kotak Masuk Dukungan, dasbor platform | Tidak ada di sidebar |
| Pak Hendra daftar memakai kodenya sendiri sebagai kode ajakan | Ditolak |

## Periksa halaman penyedia (cukup dibuka; tiap satu harus tampil tanpa galat)
**Pemilik Platform > Setup Aplikasi, Bahasa, Terjemahan, Mata Uang, Bank, Kode Gateway Bank, Hubungan Keluarga** (tambah satu data, pakai di klien, menghapus yang terpakai harus ditolak); **Peran, Hak Akses, Pengguna Platform** (hanya penyedia); **Templat Bagan Akun, Jenis Akun, Pajak, Metode Bayar, Daftar Harga, Kategori Produk, Satuan Produk, Jenis Pesanan, Jenis Biaya, Kontak, Jenis Pekerjaan, Status Absen, Status, Alasan Penyesuaian Stok, Label Proyek, Alur Persetujuan** (ubah satu templat, daftarkan klien baru: isinya ikut, klien lama tidak tertimpa); **Templat Menu Cabang, Paket Templat Menu**; **Bantuan Halaman, Catatan Perubahan**; **Konfigurasi Integrasi, Akun Gateway Platform, Pemakaian Integrasi, Lisensi, Lampiran**; **Log Galat, Log Masuk**; **Mitra, Ringkasan Mitra, Laporan Mitra**; **Dasbor > Platform, Dasbor > Langganan, Laporan > Pendapatan Langganan, Laporan > Umur Faktur Langganan, Laporan > Pemakaian AI, Dasbor > Penguji AI, Dasbor > Presentasi AI** (angka cocok dengan tagihan yang kamu buat).

## Bukti akhir
1. Grup Bintang Khatulistiwa dan Warung Bu Sri aktif.
2. Tagihan, potongan ajakan, dan masa percobaan terlihat dari sisi penyedia dan klien.
3. Sidebar klien tidak memuat satu pun menu **Pemilik Platform**.
