# Bab 21. Cara orang berbicara dan dibantu

Akun: Jaka (kepala toko, **jaka@bintang.test**), Clara (pembelian), Maya (SDM), Dian (admin), dan kamu sebagai penyedia. Sandi **Bintang#2026**. Prasyarat: paket klien punya fitur **Live Chat**, modul **Obrolan** aktif, dan **Obrolan > Pengaturan** dinyalakan di cabang (bab 2 langkah 13); setelah deploy, penyedia menjalankan penyelarasan paket.

## Target
- Chat tidak membocorkan dokumen.
- Asisten tidak melampaui izin.
- Bantuan benar-benar membantu.

## Langkah

| # | Menu | Isi / lakukan | Hasil yang diharapkan |
| --- | --- | --- | --- |
| 1 | **Obrolan > Pengaturan**, **Aturan Akses**, **Obrolan** (Jaka dan Clara) | Jaka membuka percakapan ke **Clara**; kirim pesan teks **Halo Clara**, satu berkas PDF kecil, satu pesan suara, lalu **kartu pesanan penjualan** (nomor SO dari bab 8). Clara **tidak punya izin penjualan**. Cari kata **Halo** di pencarian. Buat grup **Tim Toko** (Jaka, Clara, Intan). Jaka memilih **hapus** pesan kartu. | Clara hanya melihat **nomor dan judul**; isi kartu terkunci. Hapus oleh Jaka hanya menyembunyikan di tampilannya; Clara tetap melihat (kebijakan bawaan). |
| 2 | **Obrolan > Audit** (Dian) | Buka halaman Audit. Nyalakan akses darurat. Saklar **Akses darurat dua orang**: nyala; Dian meminta, Jaka sebagai orang kedua menyetujui; alasan wajib diisi **Investigasi uji**. Hasil: akses terbuka sementara dan tercatat di audit. | Mati bawaan; saat dinyalakan butuh **dua orang berbeda** dan tercatat di log. |
| 3 | Klien: **Hubungi pemilik aplikasi** (Dian); Penyedia: **Obrolan > Kotak Masuk Bantuan**, **Pengaturan** | Dian kirim pesan **Mohon bantuan pengaturan pajak**. Sebagai penyedia buka Kotak Masuk Bantuan dan balas. Sebagai Dian ketik alamat Kotak Masuk Bantuan penyedia di peramban. | Pesan muncul di Kotak Masuk Bantuan penyedia; klien yang membuka alamat itu **ditolak**. |
| 4 | **Asisten AI** (Maya) | Tanya **Berapa karyawan aktif?** (jawab = jumlah karyawan aktif di layar SDM). Minta **Buatkan tugas "Siapkan laporan gaji"** (harus meminta konfirmasi). Tanya **Berapa gaji Nadia?** Buka asisten sebagai jendela mengambang dan terpisah. | Angka sama dengan layar; pembuatan butuh **konfirmasi** sebelum mengubah data; gaji **ditolak** tanpa izin. Izin dari penyedia, saklar dari admin klien. |
| 5 | **Bantuan**, tur halaman, manual | Cari **saldo awal**, buka diagram, perbesar, baca dengan suara. Jalankan tur di **lima halaman berbeda** (mis. Kontak, Produk, Pesanan Penjualan, Faktur Pembelian, Mulai Cepat). Jalankan tur **Mulai Cepat > Pemandu Persiapan**. | Hasil mengarah ke bab Pemandu Persiapan; tur berjalan sesuai layar. |
| 6 | Ponsel (peramban) | Pasang sebagai aplikasi (PWA) dari menu peramban. Di ponsel: **absen dengan foto bercap lokasi**, buka kunjungan, setujui satu persetujuan, buka slip gaji. Coba unggah foto **> 10 MB**. | Foto dan lokasi tersimpan; unggah di atas batas ditolak. (Aplikasi ponsel terpisah dijeda.) |
| 7 | Pesan galat | Picu 20 penolakan di menu mana pun (mis. setujui pesanan sendiri, hapus faktur terbit, void tanpa otorisasi, ubah periode terkunci). | Tiap pesan menyebut **sebab dan jalan keluar**; tombol perbaikan muncul pada pesan validasi; tidak ada jejak teknis ke pengguna. |

## Coba salah
| Isi | Hasil yang diharapkan |
| --- | --- |
| Bukan peserta membuka percakapan lewat alamat | Ditolak |
| Lampiran melebihi batas (50 MB) | Ditolak |
| Minta asisten menampilkan gaji tanpa izin | Ditolak |
| Isi penyimpanan peramban sampai penuh lalu login | Tetap bisa masuk |

## Bukti akhir
Satu pertanyaan kerja selesai tanpa keluar dari aplikasi.
