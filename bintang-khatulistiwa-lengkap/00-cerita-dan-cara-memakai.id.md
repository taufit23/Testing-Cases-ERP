# Grup Bintang Khatulistiwa: satu cerita untuk menguji seluruh ERP

## Ceritanya
Pak Hendra punya usaha yang tumbuh ke mana-mana. Berawal dari toko, lalu punya dapur, pabrik keripik, tim sales keliling, penyewaan alat, jasa proyek, dan konsesi tambang kecil. Selama ini semuanya dicatat di buku dan lembar kerja. Mulai bulan ini semuanya pindah ke satu aplikasi.

Kamu yang mengujinya, dengan **menjadi orang-orang di dalam cerita itu**.

## Perusahaannya

| Cabang | Isinya | Kode awalan dokumen |
| --- | --- | --- |
| Pusat | kantor, gudang utama, pabrik keripik, urusan umum | PST |
| Toko dan Dapur | toko ritel, restoran, kasir | TKO |
| Lapangan | sales keliling, sewa alat, proyek, tambang | LPG |

Klien kedua untuk uji kebocoran: **Warung Bu Sri** (satu cabang, paket paling kecil).

## Pemainnya

| Nama | Jabatan | Muncul di bab |
| --- | --- | --- |
| Kamu sebagai penyedia | pemilik aplikasi | 01, 22 |
| Pak Hendra | pemilik usaha | 02, 20 |
| Dian | admin sistem | 02, 04 |
| Bayu | pengelola data dan gudang | 03, 06 |
| Clara | pembelian | 05 |
| Edo | produksi dan mutu | 07 |
| Farhan | penjualan | 08 |
| Galuh | sales lapangan; Heri supervisornya | 09 |
| Intan | kasir; Jaka kepala toko | 10 |
| Kania | pelayan; Laras koki | 11 |
| Maya | HR; Nadia penggajian; Okta karyawan | 12, 13 |
| Panji | urusan umum | 14 |
| Qonita | manajer proyek | 15 |
| Rama | admin sewa | 16 |
| Sinta | pengawas tambang | 17 |
| Teguh | pengelola kerjasama | 18 |
| Umar | keuangan dan akuntansi; Vikri akuntan luar | 19 |

Buat **satu akun per orang** dengan perannya sendiri. Menguji semuanya dengan akun pemilik tidak membuktikan apa-apa.

## Sebelum mulai

1. Pakai lingkungan uji atau akun klien uji. Jangan data perusahaan sungguhan.
2. Versi terbaru sudah dipasang di server, termasuk migrasinya. Izin sudah disinkronkan (`permission:sync`) dan paket klien sudah diselaraskan (`subscription:sync-access`). Fitur bertanda **BARU** tidak akan muncul tanpa ini.
3. Siapkan dua peramban (atau satu jendela biasa dan satu penyamaran), satu ponsel, dan alamat email milikmu sendiri.
4. Jangan mengirim email, pesan, atau pembayaran ke orang atau penyedia sungguhan. Pakai mode uji.

## Cara membaca

Tiap bab berisi: **Cerita**, **Target**, **Langkah** (apa, kenapa, kerjakan, yang harus terjadi), **Coba salah**, **Sapu halaman** (halaman lain di bidang itu), dan **Bukti selesai**.

- **BARU**: fitur yang ditambahkan belakangan; uji lebih teliti.
- Kode seperti JL-04 menunjuk [kasus uji mendalam](../skenario-profesi/kasus-uji/README.md) dengan angka rinci.
- Menu ditulis seperti di sidebar: **Grup > Menu** (contoh: **Penjualan > Pesanan Penjualan**). Nama persis bisa sedikit beda di tampilan Anda; catat bila ada yang tidak ketemu.
- Saklar yang bawaannya mati disebut di langkahnya. Nyalakan dulu.

## Urutan dan perkiraan waktu

| Hari | Bab |
| --- | --- |
| 1 | 01, 02 |
| 2 | 03, 04 |
| 3 | 05, 06 |
| 4 | 07, 08 |
| 5 | 09 |
| 6 | 10, 11 |
| 7 | 12, 13 |
| 8 | 14, 15, 16 |
| 9 | 17, 18 |
| 10 | 19 |
| 11 | 20, 21 |
| 12 | 22, 23 (bab 24 diisi sepanjang jalan) |

Perkiraan itu untuk satu orang yang belum hafal aplikasinya; sesuaikan.

## Lembar temuan

| Bab dan langkah | Akun | Halaman | Yang diharapkan | Yang terjadi | Berat |
| --- | --- | --- | --- | --- | --- |
| | | | | | |

**Parah:** uang salah, data bocor atau hilang. **Sedang:** alur macet, ada jalan memutar. **Ringan:** teks dan tampilan. **Mentok** (tidak tahu harus apa) juga temuan.

## Batas dokumen ini
Langkah disusun dari manual, teks bantuan, riwayat perubahan, dan daftar halaman. **Belum dijalankan.** Kalau layar berbeda dari tulisan, catat: bisa aplikasinya yang salah, bisa dokumennya.
