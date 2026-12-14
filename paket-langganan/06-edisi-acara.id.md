# Kasus uji paket Event & Wedding Organizer

Paket langganan `paket-edisi-acara` (sumber fitur: SubscriptionPlanSeeder). Batas: 15 pengguna, 1 cabang, 50 karyawan.

Siapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.

Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.

## 0. Perjalanan klien baru

Kolom **Otomatis**: "lulus" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. "belum" berarti belum pernah dijalankan.

| No | Langkah | Harapan | Otomatis | Hasil |
| --- | --- | --- | --- | --- |
| P6-001 | Daftar lewat halaman harga, pilih paket ini | Muncul halaman status pendaftaran | lulus | |
| P6-002 | Owner menyetujui di Onboarding Klien | Perusahaan, cabang, akun utama, dan data awal terbentuk | lulus | |
| P6-003 | Masuk dengan akun baru, buka Mulai Cepat | Tidak ada langkah wajib yang halamannya terkunci | belum | |
| P6-004 | Periksa Tahun Buku dan Periode Akuntansi | Sudah ada tahun berjalan; bulan ini terbuka, bulan lewat tertutup | lulus | |
| P6-005 | Buat produk dengan stok awal | Tersimpan; satuan dan gudang bawaan tersedia | lulus | |
| P6-006 | Buat pemasok, PO, lalu ajukan | Disetujui otomatis bila persetujuan mati | lulus | |
| P6-007 | Penerimaan barang lalu ajukan | Stok bertambah; tidak ditolak karena periode | lulus | |
| P6-008 | Faktur pembelian lalu pembayaran sampai lunas | Faktur disetujui, tagihan berstatus dibayar | lulus | |
| P6-009 | Buat pelanggan, pesanan, ajukan, tandai diterima pelanggan | Pesanan siap dikirim | lulus | |
| P6-010 | Pengiriman, faktur, lalu penerimaan pembayaran | Stok berkurang, faktur lunas | lulus | |
| P6-011 | Jurnal manual seimbang bertanggal hari ini | Tersimpan | lulus | |
| P6-012 | Buat proyek dan tugas pertama | Keduanya tersimpan | lulus | |
| P6-013 | Buat departemen, jabatan, karyawan | Ketiganya tersimpan | lulus | |
| P6-014 | Buat acara pertama | Tersimpan (paket harus punya fitur acara) | lulus | |
| P6-015 | Rekening bank lalu rekonsiliasi | Selisih bisa ditutup | belum | |
| P6-016 | Pengirim, templat, kampanye | Kampanye tersimpan | belum | |
| P6-017 | Nyalakan saklar cabang, kirim pesan | Pesan sampai | belum | |

## A. Modul yang harus tersedia

| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |
| --- | --- | --- | --- | --- | --- |
| P6-A1 | Acara | Buat acara, peserta, rundown (perlu fitur event_management). Belum ada berkas kasus uji khusus | Menu tampil, alur selesai tanpa gagal | - | |
| P6-A2 | Proyek & Tugas | Buat proyek, tugas, ubah status sampai selesai | Menu tampil, alur selesai tanpa gagal | [17-proyek-dan-tugas](../sehat-sentosa-farma/17-proyek-dan-tugas.id.md) | |
| P6-A3 | Penjualan | Penawaran, pesanan, pengiriman, faktur, pelunasan | Menu tampil, alur selesai tanpa gagal | [07-penjualan](../sehat-sentosa-farma/07-penjualan.id.md) | |
| P6-A4 | Pembelian | PO, penerimaan barang, faktur, pembayaran | Menu tampil, alur selesai tanpa gagal | [05-pembelian](../sehat-sentosa-farma/05-pembelian.id.md) | |
| P6-A5 | Akuntansi | Jurnal manual, buku besar, neraca saldo, tutup periode | Menu tampil, alur selesai tanpa gagal | [14-akuntansi-dan-aset-tetap](../sehat-sentosa-farma/14-akuntansi-dan-aset-tetap.id.md) | |
| P6-A6 | Keuangan | Kas masuk/keluar, rekonsiliasi bank | Menu tampil, alur selesai tanpa gagal | [15-keuangan](../sehat-sentosa-farma/15-keuangan.id.md) | |
| P6-A7 | SDM | Tambah karyawan, absensi, cuti, penggajian (bila fitur SDM penuh) | Menu tampil, alur selesai tanpa gagal | [16-sdm](../sehat-sentosa-farma/16-sdm.id.md) | |
| P6-A8 | Live Chat | Kirim pesan antar karyawan (perlu fitur live_chat dan saklar cabang menyala). Rujukan: manual book live-chat | Menu tampil, alur selesai tanpa gagal | - | |
| P6-A9 | Outreach | Cari prospek dan catat tindak lanjut | Menu tampil, alur selesai tanpa gagal | [25-outreach](../sehat-sentosa-farma/25-outreach.id.md) | |

## B. Modul di luar paket harus terkunci

| No | Modul | Harapan | Hasil |
| --- | --- | --- | --- |
| P6-B1 | POS | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B2 | Persediaan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B3 | Aset Tetap | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B4 | Restoran | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B5 | Sewa | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B6 | Kanvasing | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B7 | Manufaktur | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B8 | Pertambangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B9 | Kerjasama | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P6-B10 | General Affairs | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |

## C. Fitur opsional

Hanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.

| No | Fitur | Harapan | Awalan izin | Hasil |
| --- | --- | --- | --- | --- |
| P6-C1 | AI Assistant (`ai_assistant`) | **Tersedia** | `dashboard.ai-usage.`, `client-master.ai-disclosure.` | |
| P6-C2 | WhatsApp (`whatsapp`) | **Tersedia** | - | |
| P6-C3 | QRIS payment gateway (`payment_gateway`) | **Tersedia** | - | |
| P6-C4 | Payment gateway backup providers and routing (`payment_gateway_failover`) | **Tersedia** | `client-master.payment-routes.` | |
| P6-C5 | E-invoice (tax) (`e_invoice`) | **Tersedia** | - | |
| P6-C6 | Full HR (payroll, leave, attendance, recruiting and more) (`hrm_full`) | **Tersedia** | `hrm.` | |
| P6-C7 | Two-factor authentication (`two_factor`) | **Tersedia** | - | |
| P6-C8 | Logistics charges and landed cost (`landed_cost`) | **Tersedia** | `purchasing.purchase-charge-` | |
| P6-C9 | LIFO, specific identification and standard cost (`advanced_costing`) | **Tersedia** | - | |
| P6-C10 | Custom PDF layout (`custom_pdf_layout`) | **Tersedia** | `client-master.pdf-layout-settings.` | |
| P6-C11 | Loyalty and promotions (`loyalty_promotions`) | **Tersedia** | `client-master.member-tiers.`, `client-master.cashback-rules.`, `client-master.product-sku-promotions.` | |
| P6-C12 | Kitchen display, reservations and floor plan (`restaurant_advanced`) | **Tersedia** | `restaurant.kitchen-stations.`, `restaurant.order-items.`, `restaurant.bookings.`, `restaurant.floor-plan.` | |
| P6-C13 | Live chat between employees (`live_chat`) | Terkunci | `chat.configs.`, `chat.access-rules.`, `chat.audit.` | |
| P6-C14 | Marketplace (TikTok Shop and Tokopedia) (`marketplace`) | Terkunci | `sales.marketplace-` | |
| P6-C15 | Event and activity management (`event_management`) | **Tersedia** | `events.` | |
| P6-C16 | Event guests, RSVP and check-in (`event_participants`) | **Tersedia** | `events.event-participants.`, `events.event-groups.` | |
| P6-C17 | Participant choices, orders and payments (`event_guest_orders`) | **Tersedia** | `events.event-options.`, `events.participant-orders.` | |
| P6-C18 | Guest and participant app (`event_guest_app`) | **Tersedia** | `events.event-guest-app.` | |
| P6-C19 | Waivers and consent records (`event_waivers`) | **Tersedia** | `events.event-consents.` | |
| P6-C20 | Guest messaging (`event_messaging`) | **Tersedia** | - | |
| P6-C21 | Referral program (discount for bringing new clients) (`referral_program`) | Terkunci | - | |
| P6-C22 | Live chat support channel to the app owner (`live_chat_support`) | Terkunci | `chat.support.` | |
| P6-C23 | Customer and supplier portal (`partner_portal`) | **Tersedia** | `client-master.portal-accounts.`, `client-master.portal-requests.`, `client-master.portal-settings.`, `client-master.supplier-compliance.` | |
| P6-C24 | Quality inspections and non-conformance reports (`quality_management`) | **Tersedia** | `inventory.quality-`, `inventory.non-conformance-reports.`, `reports.quality-` | |
| P6-C25 | Objectives and key results (OKR) (`okr`) | **Tersedia** | `hrm.okr-cycles.`, `hrm.okr-objectives.`, `hrm.my-okrs.` | |
| P6-C26 | Employee engagement and pulse surveys (`surveys`) | **Tersedia** | `hrm.surveys.`, `hrm.my-surveys.` | |
| P6-C27 | Training catalogue, courses, quizzes, certificates and sessions (`learning`) | **Tersedia** | `hrm.courses.`, `hrm.course-assignments.`, `hrm.course-sessions.`, `hrm.training-budgets.`, `hrm.my-courses.` | |
| P6-C28 | External accountant and auditor read-only portal with findings (`accountant_portal`) | **Tersedia** | `accounting.external-accountants.`, `accounting.accountant-findings.` | |
| P6-C29 | Custom report builder with saved definitions and scheduled delivery (`custom_reports`) | **Tersedia** | `reports.custom-reports.`, `reports.report-schedules.` | |

## D. Batas paket

| No | Langkah | Harapan | Hasil |
| --- | --- | --- | --- |
| P6-D1 | Tambah pengguna sampai 15, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P6-D2 | Tambah cabang sampai 1, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P6-D3 | Tambah karyawan sampai 50, lalu satu lagi | Melewati kuota mengikuti aturan paket (tagihan kelebihan atau penolakan), dengan pesan jelas | |
| P6-D4 | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |
