# Kasus uji paket Enterprise

Paket langganan `paket-tier-enterprise` (sumber fitur: config/price_list.php). Batas: 25 pengguna, 3 cabang, 25 karyawan.

Siapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.

Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.

## 0. Perjalanan klien baru

Kolom **Otomatis**: "lulus" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. "belum" berarti belum pernah dijalankan.

| No | Langkah | Harapan | Otomatis | Hasil |
| --- | --- | --- | --- | --- |
| P4-001 | Daftar lewat halaman harga, pilih paket ini | Muncul halaman status pendaftaran | lulus | |
| P4-002 | Owner menyetujui di Onboarding Klien | Perusahaan, cabang, akun utama, dan data awal terbentuk | lulus | |
| P4-003 | Masuk dengan akun baru, buka Mulai Cepat | Tidak ada langkah wajib yang halamannya terkunci | belum | |
| P4-004 | Periksa Tahun Buku dan Periode Akuntansi | Sudah ada tahun berjalan; bulan ini terbuka, bulan lewat tertutup | lulus | |
| P4-005 | Wizard POS: jenis usaha, toko, produk contoh, metode bayar, kasir | Berstatus siap tanpa membuka halaman lain | lulus | |
| P4-006 | Buka shift, jual tunai, tutup shift | Ketiganya berhasil | lulus | |
| P4-007 | Buat produk dengan stok awal | Tersimpan; satuan dan gudang bawaan tersedia | lulus | |
| P4-008 | Buat pemasok, PO, lalu ajukan | Disetujui otomatis bila persetujuan mati | lulus | |
| P4-009 | Penerimaan barang lalu ajukan | Stok bertambah; tidak ditolak karena periode | lulus | |
| P4-010 | Faktur pembelian lalu pembayaran sampai lunas | Faktur disetujui, tagihan berstatus dibayar | lulus | |
| P4-011 | Buat pelanggan, pesanan, ajukan, tandai diterima pelanggan | Pesanan siap dikirim | lulus | |
| P4-012 | Pengiriman, faktur, lalu penerimaan pembayaran | Stok berkurang, faktur lunas | lulus | |
| P4-013 | Jurnal manual seimbang bertanggal hari ini | Tersimpan | lulus | |
| P4-014 | Buat departemen, jabatan, karyawan | Ketiganya tersimpan | lulus | |
| P4-015 | Rekening bank lalu rekonsiliasi | Selisih bisa ditutup | belum | |
| P4-016 | Aset tetap pertama lalu penyusutan | Jurnal penyusutan terbentuk | belum | |

## A. Modul yang harus tersedia

| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |
| --- | --- | --- | --- | --- | --- |
| P4-A1 | POS | Buka shift, jual tunai dan QRIS, cetak struk, tutup shift | Menu tampil, alur selesai tanpa gagal | [09-pos](../sehat-sentosa-farma/09-pos.id.md) | |
| P4-A2 | Persediaan | Buat produk dan stok awal, transfer, penyesuaian, opname | Menu tampil, alur selesai tanpa gagal | [06-persediaan](../sehat-sentosa-farma/06-persediaan.id.md) | |
| P4-A3 | Pembelian | PO, penerimaan barang, faktur, pembayaran | Menu tampil, alur selesai tanpa gagal | [05-pembelian](../sehat-sentosa-farma/05-pembelian.id.md) | |
| P4-A4 | Penjualan | Penawaran, pesanan, pengiriman, faktur, pelunasan | Menu tampil, alur selesai tanpa gagal | [07-penjualan](../sehat-sentosa-farma/07-penjualan.id.md) | |
| P4-A5 | Akuntansi | Jurnal manual, buku besar, neraca saldo, tutup periode | Menu tampil, alur selesai tanpa gagal | [14-akuntansi-dan-aset-tetap](../sehat-sentosa-farma/14-akuntansi-dan-aset-tetap.id.md) | |
| P4-A6 | Keuangan | Kas masuk/keluar, rekonsiliasi bank | Menu tampil, alur selesai tanpa gagal | [15-keuangan](../sehat-sentosa-farma/15-keuangan.id.md) | |
| P4-A7 | Aset Tetap | Daftar aset dan jalankan penyusutan | Menu tampil, alur selesai tanpa gagal | [14-akuntansi-dan-aset-tetap](../sehat-sentosa-farma/14-akuntansi-dan-aset-tetap.id.md) | |
| P4-A8 | SDM | Tambah karyawan, absensi, cuti, penggajian (bila fitur SDM penuh) | Menu tampil, alur selesai tanpa gagal | [16-sdm](../sehat-sentosa-farma/16-sdm.id.md) | |

## B. Modul di luar paket harus terkunci

| No | Modul | Harapan | Hasil |
| --- | --- | --- | --- |
| P4-B1 | Restoran | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B2 | Sewa | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B3 | Kanvasing | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B4 | Manufaktur | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B5 | Pertambangan | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B6 | Proyek & Tugas | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B7 | Kerjasama | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B8 | General Affairs | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B9 | Outreach | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B10 | Live Chat | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |
| P4-B11 | Acara | Menu tidak tampil; membuka URL halamannya langsung ditolak (403), bukan halaman rusak | |

## C. Fitur opsional

Hanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.

| No | Fitur | Harapan | Awalan izin | Hasil |
| --- | --- | --- | --- | --- |
| P4-C1 | AI Assistant (`ai_assistant`) | Terkunci | `dashboard.ai-usage.`, `client-master.ai-disclosure.` | |
| P4-C2 | WhatsApp (`whatsapp`) | **Tersedia** | - | |
| P4-C3 | QRIS payment gateway (`payment_gateway`) | **Tersedia** | - | |
| P4-C4 | Payment gateway backup providers and routing (`payment_gateway_failover`) | **Tersedia** | `client-master.payment-routes.` | |
| P4-C5 | E-invoice (tax) (`e_invoice`) | **Tersedia** | - | |
| P4-C6 | Full HR (payroll, leave, attendance, recruiting and more) (`hrm_full`) | **Tersedia** | `hrm.` | |
| P4-C7 | Two-factor authentication (`two_factor`) | **Tersedia** | - | |
| P4-C8 | Logistics charges and landed cost (`landed_cost`) | **Tersedia** | `purchasing.purchase-charge-` | |
| P4-C9 | LIFO, specific identification and standard cost (`advanced_costing`) | **Tersedia** | - | |
| P4-C10 | Custom PDF layout (`custom_pdf_layout`) | **Tersedia** | `client-master.pdf-layout-settings.` | |
| P4-C11 | Loyalty and promotions (`loyalty_promotions`) | **Tersedia** | `client-master.member-tiers.`, `client-master.cashback-rules.`, `client-master.product-sku-promotions.` | |
| P4-C12 | Kitchen display, reservations and floor plan (`restaurant_advanced`) | **Tersedia** | `restaurant.kitchen-stations.`, `restaurant.order-items.`, `restaurant.bookings.`, `restaurant.floor-plan.` | |
| P4-C13 | Live chat between employees (`live_chat`) | **Tersedia** | `chat.configs.`, `chat.access-rules.`, `chat.audit.` | |
| P4-C14 | Marketplace (TikTok Shop and Tokopedia) (`marketplace`) | Terkunci | `sales.marketplace-` | |
| P4-C15 | Event and activity management (`event_management`) | Terkunci | `events.` | |
| P4-C16 | Event guests, RSVP and check-in (`event_participants`) | Terkunci | `events.event-participants.`, `events.event-groups.` | |
| P4-C17 | Participant choices, orders and payments (`event_guest_orders`) | Terkunci | `events.event-options.`, `events.participant-orders.` | |
| P4-C18 | Guest and participant app (`event_guest_app`) | Terkunci | `events.event-guest-app.` | |
| P4-C19 | Waivers and consent records (`event_waivers`) | Terkunci | `events.event-consents.` | |
| P4-C20 | Guest messaging (`event_messaging`) | Terkunci | - | |
| P4-C21 | Referral program (discount for bringing new clients) (`referral_program`) | Terkunci | - | |
| P4-C22 | Live chat support channel to the app owner (`live_chat_support`) | Terkunci | `chat.support.` | |
| P4-C23 | Customer and supplier portal (`partner_portal`) | **Tersedia** | `client-master.portal-accounts.`, `client-master.portal-requests.`, `client-master.portal-settings.`, `client-master.supplier-compliance.` | |
| P4-C24 | Quality inspections and non-conformance reports (`quality_management`) | **Tersedia** | `inventory.quality-`, `inventory.non-conformance-reports.`, `reports.quality-` | |
| P4-C25 | Objectives and key results (OKR) (`okr`) | **Tersedia** | `hrm.okr-cycles.`, `hrm.okr-objectives.`, `hrm.my-okrs.` | |
| P4-C26 | Employee engagement and pulse surveys (`surveys`) | **Tersedia** | `hrm.surveys.`, `hrm.my-surveys.` | |
| P4-C27 | Training catalogue, courses, quizzes, certificates and sessions (`learning`) | **Tersedia** | `hrm.courses.`, `hrm.course-assignments.`, `hrm.course-sessions.`, `hrm.training-budgets.`, `hrm.my-courses.` | |
| P4-C28 | External accountant and auditor read-only portal with findings (`accountant_portal`) | **Tersedia** | `accounting.external-accountants.`, `accounting.accountant-findings.` | |
| P4-C29 | Custom report builder with saved definitions and scheduled delivery (`custom_reports`) | **Tersedia** | `reports.custom-reports.`, `reports.report-schedules.` | |

## D. Batas paket

| No | Langkah | Harapan | Hasil |
| --- | --- | --- | --- |
| P4-D1 | Tambah pengguna sampai 25, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P4-D2 | Tambah cabang sampai 3, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P4-D3 | Tambah karyawan sampai 25, lalu satu lagi | Melewati kuota mengikuti aturan paket (tagihan kelebihan atau penolakan), dengan pesan jelas | |
| P4-D4 | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |
