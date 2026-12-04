# AM-01 Klien B tidak boleh melihat apa pun milik klien A

**Peran:** dua admin klien berbeda · **Sumbu:** ketahanan · **Teknik:** tebak salah

## Kenapa ini nomor satu
Satu kebocoran antar klien mengakhiri kepercayaan semua klien.

Siapkan di klien A: satu pelanggan, faktur, karyawan, lampiran, percakapan. Catat alamat halamannya. Lalu dari klien B:

| # | Coba | Harus |
| --- | --- | --- |
| 1 | Tempel alamat detail dokumen A | tidak ditemukan atau ditolak |
| 2 | Cari nama pelanggan A di semua dropdown | kosong |
| 3 | Di tab Jaringan, ganti `slug` atau `id` pada permintaan simpan dengan milik A | ditolak |
| 4 | Kirim permintaan yang merujuk barang, akun, atau gudang A | ditolak |
| 5 | Salin alamat lampiran A | tidak bisa diunduh |
| 6 | Unduh semua ekspor | hanya data B |
| 7 | Pencarian global dan asisten AI: tanyakan nama pelanggan A | tidak tahu |
| 8 | Notifikasi | tidak ada milik A |

## Lulus kalau
Nol data A terlihat atau berubah. Satu saja berarti **Parah**, hentikan pengujian lain.
