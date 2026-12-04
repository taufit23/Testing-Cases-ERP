# 01. Pemilik aplikasi (penyedia SaaS)

**Kamu adalah** pemilik aplikasi. Penghasilanmu dari perusahaan yang berlangganan. **Yang dikejar:** klien baru cepat bisa memakai, tagihan masuk, klien tidak kabur, dan tidak ada klien yang melihat hal milikmu atau milik klien lain.

## T1. Etalase dan pendaftaran: orang asing jadi calon klien

- **Apa:** halaman depan publik dan formulir daftar.
- **Kenapa ada:** calon klien menilai produk sebelum bicara denganmu.
- **Akibat dikerjakan:** isi yang kamu ubah tampil ke publik; pendaftaran masuk sebagai antrean onboarding.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `core/landing-settings`, `core/landing-banners`, `core/landing-features`, `core/landing-products` | Ubah judul, satu banner, satu fitur, satu produk | Tampil di halaman depan |
| `core/landing-pricing-plans`, `core/landing-faqs`, `core/landing-testimonials`, `core/landing-clients`, `core/landing-team-members`, `core/landing-owner-profile` | Isi satu data tiap halaman | Bagian terkait tampil; yang dinonaktifkan hilang |
| `core/landing-seo-pages`, `core/landing-translations`, `core/languages` | Buat satu halaman, terjemahkan | Alamat halaman bisa dibuka dalam dua bahasa |
| `index` | Buka tanpa login | Halaman depan memuat semua isian di atas |
| `subscribe` lalu `subscribe/status` | Daftar sebagai "Grup Maju Bersama" | Dapat nomor pengajuan; statusnya bisa dipantau |
| `core/landing-leads` | Kirim formulir kontak dari halaman depan, lalu buka | Pesan tercatat |

## T2. Menyiapkan produk yang dijual: paket, modul, harga

- **Apa:** paket menentukan fitur dan batas (pengguna, cabang, karyawan, kasir).
- **Kenapa:** tanpa paket, tidak ada dasar menagih dan membatasi.
- **Akibat:** klien hanya melihat menu yang termasuk paketnya.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `core/modules`, `core/module-packages` | Periksa modul; buat paket modul "Toko" | Bisa dipilih saat onboarding |
| `core/subscription-plans`, `core/billing-prices` | Buat paket dengan batas 3 pengguna dan harga | Dipakai di `subscribe` dan tagihan |
| `core/branch-menu-templates`, `core/branch-menu-templates/packages` | Atur letak satu menu | Cabang baru memakai susunan itu |
| `core/permissions`, `core/roles` | Periksa daftar izin; buat templat peran | Izin pemilik aplikasi tidak bisa diberikan ke peran klien |

## T3. Menyiapkan bahan awal untuk klien baru (templat)

- **Apa:** contoh bagan akun, pajak, satuan, status, dan lain-lain.
- **Kenapa:** klien baru tidak mulai dari layar kosong.
- **Akibat:** klien bisa menyalin templat; mengubah templat tidak mengubah data klien yang sudah menyalin.

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `core/chart-of-account-type-templates`, `core/chart-of-account-templates`, `core/taxes-templates`, `core/currencies`, `core/banks`, `core/bank-gateway-codes` | Tambah satu contoh tiap halaman | Muncul sebagai pilihan di sisi klien |
| `core/product-category-templates`, `core/product-unit-templates`, `core/price-list-templates`, `core/payment-method-templates`, `core/order-type-templates`, `core/charge-type-templates`, `core/contact-templates`, `core/stock-adjustment-reason-templates` | Tambah satu contoh | Bisa disalin cabang |
| `core/status-templates`, `core/approval-workflow-templates`, `core/employment-type-templates`, `core/attendance-status-templates`, `core/family-relationships`, `core/project-label-templates` | Tambah satu contoh | Bisa dipilih di modul terkait |
| `core/app-setup`, `core/integration-configs`, `core/platform-gateway-accounts` | Periksa setelan global dan akun pembayaranmu | Kunci rahasia tidak ditampilkan utuh |

## T4. Memasukkan klien dan menagihnya

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `core/subscriptions/onboarding` | Setujui pengajuan dari T1 | Perusahaan, cabang, pengguna pertama terbentuk |
| `core/providers/onboard-client` | Buat klien kedua "Pesaing Jaya" secara langsung | Sama, tanpa lewat pengajuan. **Dipakai untuk uji kebocoran** |
| `core/providers`, `core/branches`, `core/users` | Periksa kedua klien | Data terpisah |
| `core/providers/activation` | Nyalakan Live Chat dan Asisten AI untuk satu klien saja | Klien lain tidak mendapatkannya |
| `core/subscriptions`, `core/trial-monitor` | Lihat status percobaan dan tagihan | Sisa hari dan login terakhir benar |
| `settings/subscription`, `subscription` | Login sebagai akun utama klien, pilih paket, bayar | Paket baru berlaku setelah lunas |
| `subscription-locked` | Akhiri percobaan klien uji (bila saklar penguncian nyala) | Klien diarahkan ke halaman terkunci |
| `core/licenses` | Terbitkan lisensi untuk klien yang memakai server sendiri | Tercatat dengan masa dukungan |

## T5. Menjual lewat mitra dan rujukan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `core/partners`, `core/partner-overview`, `core/partner-statements` | Buat mitra, kaitkan klien, buat rekap sebulan | Angka yang harus dibayar mitra cocok dengan paket klien |
| `core/referral-programs`, `referral` | Aktifkan program; ambil kode dari akun klien | Potongan dan komisi tercatat saat rujukan berbayar |

## T6. Memantau kesehatan layanan

| Buka | Lakukan | Harus terjadi |
| --- | --- | --- |
| `dashboard/core`, `dashboard/subscriptions`, `reports/subscription-revenue`, `reports/subscription-invoice-aging`, `reports/ai-usage`, `dashboard/ai-usage` | Bandingkan dengan T4 | Pendapatan berulang dan umur tagihan masuk akal |
| `core/provider-headcount`, `core/integration-usage`, `dashboard/outreach-usage`, `dashboard/notifications` | Periksa batas dan kegagalan | Klien yang mendekati batas terlihat |
| `core/fail-logs`, `core/login-logs`, `core/attachment`, `core/activation-insights` | Cari kegagalan dari pengujian hari ini | Tiap galat bisa ditelusuri |
| `core/changelogs`, `core/page-educations`, `core/translations` | Tulis satu catatan rilis, ubah satu bantuan, satu teks | Klien melihat perubahannya |
| `chat/support-inbox`, `chat/support-inbox/settings`, `dashboard/ai-tester` | Jawab pesan dukungan; jalankan satu skenario AI | Hanya pemilik aplikasi yang bisa membukanya |
| `reports/partnership-settlements`, `core/partner-overview` | Periksa penyelesaian | Angka sesuai perjanjian |

## Coba salah

1. Login sebagai admin klien, ketik langsung alamat `core/providers`, `dashboard/subscriptions`, `chat/support-inbox`. **Harus** ditolak, dan menunya tidak muncul.
2. Dari klien "Pesaing Jaya", buka alamat detail data milik klien pertama. **Harus** ditolak.
3. Tambah pengguna keempat pada paket batas 3. **Harus** ditolak.
4. Hapus pemilik aplikasi terakhir. **Harus** ditolak.

## Lulus kalau

Klien baru bisa login dan bertransaksi, tagihannya tercatat, batas paket berlaku, dan keempat percobaan salah ditolak.

## Belum terlihat di daftar halaman (belum dicek ke kode)

Ukuran klien yang berhenti berlangganan (churn) sebagai laporan tersendiri, dan alur tiket dukungan dengan tenggat jawab.

## Kasus mendalam

Dengan data, angka, dan hasil yang diharapkan:

- [SA-01 Calon klien mendaftar sendiri](kasus-uji/saas/SA-01-daftar-sampai-aktif.id.md)
- [SA-02 Batas paket benar-benar membatasi](kasus-uji/saas/SA-02-paket-dan-batas.id.md)
- [SA-03 Klien telat membayar](kasus-uji/saas/SA-03-tagihan-dan-terkunci.id.md)
- [SA-04 Klien pergi](kasus-uji/saas/SA-04-klien-berhenti.id.md)
- [AM-01 Klien B tidak boleh melihat apa pun milik klien A](kasus-uji/keamanan/AM-01-isolasi-antar-klien.id.md)
