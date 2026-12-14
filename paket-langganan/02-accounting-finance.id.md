# Kasus uji paket Akuntansi

Paket langganan `paket-accounting-finance` (sumber fitur: config/price_list.php). Batas: 5 pengguna, 1 cabang, tidak dibatasi karyawan.

Siapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.

Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.

## 0. Perjalanan klien baru

Kolom **Otomatis**: "lulus" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. "belum" berarti belum pernah dijalankan.

| No | Langkah | Harapan | Otomatis | Hasil |
| --- | --- | --- | --- | --- |
| P2-001 | Daftar lewat halaman harga, pilih paket ini | Muncul halaman status pendaftaran | lulus | |
| P2-002 | Owner menyetujui di Onboarding Klien | Perusahaan, cabang, akun utama, dan data awal terbentuk | lulus | |
| P2-003 | Masuk dengan akun baru, buka Mulai Cepat | Tidak ada langkah wajib yang halamannya terkunci | belum | |
| P2-004 | Periksa Tahun Buku dan Periode Akuntansi | Sudah ada tahun berjalan; bulan ini terbuka, bulan lewat tertutup | lulus | |
| P2-005 | Jurnal manual seimbang bertanggal hari ini | Tersimpan | lulus | |
| P2-006 | Rekening bank lalu rekonsiliasi | Selisih bisa ditutup | belum | |
| P2-007 | Aset tetap pertama lalu penyusutan | Jurnal penyusutan terbentuk | belum | |

## A. Modul yang harus tersedia

| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |
| --- | --- | --- | --- | --- | --- |
| P2-A1 | Akuntansi | Jurnal manual, buku besar, neraca saldo, tutup periode | Menu tampil, alur selesai tanpa gagal | [14-akuntansi-dan-aset-tetap](../sehat-sentosa-farma/14-akuntansi-dan-aset-tetap.id.md) | |
| P2-A2 | Keuangan | Kas masuk/keluar, rekonsiliasi bank | Menu tampil, alur selesai tanpa gagal | [15-keuangan](../sehat-sentosa-farma/15-keuangan.id.md) | |
| P2-A3 | Aset Tetap | Daftar aset dan jalankan penyusutan | Menu tampil, alur selesai tanpa gagal | [14-akuntansi-dan-aset-tetap](../sehat-sentosa-farma/14-akuntansi-dan-aset-tetap.id.md) | |

## B. Modul di luar paket harus terkunci

| No | Modul | Harapan | Hasil |
| --- | --- | --- | --- |
| P2-B1 | POS | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B2 | Persediaan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B3 | Pembelian | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B4 | Penjualan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B5 | SDM | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B6 | Restoran | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B7 | Sewa | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B8 | Kanvasing | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B9 | Manufaktur | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B10 | Pertambangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B11 | Proyek & Tugas | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B12 | Kerjasama | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B13 | General Affairs | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B14 | Outreach | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B15 | Live Chat | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P2-B16 | Acara | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |

## C. Fitur opsional

Hanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.

| No | Fitur | Harapan | Awalan izin | Hasil |
| --- | --- | --- | --- | --- |
| P2-C1 | AI Assistant (`ai_assistant`) | Terkunci | `dashboard.ai-usage.`, `client-master.ai-disclosure.` | |
| P2-C2 | WhatsApp (`whatsapp`) | Terkunci | - | |
| P2-C3 | QRIS payment gateway (`payment_gateway`) | Terkunci | - | |
| P2-C4 | Payment gateway backup providers and routing (`payment_gateway_failover`) | Terkunci | `client-master.payment-routes.` | |
| P2-C5 | E-invoice (tax) (`e_invoice`) | Terkunci | - | |
| P2-C6 | Full HR (payroll, leave, attendance, recruiting and more) (`hrm_full`) | Terkunci | `hrm.` | |
| P2-C7 | Two-factor authentication (`two_factor`) | **Tersedia** | - | |
| P2-C8 | Logistics charges and landed cost (`landed_cost`) | Terkunci | `purchasing.purchase-charge-` | |
| P2-C9 | LIFO, specific identification and standard cost (`advanced_costing`) | Terkunci | - | |
| P2-C10 | Custom PDF layout (`custom_pdf_layout`) | **Tersedia** | `client-master.pdf-layout-settings.` | |
| P2-C11 | Loyalty and promotions (`loyalty_promotions`) | Terkunci | `client-master.member-tiers.`, `client-master.cashback-rules.`, `client-master.product-sku-promotions.` | |
| P2-C12 | Kitchen display, reservations and floor plan (`restaurant_advanced`) | Terkunci | `restaurant.kitchen-stations.`, `restaurant.order-items.`, `restaurant.bookings.`, `restaurant.floor-plan.` | |
| P2-C13 | Live chat between employees (`live_chat`) | Terkunci | `chat.configs.`, `chat.access-rules.`, `chat.audit.` | |
| P2-C14 | Marketplace (TikTok Shop and Tokopedia) (`marketplace`) | Terkunci | `sales.marketplace-` | |
| P2-C15 | Event and activity management (`event_management`) | Terkunci | `events.` | |
| P2-C16 | Event guests, RSVP and check-in (`event_participants`) | Terkunci | `events.event-participants.`, `events.event-groups.` | |
| P2-C17 | Participant choices, orders and payments (`event_guest_orders`) | Terkunci | `events.event-options.`, `events.participant-orders.` | |
| P2-C18 | Guest and participant app (`event_guest_app`) | Terkunci | `events.event-guest-app.` | |
| P2-C19 | Waivers and consent records (`event_waivers`) | Terkunci | `events.event-consents.` | |
| P2-C20 | Guest messaging (`event_messaging`) | Terkunci | - | |
| P2-C21 | Referral program (discount for bringing new clients) (`referral_program`) | Terkunci | - | |
| P2-C22 | Live chat support channel to the app owner (`live_chat_support`) | Terkunci | `chat.support.` | |
| P2-C23 | Customer and supplier portal (`partner_portal`) | Terkunci | `client-master.portal-accounts.`, `client-master.portal-requests.`, `client-master.portal-settings.`, `client-master.supplier-compliance.` | |
| P2-C24 | Quality inspections and non-conformance reports (`quality_management`) | Terkunci | `inventory.quality-`, `inventory.non-conformance-reports.`, `reports.quality-` | |
| P2-C25 | Objectives and key results (OKR) (`okr`) | Terkunci | `hrm.okr-cycles.`, `hrm.okr-objectives.`, `hrm.my-okrs.` | |
| P2-C26 | Employee engagement and pulse surveys (`surveys`) | Terkunci | `hrm.surveys.`, `hrm.my-surveys.` | |
| P2-C27 | Training catalogue, courses, quizzes, certificates and sessions (`learning`) | Terkunci | `hrm.courses.`, `hrm.course-assignments.`, `hrm.course-sessions.`, `hrm.training-budgets.`, `hrm.my-courses.` | |
| P2-C28 | External accountant and auditor read-only portal with findings (`accountant_portal`) | Terkunci | `accounting.external-accountants.`, `accounting.accountant-findings.` | |
| P2-C29 | Custom report builder with saved definitions and scheduled delivery (`custom_reports`) | Terkunci | `reports.custom-reports.`, `reports.report-schedules.` | |

## D. Batas paket

| No | Langkah | Harapan | Hasil |
| --- | --- | --- | --- |
| P2-D1 | Tambah pengguna sampai 5, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P2-D2 | Tambah cabang sampai 1, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P2-D3 | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |
