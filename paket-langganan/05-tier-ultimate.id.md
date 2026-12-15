# Kasus uji paket Ultimate

Paket langganan `paket-tier-ultimate` (sumber fitur: config/price_list.php). Batas: 50 pengguna, 10 cabang, 100 karyawan.

Siapkan satu klien uji dengan paket ini (bukan platform owner, karena platform owner tidak dibatasi). Status: **belum diuji**.

Urutan kerja: bagian 0 dulu (tiap langkah bergantung pada langkah di atasnya), lalu A sampai D.

## 0. Perjalanan klien baru

Kolom **Otomatis**: "lulus" berarti langkah itu sudah dijalankan tes lewat API di database lokal pada 2026-12-14; tampilan di peramban tetap perlu diperiksa. "belum" berarti belum pernah dijalankan.

| No | Langkah | Harapan | Otomatis | Hasil |
| --- | --- | --- | --- | --- |
| P5-001 | Daftar lewat halaman harga, pilih paket ini | Muncul halaman status pendaftaran | lulus | |
| P5-002 | Owner menyetujui di Onboarding Klien | Perusahaan, cabang, akun utama, dan data awal terbentuk | lulus | |
| P5-003 | Masuk dengan akun baru, buka Mulai Cepat | Tidak ada langkah wajib yang halamannya terkunci | belum | |
| P5-004 | Periksa Tahun Buku dan Periode Akuntansi | Sudah ada tahun berjalan; bulan ini terbuka, bulan lewat tertutup | lulus | |
| P5-005 | Wizard POS: jenis usaha, toko, produk contoh, metode bayar, kasir | Berstatus siap tanpa membuka halaman lain | lulus | |
| P5-006 | Buka shift, jual tunai, tutup shift | Ketiganya berhasil | lulus | |
| P5-007 | Buat produk dengan stok awal | Tersimpan; satuan dan gudang bawaan tersedia | lulus | |
| P5-008 | Buat pemasok, PO, lalu ajukan | Disetujui otomatis bila persetujuan mati | lulus | |
| P5-009 | Penerimaan barang lalu ajukan | Stok bertambah; tidak ditolak karena periode | lulus | |
| P5-010 | Faktur pembelian lalu pembayaran sampai lunas | Faktur disetujui, tagihan berstatus dibayar | lulus | |
| P5-011 | Buat pelanggan, pesanan, ajukan, tandai diterima pelanggan | Pesanan siap dikirim | lulus | |
| P5-012 | Pengiriman, faktur, lalu penerimaan pembayaran | Stok berkurang, faktur lunas | lulus | |
| P5-013 | Jurnal manual seimbang bertanggal hari ini | Tersimpan | lulus | |
| P5-014 | Buat proyek dan tugas pertama | Keduanya tersimpan | lulus | |
| P5-015 | Buat departemen, jabatan, karyawan | Ketiganya tersimpan | lulus | |
| P5-016 | Buat acara pertama | Tersimpan (paket harus punya fitur acara) | belum | |
| P5-017 | Area dan meja, pesanan meja, dapur, bayar | Tagihan lunas | belum | |
| P5-018 | Aset sewa, kontrak, faktur, pengembalian | Alur selesai | belum | |
| P5-019 | BOM, perintah produksi, hasil | Stok barang jadi bertambah | belum | |
| P5-020 | Lokasi dan pit, catat produksi | Stok bertambah | belum | |
| P5-021 | Akun karyawan lapangan, rute, kunjungan | Kunjungan tercatat | belum | |
| P5-022 | Rekening bank lalu rekonsiliasi | Selisih bisa ditutup | belum | |
| P5-023 | Aset tetap pertama lalu penyusutan | Jurnal penyusutan terbentuk | belum | |
| P5-024 | Kebijakan barang, permintaan, serah | Permintaan selesai | belum | |
| P5-025 | Jenis kerjasama, proposal, perjanjian | Perjanjian aktif | belum | |
| P5-026 | Pengirim, templat, kampanye | Kampanye tersimpan | belum | |
| P5-027 | Nyalakan saklar cabang, kirim pesan | Pesan sampai | belum | |

## A. Modul yang harus tersedia

| No | Modul | Langkah | Harapan | Kasus rinci | Hasil |
| --- | --- | --- | --- | --- | --- |
| P5-A1 | POS | Buka shift, jual tunai dan QRIS, cetak struk, tutup shift | Menu tampil, alur selesai tanpa gagal | [09-pos](../sehat-sentosa-farma/09-pos.id.md) | |
| P5-A2 | Persediaan | Buat produk dan stok awal, transfer, penyesuaian, opname | Menu tampil, alur selesai tanpa gagal | [06-persediaan](../sehat-sentosa-farma/06-persediaan.id.md) | |
| P5-A3 | Pembelian | PO, penerimaan barang, faktur, pembayaran | Menu tampil, alur selesai tanpa gagal | [05-pembelian](../sehat-sentosa-farma/05-pembelian.id.md) | |
| P5-A4 | Penjualan | Penawaran, pesanan, pengiriman, faktur, pelunasan | Menu tampil, alur selesai tanpa gagal | [07-penjualan](../sehat-sentosa-farma/07-penjualan.id.md) | |
| P5-A5 | Akuntansi | Jurnal manual, buku besar, neraca saldo, tutup periode | Menu tampil, alur selesai tanpa gagal | [14-akuntansi-dan-aset-tetap](../sehat-sentosa-farma/14-akuntansi-dan-aset-tetap.id.md) | |
| P5-A6 | Keuangan | Kas masuk/keluar, rekonsiliasi bank | Menu tampil, alur selesai tanpa gagal | [15-keuangan](../sehat-sentosa-farma/15-keuangan.id.md) | |
| P5-A7 | Aset Tetap | Daftar aset dan jalankan penyusutan | Menu tampil, alur selesai tanpa gagal | [14-akuntansi-dan-aset-tetap](../sehat-sentosa-farma/14-akuntansi-dan-aset-tetap.id.md) | |
| P5-A8 | SDM | Tambah karyawan, absensi, cuti, penggajian (bila fitur SDM penuh) | Menu tampil, alur selesai tanpa gagal | [16-sdm](../sehat-sentosa-farma/16-sdm.id.md) | |
| P5-A9 | Restoran | Pesanan meja sampai dapur dan pembayaran | Menu tampil, alur selesai tanpa gagal | [10-restoran](../sehat-sentosa-farma/10-restoran.id.md) | |
| P5-A10 | Sewa | Kontrak sewa, serah terima, pengembalian | Menu tampil, alur selesai tanpa gagal | [13-sewa](../sehat-sentosa-farma/13-sewa.id.md) | |
| P5-A11 | Kanvasing | Rencana kunjungan dan pesanan lapangan | Menu tampil, alur selesai tanpa gagal | [08-kanvasing](../sehat-sentosa-farma/08-kanvasing.id.md) | |
| P5-A12 | Manufaktur | BOM, perintah produksi, hasil produksi | Menu tampil, alur selesai tanpa gagal | [11-manufaktur](../sehat-sentosa-farma/11-manufaktur.id.md) | |
| P5-A13 | Pertambangan | Catat produksi tambang sampai stok | Menu tampil, alur selesai tanpa gagal | [12-pertambangan](../sehat-sentosa-farma/12-pertambangan.id.md) | |
| P5-A14 | Proyek & Tugas | Buat proyek, tugas, ubah status sampai selesai | Menu tampil, alur selesai tanpa gagal | [17-proyek-dan-tugas](../sehat-sentosa-farma/17-proyek-dan-tugas.id.md) | |
| P5-A15 | Kerjasama | Buat kerjasama dan bagi hasil | Menu tampil, alur selesai tanpa gagal | [24-kerjasama](../sehat-sentosa-farma/24-kerjasama.id.md) | |
| P5-A16 | General Affairs | Permintaan dan pengembalian barang umum | Menu tampil, alur selesai tanpa gagal | [23-general-affairs](../sehat-sentosa-farma/23-general-affairs.id.md) | |
| P5-A17 | Outreach | Cari prospek dan catat tindak lanjut | Menu tampil, alur selesai tanpa gagal | [25-outreach](../sehat-sentosa-farma/25-outreach.id.md) | |
| P5-A18 | Live Chat | Kirim pesan antar karyawan (perlu fitur live_chat dan saklar cabang menyala). Rujukan: manual book live-chat | Menu tampil, alur selesai tanpa gagal | - | |
| P5-A19 | Acara | Buat acara, peserta, rundown (perlu fitur event_management). Belum ada berkas kasus uji khusus | Menu tampil, alur selesai tanpa gagal | - | |

## B. Modul di luar paket harus terkunci

| No | Modul | Harapan | Hasil |
| --- | --- | --- | --- |
| - | Semua modul termasuk | - | |

## C. Fitur opsional

Hanya fitur yang modulnya ada di paket ini yang perlu diperiksa halamannya.

| No | Fitur | Harapan | Awalan izin | Hasil |
| --- | --- | --- | --- | --- |
| P5-C1 | AI Assistant (`ai_assistant`) | **Tersedia** | `dashboard.ai-usage.`, `client-master.ai-disclosure.` | |
| P5-C2 | WhatsApp (`whatsapp`) | **Tersedia** | - | |
| P5-C3 | QRIS payment gateway (`payment_gateway`) | **Tersedia** | - | |
| P5-C4 | Payment gateway backup providers and routing (`payment_gateway_failover`) | **Tersedia** | `client-master.payment-routes.` | |
| P5-C5 | E-invoice (tax) (`e_invoice`) | **Tersedia** | - | |
| P5-C6 | Full HR (payroll, leave, attendance, recruiting and more) (`hrm_full`) | **Tersedia** | `hrm.` | |
| P5-C7 | Two-factor authentication (`two_factor`) | **Tersedia** | - | |
| P5-C8 | Logistics charges and landed cost (`landed_cost`) | **Tersedia** | `purchasing.purchase-charge-` | |
| P5-C9 | LIFO, specific identification and standard cost (`advanced_costing`) | **Tersedia** | - | |
| P5-C10 | Custom PDF layout (`custom_pdf_layout`) | **Tersedia** | `client-master.pdf-layout-settings.` | |
| P5-C11 | Loyalty and promotions (`loyalty_promotions`) | **Tersedia** | `client-master.member-tiers.`, `client-master.cashback-rules.`, `client-master.product-sku-promotions.` | |
| P5-C12 | Kitchen display, reservations and floor plan (`restaurant_advanced`) | **Tersedia** | `restaurant.kitchen-stations.`, `restaurant.order-items.`, `restaurant.bookings.`, `restaurant.floor-plan.` | |
| P5-C13 | Live chat between employees (`live_chat`) | **Tersedia** | `chat.configs.`, `chat.access-rules.`, `chat.audit.` | |
| P5-C14 | Marketplace (TikTok Shop and Tokopedia) (`marketplace`) | Terkunci | `sales.marketplace-` | |
| P5-C15 | Event and activity management (`event_management`) | **Tersedia** | `events.` | |
| P5-C16 | Event guests, RSVP and check-in (`event_participants`) | **Tersedia** | `events.event-participants.`, `events.event-groups.` | |
| P5-C17 | Participant choices, orders and payments (`event_guest_orders`) | **Tersedia** | `events.event-options.`, `events.participant-orders.` | |
| P5-C18 | Guest and participant app (`event_guest_app`) | **Tersedia** | `events.event-guest-app.` | |
| P5-C19 | Waivers and consent records (`event_waivers`) | **Tersedia** | `events.event-consents.` | |
| P5-C20 | Guest messaging (`event_messaging`) | **Tersedia** | - | |
| P5-C21 | Referral program (discount for bringing new clients) (`referral_program`) | Terkunci | - | |
| P5-C22 | Live chat support channel to the app owner (`live_chat_support`) | **Tersedia** | `chat.support.` | |
| P5-C23 | Customer and supplier portal (`partner_portal`) | **Tersedia** | `client-master.portal-accounts.`, `client-master.portal-requests.`, `client-master.portal-settings.`, `client-master.supplier-compliance.` | |
| P5-C24 | Quality inspections and non-conformance reports (`quality_management`) | **Tersedia** | `inventory.quality-`, `inventory.non-conformance-reports.`, `reports.quality-` | |
| P5-C25 | Objectives and key results (OKR) (`okr`) | **Tersedia** | `hrm.okr-cycles.`, `hrm.okr-objectives.`, `hrm.my-okrs.` | |
| P5-C26 | Employee engagement and pulse surveys (`surveys`) | **Tersedia** | `hrm.surveys.`, `hrm.my-surveys.` | |
| P5-C27 | Training catalogue, courses, quizzes, certificates and sessions (`learning`) | **Tersedia** | `hrm.courses.`, `hrm.course-assignments.`, `hrm.course-sessions.`, `hrm.training-budgets.`, `hrm.my-courses.` | |
| P5-C28 | External accountant and auditor read-only portal with findings (`accountant_portal`) | **Tersedia** | `accounting.external-accountants.`, `accounting.accountant-findings.` | |
| P5-C29 | Custom report builder with saved definitions and scheduled delivery (`custom_reports`) | **Tersedia** | `reports.custom-reports.`, `reports.report-schedules.` | |

## D. Batas paket

| No | Langkah | Harapan | Hasil |
| --- | --- | --- | --- |
| P5-D1 | Tambah pengguna sampai 50, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P5-D2 | Tambah cabang sampai 10, lalu satu lagi | Ditolak dengan alasan yang jelas dan jalan untuk menambah kuota | |
| P5-D3 | Tambah karyawan sampai 100, lalu satu lagi | Melewati kuota mengikuti aturan paket (tagihan kelebihan atau penolakan), dengan pesan jelas | |
| P5-D4 | Ganti paket ke yang lebih rendah, lalu buka modul yang hilang | Data lama tidak terhapus; halaman terkunci | |
