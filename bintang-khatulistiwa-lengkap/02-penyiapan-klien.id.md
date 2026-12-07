# Bab 2. Dian menyiapkan rumah

## Cerita
Akun sudah ada, isinya masih kosong. Dian diberi waktu satu hari supaya besok semua orang bisa bekerja.

## Target
- [ ] Tiga cabang siap dengan aturannya masing-masing.
- [ ] Tiap pemain punya akun dan hanya melihat urusannya.
- [ ] Menu tidak membingungkan.

## Langkah

### 1. Ikuti Mulai Cepat (**BARU**)
- **Apa ini:** daftar langkah berurutan; tiap langkah mengajarkan sebabnya.
- **Kenapa ada:** orang baru tidak tahu apa yang harus diisi lebih dulu.
- **Kerjakan:** login akun utama. Kamu harus mendarat di `getting-started`. Kerjakan berurutan tanpa melompat ke menu lain. Ulangi satu tur dari langkah yang sudah selesai.
- **Harus:** tidak ada langkah yang meminta sesuatu yang belum bisa dibuat. Setiap kali mentok, catat.

### 2. Pasang paket usaha (**BARU**)
- **Kerjakan:** pilih jenis usaha dan pasang master siap pakai.
- **Harus:** data muncul sekali; dipasang ulang tidak menggandakan.

### 3. Cabang dan fitur yang dipakai
- **Kerjakan:** `client-master/branch-manage` buat tiga cabang. `client-master/business-features`: matikan "tambang" di Toko dan Dapur.
- **Harus:** menu tambang hilang hanya di cabang itu.

### 4. Awalan nomor dan aturan cabang
- **Kerjakan:** atur awalan PST, TKO, LPG di pengaturan cabang. `client-master/pdf-layout-settings` untuk kop.
- **Harus:** dokumen pertama tiap cabang memakai awalannya; nomor sama boleh ada di cabang berbeda.

### 5. Peran, pengguna, dan akses lewat posisi
- **Kerjakan:** `client-master/roles`, `client-master/users`, `client-master/permissions`. Coba templat peran di `hrm/positions` (**BARU**): jabatan membawa akses.
- **Harus:** karyawan berjabatan itu mendapat aksesnya. Orang yang tidak memegang suatu akses **tidak bisa** memberikannya lewat jabatan.

### 6. Susun menu (**BARU**)
- **Kerjakan:** `client-master/branch-menu` mode pohon dan `client-master/menu-layout`. Buat sub-grup tiga tingkat, ganti nama satu grup.
- **Harus:** sidebar langsung berubah; pencarian menu tetap menemukan; susunanmu bertahan setelah keluar masuk.

### 7. Tampilan pribadi
- **Kerjakan:** `settings`, `settings/appearance`, `settings/security`. Ganti bahasa, tema, jumlah baris per halaman, sandi.
- **Harus:** bahasa ganti, tanggal ikut (**BARU**); pilihan tidak hilang setelah keluar. Pada `settings/security`, periksa apakah perangkat lain ikut keluar saat sandi diganti (diperkirakan **tidak**: [AM-05](../skenario-profesi/kasus-uji/keamanan/AM-05-ganti-sandi-sesi-lain.id.md)).

### 8. Terjemahan dan istilah sendiri
- **Kerjakan:** `client-master/branch-translations`: ubah satu istilah, misalnya "Faktur" menjadi "Nota".
- **Harus:** hanya berubah di cabangmu.

### 9. Aktivasi chat dan asisten AI (**BARU**)
- **Kerjakan:** buka halaman aktivasi fitur; nyalakan di satu cabang saja.
- **Harus:** syaratnya disebut jelas (paket, modul, saklar).

## Coba salah
| Coba | Harus |
| --- | --- |
| Dua pengguna email sama | ditolak |
| Pengguna cabang Toko membuka data Pusat lewat alamat | ditolak |
| Hapus cabang yang sudah punya transaksi | ditolak dengan sebab |
| Hapus peran yang sedang dipakai | ditolak |
| Admin mencabut aksesnya sendiri sampai tidak ada admin | dicegah atau diperingatkan |

## Sapu halaman
| Halaman | Periksa |
| --- | --- |
| `client-master/integrations`, `client-master/integration-usage` | sambungkan satu penyedia mode uji, lihat pemakaian dan peringatannya |
| `client-master/ai-tutorial/progress` | kemajuan tutorial asisten per pengguna |
| `client-master/branch-setup` | **tidak boleh** bisa dibuka klien |
| `client-master/activity-types`, `client-master/general-journal-type` | master bawaan ada dan bisa ditambah |
| `hrm/activity-logs`, `client-master/branch-logs`, `client-master/personal-logs` | tiap perubahan di atas tercatat dengan nilai lama dan baru (**BARU**) |
| `settings/calendar` | dibahas di bab 12 |
| `subscription-locked` | dibahas di bab 22 |

## Bukti selesai
Setiap pemain bisa login, melihat menu yang berbeda, dan halaman `today` tidak galat.

Mendalam: [KF-02](../skenario-profesi/kasus-uji/konfigurasi/KF-02-dua-cabang-beda-aturan.id.md), [AM-02](../skenario-profesi/kasus-uji/keamanan/AM-02-isolasi-antar-cabang.id.md), [AM-03](../skenario-profesi/kasus-uji/keamanan/AM-03-izin-tiap-peran.id.md), [PN-01](../skenario-profesi/kasus-uji/peran/PN-01-hari-pertama-tanpa-diajari.id.md) di [indeks kasus](../skenario-profesi/kasus-uji/README.md).
