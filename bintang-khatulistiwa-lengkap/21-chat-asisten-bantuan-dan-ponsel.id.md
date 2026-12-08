# Bab 21. Cara orang berbicara dan dibantu

## Target
- Chat tidak membocorkan dokumen.
- Asisten tidak melampaui izin.
- Bantuan benar-benar membantu.

## Langkah

| # | Menu dan isian | Hasil yang diharapkan |
| --- | --- | --- |

| 1 | **Chat karyawan**<br>**Obrolan > Pengaturan**, **Obrolan > Aturan Akses**, `chat`; percakapan, grup, berkas, pesan suara, pencarian, kartu data ERP. | penerima tanpa izin tidak bisa membuka isi kartu; "hapus" hanya menyembunyikan menurut kebijakan bawaan. |
| 2 | **Akses darurat**<br>**Obrolan > Audit** (mati bawaan). | butuh dua orang dan tercatat. |
| 3 | **Dukungan ke penyedia**<br>dari klien "Hubungi pemilik aplikasi"; dari penyedia **Obrolan > Kotak Masuk Bantuan**, **Obrolan > Kotak Masuk Bantuan > Pengaturan**. | klien tidak bisa membuka kotak masuk penyedia. |
| 4 | **Asisten AI**<br>tanya angka, minta dibuatkan dokumen, minta ia mengisi layar; jendela mengambang dan terpisah. | izin dari penyedia, saklar dari admin klien; konfirmasi sebelum mengubah data; pekerjaan tidak berhenti di tengah. |
| 5 | **Bantuan, tur, manual, suara**<br>`help`: cari, lihat diagram, perbesar, baca dengan suara. Jalankan tur di lima halaman berbeda. | - |
| 6 | **Ponsel**<br>pasang sebagai aplikasi dari peramban; absen, kunjungan, persetujuan, slip. Aplikasi ponsel terpisah bila dipakai: masuk, menu, persetujuan, kanvasing (pengembangannya sedang dijeda). | - |
| 7 | **Pesan galat**<br>picu 20 penolakan. | menyebut sebab dan jalan keluar; tombol perbaikan juga muncul pada pesan validasi; galat teknis tidak tampil ke pengguna. |

## Coba salah
| Isian | Hasil yang diharapkan |
| --- | --- |
| Bukan peserta membuka percakapan lewat alamat | ditolak |
| Lampiran melebihi batas | ditolak |
| Minta asisten menampilkan gaji tanpa izin | ditolak |
| Penyimpanan peramban penuh lalu login | tetap bisa masuk |

## Bukti akhir
Satu pertanyaan kerja selesai tanpa keluar dari aplikasi.

## Rincian isian dan hasil (dipakai saat menguji)
Prasyarat: paket klien punya fitur `live_chat`, modul chat aktif, dan **Obrolan > Pengaturan** dinyalakan (jalankan `subscription:sync-access` setelah deploy).

| Langkah | Isian | Hasil yang harus terlihat |
| --- | --- | --- |
| 1 Chat | Jaka membuka percakapan ke Clara; kirim kartu pesanan penjualan (nomor SO bab 8). Clara tidak punya izin penjualan | Clara hanya melihat nomor dan judul, isi kartu terkunci; Jaka "hapus pesan": hilang hanya di tampilannya, Clara tetap melihat |
| 2 Darurat | **Obrolan > Audit** | Mati bawaan; saat dinyalakan butuh dua orang berbeda dan tercatat di log |
| 3 Dukungan | Dian kirim pesan ke pemilik aplikasi | Muncul di **Obrolan > Kotak Masuk Bantuan** penyedia; klien membuka alamat itu: ditolak |
| 4 Asisten | Maya tanya "berapa karyawan aktif" (jawab = jumlah karyawan bab 13); minta "buat tugas"; Maya tanya "gaji Nadia" | Angka sama dengan layar; pembuatan butuh konfirmasi; gaji ditolak tanpa izin |
| 5 Bantuan | Cari "saldo awal" di `help` | Muncul bab Pemandu Persiapan saldo awal; tur **Mulai Cepat > Pemandu Persiapan** berjalan dan sesuai layar |
| 6 Ponsel | Pasang sebagai aplikasi (PWA); absen foto bercap lokasi | Foto dan lokasi tersimpan; unggah di atas batas ditolak |
| 7 Galat | 20 penolakan (lihat bab 22) | Tiap pesan: sebab + langkah; tidak ada jejak teknis |
