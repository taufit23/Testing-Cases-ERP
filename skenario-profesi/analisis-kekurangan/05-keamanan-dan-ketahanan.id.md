# Keamanan dan ketahanan

| Temuan | Yakin | Dampak | Usulan perbaikan |
| --- | --- | --- | --- |
| Ganti sandi tidak mencabut token lain | Terbaca (`ChangePassword`) | sesi curian tetap hidup | cabut token lain setelah simpan |
| Galat ganti sandi mengembalikan pesan teknis | Terbaca (`getMessage()`) | detail internal bocor | pesan umum, catat di log |
| Sandi staf cukup 8 karakter tanpa syarat; portal 10 dengan huruf dan angka | Terbaca | sandi lemah | samakan, bisa diatur per klien |
| Tidak ada anti-ganda umum | Tidak ditemukan | dokumen dobel | kunci idempotensi |
| Tidak ada penguncian versi | Tidak ditemukan | perubahan hilang | bandingkan waktu ubah saat simpan |
| Perlombaan antar kasir | Catatan pengembangan lama | stok minus | uji KS-06 |
| Pemulihan cadangan | Skrip ada, belum dibaca atau diuji | tidak tahu bisa pulih | uji KT-07 |

**Sudah ada:** pembatasan percobaan login, verifikasi dua langkah, pembatasan jenis unggahan, ekspor Excel aman dari rumus, permintaan hak subjek data, log aktivitas.

Sapuan akses antar klien dikerjakan terpisah; hasilnya tidak diulang di sini.
