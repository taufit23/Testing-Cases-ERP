# Kasus uji paket Business

Paket langganan `paket-tier-business` (sumber fitur: config/price_list.php). Batas: 10 pengguna, 1 cabang, tidak dibatasi karyawan.

Siapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.

Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.

## 0. Perjalanan klien baru

Kolom **Otomatis**: "lulus" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. "belum" berarti belum pernah dijalankan.

| No | Langkah | Harapan | Otomatis | Hasil |
| --- | --- | --- | --- | --- |
| P3-001 | Daftar lewat halaman harga, pilih paket ini | Muncul halaman status pendaftaran | lulus | |
| P3-002 | Owner menyetujui di Onboarding Klien | Perusahaan, cabang, akun utama, dan data awal terbentuk | lulus | |
| P3-003 | Masuk dengan akun baru, buka Mulai Cepat | Tidak ada langkah wajib yang halamannya terkunci | belum | |
| P3-004 | Wizard POS: jenis usaha, toko, produk contoh, metode bayar, kasir | Berstatus siap tanpa membuka halaman lain | lulus | |
| P3-005 | Buka shift, jual tunai, tutup shift | Ketiganya berhasil | lulus | |
| P3-006 | Buat produk dengan stok awal | Tersimpan; satuan dan gudang bawaan tersedia | lulus | |
| P3-007 | Buat pemasok, PO, lalu ajukan | Disetujui otomatis bila persetujuan mati | lulus | |
| P3-008 | Penerimaan barang lalu ajukan | Stok bertambah; tidak ditolak karena periode | lulus | |
| P3-009 | Faktur pembelian lalu pembayaran sampai lunas | Faktur disetujui, tagihan berstatus dibayar | lulus | |
| P3-010 | Buat pelanggan, pesanan, ajukan, tandai diterima pelanggan | Pesanan siap dikirim | lulus | |
| P3-011 | Pengiriman, faktur, lalu penerimaan pembayaran | Stok berkurang, faktur lunas | lulus | |

## A. Modul yang harus tersedia

| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |
| --- | --- | --- | --- | --- | --- |
| P3-A1 | POS | Buka shift, jual tunai dan QRIS, cetak struk, tutup shift | Menu tampil, alur selesai tanpa gagal | [09-pos](../sehat-sentosa-farma/09-pos.id.md) | |
| P3-A2 | Persediaan | Buat produk dan stok awal, transfer, penyesuaian, opname | Menu tampil, alur selesai tanpa gagal | [06-persediaan](../sehat-sentosa-farma/06-persediaan.id.md) | |
| P3-A3 | Pembelian | PO, penerimaan barang, faktur, pembayaran | Menu tampil, alur selesai tanpa gagal | [05-pembelian](../sehat-sentosa-farma/05-pembelian.id.md) | |
| P3-A4 | Penjualan | Penawaran, pesanan, pengiriman, faktur, pelunasan | Menu tampil, alur selesai tanpa gagal | [07-penjualan](../sehat-sentosa-farma/07-penjualan.id.md) | |

## B. Modul di luar paket harus terkunci

| No | Modul | Harapan | Hasil |
| --- | --- | --- | --- |
| P3-B1 | Akuntansi | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B2 | Keuangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B3 | Aset Tetap | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B4 | SDM | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B5 | Restoran | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B6 | Sewa | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B7 | Kanvasing | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B8 | Manufaktur | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B9 | Pertambangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B10 | Proyek & Tugas | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B11 | Kerjasama | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B12 | General Affairs | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B13 | Outreach | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B14 | Live Chat | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P3-B15 | Acara | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |

## C. Fitur opsional

Hanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.

| No | Fitur | Harapan | Awalan izin | Hasil |
| --- | --- | --- | --- | --- |
| P3-C1 | AI Assistant (`ai_assistant`) | Terkunci | `dashboard.ai-usage.`, `client-master.ai-disclosure.` | |
| P3-C2 | WhatsApp (`whatsapp`) | Terkunci | - | |
| P3-C3 | QRIS payment gateway (`payment_gateway`) | **Tersedia** | - | |
| P3-C4 | Payment gateway backup providers and routing (`payment_gateway_failover`) | Terkunci | `client-master.payment-routes.` | |
| P3-C5 | E-invoice (tax) (`e_invoice`) | Terkunci | - | |
| P3-C6 | Full HR (payroll, leave, attendance, recruiting and more) (`hrm_full`) | Terkunci | `hrm.` | |
| P3-C7 | Two-factor authentication (`two_factor`) | **Tersedia** | - | |
| P3-C8 | Logistics charges and landed cost (`landed_cost`) | **Tersedia** | `purchasing.purchase-charge-` | |
| P3-C9 | LIFO, specific identification and standard cost (`advanced_costing`) | Terkunci | - | |
| P3-C10 | Custom PDF layout (`custom_pdf_layout`) | **Tersedia** | `client-master.pdf-layout-settings.` | |
| P3-C11 | Loyalty and promotions (`loyalty_promotions`) | **Tersedia** | `client-master.member-tiers.`, `client-master.cashback-rules.`, `client-master.product-sku-promotions.` | |
| P3-C12 | Kitchen display, reservations and floor plan (`restaurant_advanced`) | **Tersedia** | `restaurant.kitchen-stations.`, `restaurant.order-items.`, `restaurant.bookings.`, `restaurant.floor-plan.` | |
| P3-C13 | Live chat between employees (`live_chat`) | Terkunci | `chat.configs.`, `chat.access-rules.`, `chat.audit.` | |
| P3-C14 | Marketplace (TikTok Shop and Tokopedia) (`marketplace`) | Terkunci | `sales.marketplace-` | |
| P3-C15 | Event and activity management (`event_management`) | Terkunci | `events.` | |
| P3-C16 | Event guests, RSVP and check-in (`event_participants`) | Terkunci | `events.event-participants.`, `events.event-groups.` | |
| P3-C17 | Participant choices, orders and payments (`event_guest_orders`) | Terkunci | `events.event-options.`, `events.participant-orders.` | |
| P3-C18 | Guest and participant app (`event_guest_app`) | Terkunci | `events.event-guest-app.` | |
| P3-C19 | Waivers and consent records (`event_waivers`) | Terkunci | `events.event-consents.` | |
| P3-C20 | Guest messaging (`event_messaging`) | Terkunci | - | |
| P3-C21 | Referral program (discount for bringing new clients) (`referral_program`) | Terkunci | - | |
| P3-C22 | Live chat support channel to the app owner (`live_chat_support`) | Terkunci | `chat.support.` | |
| P3-C23 | Customer and supplier portal (`partner_portal`) | Terkunci | `client-master.portal-accounts.`, `client-master.portal-requests.`, `client-master.portal-settings.`, `client-master.supplier-compliance.` | |
| P3-C24 | Quality inspections and non-conformance reports (`quality_management`) | Terkunci | `inventory.quality-`, `inventory.non-conformance-reports.`, `reports.quality-` | |
| P3-C25 | Objectives and key results (OKR) (`okr`) | Terkunci | `hrm.okr-cycles.`, `hrm.okr-objectives.`, `hrm.my-okrs.` | |
| P3-C26 | Employee engagement and pulse surveys (`surveys`) | Terkunci | `hrm.surveys.`, `hrm.my-surveys.` | |
| P3-C27 | Training catalogue, courses, quizzes, certificates and sessions (`learning`) | Terkunci | `hrm.courses.`, `hrm.course-assignments.`, `hrm.course-sessions.`, `hrm.training-budgets.`, `hrm.my-courses.` | |
| P3-C28 | External accountant and auditor read-only portal with findings (`accountant_portal`) | Terkunci | `accounting.external-accountants.`, `accounting.accountant-findings.` | |
| P3-C29 | Custom report builder with saved definitions and scheduled delivery (`custom_reports`) | Terkunci | `reports.custom-reports.`, `reports.report-schedules.` | |

## D. Batas paket

| No | Langkah | Harapan | Hasil |
| --- | --- | --- | --- |
| P3-D1 | Tambah pengguna sampai 10, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P3-D2 | Tambah cabang sampai 1, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P3-D3 | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |
