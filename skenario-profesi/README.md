# Uji bisnis per profesi

Kamu menguji dengan **menjadi orangnya**: punya target kerja, tahu kenapa tiap langkah ada, dan tahu apa akibatnya.

## Mulai dari sini

| Mau apa | Buka |
| --- | --- |
| Menjadi salah satu peran di perusahaan (target, kenapa, yang belum didukung) | [Semua peran](peran/README.md) |
| Menguji mendalam dengan data dan angka | [Indeks kasus uji](kasus-uji/README.md) |
| Tahu kekurangan ERP kita | [Analisis kekurangan](analisis-kekurangan/00-ringkasan.id.md) |
| Ingat patokan ERP ideal | [Prinsip ERP ideal](../PRINSIP-ERP-IDEAL.id.md) |
| Mengenal pekerjaan tiap profesi | tabel urutan di bawah |

Kalau waktumu sempit: AM-01, AM-05, SK-10, KT-01, KS-06, AK-10.

## Cerita bersama

Semua berkas memakai satu perusahaan: **Grup Maju Bersama**, dengan cabang Pusat dan Toko Maju. Usahanya toko, dapur (restoran), pabrik keripik, ditambah sewa alat, proyek, dan tambang untuk menguji modulnya. Data yang dibuat satu profesi dipakai profesi berikutnya.

## Urutan mengerjakan

| Urut | Berkas | Menunggu |
| --- | --- | --- |
| 1 | [01 Pemilik aplikasi](01-pemilik-aplikasi-saas.id.md) | - |
| 2 | [02 Admin sistem](02-admin-sistem-klien.id.md) | 01 |
| 3 | [03 Gudang dan data barang](03-gudang-dan-data-barang.id.md) | 02 |
| 4 | [10 Akuntansi](10-akuntansi-pajak-dan-auditor.id.md) bagian T1 saja | 02 |
| 5 | [04 Pembelian](04-pembelian.id.md) | 03 |
| 6 | [05 Kasir dan kepala toko](05-kasir-dan-kepala-toko.id.md) | 03 |
| 7 | [06 Restoran](06-restoran.id.md) | 05 |
| 8 | [07 Penjualan](07-penjualan.id.md) | 03 |
| 9 | [11 HRD](11-hrd.id.md) | 02 |
| 10 | [08 Sales lapangan dan pemasaran](08-sales-lapangan-dan-pemasaran.id.md) | 07, 11 |
| 11 | [12 Penggajian dan karyawan](12-penggajian-dan-karyawan.id.md) | 11 |
| 12 | [13 Urusan umum](13-urusan-umum.id.md) | 11 |
| 13 | [14 Produksi dan mutu](14-produksi-dan-mutu.id.md) | 04 |
| 14 | [15 Tambang](15-tambang.id.md), [16 Sewa](16-sewa.id.md), [17 Proyek](17-manajer-proyek-dan-tim.id.md), [18 Kerjasama](18-pengelola-kerjasama.id.md) | 02 |
| 15 | [09 Keuangan](09-keuangan.id.md) | ada transaksi |
| 16 | [10 Akuntansi](10-akuntansi-pajak-dan-auditor.id.md) sisanya | 09 |
| 17 | [19 Pemilik usaha](19-pemilik-usaha.id.md), [20 Pihak luar](20-pihak-luar.id.md) | semua |

## Dua cara membaca kerangka ini

- **Per proses bisnis** (serah terima antar orang): [30 Proses ujung ke ujung](30-proses-bisnis-ujung-ke-ujung.id.md)
- **Urutan fase, 19 aktor, dan cara menilai**: [31 Fase pengujian](31-fase-pengujian-dan-aktor.id.md)

## Cara membaca satu target

- Baris **Apa / Kenapa / Akibat** muncul di target yang konsepnya perlu dipahami dulu.
- Tabel **Buka / Lakukan / Harus terjadi**: kolom Buka adalah alamat halaman (ketik setelah alamat aplikasi).
- **Coba salah**: aplikasi yang baik menolak dengan alasan yang jelas.
- **Lulus kalau**: satu bukti bahwa target tercapai.

## Mencatat hasil

Salin tabel ini ke catatanmu:

| Berkas | Target | Hasil (lulus/gagal/mentok) | Halaman | Yang terjadi |
| --- | --- | --- | --- | --- |

"Mentok" berarti kamu tidak tahu harus berbuat apa. Itu juga temuan.

## Batas yang perlu kamu tahu

- Langkah disusun dari teks bantuan halaman dan bab "aturan dan penolakan" di manual. **Belum dijalankan satu per satu.** Kalau aplikasi berbeda dari tulisan, catat: bisa aplikasinya yang salah, bisa tulisannya.
- Bagian "Belum terlihat di daftar halaman" adalah dugaan dari daftar halaman, belum dicek ke kode.
- Sebagian fitur mati secara bawaan. Nyalakan di Pengaturan Cabang atau konfigurasi modulnya.
- Jangan menguji dengan data perusahaan asli. Jangan mengirim email atau pesan ke orang sungguhan.

## Lampiran

- [Peta profesi dan hasil riset](00-peta-profesi.id.md)
- [Rangkuman studi kasus lama](90-rangkuman-studi-kasus.id.md)
- [Cakupan halaman](99-cakupan-halaman.id.md): dibuat otomatis oleh `python periksa-cakupan.py <folder app/pages>`
