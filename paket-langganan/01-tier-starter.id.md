# Kasus uji paket Starter

Paket langganan `paket-tier-starter` (sumber fitur: config/price_list.php). Batas: 3 pengguna, 1 cabang, tidak dibatasi karyawan.

Siapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.

Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.

## 0. Perjalanan klien baru

Kolom **Otomatis**: "lulus" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. "belum" berarti belum pernah dijalankan.

| No | Langkah | Harapan | Otomatis | Hasil |
| --- | --- | --- | --- | --- |
| P1-001 | Daftar lewat halaman harga, pilih paket ini | Muncul halaman status pendaftaran | lulus | |
| P1-002 | Owner menyetujui di Onboarding Klien | Perusahaan, cabang, akun utama, dan data awal terbentuk | lulus | |
| P1-003 | Masuk dengan akun baru, buka Mulai Cepat | Tidak ada langkah wajib yang halamannya terkunci | belum | |
| P1-004 | Wizard POS: jenis usaha, toko, produk contoh, metode bayar, kasir | Berstatus siap tanpa membuka halaman lain | lulus | |
| P1-005 | Buka shift, jual tunai, tutup shift | Ketiganya berhasil | lulus | |

## A. Modul yang harus tersedia

| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |
| --- | --- | --- | --- | --- | --- |
| P1-A1 | POS | Buka shift, jual tunai dan QRIS, cetak struk, tutup shift | Menu tampil, alur selesai tanpa gagal | [09-pos](../sehat-sentosa-farma/09-pos.id.md) | |

## B. Modul di luar paket harus terkunci

| No | Modul | Harapan | Hasil |
| --- | --- | --- | --- |
| P1-B1 | Persediaan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B2 | Pembelian | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B3 | Penjualan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B4 | Akuntansi | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B5 | Keuangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B6 | Aset Tetap | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B7 | SDM | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B8 | Restoran | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B9 | Sewa | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B10 | Kanvasing | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B11 | Manufaktur | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B12 | Pertambangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B13 | Proyek & Tugas | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B14 | Kerjasama | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B15 | General Affairs | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B16 | Outreach | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B17 | Live Chat | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P1-B18 | Acara | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |

## C. Fitur opsional

Hanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.

| No | Fitur | Harapan | Awalan izin | Hasil |
| --- | --- | --- | --- | --- |
| P1-C1 | AI Assistant (`ai_assistant`) | Terkunci | `dashboard.ai-usage.`, `client-master.ai-disclosure.` | |
| P1-C2 | WhatsApp (`whatsapp`) | Terkunci | - | |
| P1-C3 | QRIS payment gateway (`payment_gateway`) | Terkunci | - | |
| P1-C4 | Payment gateway backup providers and routing (`payment_gateway_failover`) | Terkunci | `client-master.payment-routes.` | |
| P1-C5 | E-invoice (tax) (`e_invoice`) | Terkunci | - | |
| P1-C6 | Full HR (payroll, leave, attendance, recruiting and more) (`hrm_full`) | Terkunci | `hrm.` | |
| P1-C7 | Two-factor authentication (`two_factor`) | **Tersedia** | - | |
| P1-C8 | Logistics charges and landed cost (`landed_cost`) | Terkunci | `purchasing.purchase-charge-` | |
| P1-C9 | LIFO, specific identification and standard cost (`advanced_costing`) | Terkunci | - | |
| P1-C10 | Custom PDF layout (`custom_pdf_layout`) | Terkunci | `client-master.pdf-layout-settings.` | |
| P1-C11 | Loyalty and promotions (`loyalty_promotions`) | Terkunci | `client-master.member-tiers.`, `client-master.cashback-rules.`, `client-master.product-sku-promotions.` | |
| P1-C12 | Kitchen display, reservations and floor plan (`restaurant_advanced`) | **Tersedia** | `restaurant.kitchen-stations.`, `restaurant.order-items.`, `restaurant.bookings.`, `restaurant.floor-plan.` | |
| P1-C13 | Live chat between employees (`live_chat`) | Terkunci | `chat.configs.`, `chat.access-rules.`, `chat.audit.` | |
| P1-C14 | Marketplace (TikTok Shop and Tokopedia) (`marketplace`) | Terkunci | `sales.marketplace-` | |
| P1-C15 | Event and activity management (`event_management`) | Terkunci | `events.` | |
| P1-C16 | Event guests, RSVP and check-in (`event_participants`) | Terkunci | `events.event-participants.`, `events.event-groups.` | |
| P1-C17 | Participant choices, orders and payments (`event_guest_orders`) | Terkunci | `events.event-options.`, `events.participant-orders.` | |
| P1-C18 | Guest and participant app (`event_guest_app`) | Terkunci | `events.event-guest-app.` | |
| P1-C19 | Waivers and consent records (`event_waivers`) | Terkunci | `events.event-consents.` | |
| P1-C20 | Guest messaging (`event_messaging`) | Terkunci | - | |
| P1-C21 | Referral program (discount for bringing new clients) (`referral_program`) | Terkunci | - | |
| P1-C22 | Live chat support channel to the app owner (`live_chat_support`) | Terkunci | `chat.support.` | |
| P1-C23 | Customer and supplier portal (`partner_portal`) | Terkunci | `client-master.portal-accounts.`, `client-master.portal-requests.`, `client-master.portal-settings.`, `client-master.supplier-compliance.` | |
| P1-C24 | Quality inspections and non-conformance reports (`quality_management`) | Terkunci | `inventory.quality-`, `inventory.non-conformance-reports.`, `reports.quality-` | |
| P1-C25 | Objectives and key results (OKR) (`okr`) | Terkunci | `hrm.okr-cycles.`, `hrm.okr-objectives.`, `hrm.my-okrs.` | |
| P1-C26 | Employee engagement and pulse surveys (`surveys`) | Terkunci | `hrm.surveys.`, `hrm.my-surveys.` | |
| P1-C27 | Training catalogue, courses, quizzes, certificates and sessions (`learning`) | Terkunci | `hrm.courses.`, `hrm.course-assignments.`, `hrm.course-sessions.`, `hrm.training-budgets.`, `hrm.my-courses.` | |
| P1-C28 | External accountant and auditor read-only portal with findings (`accountant_portal`) | Terkunci | `accounting.external-accountants.`, `accounting.accountant-findings.` | |
| P1-C29 | Custom report builder with saved definitions and scheduled delivery (`custom_reports`) | Terkunci | `reports.custom-reports.`, `reports.report-schedules.` | |

## D. Batas paket

| No | Langkah | Harapan | Hasil |
| --- | --- | --- | --- |
| P1-D1 | Tambah pengguna sampai 3, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P1-D2 | Tambah cabang sampai 1, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P1-D3 | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |
