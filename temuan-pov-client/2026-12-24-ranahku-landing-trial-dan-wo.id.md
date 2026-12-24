# Temuan Uji dari Sudut Pandang Calon Klien: Ranahku (Landing, Trial, Modul Wedding/Event Organizer)

- **Tanggal uji:** 2026-12-24
- **Penguji:** Claude (berperan sebagai calon klien), atas permintaan pemilik aplikasi
- **Lingkungan:** produksi `https://ranahku.web.id`, peramban Chromium, lebar layar sekitar 600 px (tampilan ponsel/tablet kecil)
- **Akun uji:** paket *Event & Wedding Organizer*, uji coba 14 hari, data dummy
  - Permintaan langganan: `ONB-202612-0008`, perusahaan "Bahagia Wedding & Event (Uji Coba)", cabang "Kantor Pusat"
  - Email kontak dummy: `client.wo.ujicoba@example.com` (sandi diisi sendiri oleh pemilik aplikasi, tidak dicatat di sini)
  - Acara uji yang dibuat: `EVT/2026/12/0001` "Pernikahan Andi & Sinta (Uji Coba)", tanggal 2027-03-20
- **Catatan:** permintaan trial paket *Business* atas nama "Toko Maju Jaya (Uji Coba)" mungkin ikut terkirim sebelum jendela ditutup. Kalau muncul di panel owner, boleh ditolak.

Prioritas: **Critical** (alur terblokir atau data bocor) · **High** (calon klien bisa batal atau salah paham) · **Medium** (mengganggu, ada jalan lain) · **Low** (kosmetik).

## Ringkasan

| # | Area | Temuan | Prioritas |
| --- | --- | --- | --- |
| 1 | Trial / i18n | Tombol "Coba Gratis" (`/daftar`) membuang bahasa, halaman langganan tampil full Inggris; aplikasi setelah login juga full Inggris walau daftar dalam Bahasa Indonesia | High |
| 2 | Aplikasi / i18n | Key terjemahan mentah tampil ke klien: `Cookie banner message`, `Cookie banner opt-out`, `dashboardSidebar.title`, `Journey hint`, `Checkpoints tab`, dll. | High |
| 3 | Pengaturan Acara | Halaman *Term settings* berisi sekitar 100 saklar sekaligus, banyak label berbau developer ("... configured", "Config ...", "Revenue COA ID") | High |
| 4 | Pengaturan Acara | Tabel Terminologi menampilkan key internal (`content.menu_events_operations_leads`, dst.) ke klien | Medium |
| 5 | Navigasi Acara | Daftar acara (`/events/event-records`) tidak ada di menu Events > Events; hanya ketemu lewat Quick Start | High |
| 6 | Terminologi | Preset "Wedding" sudah diterapkan, tapi sidebar tetap "Events" / "Leads and Quotations", dialog tetap "Create Event", nomor tetap `EVT/...` | Medium |
| 7 | Quick Start | 97 langkah; jalur Events (18 langkah) baru muncul setelah Foundation, Sales, Purchasing, HR, Projects; langkah yang sama berulang di beberapa jalur | High |
| 8 | Quick Start | "Some steps are hidden because your account cannot do them" muncul untuk akun pemilik tenant satu-satunya | Medium |
| 9 | Form Tambah Acara | Kotak "Prepare these first, needed before this document can be saved" tapi semua tombolnya bertanda *(Optional)* | Medium |
| 10 | Detail Acara | Tombol hijau besar "→ Confirmed" di header saat status masih *Planning*, rawan tertekan tanpa sengaja | Medium |
| 11 | Detail Acara | Tooltip "Not available right now." nyangkut menutupi tombol Open di langkah Vendors | Low |
| 12 | Detail Acara | 18 tab di ponsel, judul acara terpotong di header | Low |
| 13 | Landing | Link mati: "Hubungi kami" di tiap kartu modul → `#contact` (section-nya `#kontak`); menu/footer `#testimoni` dan `#tim` tidak punya section | High |
| 14 | Landing | Tombol melayang "Field guide" menutupi tombol kirim form kontak di ponsel | Medium |
| 15 | Landing | Kolom footer "Hubungi Kami" kosong; kartu "Informasi Kontak" tidak memuat kontak apa pun | Medium |
| 16 | Landing / copy | "Tim kami", "tim penjualan kami" vs bagian pemilik "perancang dan pengembang tunggal"; klaim "Dipercaya oleh..." tanpa testimoni | High |
| 17 | Landing / harga | Jumlah modul tidak konsisten (9+, 15+, sekitar 20 yang dijual); 7 paket + 19 modul tunggal bikin bingung | Medium |
| 18 | Harga | Paket Event & Wedding Organizer Rp 299.000 berisi 9 modul (Purchasing, Sales, Accounting, Finance, HR, Live Chat, Projects, Events, Outreach), lebih murah dari Business Rp 399.000 yang isinya 4 modul | High |
| 19 | Form Langganan | Kotak setuju ketentuan layanan tanpa link ke ketentuan/kebijakan privasi | High |
| 20 | Form Langganan | Field yang sudah diisi benar tetap berbingkai merah (error) | Medium |
| 21 | Form Langganan | Label Title Case kaku ("Saya Menyetujui Ketentuan Layanan Dan ..."); chip modul tetap Inggris | Low |
| 22 | Status Langganan | Halaman status hanya "menunggu" + "simpan alamatnya"; tanpa estimasi, tanpa info email, tanpa tombol ke beranda | Medium |
| 23 | Setelah login | Dialog "Install Ranahku as an App" langsung muncul menimpa Quick Start, bersamaan dengan cookie banner | Low |
| 24 | Setelah login | Banner trial menempel di bawah setiap halaman dan menutupi konten di ponsel | Low |

## Detail per temuan

### A. Halaman publik (landing)

**13. Link anchor mati** (High)
- Langkah: buka `/`, tekan "Hubungi kami" di kartu modul mana pun.
- Hasil: URL jadi `/#contact`, halaman tidak pindah ke form kontak. Section kontak memakai id `kontak`.
- Juga: menu "Testimoni" (`#testimoni`) dan "Tim" (`#tim`), serta footer "Tim Kami" dan "Testimoni", tidak menuju ke mana pun karena section-nya tidak ada.
- Saran: ganti `#contact` jadi `#kontak`; hapus menu Testimoni/Tim sampai section-nya ada.

**14. "Field guide" menutupi tombol kirim** (Medium)
- Di lebar ponsel, tombol melayang hijau "Field guide" berada tepat di atas tombol "Kirim dan minta demo". Labelnya juga Inggris di halaman berbahasa Indonesia. Di halaman langganan berubah jadi "Panduan isian" dan menutupi tombol kirim juga.

**15. Kontak kosong** (Medium)
- Kartu "Informasi Kontak" cuma berisi kalimat, tanpa nomor WA/email/alamat. Kolom footer "Hubungi Kami" kosong selain tombol "Minta Demo".
- Placeholder email form kontak "Contoh nama di perusahaan" bukan contoh email.

**16. Copy yang bikin calon klien ragu** (High)
- Hero dan form: "Pengaturan dibantu oleh tim kami", "tim penjualan kami akan menghubungi Anda dalam satu hari".
- Bagian pemilik: "Satu pemilik ... pengembang tunggal". Klien bisa menangkap ini sebagai risiko (siapa yang support kalau pemiliknya berhalangan).
- "Dipercaya oleh bisnis ritel, makanan, ..." tanpa logo/testimoni; menu Testimoni kosong.
- Blok "Pernyataan Kepemilikan" berisi ancaman hukum terasa aneh di halaman jualan; lebih cocok di halaman terpisah atau footer.
- Urutan: "Tentang Kami" muncul sebelum produk dan harga.

**17. Angka dan daftar tidak konsisten** (Medium)
- "9+ Modul Bisnis" (hero), "15+ Modul Bisnis" (bagian pemilik), sekitar 20 modul di halaman harga.
- Daftar Fitur menduplikasi "Live Chat Antar Karyawan" dan "Chat antar karyawan"; section Modul dan Fitur sebagian besar mengulang isi yang sama.
- Ejaan campur: "kanvasing" vs "canvassing", "Kerja sama" vs "Kerjasama".

### B. Harga dan form langganan

**18. Harga paket Event & Wedding Organizer janggal** (High)
- Rp 299.000/bulan sudah termasuk Purchasing, Sales, Accounting, Finance, Human Resources, Live Chat, Projects & Tasks, Events & Activities, Sales Outreach.
- Bandingkan: Business Rp 399.000 (4 modul), Enterprise Rp 799.000. Klien toko bisa ambil paket WO supaya dapat akuntansi + SDM lebih murah.
- Juga: hero menjanjikan "Setiap transaksi menjadi jurnal otomatis", padahal paket Business tidak berisi modul Akuntansi.
- Starter menampilkan "Karyawan: Tak Terbatas" padahal tidak ada modul SDM.

**1. Bahasa hilang di alur trial** (High)
- "Coba Gratis" di hero mengarah ke `/daftar`, lalu redirect ke `/subscribe` **tanpa** `lang=id`, jadi seluruh halaman Inggris ("Start Your Subscription", "Choose a Plan").
- Tombol paket di bagian harga memakai `lang=id` dan tampil Indonesia, jadi dua pintu masuk memberi bahasa berbeda.
- Setelah login sebagai klien yang daftar lewat versi Indonesia, seluruh aplikasi tampil Inggris (Quick Start, banner trial, menu).

**19. Ketentuan layanan tanpa link** (High)
- Kotak "Saya menyetujui ketentuan layanan dan pemrosesan data saya" wajib dicentang, tapi tidak ada link ke isi ketentuan atau kebijakan privasi.

**20. Bingkai merah tetap ada** (Medium)
- Nama Perusahaan, Nama Kontak, Email yang sudah diisi benar tetap berbingkai merah; nomor telepon (opsional) juga merah.

**21. Teks form** (Low)
- Versi Indonesia memakai Title Case ("Mulai Dengan Uji Coba Gratis", "Saya Menyetujui Ketentuan Layanan Dan Pemrosesan Data Saya Untuk Langganan Ini").
- Chip modul tetap Inggris (Purchasing, Inventory, Sales).
- Hero bilang "Coba Gratis", tapi setelah kirim permintaan harus ditinjau manual dulu. Perlu kalimat jelas bahwa trial aktif setelah disetujui, plus perkiraan waktunya.

**22. Halaman status langganan** (Medium)
- Setelah kirim, muncul "Permintaan Anda Menunggu Persetujuan" dan "Simpan alamatnya untuk kembali". Alamatnya memuat token.
- Tidak ada: perkiraan lama tinjauan, info apakah dikabari lewat email, tombol ke beranda. Klien yang menutup tab tanpa menyimpan link tidak tahu cara kembali.
- Positif: halaman memperbarui diri otomatis dan setelah disetujui langsung menampilkan "Langganan Anda Sudah Aktif" plus tombol Masuk. Alurnya enak.

### C. Setelah login (aplikasi)

**2. Key terjemahan mentah** (High)
- Cookie banner: teks "Cookie banner message", tombol "Cookie banner opt-out". Banner tetap muncul setelah opt-out ditekan.
- Sidebar: judul dialog `dashboardSidebar.title` dan `dashboardSidebar.description` (terbaca screen reader).
- Detail acara: "Journey hint", tab "Checkpoints tab", "Change requests tab", "Gifts tab".
- Pengaturan acara: "WhatsApp Signup Hint", "Terminology help", "Angpao help topic configured", opsi "Angpao mode set to direct", "Angpao fee paid by event owner".

**23 dan 24. Pop-up dan banner** (Low)
- Login pertama: dialog "Install Ranahku as an App" langsung menimpa Quick Start, bersamaan dengan cookie banner.
- Banner "Your trial has 14 days left..." menempel di bawah setiap halaman dan menutupi isi di ponsel.

**7. Quick Start terlalu panjang untuk WO** (High)
- 97 langkah. Jalur Events (yang paling dicari klien WO) ada di urutan ke-6 setelah Foundation (15), Sales (18), Purchasing (10), Human Resources (15), Projects (16).
- Langkah sama berulang di beberapa jalur ("Add a Department" muncul 4 kali, "Add a Product Category" 2 kali).
- Ada pilihan "Type of Business: General". Saran: pilih otomatis sesuai paket (WO/Event) dan tampilkan jalur Events paling atas.

**8. Langkah tersembunyi untuk pemilik** (Medium)
- "Some steps are hidden because your account cannot do them. Ask your administrator for the rest." muncul di akun pemilik tenant yang baru daftar. Klien tidak punya "administrator" lain.

### D. Modul Event & Wedding Organizer

**3. Halaman Term settings terlalu teknis** (High)
- Langkah 1 Quick Start Events membuka `/events/event-configs`, judulnya "Term settings", padahal isinya seluruh pengaturan modul (General, Public, Invitations, Angpao, Gallery, Run, Finance, Privacy, Brand, Terminology).
- Sekitar 100 saklar dan isian dalam satu halaman panjang.
- Banyak label developer: "Waiver requires signature configured", "Gifts enabled configured", "Config date check enabled", "Config Consultation Enabled", "Invitation request enabled in config", "Revenue COA ID", "Prepaid vendor COA ID".
- "Invitation WhatsApp cost per message" sudah terisi 586 tanpa penjelasan.
- Langkah Quick Start bilang "Switch on events", padahal saklar Enabled sudah menyala dari awal.
- Saran: wizard 3 sampai 5 pertanyaan untuk WO (jenis usaha, pakai undangan digital?, pakai angpao?, terima DP?), sisanya di "Pengaturan lanjutan".

**4. Key internal di tabel Terminologi** (Medium)
- Kolom "Key" menampilkan `content.menu_events_operations_leads`, `content.event_term_event`, dst. Klien cukup lihat "Istilah bawaan → Istilah Anda".
- Positif: preset Wedding mengganti istilah dengan rapi (Pasangan, Mempelai, Termin DP dan pelunasan, Rundown hari-H).

**6. Preset istilah belum menyeluruh** (Medium)
- Setelah preset Wedding diterapkan: daftar acara berjudul "Weddings", kolom "Couple", tombol "Add Wedding". Bagus.
- Tapi sidebar tetap "Events", "Leads and Quotations"; dialog konfirmasi tetap "Create Event"; nomor dokumen tetap `EVT/2026/12/0001`.

**5. Daftar acara tidak ada di menu** (High)
- Menu Events > Events hanya berisi Event Calendar, Task Board, Tasks, Event Projects, Plan Templates.
- Halaman daftar acara `/events/event-records` hanya ketemu lewat tombol Open di Quick Start langkah "Create Your First Event".

**9. Copy form Tambah Acara kontradiktif** (Medium)
- Kotak kuning: "Prepare these first. These are needed before this document can be saved." Isinya tiga tombol yang semuanya bertanda *(Optional)*: Event Type, Event Package, Customer.
- Acara tetap tersimpan tanpa ketiganya, jadi kalimatnya menyesatkan.

**10. Tombol "Confirmed" di header** (Medium)
- Acara baru berstatus *Planning*, tapi tombol utama hijau di header bertuliskan "→ Confirmed". Klien bisa mengira itu status sekarang, atau menekannya tanpa sengaja.
- Saran: label "Tandai Terkonfirmasi" dengan dialog konfirmasi, atau taruh di menu aksi.

**11 dan 12. Detail acara di ponsel** (Low)
- Tooltip "Not available right now." menempel di atas tombol Open langkah Vendors dan tidak hilang.
- 18 tab horizontal; judul acara terpotong ("Pernikahan Andi & Sinta (Uji C").
- Positif: "Event journey" 10 langkah (Package → Quotation → Deposit → Vendors → Crew → Run sheet → Guests → Confirmed → Event day → Settlement) sangat membantu klien paham urutan kerja.

## Hal yang sudah bagus

- Landing cepat dimuat dan menjelaskan dengan jelas bahwa ini ERP lengkap untuk usaha Indonesia; harga transparan.
- Alur trial end-to-end jalan: daftar → menunggu → disetujui → status berubah sendiri → login.
- Preset terminologi Wedding (Pasangan, Mempelai, DP pernikahan) terasa sangat dekat dengan bahasa WO.
- Event journey di detail acara memandu langkah berikutnya.

## Quick wins (perbaikan cepat, dampak besar)

1. Perbaiki anchor `#contact` → `#kontak`, hapus menu Testimoni/Tim yang kosong.
2. Bawa `lang` dari halaman asal ke `/daftar` → `/subscribe`, dan jadikan bahasa pilihan saat daftar sebagai bahasa default aplikasi klien.
3. Isi key terjemahan yang bocor (cookie banner, sidebar, tab detail acara, label pengaturan acara).
4. Tambah menu "Daftar Acara" di Events > Events.
5. Tambah link ketentuan layanan dan kebijakan privasi di form langganan.
6. Geser tombol melayang "Field guide"/"Panduan isian" agar tidak menutupi tombol kirim.
7. Untuk paket WO, urutkan jalur Events paling atas di Quick Start dan pilih jenis usaha otomatis.
8. Tinjau ulang harga dan isi paket Event & Wedding Organizer dibanding Business.
