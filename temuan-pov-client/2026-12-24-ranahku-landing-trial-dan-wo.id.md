# Temuan Uji dari Sudut Pandang Calon Klien: Ranahku (Landing, Trial, Modul Wedding/Event Organizer)

- **Tanggal uji:** 2026-12-24
- **Penguji:** Claude (berperan sebagai calon klien), atas permintaan pemilik aplikasi
- **Lingkungan:** produksi `https://ranahku.web.id`, peramban Chromium, lebar layar sekitar 600 px (tampilan ponsel/tablet kecil)
- **Akun uji:** paket *Event & Wedding Organizer*, uji coba 14 hari, data dummy
  - Permintaan langganan: `ONB-202612-0008`, perusahaan "Bahagia Wedding & Event (Uji Coba)", cabang "Kantor Pusat"
  - Email kontak dummy: `client.wo.ujicoba@example.com` (sandi diisi sendiri oleh pemilik aplikasi, tidak dicatat di sini)
  - Acara uji yang dibuat:
    - `EVT/2026/12/0001` "Pernikahan Andi & Sinta (Uji Coba)", 2027-03-20 (macet, lihat #26)
    - `EVT/2026/12/0002` "Pernikahan Rizky & Ayu (Uji Coba)", 2027-04-17, paket "Paket Gold 300 Tamu" Rp 50.000.000, penawaran `QUO/2026/12/0001`
  - Data master dummy: jenis acara `WED` Pernikahan, paket Gold (DP 30%, pelunasan 70%), klien "Rizky & Ayu (Uji Coba)", vendor "Katering Contoh (Uji Coba)", 2 tamu tanpa nomor HP
  - Tidak ada undangan, WA, atau email yang dikirim. Jurnal pendapatan tidak diposting.
- **Catatan:** permintaan trial paket *Business* atas nama "Toko Maju Jaya (Uji Coba)" mungkin ikut terkirim sebelum jendela ditutup. Kalau muncul di panel owner, boleh ditolak.

Prioritas: **Critical** (alur terblokir atau data bocor) · **High** (calon klien bisa batal atau salah paham) · **Medium** (mengganggu, ada jalan lain) · **Low** (kosmetik).

## Ringkasan

| # | Area | Temuan | Prioritas |
| --- | --- | --- | --- |
| 1 | Trial / i18n | Tombol "Coba Gratis" (`/daftar`) membuang bahasa, halaman langganan tampil full Inggris; aplikasi setelah login juga full Inggris walau daftar dalam Bahasa Indonesia | High |
| 2 | Aplikasi / i18n | Key terjemahan mentah tampil ke klien: `Cookie banner message`, `Cookie banner opt-out`, `dashboardSidebar.title`, `Journey hint`, `Checkpoints tab`, dll. | High |
| 3 | Pengaturan Acara | Halaman *Term settings* berisi sekitar 100 saklar sekaligus, banyak label berbau developer ("... configured", "Config ...", "Revenue COA ID") | High |
| 4 | Pengaturan Acara | Tabel Terminologi menampilkan key internal (`content.menu_events_operations_leads`, dst.) ke klien | Medium |
| 5 | Navigasi Acara | *(dikoreksi)* Menu "Event List" baru muncul setelah halaman di-reload penuh; sebelum reload daftar acara hanya ketemu lewat Quick Start | Medium |
| 6 | Terminologi | *(dikoreksi)* Istilah Wedding di sidebar baru berubah setelah reload; dialog tetap "Create Event", nomor tetap `EVT/...` | Medium |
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
| 25 | Fitur bisnis | Di tenant trial paket WO, fitur "Do you organize events...?" mati dari awal; menu master acara tersembunyi | Critical |
| 26 | Detail Acara | Acara yang sudah dibuat tanpa paket tidak bisa diberi paket: tidak ada halaman edit, langkah Package → Open tidak bereaksi, Create quotation terkunci | Critical |
| 27 | Paket / termin | Isian termin tanpa label; sistem menerima DP jatuh tempo **setelah** pelunasan (DP 2027-04-17, pelunasan 2027-04-03) tanpa peringatan | High |
| 28 | Keuangan acara | DP dan pelunasan (total Rp 50 jt = 100%) tercatat, tapi termin klien tetap Paid Rp 0 / Pending, langkah Deposit tidak selesai, Summary "Paid Amount: Rp 0" | Critical |
| 29 | Keuangan acara | Tombol "Recognize revenue" aktif dan menawarkan posting jurnal untuk acara 4 bulan lagi (status Confirmed), tanpa peringatan | High |
| 30 | Penawaran | Penawaran dari acara: kolom Product "—", "Agreed Due Date" dijelaskan sebagai tanggal pengiriman, riwayat status ganda | Medium |
| 31 | Alur | Penawaran sudah diterima tapi Orders acara tetap Rp 0; perlu "Convert to sales order" yang tidak dijelaskan di journey | Medium |
| 32 | Kru | Langkah Crew buntu: pilihan Employee kosong, tidak ada jalan pintas tambah karyawan atau kru lepas | High |
| 33 | Vendor | Pilihan Vendor ikut menampilkan klien; baris vendor tanpa nama vendor, status mentah "requested", 5 ikon tanpa label | Medium |
| 34 | Tamu | Guest tag yang diisi saat tambah tamu tidak tersimpan; status awal "invited" walau belum ada undangan; Summary "3 / 250" (kursi) vs "Total invited: 2" (orang) | Medium |
| 35 | Status acara | Confirmed/Cancelled (lalu Running/Locked/Cancelled) berdampingan, semua hijau; dialog "confirm the status change?" tidak menyebut status tujuan | High |
| 36 | Kontak | Setelah Create, dialog tetap terbuka dengan isian lama dan daftar tidak ter-refresh; klien baru otomatis termin 30 hari | Low |
| 37 | i18n | Key mentah tambahan: `dashboardSearch.title`, `Journey hint`, `Hint`, `Price simulation hint`, "Checkpoints tab", "PromotionsSwitch On" | Medium |
| 38 | Navigasi | Tiga pohon menu tumpang tindih: Events, Event Master Data, Events & Activities | Medium |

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
- Koreksi: setelah reload, sidebar ikut berubah ("Prospective couples and proposals", "Weddings").
- Yang masih tertinggal: dialog konfirmasi tetap "Create Event"; nomor dokumen tetap `EVT/2026/12/0001`.

**5. Menu daftar acara baru muncul setelah reload** (Medium, dikoreksi)
- Koreksi dari versi pertama: setelah halaman di-reload penuh, sidebar Events > Weddings punya link "Event List".
- Masalah sebenarnya: setelah preset istilah diterapkan dan fitur acara dinyalakan, menu dan istilah sidebar tidak ikut berubah sampai pengguna me-reload. Klien yang tidak reload mengira menunya tidak ada.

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

### E. Alur WO ujung ke ujung (acara kedua)

Alur yang dijalankan di `EVT/2026/12/0002`: buat acara dengan jenis, paket dan pasangan → penawaran → diterima → DP → vendor → rundown → tamu dan RSVP → Confirmed → pelunasan → cek keuangan. Semua langkah jalan kecuali kru, tapi angka keuangan tidak nyambung.

**25. Fitur acara mati di tenant paket WO** (Critical)
- Business Case: klien membeli paket *Event & Wedding Organizer*, jadi modul acara harus siap pakai.
- Actual: di `/client-master/business-features`, pertanyaan "Do you organize events or activities for clients or participants?" dalam posisi mati. Pencarian menampilkan "Event Packages" di bawah "Switched Off Features".
- Dampak: menu Event Types, Event Packages, Event Settings tersembunyi; klien tidak bisa membuat paket.
- Setelah saklar dinyalakan dan disimpan ("Features in use · Updated successfully"), menu muncul.
- Saran: nyalakan otomatis sesuai paket yang dibeli.

**26. Acara lama tidak bisa diberi paket** (Critical)
- Acara `EVT/2026/12/0001` dibuat sebelum ada paket.
- Tidak ada halaman edit acara. Langkah journey "1. Package → Open" tidak bereaksi (juga setelah fitur dinyalakan).
- More Actions > Create quotation terkunci dengan pesan "Choose a package with a price before creating a quotation", tapi tidak ada tempat untuk memilih paket.
- Dampak: acara itu macet selamanya; satu-satunya jalan adalah membuat acara baru.

**27. Termin pembayaran tanpa label dan tanpa validasi urutan** (High)
- Di form paket, tiap baris termin punya dua isian angka tanpa label. Saya isi DP 30 / 0 dan Pelunasan 70 / 14.
- Ternyata angka kedua berarti "hari sebelum acara". Hasilnya DP jatuh tempo 2027-04-17 (hari-H) dan pelunasan 2027-04-03, jadi DP jatuh tempo **setelah** pelunasan.
- Penawaran mencetak "DP 30% (0 Days before the event) Pelunasan 70% (14 Days before the event)" tanpa peringatan.
- Saran: beri label "% dari total" dan "hari sebelum acara", dan tolak termin yang urutannya terbalik.

**28. Pembayaran klien tidak menempel ke termin** (Critical)
- Record advance: DP Rp 15.000.000, lalu pelunasan Rp 35.000.000 (total 100% dari Rp 50.000.000).
- Tab Finance: "Advances Received Rp 50.000.000", tapi juga "Advances Remaining: Rp 50.000.000".
- Tabel Client terms: DP dan Pelunasan tetap Paid Rp 0, status Pending.
- Journey: langkah "3. Deposit" tetap belum selesai. Summary: "Orders Rp 0, Paid Amount: Rp 0".
- Form Record advance hanya Amount, Date, Notes: tidak ada pilihan termin, metode bayar, atau akun kas/bank, dan Amount diawali 0, bukan sisa termin.
- Dampak: WO tidak bisa tahu klien sudah lunas atau belum dari layar acara.

**29. Pengakuan pendapatan bisa dilakukan sebelum acara** (High)
- Setelah DP pertama, tombol "Recognize revenue" langsung aktif (saat status masih Planning dan Confirmed).
- Dialognya: "Recognize the revenue for this event. This posts the journal entry." untuk acara 2027-04-17, tanpa peringatan.
- Saya menekan Cancel, jadi jurnal tidak terposting.
- Saran: aktif hanya setelah status acara selesai atau tanggal acara lewat; uang muka tetap di akun uang muka.

**30. Dokumen penawaran dari acara** (Medium)
- `QUO/2026/12/0001` dibuat otomatis dari paket: totalnya benar Rp 50.000.000.
- Kolom Product dan Unit berisi "—"; nama paket tidak muncul di baris.
- Dialog terima penawaran meminta "Agreed Due Date: The delivery due date agreed with the customer.": istilah retail, padahal untuk acara cukup tanggal acara.
- Riwayat status tercatat tiga baris: Draft → Approved, Approved → Awaiting Customer Response, dan Draft → Awaiting Customer Response (dobel).
- Valid Until otomatis 14 hari.

**31. Setelah penawaran diterima, Orders tetap kosong** (Medium)
- Journey menandai Quotation selesai, tapi Orders di Summary tetap Rp 0.
- Tombol "Convert to sales order" ada di halaman penawaran, tapi journey tidak menyebut langkah ini. Klien WO tidak tahu harus ke mana.

**32. Langkah Crew buntu** (High)
- Tab Wedding crew: pilihan Employee kosong ("No data").
- Tidak ada tombol tambah karyawan atau pilihan kru lepas/freelance dari layar acara. Saya tidak membuat karyawan karena form HR biasanya meminta data identitas.
- Saran: jalan pintas "Tambah kru" (nama + peran + HP) tanpa harus lewat modul HR penuh.

**33. Vendor acara** (Medium)
- Pilihan Vendor menampilkan klien juga ("Rizky & Ayu (Uji Coba)", "Pelanggan Umum"), bukan hanya Supplier.
- Isian tanggal dan biaya tanpa label (hanya placeholder tanggal dan angka 0).
- Tabel vendor tidak menampilkan nama vendor, hanya kategori "Katering". Status tampil mentah "requested". Lima ikon aksi tanpa tooltip.
- Positif: biaya rencana vendor langsung masuk ke Cost breakdown dan Margin (Rp 30.000.000, 60%).

**34. Daftar tamu dan RSVP** (Medium)
- Guest tag yang diisi saat Add tidak tersimpan (kolom tetap "-").
- Status RSVP awal "invited" walau belum ada undangan yang dikirim. Lebih tepat "Belum diundang".
- Summary "Guests 3 / 250" menghitung kursi, sedangkan Guest list "Total invited: 2" menghitung orang. Label perlu dibedakan.
- Urutan baris berubah setelah RSVP diubah, rawan salah klik baris.
- Positif: Set RSVP manual jalan; statistik Responded, Pending, Attending seats langsung ter-update; hitung mundur RSVP deadline tampil.

**35. Tombol status acara rawan salah tekan** (High)
- Header saat Planning: "→ Confirmed" dan "→ Cancelled" berdampingan, sama-sama hijau. Saat Confirmed: "Running", "Locked", "Cancelled" berdampingan.
- Dialog konfirmasi hanya "Do you want to confirm the status change?" tanpa menyebut status tujuan.
- Saran: Cancelled berwarna merah dan di menu terpisah; dialog menyebut "Ubah status ke Cancelled?".

**36. Form kontak** (Low)
- Setelah Create sukses, dialog tetap terbuka dengan isian lama dan tombol Create mati; daftar kontak belum ter-refresh sampai halaman dibuka ulang.
- Klien (Customer) baru otomatis mendapat Payment Term 30 hari.

**37. Key terjemahan mentah tambahan** (Medium)
- Dialog pencarian: `dashboardSearch.title`, `dashboardSearch.description`.
- Detail acara: "Journey hint", "Hint" (rundown), "Price simulation guests", "Price simulation hint", "Price simulation cost is not filled in.", tab "Checkpoints tab", "Change requests tab", "Gifts tab".
- Hasil pencarian fitur mati: "PromotionsSwitch On", "Event PackagesSwitch On" (label dan tombol menempel).

**38. Menu acara tumpang tindih** (Medium)
- Ada tiga pohon menu: Events, Event Master Data, Events & Activities. Awalnya Event Setup hanya berisi Activity Types.
- Saran: satu menu "Wedding" dengan sub Daftar, Kalender, Paket, Pengaturan.

**Yang berjalan baik di alur ini**
- Form Add Wedding dengan Event type, Wedding package, dan Couple langsung membuat journey Package selesai.
- Penawaran otomatis dari paket, lengkap dengan termin.
- Rundown: field Day, Time, Duration, Location, Owner, Vendor, Remind before, Contingency; pilihan vendor hanya vendor acara itu. Sangat cocok untuk WO.
- Pengingat RSVP deadline dan statistik tamu jelas.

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
9. Nyalakan fitur acara otomatis untuk tenant paket WO (#25).
10. Hubungkan Record advance ke termin klien dan langkah Deposit (#28).
11. Kunci "Recognize revenue" sampai acara selesai (#29).
12. Beri label isian termin dan tolak termin yang urutannya terbalik (#27).
