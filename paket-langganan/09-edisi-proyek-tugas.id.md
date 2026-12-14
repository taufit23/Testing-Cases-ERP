# Kasus uji paket Proyek & Tugas

Paket langganan `paket-edisi-proyek-tugas` (sumber fitur: SubscriptionPlanSeeder). Batas: 25 pengguna, 1 cabang, 50 karyawan.

Siapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.

Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.

## 0. Perjalanan klien baru

Kolom **Otomatis**: "lulus" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. "belum" berarti belum pernah dijalankan.

| No | Langkah | Harapan | Otomatis | Hasil |
| --- | --- | --- | --- | --- |
| P9-001 | Daftar lewat halaman harga, pilih paket ini | Muncul halaman status pendaftaran | lulus | |
| P9-002 | Owner menyetujui di Onboarding Klien | Perusahaan, cabang, akun utama, dan data awal terbentuk | lulus | |
| P9-003 | Masuk dengan akun baru, buka Mulai Cepat | Tidak ada langkah wajib yang halamannya terkunci | belum | |
| P9-004 | Buat proyek dan tugas pertama | Keduanya tersimpan | lulus | |
| P9-005 | Buat departemen, jabatan, karyawan | Ketiganya tersimpan | lulus | |
| P9-006 | Nyalakan saklar cabang, kirim pesan | Pesan sampai | belum | |

## A. Modul yang harus tersedia

| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |
| --- | --- | --- | --- | --- | --- |
| P9-A1 | Proyek & Tugas | Buat proyek, tugas, ubah status sampai selesai | Menu tampil, alur selesai tanpa gagal | [17-proyek-dan-tugas](../sehat-sentosa-farma/17-proyek-dan-tugas.id.md) | |
| P9-A2 | SDM | Tambah karyawan, absensi, cuti, penggajian (bila fitur SDM penuh) | Menu tampil, alur selesai tanpa gagal | [16-sdm](../sehat-sentosa-farma/16-sdm.id.md) | |
| P9-A3 | Live Chat | Kirim pesan antar karyawan (perlu fitur live_chat dan saklar cabang menyala). Rujukan: manual book live-chat | Menu tampil, alur selesai tanpa gagal | - | |

## B. Modul di luar paket harus terkunci

| No | Modul | Harapan | Hasil |
| --- | --- | --- | --- |
| P9-B1 | POS | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B2 | Persediaan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B3 | Pembelian | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B4 | Penjualan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B5 | Akuntansi | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B6 | Keuangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B7 | Aset Tetap | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B8 | Restoran | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B9 | Sewa | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B10 | Kanvasing | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B11 | Manufaktur | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B12 | Pertambangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B13 | Kerjasama | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B14 | General Affairs | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B15 | Outreach | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P9-B16 | Acara | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |

## C. Fitur opsional

Hanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.

| No | Fitur | Harapan | Awalan izin | Hasil |
| --- | --- | --- | --- | --- |
| P9-C1 | AI Assistant (`ai_assistant`) | **Tersedia** | `dashboard.ai-usage.`, `client-master.ai-disclosure.` | |
| P9-C2 | WhatsApp (`whatsapp`) | **Tersedia** | - | |
| P9-C3 | QRIS payment gateway (`payment_gateway`) | **Tersedia** | - | |
| P9-C4 | Payment gateway backup providers and routing (`payment_gateway_failover`) | **Tersedia** | `client-master.payment-routes.` | |
| P9-C5 | E-invoice (tax) (`e_invoice`) | **Tersedia** | - | |
| P9-C6 | Full HR (payroll, leave, attendance, recruiting and more) (`hrm_full`) | Terkunci | `hrm.` | |
| P9-C7 | Two-factor authentication (`two_factor`) | **Tersedia** | - | |
| P9-C8 | Logistics charges and landed cost (`landed_cost`) | **Tersedia** | `purchasing.purchase-charge-` | |
| P9-C9 | LIFO, specific identification and standard cost (`advanced_costing`) | **Tersedia** | - | |
| P9-C10 | Custom PDF layout (`custom_pdf_layout`) | **Tersedia** | `client-master.pdf-layout-settings.` | |
| P9-C11 | Loyalty and promotions (`loyalty_promotions`) | **Tersedia** | `client-master.member-tiers.`, `client-master.cashback-rules.`, `client-master.product-sku-promotions.` | |
| P9-C12 | Kitchen display, reservations and floor plan (`restaurant_advanced`) | **Tersedia** | `restaurant.kitchen-stations.`, `restaurant.order-items.`, `restaurant.bookings.`, `restaurant.floor-plan.` | |
| P9-C13 | Live chat between employees (`live_chat`) | Terkunci | `chat.configs.`, `chat.access-rules.`, `chat.audit.` | |
| P9-C14 | Marketplace (TikTok Shop and Tokopedia) (`marketplace`) | Terkunci | `sales.marketplace-` | |
| P9-C15 | Event and activity management (`event_management`) | Terkunci | `events.` | |
| P9-C16 | Event guests, RSVP and check-in (`event_participants`) | Terkunci | `events.event-participants.`, `events.event-groups.` | |
| P9-C17 | Participant choices, orders and payments (`event_guest_orders`) | Terkunci | `events.event-options.`, `events.participant-orders.` | |
| P9-C18 | Guest and participant app (`event_guest_app`) | Terkunci | `events.event-guest-app.` | |
| P9-C19 | Waivers and consent records (`event_waivers`) | Terkunci | `events.event-consents.` | |
| P9-C20 | Guest messaging (`event_messaging`) | Terkunci | - | |
| P9-C21 | Referral program (discount for bringing new clients) (`referral_program`) | Terkunci | - | |
| P9-C22 | Live chat support channel to the app owner (`live_chat_support`) | Terkunci | `chat.support.` | |
| P9-C23 | Customer and supplier portal (`partner_portal`) | **Tersedia** | `client-master.portal-accounts.`, `client-master.portal-requests.`, `client-master.portal-settings.`, `client-master.supplier-compliance.` | |
| P9-C24 | Quality inspections and non-conformance reports (`quality_management`) | **Tersedia** | `inventory.quality-`, `inventory.non-conformance-reports.`, `reports.quality-` | |
| P9-C25 | Objectives and key results (OKR) (`okr`) | **Tersedia** | `hrm.okr-cycles.`, `hrm.okr-objectives.`, `hrm.my-okrs.` | |
| P9-C26 | Employee engagement and pulse surveys (`surveys`) | **Tersedia** | `hrm.surveys.`, `hrm.my-surveys.` | |
| P9-C27 | Training catalogue, courses, quizzes, certificates and sessions (`learning`) | **Tersedia** | `hrm.courses.`, `hrm.course-assignments.`, `hrm.course-sessions.`, `hrm.training-budgets.`, `hrm.my-courses.` | |
| P9-C28 | External accountant and auditor read-only portal with findings (`accountant_portal`) | **Tersedia** | `accounting.external-accountants.`, `accounting.accountant-findings.` | |
| P9-C29 | Custom report builder with saved definitions and scheduled delivery (`custom_reports`) | **Tersedia** | `reports.custom-reports.`, `reports.report-schedules.` | |

## D. Batas paket

| No | Langkah | Harapan | Hasil |
| --- | --- | --- | --- |
| P9-D1 | Tambah pengguna sampai 25, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P9-D2 | Tambah cabang sampai 1, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P9-D3 | Tambah karyawan sampai 50, lalu satu lagi | Melewati kuota mengikuti aturan paket (tagihan kelebihan atau penolakan), dengan pesan jelas | |
| P9-D4 | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |
