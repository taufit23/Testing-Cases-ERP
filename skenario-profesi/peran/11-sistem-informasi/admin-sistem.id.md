# Admin sistem klien

> Seperti pemegang kunci gedung: memberi kunci, dan wajib menariknya.

**Bagian tubuh:** Saraf: kalau putus, organ sehat pun tidak bergerak.

## Siapa lu
Mengatur pengguna, peran, konfigurasi.

**Yang menilai lu:** Semua pengguna.

**Serah terima:** Menerima permintaan akses; menyerahkan akun.

**Irama kerja:** Harian: akses. Bulanan: tinjau.

## Peta target

| No | Target | Kenapa penting | Aplikasi | Buka | Kasus uji |
| --- | --- | --- | --- | --- | --- |
| 1 | Akses sesuai pekerjaan | terlalu luas berbahaya, terlalu sempit macet | Ada | `client-master/users`<br>`client-master/roles` | [AM-03](../../kasus-uji/keamanan/AM-03-izin-tiap-peran.id.md) |
| 2 | Akses dicabut tuntas saat keluar | lubang utama | Sebagian | `client-master/users` | [HR-07](../../kasus-uji/hr/HR-07-keluar-kerja.id.md) [AM-05](../../kasus-uji/keamanan/AM-05-ganti-sandi-sesi-lain.id.md) |
| 3 | Konfigurasi cabang benar | menentukan perilaku aplikasi | Ada | `client-master/business-features`<br>`client-master/inventory` | [KF-01](../../kasus-uji/konfigurasi/KF-01-saklar-mengubah-perilaku.id.md) |
| 4 | Menu sesuai peran | tidak membingungkan | Ada | `client-master/branch-menu`<br>`client-master/menu-layout` | [PN-01](../../kasus-uji/peran/PN-01-hari-pertama-tanpa-diajari.id.md) |

## Godaan dan risiko
Memakai akun orang lain untuk "membantu". Coba lakukan, lalu lihat apakah aplikasi mencegah atau setidaknya meninggalkan jejak.

## Lulus kalau
Tiap pengguna aktif punya alasan.

## Catatan hasil

| Target no | Hasil (lulus/gagal/mentok) | Yang terjadi |
| --- | --- | --- |
| | | |
