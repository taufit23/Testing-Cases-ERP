# 02. Admin sistem di perusahaan klien

**Kamu adalah** orang yang ditunjuk perusahaan untuk menyiapkan aplikasi. **Yang dikejar:** setiap orang bisa masuk, hanya melihat yang berhak, dan pengaturan awal lengkap sehingga profesi lain tidak mentok.

Berkas ini dikerjakan **paling awal** setelah klien dibuat. Hampir semua profesi lain bergantung padanya.

## T1. Tahu harus mulai dari mana

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `auth/login` | Login akun utama; coba kata sandi salah | Salah ditolak dengan pesan jelas |
| `getting-started`, `today`, `help` | Baca urutan yang disarankan | Langkah yang belum beres ditandai |
| `client-master/business-features` | Jawab fitur yang dipakai: matikan "konsinyasi" | Menu konsinyasi hilang |
| `dashboard`, `changelog` | Buka | Tampil sesuai hak akses |

## T2. Cabang dan susunan perusahaan

- **Apa:** cabang adalah batas data. Hampir semua catatan menempel ke satu cabang.
- **Kenapa:** stok, kas, dan laporan toko tidak boleh tercampur dengan pusat.
- **Akibat:** berpindah cabang mengganti semua data yang terlihat.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/branch-manage` | Buat cabang "Pusat" dan "Toko Maju" | Bisa dipilih di pemilih cabang |
| `client-master/business-units` | Buat unit Toko, Dapur, Pabrik | Bisa dipakai untuk laba per unit |
| `client-master/branch-setup` | Atur awalan nomor dokumen dan saklar fitur | Dokumen baru memakai awalan itu |
| `client-master/currencies`, `client-master/exchange-rates` | Tambah USD dan kursnya | Bisa dipilih di dokumen |

## T3. Orang dan hak akses

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/roles`, `client-master/permissions` | Buat peran Kasir, Gudang, Akuntan | Tiap peran punya daftar izin berbeda |
| `client-master/users` | Buat satu pengguna per profesi di folder ini | Bisa login |
| `client-master/menu-layout`, `client-master/branch-menu` | Ubah urutan dan nama satu menu | Sidebar berubah untuk cabang itu saja |
| `client-master/branch-translations` | Ganti satu istilah | Hanya cabang ini yang berubah |

## T4. Aturan kerja: status dan persetujuan

- **Apa:** siapa harus menyetujui apa, dan di atas nilai berapa.
- **Kenapa:** satu orang tidak boleh membeli dan mengesahkan sendiri.
- **Akibat:** dokumen yang butuh persetujuan berhenti sampai diputuskan.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/statuses` | Periksa status tiap dokumen | Tidak ada modul tanpa status |
| `client-master/approval-workflow-configs`, `client-master/approval-workflow-configs/edit-bulk` | Wajibkan persetujuan pesanan pembelian | Pesanan baru menunggu |
| `client-master/approval-amount-thresholds` | Di atas Rp10 juta butuh dua tingkat | Pesanan besar melewati dua penyetuju |
| `approvals/approval-requests` | Login sebagai penyetuju, setujui satu, tolak satu | Penolakan wajib bercatatan |
| `reports/approval-turnaround` | Buka | Lama persetujuan tercatat |

## T5. Tampilan dokumen, koneksi luar, dan portal

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/pdf-layout-settings`, `client-master/legal-document-types` | Pasang kop; buat jenis dokumen legal | Ekspor memakai kop |
| `client-master/integrations`, `client-master/integration-usage`, `client-master/payment-routes` | Isi kredensial uji; atur urutan penyedia bayar | Kegagalan tercatat di pemakaian |
| `client-master/portal-settings`, `client-master/portal-accounts`, `client-master/portal-requests` | Nyalakan portal, undang satu pelanggan | Lihat berkas 20 |
| `chat/configs`, `chat/access-rules`, `chat` | Nyalakan chat, batasi siapa menghubungi siapa | Yang dibatasi tidak bisa memulai percakapan |
| `chat/audit` | Minta akses penyelidikan | Butuh orang kedua |
| `client-master/ai-tutorial/progress`, `dashboard/ai-presentation` | Ikuti satu tutorial AI | Kemajuan tercatat |

## T6. Pertanggungjawaban

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `client-master/branch-logs`, `client-master/personal-logs` | Cari perubahan yang tadi kamu buat | Tercatat siapa dan kapan |
| `client-master/data-subject-requests` | Catat permintaan data pribadi seorang karyawan | Bisa ditindaklanjuti sampai selesai |
| `settings`, `settings/appearance`, `settings/security`, `settings/calendar` | Ganti bahasa, kata sandi, PIN, nyalakan verifikasi dua langkah | Login berikutnya meminta kode |

## Coba salah

1. Login sebagai Kasir, ketik alamat `client-master/users`. **Harus** ditolak.
2. Buat alur persetujuan kedua untuk modul yang sama. **Harus** ditolak.
3. Hapus cabang yang sedang aktif. **Harus** ditolak.
4. Hapus akunmu sendiri. **Harus** ditolak.
5. Buat menu empat tingkat. **Harus** ditolak.

## Lulus kalau

Setiap profesi di folder ini punya akun yang bisa login, melihat menunya sendiri, dan tidak melihat milik profesi lain.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Daftar tunggal "siapa punya izin apa" untuk diperiksa berkala.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [KF-01 Setiap saklar harus berpengaruh](kasus-uji/konfigurasi/KF-01-saklar-mengubah-perilaku.id.md)
- [KF-02 Pusat ketat, Toko longgar](kasus-uji/konfigurasi/KF-02-dua-cabang-beda-aturan.id.md)
- [KF-03 Aturan berubah saat dokumen berjalan](kasus-uji/konfigurasi/KF-03-ubah-aturan-di-tengah.id.md)
- [AM-02 Cabang dalam satu klien](kasus-uji/keamanan/AM-02-isolasi-antar-cabang.id.md)
- [AM-03 Tombol disembunyikan belum tentu terkunci](kasus-uji/keamanan/AM-03-izin-tiap-peran.id.md)
- [KT-08 Menghapus yang masih dipakai](kasus-uji/ketahanan/KT-08-hapus-master-terpakai.id.md)
- [PN-02 Pesan penolakan menjawab "lalu saya harus apa?"](kasus-uji/peran/PN-02-pesan-galat-membantu.id.md)
