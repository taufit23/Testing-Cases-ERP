# Bab 21. Cara orang berbicara dan dibantu

## Cerita
Joko bertanya ke Citra soal satu pesanan lewat aplikasi. Mira bertanya ke asisten. Dewi butuh bantuan penyedia.

## Target
- [ ] Chat tidak membocorkan dokumen.
- [ ] Asisten tidak melampaui izin.
- [ ] Bantuan benar-benar membantu.

## Langkah

### 1. Chat karyawan (**BARU**)
- **Kerjakan:** `chat/configs`, `chat/access-rules`, `chat`; percakapan, grup, berkas, pesan suara, pencarian, kartu data ERP.
- **Harus:** penerima tanpa izin tidak bisa membuka isi kartu; "hapus" hanya menyembunyikan menurut kebijakan bawaan. [KL-01](../skenario-profesi/kasus-uji/kolaborasi/KL-01-chat-karyawan.id.md)

### 2. Akses darurat
- **Kerjakan:** `chat/audit` (mati bawaan).
- **Harus:** butuh dua orang dan tercatat.

### 3. Dukungan ke penyedia (**BARU**)
- **Kerjakan:** dari klien "Hubungi pemilik aplikasi"; dari penyedia `chat/support-inbox`, `chat/support-inbox/settings`.
- **Harus:** klien tidak bisa membuka kotak masuk penyedia.

### 4. Asisten AI
- **Kerjakan:** tanya angka, minta dibuatkan dokumen, minta ia mengisi layar; jendela mengambang dan terpisah (**BARU**).
- **Harus:** izin dari penyedia, saklar dari admin klien; konfirmasi sebelum mengubah data; pekerjaan tidak berhenti di tengah. [AM-12](../skenario-profesi/kasus-uji/keamanan/AM-12-asisten-ai.id.md)

### 5. Bantuan, tur, manual, suara
- **Kerjakan:** `help`: cari, lihat diagram, perbesar, baca dengan suara. Jalankan tur di lima halaman berbeda.

### 6. Ponsel
- **Kerjakan:** pasang sebagai aplikasi dari peramban (**BARU**); absen, kunjungan, persetujuan, slip. Aplikasi ponsel terpisah bila dipakai: masuk, menu, persetujuan, kanvasing (pengembangannya sedang dijeda). [PN-03](../skenario-profesi/kasus-uji/peran/PN-03-layar-kecil.id.md)

### 7. Pesan galat
- **Kerjakan:** picu 20 penolakan. [PN-02](../skenario-profesi/kasus-uji/peran/PN-02-pesan-galat-membantu.id.md)
- **Harus:** menyebut sebab dan jalan keluar; tombol perbaikan juga muncul pada pesan validasi (**BARU**); galat teknis tidak tampil ke pengguna (**BARU**).

## Coba salah
| Coba | Harus |
| --- | --- |
| Bukan peserta membuka percakapan lewat alamat | ditolak |
| Lampiran melebihi batas | ditolak |
| Minta asisten menampilkan gaji tanpa izin | ditolak |
| Penyimpanan peramban penuh lalu login | tetap bisa masuk (**BARU**) |

## Bukti selesai
Satu pertanyaan kerja selesai tanpa keluar dari aplikasi.
