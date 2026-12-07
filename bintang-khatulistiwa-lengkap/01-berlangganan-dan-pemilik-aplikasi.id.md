# Bab 1. Pak Hendra menemukan aplikasi kita

## Cerita
Pak Hendra membaca halaman depan, mencoba gratis, lalu berlangganan. Di sisi lain, kamu sebagai penyedia menyiapkan semuanya.

## Target
- [ ] Orang asing bisa mendaftar sampai punya akun tanpa dibantu.
- [ ] Penyedia bisa mengatur paket, harga, modul, dan melihat siapa kesulitan.
- [ ] Menu penyedia tidak pernah muncul di klien.

## Langkah

### 1. Lihat halaman depan sebagai orang asing
- **Apa ini:** etalase.
- **Kenapa ada:** orang memutuskan mencoba dalam beberapa detik.
- **Kerjakan:** buka tanpa login di ponsel dan laptop. Ganti tema terang dan gelap (**BARU**), ganti bahasa. Kirim satu formulir minat.
- **Harus:** tidak ada teks mentah `content.…`; kartu harga membuka uji coba (**BARU**); minatmu muncul di `core/landing-leads`.

### 2. Atur isi halaman depan (penyedia)
- **Kerjakan:** ubah satu hal di tiap halaman: `core/landing-settings`, `core/landing-banners`, `core/landing-products`, `core/landing-pricing-plans`, `core/landing-testimonials`, `core/landing-clients`, `core/landing-faqs`, `core/landing-team-members`, `core/landing-features`, `core/landing-owner-profile`, `core/landing-seo-pages`, `core/landing-translations`.
- **Harus:** perubahan tampil di halaman depan dalam dua bahasa; hapus satu banner, halaman tidak rusak.

### 3. Atur paket dan harga
- **Apa ini:** apa yang dibeli klien.
- **Kerjakan:** `core/modules`, `core/module-packages`, `core/subscription-plans`, `core/billing-prices`. Buat paket "Lengkap" (semua modul) dan "Mini". Coba harga berdasarkan jumlah karyawan (**BARU**), lalu lihat `core/provider-headcount`.
- **Harus:** modul di luar paket tidak muncul di klien. Chat dan asisten AI hanya untuk paket yang menyebutnya.

### 4. Pak Hendra mendaftar
- **Kerjakan:** dari halaman depan, `subscribe`, lalu pantau di `subscribe/status`. Pakai email milikmu dan kode ajakan (**BARU**, `referral`).
- **Harus:** pendaftaran masuk `core/subscriptions/onboarding`; persetujuannya diproses di antrean (**BARU**) dengan status yang terlihat.

### 5. Setujui dan aktifkan
- **Kerjakan:** `core/providers/onboard-client` atau setujui pendaftaran; periksa `core/providers`, `core/providers/activation`, `core/subscriptions`, `core/branches`.
- **Harus:** klien baru langsung punya data awal sesuai paketnya (**BARU**), termasuk data SDM dan katalog pelanggaran; nama dan logo benar.

### 6. Klien melihat langganannya (**BARU**)
- **Kerjakan:** sebagai Pak Hendra: `subscription`, `settings/subscription`. Tambah satu tagihan, bayar lewat mode uji.
- **Harus:** sisa hari percobaan tampil; tagihan, status, dan potongan ajakan benar.

### 7. Pantau klien baru (**BARU**)
- **Kerjakan:** `core/activation-insights`, `core/trial-monitor`.
- **Harus:** terlihat langkah mana klien berhenti, tanpa menampilkan identitas orang.

### 8. Program ajak klien (**BARU**)
- **Kerjakan:** `core/referral-programs`; pakai kode Pak Hendra untuk mendaftarkan Warung Bu Sri.
- **Harus:** potongan tampil di tagihan; program yang sudah dipakai tidak bisa dihapus.

## Coba salah
| Coba | Harus |
| --- | --- |
| Daftar dengan email yang sama | ditolak tanpa membocorkan data akun |
| Kirim formulir minat 30 kali | dibatasi |
| Sebagai klien, ketik alamat `core/providers` | ditolak |
| Sebagai klien, cari menu Kotak Masuk Dukungan, Setup Cabang, dasbor platform | **tidak ada** (perbaikan baru) |
| Sebagai klien, ubah izin yang terlihat semua klien | ditolak |
| Kode ajakan milik sendiri | ditolak |

## Sapu halaman
| Halaman | Periksa |
| --- | --- |
| `core/app-setup`, `core/languages`, `core/translations`, `core/currencies`, `core/banks`, `core/bank-gateway-codes`, `core/family-relationships` | master bersama: tambah satu, pakai di klien, hapus yang terpakai harus ditolak |
| `core/roles`, `core/permissions`, `core/users` | hanya penyedia |
| `core/chart-of-account-templates`, `core/chart-of-account-type-templates`, `core/taxes-templates`, `core/payment-method-templates`, `core/price-list-templates`, `core/product-category-templates`, `core/product-unit-templates`, `core/order-type-templates`, `core/charge-type-templates`, `core/contact-templates`, `core/employment-type-templates`, `core/attendance-status-templates`, `core/status-templates`, `core/stock-adjustment-reason-templates`, `core/project-label-templates`, `core/approval-workflow-templates` | ubah satu templat, daftarkan klien baru, isinya ikut; klien lama tidak tertimpa |
| `core/branch-menu-templates`, `core/branch-menu-templates/packages` | susunan menu bawaan; susunan buatan klien tidak hilang saat templat diperbarui (**BARU**) |
| `core/page-educations`, `core/changelogs`, `changelog` | bantuan dan catatan rilis tampil di klien |
| `core/integration-configs`, `core/platform-gateway-accounts`, `core/integration-usage`, `core/licenses`, `core/attachment` | kunci tersamar; bisa dicari dan difilter (**BARU**) |
| `core/fail-logs`, `core/login-logs` | galat dan login tercatat; pindaian bot tidak memenuhi log (**BARU**) |
| `core/partners`, `core/partner-overview`, `core/partner-statements` | mitra rujukan melihat komisinya saja |
| `dashboard/core`, `dashboard/subscriptions`, `reports/subscription-revenue`, `reports/subscription-invoice-aging`, `reports/ai-usage`, `dashboard/ai-usage`, `dashboard/ai-tester`, `dashboard/ai-presentation` | angka cocok dengan tagihan yang dibuat |
| `getting-started`, `help`, `auth/login`, `public` | bisa dibuka sesuai haknya |

## Bukti selesai
1. Klien Grup Bintang Khatulistiwa dan Warung Bu Sri aktif.
2. Tagihan, potongan ajakan, dan masa percobaan terlihat dari dua sisi.
3. Daftar menu klien tidak memuat satu pun menu penyedia.

Mendalam: [SA-01](../skenario-profesi/kasus-uji/saas/SA-01-daftar-sampai-aktif.id.md), [SA-02](../skenario-profesi/kasus-uji/saas/SA-02-paket-dan-batas.id.md).
