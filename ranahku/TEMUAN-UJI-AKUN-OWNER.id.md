---
title: Ranahku — Temuan Uji Satu Akun (Owner/Admin) via Browser
description: Catatan hasil uji jalur 00a memakai satu akun owner (Taufit, lgrtaufit@gmail.com) di https://ranahku.web.id, cabang "Ranahku · Kantor Utama". Setiap temuan memakai format enam bagian dari berkas 06 dan diberi ID TM-xxx agar mudah dirujuk Claude di VS Code.
---

# Temuan Uji Akun Owner — Ranahku

> Dimulai 2026-12-24. Penguji: Claude (browser pane). Akun: Taufit (platform owner + peran Admin). Database produksi: perubahan data uji
> TIDAK DIHAPUS (arahan owner 2026-12-24: data uji dipakai pemeriksa untuk menelusuri bug); data uji dicatat di tiap temuan. Sesi yang butuh akun lain ditandai **DILEWATI (butuh akun lain)**.
>
> **Status temuan:** 🔴 belum diperiksa · 🟡 sedang diperiksa · 🟢 selesai diperbaiki. Pemeriksa (Claude di VS Code) mengubah status dan menulis catatan perbaikan di bawah tiap temuan.
> Putaran 2026-12-24: 🟢 inti temuan selesai di kode; 🟡 sudah diperiksa, masih ada butir tersisa (disebut di catatan). Perbaikan kode baru terasa **setelah deploy**.
> Format: Business Case, Expected, Actual, Gap, Business Impact, Priority.

## Ringkasan Progres Sesi

| Sesi | Hasil | Catatan |
| --- | --- | --- |
| B01 | Sebagian | BK1.1 OK; BK1.2–BK1.4 TERBLOKIR (lihat TM-001) |
| B02 | Sebagian | BD5 OK (pesan jelas); BD3 gagal ditolak tapi pesan tidak jelas (TM-003); BD4 tidak bisa lewat UI (pilihan jenis berupa dropdown) |
| B03 | Sebagian | BD1 OK ("Kode sudah digunakan" langsung saat mengetik); BD2 OK ("Kode jenis akun harus unik per cabang"); Y5/Y6/BK2.6/BK4.1 dibuka, temuan TM-011 sampai TM-014; BK4.2 belum |
| B03 (BK4.2) | Selesai | Terapkan template PPh 15 yang sudah ada: tidak membuat duplikat (jumlah tetap 13), toast tetap "Pajak · Berhasil dibuat." (TM-012) |
| B04 | Sebagian | AA1 OK (PSAK 14: LIFO tidak ada; US GAAP: LIFO muncul); AA5 OK (pilihan "Izinkan penutupan ke akun lain" + akun penutup 5-201 tersimpan); AA9 pilihan "Wajibkan pemilihan lot"/"lot terbaru" tersedia, uji pengiriman di sesi C; AA2 belum |
| B05 | Sebagian | Gudang: kode duplikat DITERIMA (TM-017); BH1 (cabang lain) API-only; master restoran (Area/Meja/Kitchen) belum |
| B06 | Sebagian | Kontak: email tidak valid ditolak dengan "Email tidak valid" (OK); label kolom campur Inggris (TM-022); BD16/Y12/BK2.9/BK4.6 belum |
| B07 | Sebagian | BD15 GAGAL: SKU duplikat menghasilkan HTTP 500 (TM-020); daftar satuan duplikat (TM-021); Y3/Y4/Z10/BK4.3 belum |
| B07 lanjutan | Sebagian | Y3: modifier & grup ada tapi tidak terpasang ke menu mana pun (TM-024); Y4: resep berisi bahan tidak masuk akal dan dropdown bahan memuat paket langganan/menu (TM-023); prasyarat produk bahan segar (Sayur Campur, Ayam Potong, Telur Ayam) belum ada |
| B07 Z10 | OK | Cetak Label: tiga jenis kertas (Grid Bebas A4, Lembar stiker, Gulungan label), pratinjau ikut berubah, URL bersih tanpa id mentah, barcode tampil |
| B08 | Berjalan | Karyawan: validasi nama depan OK, dialog konfirmasi simpan OK; NIK 3 digit diterima (TM-025). Departemen: 14 data, lihat TM-026. Jabatan: gaji min > maks DITOLAK dengan pesan jelas (OK); jabatan valid `Jabatan Uji Gaji Terbalik` (Keuangan, 9.000.000-12.000.000) dibuat, total 37 |
| B08 Konfigurasi HRM | Dilihat | Peringatan tumpang tindih siklus gaji (TM-027); 13 pengaturan berbeda dari bawaan; tidak ada perubahan disimpan |
| B09 Rekening bank | Berjalan | AO1 dilihat; BD13: dropdown akun COA hanya memuat akun kas/bank (OK); rekening IDR dengan akun COA USD diterima (TM-028) |
| B09 Saldo awal | Sebagian | BD18: saldo Kas Kecil 3.000.000 dibuat (TM-029); BD21: input teks "abc" ditolak/dikosongkan oleh field (OK); duplikat akun+periode ditolak dengan pesan jelas "Ubah saldo tersebut" (OK). BD17, BD19, BD20, BD22-BD28, BJ8/BJ9 belum |
| B10 Konfigurasi Sales | Dilihat | Konfigurasi Penjualan dibaca (tidak diubah); Konfigurasi Jurnal Penjualan: pemetaan Piutang Usaha ke akun sewa aplikasi (TM-030) |
| B11 Kasir POS | Sebagian | Konfigurasi POS dibuka (tidak diubah); Mesin Kasir: kode duplikat `CR001` ditolak jelas (OK); mesin valid `CRUJI01` dibuat (TM-031 observasi) |
| B05/B12 Restoran master | Sebagian | Area Restoran: kapasitas -5 ditolak tapi pesan Inggris (TM-033); area valid `Area Uji Kapasitas Negatif` (kapasitas 20) dibuat. Meja (Tabel), Stasiun Dapur, Konfigurasi Restoran belum |
| B05/B12 Meja Restoran | Sebagian | Nomor meja duplikat ditolak "Nomor meja harus unik per cabang" (OK); kapasitas 0 ditolak (pesan Inggris); area wajib; meja valid `UJI-T1` (Lantai 1, kapasitas 4) dibuat. QC string dimulai (TM-034) |
| B12 Restoran | Selesai dilihat | Stasiun Dapur: `UJI Stasiun Pastry` dibuat. Konfigurasi Restoran: biaya layanan 150 ditolak (tidak tersimpan, nilai asli 0 dan menit persiapan 15 utuh); string QC dicatat di TM-034 |
| B13 Pembelian | Berjalan | Konfigurasi Pembelian dibaca, judul halaman salah ("Konfigurasi Jurnal"), string QC di TM-034 |
| B16 Persetujuan | Awal | Kotak masuk dilihat (TM-035); halaman Workflow Config/Threshold belum ditemukan di sidebar |
| B16 Persetujuan (lanjut) | Dilihat | Konfigurasi Alur Persetujuan dibuka lewat pencarian global (halaman tidak ada di sidebar Persetujuan); nama/deskripsi Inggris; TM-036 |
| B16 Y8 | Selesai | Batas Nominal: nominal -5 ditolak (pesan Inggris); batas valid `Job Application` Rp 1.000.000 dibuat (data uji). 3 batas lama berlabel "UJI-RNH ambang uji" |
| C01 Pesanan Pembelian | Sebagian | Validasi pemasok/item wajib OK, qty negatif ditolak BE (TM-037), PO 0005 dibuat dan diajukan; persetujuan butuh peran lain (dilewati) |
| C01 Permintaan Pembelian | Sebagian | Validasi SKU/satuan OK; PR 0001 dibuat; tanggal dibutuhkan mundur memberi toast kosong (TM-038); belum diajukan/dikonversi |
| C01 Penawaran dan Penerimaan (daftar) | Selesai daftar | TM-039; form buat penawaran dan GR belum diuji karena PO belum disetujui |
| C01 Form Penerimaan Barang | Selesai | qty > sisa ditolak inline; PO belum disetujui ditolak server (TM-040); GR sungguhan tidak bisa dibuat |
| C01 Persetujuan PO/PR | Selesai | Ganti peran via sidebar, PO 2 langkah dan PR disetujui (TM-041). Retur Pembelian dibuat (label "Struk" salah istilah, qty > sisa ditolak) |
| C01 Penerimaan Barang | Selesai | GR 0001 dibuat, diajukan, diekspor ke jurnal (TM-042) |
| C01 Faktur dan Pembayaran Pembelian | Selesai | PO->GR->INV->PAY lengkap, semua terjurnal (TM-043). Sisa C01: Faktur Biaya, Blanket Agreement, Batch RFQ, Penawaran (form), Retur diajukan |
| C01 Retur Pembelian (alur) | Selesai | Ajukan, Selesaikan, Ekspor jurnal, ekspor ulang berhasil (TM-044) |
| C01 Faktur Biaya Logistik | Selesai | TM-045 |
| C01 Perjanjian Induk | Selesai | TM-046 |
| C01 Jadwal Berulang | Selesai | TM-047 |
| C01 Konfigurasi Pembelian | Selesai (dibaca) | TM-048 |
| C01 Penawaran Pembelian (buat, harga, ajukan) | Selesai | TM-049 |
| C02 Menu Penjualan (urutan) | Selesai | TM-050; dokumen penjualan belum diuji |
| B02 lanjutan | Berjalan | BD11 OK (kurs 0 ditolak, tapi pesan Inggris, TM-007); tahun uji `FY-TEST` (01 Jan–31 Des 2027, Aktif) dibuat; label periode sidebar berubah salah (TM-005); BD10 OK (Bulanan FY-TEST = 12 periode, total 24); BD9 dilihat: Buat Periode memperingatkan "akan mengganti semua periode yang ada" (tidak ditolak, by design); BD7/BD8 dan sisanya belum |

## Temuan

### TM-001 — Kunci `date_format` tidak ada di Pengaturan Cabang (BK1.2–BK1.4 tidak bisa diuji) 🟢

- **Lokasi uji:** Sesi B01, butir BK1.2; halaman `client-master/branch-setup`, cabang Ranahku · Kantor Utama.
- **Business Case:** Admin ingin mengganti format tanggal cabang (mis. `YYYY-MM-DD`) lewat Pengaturan Cabang.
- **Expected:** Ada baris `date_format` (nilai global `DD-MM-YYYY`) yang bisa ditimpa per cabang (`AppSetupSeeder.php:44` mendefinisikannya).
- **Actual:** Pencarian "date" di Pengaturan Cabang hanya menampilkan 5 baris (`journal_date_follows_document_date`, `bank_match_date_tolerance_days`, `rental_availability_by_date`, `learning_auto_update_competency`, `business_start_date`). `date_format` dan pencarian "format" menghasilkan "No data". Total baris 593.
- **Gap:** Kemungkinan seeder `AppSetupSeeder` belum dijalankan di database ini, atau halaman menyaring kunci tersebut. Format tanggal tidak bisa diubah dari UI.
- **Business Impact:** Klien tidak bisa memilih format tanggal; BK1.2–BK1.4 dan BO6 tidak bisa diuji.
- **Priority:** Medium
- **Untuk pemeriksa:** cek apakah baris `app_setups.date_format` ada di DB produksi (owner yang menjalankan seeder). Bila ada, periksa kenapa tidak tampil di `branch-setup`.

> **Catatan perbaikan (Claude, 2026-12-24):** `date_format` sekarang pengaturan tingkat cabang (seeder dan migrasi `2027_01_03_000100`). Setelah deploy, tekan **Sinkronkan** di Pengaturan Cabang agar barisnya muncul untuk cabang lama. Uji ulang BK1.2–BK1.4.

### TM-002 — Label Pengaturan Cabang masih berbahasa Inggris campuran 🟢

- **Lokasi uji:** `client-master/branch-setup`, tab Semua.
- **Business Case:** Admin Indonesia membaca daftar pengaturan.
- **Expected:** Semua label berbahasa Indonesia (aturan `trans()`).
- **Actual:** Contoh: "Default Purchase Invoice Status Id", "Default Purchase Return Completed Status Id", "Default Quotation Cancelled Status Id", "Default Stock Adjustment Posted Status Id", "Default Quotation Converted Status Id", "Default Quotation Customer Declined Status Id" tampil Inggris, sementara baris lain ("ID Status Penerbitan Sebagian Permintaan GA Default") sudah Indonesia.
- **Gap:** Label tidak konsisten; kemungkinan terjemahan key belum ada untuk kode setup tersebut.
- **Business Impact:** Pengalaman pengguna tidak konsisten.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Baris terjemahan yang hilang untuk label pengaturan dibuat oleh migrasi yang sama; bahasa Indonesianya terisi oleh langkah terjemah saat deploy.

### TM-003 — Duplikat kode mata uang ditolak (422) tetapi toast hanya "Terjadi Kesalahan" tanpa alasan 🟢

- **Lokasi uji:** Sesi B02, butir BD3; `client-master/currencies` → Tambah Mata Uang, kode `IDR` (sudah ada).
- **Business Case:** Admin tidak sengaja menambah mata uang yang kodenya sudah ada.
- **Expected:** Ditolak dengan alasan jelas (mis. "Kode mata uang sudah dipakai"), seperti Unit Bisnis yang menampilkan "Kode unit bisnis harus unik per cabang" (BD5).
- **Actual:** Server membalas 422 (data tidak terbuat, sesuai harapan), tetapi toast hanya berjudul "Terjadi Kesalahan" tanpa isi pesan, dan tidak ada pesan error di bawah kolom Kode. Diulang dua kali, hasil sama (menunggu 4 detik).
- **Gap:** Pesan validasi duplikat tidak sampai ke pengguna.
- **Business Impact:** Pengguna bingung apa yang harus diperbaiki.
- **Priority:** Low
- **Untuk pemeriksa:** cek respons 422 `Currencies` store/validator: apakah `message` kosong atau FE tidak menampilkan `errors`.

> **Catatan perbaikan (Claude, 2026-12-24):** Alasan gagal dari server sekarang tampil di pemberitahuan (berlaku untuk semua halaman, bukan hanya Mata Uang).

### TM-004 — Format tampilan mata uang IDR/JPY menampilkan pemisah desimal menggantung 🟢

- **Lokasi uji:** `client-master/currencies`, kolom Format.
- **Actual:** IDR tampil `1.000,` dan JPY `1,000.` (jumlah desimal 0 tetapi pemisah desimal tetap dicetak); mata uang lain `1,000.00`.
- **Expected:** Dengan 0 desimal, contoh format cukup `1.000` dan `1,000`.
- **Business Impact:** Kosmetik; contoh format membingungkan.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Contoh format tanpa desimal tidak lagi menyisakan pemisah di belakang.

### TM-005 — Label periode di sidebar berubah menjadi "FY-TEST · December 2026" setelah membuat tahun fiskal 2027 🟢

- **Lokasi uji:** Sesi B02; `client-master/fiscal-year` lalu semua halaman (pil di atas sidebar).
- **Business Case:** Admin menyiapkan tahun fiskal 2027 (kode `FY-TEST`, 01 Jan 2027 – 31 Des 2027, status Aktif) sementara hari ini 24 Des 2026.
- **Expected:** Pil periode tetap `RNK-FY-2026 · December 2026` karena tanggal hari ini masuk tahun fiskal 2026; tahun 2027 belum berjalan.
- **Actual:** Sebelum pembuatan pil menampilkan `RNK-FY-2026 · December 2026`; sesudahnya `FY-TEST · December 2026` (kode tahun fiskal baru dipadu dengan bulan Desember 2026, padahal periode itu bukan milik FY-TEST).
- **Gap:** Penentuan "tahun fiskal aktif" tampaknya mengambil tahun fiskal berstatus Aktif terbaru, bukan yang rentang tanggalnya memuat hari ini. Dua tahun fiskal bisa Aktif bersamaan tanpa peringatan.
- **Business Impact:** Pengguna melihat konteks periode yang salah; bila dokumen memakai tahun fiskal aktif ini, jurnal bisa tertaut ke tahun yang salah.
- **Priority:** High (perlu dipastikan dampak ke pembuatan jurnal)
- **Untuk pemeriksa:** cari sumber label pil periode (resolusi periode berjalan, mode "Periode Saat Ini Otomatis") dan apakah menyaring `start_date <= today <= end_date`. Data uji `FY-TEST` masih ada di cabang Ranahku; hapus setelah verifikasi (netralisasi).

> **Catatan perbaikan (Claude, 2026-12-24):** Label mengikuti tahun fiskal yang rentang tanggalnya memuat hari ini. Data uji `FY-TEST` masih ada.

### TM-006 — Tooltip "Saat ini tidak tersedia." tertinggal di layar setelah modal ditutup 🟢

- **Lokasi uji:** Mata Uang, Unit Bisnis, Tahun Fiskal; setelah menekan Buat/Simpan pada modal.
- **Actual:** Tooltip "Saat ini tidak tersedia." (alasan tombol Buat tidak aktif saat memproses) tetap tampil sebagai elemen melayang di halaman setelah modal tertutup, terlihat di screenshot setelah FY-TEST dibuat.
- **Expected:** Tooltip hilang bersama tombolnya.
- **Business Impact:** Kosmetik, tetapi membingungkan.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Tooltip tidak lagi tertinggal setelah modal ditutup.

### TM-007 — Pesan validasi kurs 0 berbahasa Inggris dan memakai nama field teknis 🟢

- **Lokasi uji:** Sesi B02, butir BD11; Kurs Valuta Asing → Tambah, USD, kurs `0`.
- **Actual:** Ditolak (422, benar), toast: "Rate to base minimal bernilai 0.000001." (nama field `Rate to base` tidak diterjemahkan).
- **Expected:** "Kurs ke mata uang dasar minimal 0,000001" (label sesuai kolom "Kurs ke Mata Uang Dasar").
- **Priority:** Low
- **Untuk pemeriksa:** tambahkan `attributes()` pada validator kurs.

> **Catatan perbaikan (Claude, 2026-12-24):** Nama isian pada pesan validasi server diterjemahkan ("kurs ke mata uang dasar").

### TM-008 — Nama periode dan jenis durasi di Periode Akuntansi tidak diterjemahkan 🟢

- **Lokasi uji:** `client-master/accounting-period`.
- **Actual:** Nama periode `January 2026`, `February 2026` dst. (Inggris) dan kolom Jenis Durasi `monthly`. Judul kolom ganda bernama "Periode".
- **Expected:** Nama periode dan jenis durasi mengikuti bahasa pengguna (`Januari 2026`, `Bulanan`); header kolom dibedakan (mis. "Kode Periode" dan "Rentang").
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Periode yang **baru dibuat** memakai nama bulan sesuai bahasa; jenis durasi dan judul kolom diperbaiki. Nama periode lama tidak diubah (data tersimpan).

### TM-009 — Form tanggal memakai format campuran (native `mm/dd/yyyy`) 🟡

- **Lokasi uji:** Tahun Fiskal → Tambah (Tanggal Selesai) dan Kurs → Tambah (Tanggal Kurs).
- **Actual:** Input tanggal browser menampilkan `mm/dd/yyyy` (mis. `12/24/2026`), sedangkan daftar memakai `DD-MM-YYYY` / `01 Jan 2027`; di form yang sama Tanggal Mulai berupa Tahun + Bulan sedangkan Tanggal Selesai tanggal penuh.
- **Expected:** Format input mengikuti `date_format` cabang (lihat TM-001) atau konsisten.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Tidak diubah. Format `mm/dd/yyyy` berasal dari input tanggal bawaan peramban yang mengikuti bahasa peramban, bukan dari aplikasi. Menggantinya berarti mengganti semua input tanggal; perlu keputusan owner.

### TM-010 — Toast sesudah "Buat Periode" bertuliskan "Tahun Fiskal · Berhasil dibuat." 🟢

- **Lokasi uji:** Tahun Fiskal → menu baris → Buat Periode (Bulanan, FY-TEST).
- **Actual:** Toast hijau "Tahun Fiskal · Berhasil dibuat." muncul bersama panel "Periode akuntansi berhasil dibuat."; tahun fiskal tidak baru dibuat.
- **Expected:** Toast menyebut periode ("12 periode akuntansi dibuat").
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Pemberitahuan menyebut jumlah periode akuntansi yang dibuat.

### TM-011 — Tombol Simpan/Buat nonaktif selalu memakai tooltip generik "Saat ini tidak tersedia." tanpa alasan 🟡

- **Lokasi uji:** Bagan Akun → Tambah (Simpan nonaktif karena kode duplikat dan Jenis kosong); modal Mata Uang, Unit Bisnis, Jenis Akun, Tahun Fiskal saat memproses.
- **Expected:** Standar FE #3: tombol nonaktif punya `UTooltip` berisi alasan spesifik (mis. "Kode sudah digunakan", "Jenis wajib diisi").
- **Actual:** Semua tombol nonaktif menampilkan teks yang sama "Saat ini tidak tersedia." Pada kasus form Bagan Akun, tombol Simpan tetap abu-abu tanpa tahu apa yang kurang (pesan "Kode sudah digunakan" hanya di bawah kolom Kode; kolom Jenis kosong tidak ditandai merah).
- **Catatan:** Ini juga penyebab TM-006: tooltip yang sama tertinggal terlihat di layar setelah modal ditutup.
- **Priority:** Medium

> **Catatan perbaikan (Claude, 2026-12-24):** Tombol nonaktif kini terlihat jelas dan tombol navbar menampilkan alasannya. Sebagian tombol di modal masih memakai tooltip umum.

### TM-012 — Pajak ganda: PPN Keluaran/Masukan 11% muncul dua kali dengan kode berbeda 🟢

- **Lokasi uji:** Sesi B03, BK4.1; `client-master/taxes` (13 baris).
- **Actual:** `PPN Keluaran 11%` ada sebagai `PPN_KELUARAN` (dibuat 27-11-2026) dan `PPN-OUT` (10-09-2026); `PPN Masukan 11%` sebagai `PPN_MASUKAN` dan `PPN-IN`. Nama sama, tarif sama.
- **Expected:** Satu pajak per jenis; penerapan "Gunakan Template" seharusnya mengenali padanan lama.
- **Business Impact:** Pengguna memilih pajak yang salah di dokumen; laporan PPN bisa terpecah atau terhitung ganda bila akun pajak berbeda.
- **Priority:** Medium
- **Untuk pemeriksa:** cek logika penerapan template pajak (deteksi duplikat berdasarkan nama/tarif/jenis) dan akun pajak kedua pasang.

> **Catatan perbaikan (Claude, 2026-12-24):** Template yang kode atau nama+tarifnya sudah ada dilewati. Pasangan PPN ganda yang sudah tersimpan tidak dihapus (periksa akun pajaknya, lalu nonaktifkan salah satu).

### TM-013 — Jenis Jurnal Umum: dua entri bernama sama "Adjustment Journal" dan deskripsi Inggris/campur 🟡

- **Lokasi uji:** `client-master/general-journal-type`.
- **Actual:** Ada dua baris "Adjustment Journal" (deskripsi "Update bulk untuk adjustment" dan "Dipakai untuk penyesuaian akhir bulan"). Deskripsi jenis otomatis (Restaurant, Rental, POS, HRM, Sales, Inventory, Purchase Journal) berbahasa Inggris, dua lainnya campur ("Dipakai untuk entri journal manual").
- **Expected:** Nama unik; deskripsi Indonesia.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Nama jenis jurnal wajib unik per cabang, dan deskripsi bawaan yang baru berbahasa Indonesia. Dua entri "Adjustment Journal" dan deskripsi lama tidak diubah; rapikan lewat halamannya.

### TM-014 — Jenis Akun menampilkan "Balance Sheet", "Income Statement", "none" (Inggris); saldo Bagan Akun memakai format tanpa Rp 🟢

- **Lokasi uji:** `client-master/chart-of-account-type` (kolom Grup Laporan, Jenis Satuan Default), `client-master/chart-of-accounts` (kolom Saldo).
- **Actual:** Kolom Grup Laporan "Balance Sheet"/"Income Statement" padahal formulir menyebut "Neraca"; Jenis Satuan Default "none". Saldo di Bagan Akun tampil `15,000,000` (pemisah koma Inggris) padahal mata uang dasar IDR memakai pemisah titik (`1.000,` di Mata Uang) dan Kurs memakai `18.229,00`.
- **Expected:** "Neraca"/"Laba Rugi", "Tidak ada"; angka mengikuti format mata uang cabang.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Grup Laporan dan Jenis Satuan diterjemahkan; saldo memakai format Indonesia.

### TM-015 — Pemetaan "Persediaan dalam Perjalanan (Kliring Antar Gudang)" memakai akun yang sama dengan Persediaan (1-130) 🟡

- **Lokasi uji:** Persediaan → Konfigurasi → Pengaturan Persediaan Lanjutan → Pemetaan Akun Jurnal Persediaan.
- **Business Case:** Transfer stok antar gudang yang sudah dikirim tapi belum diterima.
- **Expected:** Akun transit tersendiri (mis. "Persediaan dalam Perjalanan") agar nilai barang di jalan terlihat di neraca dan bisa dikliring.
- **Actual:** Fungsi "Persediaan" dan "Persediaan dalam Perjalanan" dua-duanya `1-130 — Persediaan Barang Toko`. Bagan Akun cabang Ranahku juga tidak memiliki akun transit khusus.
- **Gap/Impact:** Nilai transit tersembunyi di akun persediaan toko; rekonsiliasi transfer tidak terlihat. Terutama relevan untuk transfer gudang rumah makan (akun 1-131) vs toko (1-130).
- **Priority:** Medium
- **Untuk pemeriksa:** cek `Petakan Otomatis dari Bagan Akun` dan seeder pemetaan; mungkin bawaan memilih akun pertama yang cocok.
- **Netralisasi uji (PENTING):** Pada uji AA5 gw mengubah Konfigurasi Persediaan cabang Ranahku: "Selisih Harga Pembelian dari Biaya Standar" = *Izinkan penutupan ke akun lain di akhir periode* dan "Akun penutup selisih" = `5-201`. Nilai awal: *Biarkan di akun selisih*, akun penutup kosong. Kembalikan setelah uji Close Purchase Variance.

> **Catatan perbaikan (Claude, 2026-12-24):** Halaman kini memperingatkan bila akun transit sama dengan akun persediaan. **Tindakan owner:** buat akun "Persediaan dalam Perjalanan" dan petakan; kembalikan "Selisih Harga Pembelian" ke *Biarkan di akun selisih* dengan akun penutup kosong.

### TM-016 — Penerapan template yang sudah ada menampilkan toast "Berhasil dibuat" padahal tidak ada yang dibuat 🟡

- **Lokasi uji:** Pajak → Gunakan Template → pilih "PPh 15" (sudah ada, kode `PPH15`) → Terapkan.
- **Actual:** Tidak ada baris baru (tetap 13), tetapi toast "Pajak · Berhasil dibuat.". Daftar template juga tidak menandai template yang sudah dipakai, dan dua template berkode sama `PPH22` ("PPh 22" dan "PPh 22 Penjualan ke Pem.").
- **Expected:** Toast "0 dibuat, 1 dilewati (sudah ada)"; template yang sudah dipakai ditandai/dinonaktifkan; kode template unik.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Toast menyebut jumlah dibuat dan dilewati, dan template yang sudah dipakai ditandai. Dua template berkode sama `PPH22` di data bawaan belum diubah.

### TM-023 — Dropdown "Bahan baku" resep memuat paket langganan, layanan sewa, dan menu jadi; resep berisi bahan tidak relevan 🟢

- **Lokasi uji:** Produk dan Harga → Resep Produk → Tambah Resep → Komponen → Bahan baku (Y4).
- **Expected:** Hanya produk stok (bahan/barang), bukan jasa/paket/menu jadi, yang bisa jadi bahan; pengurangan stok dan HPP memakai bahan nyata.
- **Actual:** Dropdown menampilkan semua SKU (±30), termasuk paket langganan/jasa (`Paket Pro — PKT-PRO`, `Paket Usaha (Tahunan) — PKT-TAHUN-USAHA`, `Sewa Jangka Pendek — PKT-SEWA-HARI`, `Pendampingan Awal`) dan menu jadi (`Nasi Goreng Spesial`, `Ayam Bakar + Nasi + Lalapan`). Tiga resep yang ada: "Paket Nasi Ayam Komplit" → `Paket Usaha (Tahunan) × 1`; "Soto Ayam Nasi" → `Sabun Mandi Batang (pak isi 4) × 1`; "Ayam Bakar + Nasi + Lalapan" → `Minyak Goreng 2 L × 0.05`. Tidak ada produk bahan segar (ayam, telur, sayur).
- **Business Impact:** Stok bahan dan HPP restoran salah; resep dengan paket langganan mengurangi/menilai barang yang bukan stok.
- **Priority:** Medium
- **Untuk pemeriksa:** filter sumber opsi komponen berdasarkan tipe produk (stok, bukan jasa, bukan menu); validasi di BE; tinjau data resep contoh cabang Ranahku.

> **Catatan perbaikan (Claude, 2026-12-24):** Jasa dan menu jadi tidak lagi ditawarkan sebagai bahan atau barang beli. Penyaringan bergantung pada tanda produk: PKT-* perlu ditandai jasa dan tidak bisa dibeli, MNU-* tidak bisa dibeli (keputusan data owner). Resep contoh yang salah tidak diubah.

### TM-024 — Modifier dan grup opsi menu tidak terhubung ke menu mana pun; penamaan tidak konsisten 🟡

- **Lokasi uji:** Modifikasi Produk dan Grup Modifikasi Produk (Y3).
- **Actual:** Tiga grup ("Ukuran Minuman 0–1", "Level Pedas 0–1", "Tambahan 0–3") semuanya "Dipakai oleh Item Menu: 0". Level Pedas minimal 0 (tidak wajib) padahal skenario meminta pilih satu. Semua modifier berjenis "Add-on", kolom Wajib "Tidak Ada Data". Menu "Modifikasi Produk" membuka halaman "Modifier Produk"; menu "Grup Modifikasi Produk" membuka "Grup Opsi Menu".
- **Expected:** Grup terpasang ke menu; penamaan menu = judul halaman.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Tidak diubah. Grup belum dipasang ke menu (data) dan penamaan menu belum diseragamkan.

### TM-025 — NIK karyawan tidak divalidasi (3 digit diterima); jenis kelamin tampil "Male" 🟢

- **Lokasi uji:** Hrm → Karyawan → Tambah Karyawan (B08).
- **Expected:** Placeholder NIK "NIK Enam Belas Digit"; NIK bukan 16 digit angka ditolak.
- **Actual:** NIK `123` diterima dan disimpan (`EMP/2026/0010 — UjiKaryawan`, kontrak bawaan PKWTT, tanggal bergabung bawaan hari ini). Halaman detail menampilkan jenis kelamin "Male" (Inggris) dan status PTKP "TK/0". Tanggal lahir memakai input native `mm/dd/yyyy` (sama dengan TM-009). Nama depan kosong ditolak ("Nama depan wajib diisi") dan ada dialog konfirmasi simpan (OK).
- **Business Impact:** NIK dipakai untuk pajak/BPJS; data salah lolos.
- **Priority:** Medium
- **Data uji tidak dihapus:** karyawan EMP/2026/0010 (UjiKaryawan).

> **Catatan perbaikan (Claude, 2026-12-24):** NIK wajib 16 digit angka; jenis kelamin tampil dalam bahasa pengguna. Karyawan uji dengan NIK lama tidak diubah.

### TM-026 — Master Departemen dan Jabatan: duplikat semantik dan data uji bercampur 🟢

- **Lokasi uji:** Hrm → Departemen, Hrm → Jabatan (B08).
- **Actual:** 14 departemen. "Sales and Marketing" memakai kode `HR-001`; ada pasangan tumpang tindih "Penjualan (PJL)" dan "Sales and Marketing", "Keuangan" dan "Keuangan & Akuntansi", "Operasional" dan "Operasional Acara/Gudang"; sisa uji impor "Departemen Impor 1/2" dan deskripsi "Departemen uji ..." di cabang produksi. Toolbar Departemen hanya menyediakan Tambah Massal/Ubah Massal/Impor. Jabatan lama "Posisi Rentang Terbalik" (Keuangan) bergaji minimum Rp 9.00x.xxx sudah ada di data; periksa apakah rentang terbalik lolos lewat impor/API.
- **Baik:** form Jabatan menolak gaji minimum > maksimum dengan pesan jelas ("Gaji minimum tidak boleh melebihi gaji maksimum."); jabatan valid dibuat.
- **Priority:** Low
- **Data uji tidak dihapus:** jabatan `Jabatan Uji Gaji Terbalik` (Keuangan, 9.000.000–12.000.000). Total jabatan 37.

> **Catatan perbaikan (Claude, 2026-12-24):** Rentang gaji terbalik memang bisa lolos lewat API dan impor; sekarang server menolaknya (tambah/ubah, satuan dan massal). Departemen yang tumpang tindih dan data uji tidak diubah.

### TM-027 — Konfigurasi HRM: peringatan "cut-off tumpang tindih" kontradiktif dengan daftar siklus mendatang 🟢

- **Lokasi uji:** Hrm → Konfigurasi HRM → Penggajian → Siklus Penggajian (cut-off "Akhir bulan").
- **Actual:** Muncul peringatan: "Cut-off ini tumpang tindih dengan periode penggajian yang sudah ada. Periode gaji terakhir berakhir pada 2026-10-30, tetapi siklus berikutnya akan mulai 2026-10-01, sehingga 30 hari terhitung dua kali." Padahal tabel "Siklus Penggajian Mendatang" tepat di bawahnya mulai dari 12/2026 (2026-12-01); tidak ada siklus 10/2026 atau 11/2026. Periode terakhir berakhir tanggal 30 Okt (bukan 31).
- **Expected:** Peringatan hanya bila benar tumpang tindih, konsisten dengan tabel; siklus berikutnya mestinya mengikuti periode gaji terakhir (11/2026).
- **Business Impact:** Admin payroll bisa membayar 30 hari ganda atau melewatkan Nov 2026.
- **Priority:** Medium
- **Untuk pemeriksa:** periksa logika siklus penggajian (tanggal mulai dari periode terakhir vs dari hari ini) dan data periode Okt 2026.
- Catatan: 13 pengaturan berbeda dari bawaan; tidak ada perubahan disimpan. Jam setengah hari terisi (09:00–13:00 / 13:00–18:00, 8 jam kerja).

> **Catatan perbaikan (Claude, 2026-12-24):** Peringatan dihitung dari siklus sesudah periode gaji terakhir, bukan dari bulan lampau.

### TM-028 — Rekening bank IDR bisa ditautkan ke akun COA bank USD (tanpa validasi kecocokan mata uang) 🟢

- **Lokasi uji:** Keuangan → Rekening Bank → Buat Rekening Bank (BD13/BJ8).
- **Langkah:** Nama "Rekening Uji COA Non-Kas", bank BCA, nomor 9900112233, mata uang IDR, saldo awal 0, Bagan Akun `1-111 — QA Bank USD`, simpan.
- **Expected:** Ditolak atau diperingatkan karena mata uang rekening (IDR) beda dengan akun COA (USD).
- **Actual:** Berhasil ("Rekening bank berhasil dibuat"); daftar menampilkan IDR dan akun `1-111 — QA Bank USD`.
- **Business Impact:** Transaksi bank IDR diposting ke akun valas; revaluasi dan neraca per mata uang salah.
- **Priority:** Medium
- **Pengamatan terkait:** dropdown Bagan Akun rekening bank hanya memuat akun kas/bank (BD13 aman di UI), tetapi termasuk Kas Kecil/Kas Toko/Kas Rumah Makan; daftar bank memuat 145+ bank.
- **Data uji tidak dihapus:** rekening "Rekening Uji COA Non-Kas" (saldo awal 0).

> **Catatan perbaikan (Claude, 2026-12-24):** Rekening tidak bisa berbagi akun buku besar dengan mata uang berbeda. Rekening uji yang sudah dibuat tidak diubah.

### TM-029 — Saldo Bagan Akun: saldo awal baru tidak menyeimbangkan Ekuitas Saldo Awal, boleh periode berbeda, akun laba rugi ikut terpilih 🟡

- **Lokasi uji:** Klien Master → Saldo Bagan Akun → Tambah (BD18, BD20, BD21, BD27).
- **Langkah:** `1-101 Kas Kecil Kantor`, IDR, tanggal fiskal bawaan 24-12-2026, saldo awal 3.000.000, debit 0, kredit 0, Buat.
- **Actual:** Berhasil ("Saldo Bagan Akun · Berhasil dibuat.") di periode `RNK-FY-2026-12 December 2026`, sedangkan 14 saldo awal lain ada di `RNK-FY-2026-09 September 2026`. `3-103 Ekuitas Saldo Awal` tetap 5.000.000; tidak ada pesan neraca pembuka tidak seimbang. Dropdown Bagan Akun memuat seluruh 112 akun termasuk pendapatan/beban (4-xxx, 5-xxx).
- **Expected:** Saldo awal dikunci pada satu periode pembukaan (atau diberi peringatan), total debit vs kredit saldo awal ditampilkan, hanya akun neraca yang bisa dipilih.
- **Business Impact:** Neraca pembuka tidak seimbang; saldo awal lintas periode membingungkan laporan neraca per tanggal.
- **Priority:** Medium
- **Baik:** duplikat akun+periode ditolak (422) dengan pesan "Akun 1-101 Kas Kecil Kantor sudah memiliki saldo awal untuk periode ini. Ubah saldo tersebut."; input teks "abc" pada Saldo Awal dikosongkan oleh field (BD21 OK).
- **Data uji tidak dihapus:** saldo awal 1-101 = 3.000.000 (Desember 2026).

> **Catatan perbaikan (Claude, 2026-12-24):** Hanya akun neraca yang bisa dipilih, dan form memperingatkan bila bulannya berbeda dari saldo awal lain. Ringkasan total debit vs kredit saldo awal belum dibuat.

### TM-030 — Konfigurasi Jurnal Penjualan: "Piutang Usaha" dipetakan ke 1-120 Piutang Sewa Aplikasi; label Mode ambigu; enum mentah di Unit Bisnis 🟡

- **Lokasi uji:** Penjualan → Konfigurasi Jurnal Penjualan (B10); Unit Bisnis (terlihat sekilas).
- **Actual 1:** Fungsi **Piutang Usaha** = `1-120 — Piutang Sewa Aplikasi` (akun khusus sewa aplikasi), Pendapatan Penjualan = `4-201 Pendapatan Penjualan Toko`, PPN Keluaran = `2-120`. Faktur toko/restoran akan berpiutang di akun sewa aplikasi. Di dropdown saldo awal tidak terlihat akun piutang usaha umum.
- **Actual 2:** Radio Mode berisi Otomatis / Hybrid / "Mode Jurnal" (sama dengan judul bagian) dan tiga dropdown mode per dokumen terkunci "— Belum Dipilih"; maknanya tidak jelas. Tombol "Tinjau Pemetaan Akun Dengan Ai" (penulisan "Ai" tidak seragam dengan "AI").
- **Actual 3:** Unit Bisnis, kolom "Jenis Satuan Default" menampilkan `both` dan `cost` mentah (Inggris).
- **Business Impact:** Laporan umur piutang dan neraca salah klasifikasi bila akun bukan piutang usaha umum.
- **Priority:** Medium (pemetaan) / Low (label)
- **Untuk pemeriksa:** cek seeder konfigurasi jurnal penjualan/auto-map dan apakah COA template punya Piutang Usaha umum. Konfigurasi Penjualan (alur persetujuan, mode pemenuhan) dibaca tanpa diubah.

> **Catatan perbaikan (Claude, 2026-12-24):** Jenis satuan di Unit Bisnis diterjemahkan. Pemetaan Piutang Usaha adalah data cabang (ubah di Konfigurasi Jurnal Penjualan); label Mode dan tulisan "Ai" belum diubah.

### TM-031 — Mesin Kasir: kolom "Toko" berisi nama gudang; mesin tanpa toko tetap bisa dibuat; judul tidak seragam 🟢

- **Lokasi uji:** Titik Penjualan → Kasir / Mesin Kasir (B11).
- **Actual:** Kolom "Toko" menampilkan nama gudang ("Gudang Toko Retail", "Dapur Rumah Makan") dan "Tabel: Meja 01" (kata Inggris "Tabel"). Mesin baru `CRUJI01` "Kasir Uji Duplikat" dibuat tanpa toko ("Belum Ditetapkan") dan diterima. Menu "Kasir" membuka "Mesin Kasir"; modal berjudul "Tambah" saja (mirip TM-018). Tooltip "Saat ini tidak tersedia." tertinggal setelah modal ditutup (sama TM-006). Judul tab Konfigurasi POS huruf kecil.
- **Baik:** kode duplikat `CR001` ditolak: "Kode ini sudah terpakai di cabang ini"; ada informasi batas jumlah mesin per paket.
- **Priority:** Low
- **Data uji tidak dihapus:** Mesin Kasir `CRUJI01` (kini 5 mesin).

> **Catatan perbaikan (Claude, 2026-12-24):** Kolom menjadi Toko/Gudang, "Meja" menggantikan "Tabel" pada kasir, judul modal menyebut nama halaman. Kasir tanpa toko tetap diizinkan.

### TM-032 — Pecahan Uang: nominal tanpa pemisah ribuan, label "UrutanSusunan" tergabung 🟢

- **Lokasi uji:** Titik Penjualan → Pecahan Uang (B11).
- **Actual:** Pecahan tampil `100000`, `50000`, ... tanpa pemisah ribuan/mata uang. Header/label "UrutanSusunan" (dua kata tergabung, juga di form Area Restoran). Tombol "Tambah pecahan" huruf kecil.
- **Priority:** Low

> **Catatan perbaikan (Claude, 2026-12-24):** Nominal diformat sebagai uang dan label menjadi "Urutan Tampil". Huruf kecil pada "Tambah pecahan" adalah nilai terjemahan.

### TM-033 — Pesan validasi memakai nama field Inggris; label menu Restoran campur Inggris-Indonesia 🟡

- **Lokasi uji:** Restoran → Area (B05/B12).
- **Actual:** Kapasitas `-5` ditolak (benar, 422) tetapi pesannya "Capacity minimal bernilai 1." (nama field Inggris; pola sama dengan TM-007 "Rate to base minimal bernilai ..."), jadi masalah umum atribut validasi BE yang belum diterjemahkan. Sidebar Restoran: "Kds" (singkatan mentah), "Tabel" untuk meja, "Order", "Menu". Daftar area berisi data uji produksi ("UJI Teras Taman", "UJI Ruang VIP", "UJI Ruang Utama").
- **Expected:** Semua pesan validasi memakai nama field Indonesia (`validation.attributes`), label seragam.
- **Priority:** Medium (pesan validasi, banyak form) / Low (label menu)
- **Untuk pemeriksa:** lengkapi `lang/id/validation.php` `attributes` (`capacity`, `rate_to_base`, dst); periksa key terjemahan `sort_order`.
- **Data uji tidak dihapus:** Area `Area Uji Kapasitas Negatif` (kapasitas 20).

> **Catatan perbaikan (Claude, 2026-12-24):** Nama isian pada pesan validasi diterjemahkan. Label menu "Kds" dan "Tabel" adalah nilai terjemahan yang belum diubah.

### TM-034 — QC string UI (rekap per halaman; bagian ini terus ditambah) 🟡

Format: halaman → string bermasalah → jenis masalah → saran.

| Halaman | String | Masalah | Saran |
| --- | --- | --- | --- |
| Meja Restoran | tombol "Bulk Create Buat Massal" | label ganda Inggris+Indonesia | "Buat Massal" |
| Meja Restoran | tombol "Print QR Codes Cetak Kode QR" | label ganda | "Cetak Kode QR" |
| Meja Restoran | deskripsi modal "Fill in details to create a new restaurant table. Isi detail ..." | kalimat ganda Inggris+Indonesia | hanya Indonesia |
| Meja Restoran | kolom "Luas", label form "Kawasan", pesan "Area wajib diisi.", menu "Area" | istilah untuk satu field berbeda-beda | seragam "Area" |
| Meja Restoran | menu sidebar "Tabel" | salah terjemah (Table=meja) | "Meja" |
| Meja Restoran | pesan "Capacity minimal bernilai 1." | nama field Inggris (lihat TM-033) | "Kapasitas minimal bernilai 1." |
| Area / Pecahan Uang | label "UrutanSusunan" | dua kata menyatu | "Urutan Tampil" |
| Restoran | sidebar "Kds", "Order", "Menu" | singkatan/Inggris | "Layar Dapur", "Pesanan", "Menu" |
| Karyawan (detail) | "Male", status PTKP "TK/0" | enum Inggris mentah | "Laki-laki" |
| Unit Bisnis | kolom "Jenis Satuan Default": `both`, `cost` | enum mentah | terjemahkan |
| Kontak | "14 days", "saldo cashback", "customer/supplier" | campur Inggris (TM-022) | terjemahkan |
| Saldo Bagan Akun / Periode | "September 2026", "December 2026", "monthly" | nama bulan Inggris (TM-008) | nama bulan Indonesia |
| Konfigurasi POS | judul tab "titik penjualan" huruf kecil | kapitalisasi | "Titik Penjualan" |
| Pecahan Uang | tombol "Tambah pecahan" | kapitalisasi tidak seragam | "Tambah Pecahan" |
| Mesin Kasir, Gudang, dll | judul modal "Tambah" | tidak spesifik (TM-018) | "Tambah Mesin Kasir" |
| Mesin Kasir | "Tabel: Meja 01" | Inggris | "Meja: Meja 01" |
| Konfigurasi Jurnal Penjualan | "Tinjau Pemetaan Akun Dengan Ai" | kapitalisasi "Ai" | "AI" |
| Menu vs halaman | "Kasir"→"Mesin Kasir"; "Modifikasi Produk"→"Modifier Produk"; "Grup Modifikasi Produk"→"Grup Opsi Menu" | judul menu ≠ judul halaman | seragamkan |
| Meja Restoran | toast "Table created. Meja dibuat." | toast ganda Inggris+Indonesia | "Meja berhasil dibuat" |
| Stasiun Dapur | deskripsi modal "Kitchen stations. Stasiun dapur." | ganda Inggris+Indonesia | hanya Indonesia |
| Stasiun Dapur | toast simpan hanya "Berhasil" tanpa isi | tidak informatif | "Stasiun dapur berhasil dibuat" |
| Stasiun Dapur | kolom "Urutan Tampil" vs label form "UrutanSusunan" | istilah beda untuk field yang sama | seragam |
| Konfigurasi Restoran | pesan "Service charge percent maksimal bernilai 100." | nama field Inggris | "Persentase biaya layanan maksimal 100." |
| Konfigurasi Restoran | "Pengaturan Restoran Lanjutan" + subteks "Pengaturan restoran lanjutan." | subteks mengulang judul | beri penjelasan isi |
| Konfigurasi Restoran | sebagian saklar tidak punya label, hanya kalimat deskripsi | label kurang jelas | beri judul singkat |
| Sidebar Restoran | "Konfigurasi" dan "Konfigurasi Prakiraan Bahan"; "Denah Lantai" dan "Lantai"; "Pemesanan" dan "Pesanan Makanan" | menu mirip membingungkan | beri nama spesifik |
| Konfigurasi Pembelian | menu "Konfigurasi Pembelian" membuka halaman berjudul "Konfigurasi Jurnal" (tab dan header) | judul salah | "Konfigurasi Pembelian" |
| Konfigurasi Pembelian | subteks saklar "Petunjuk izinkan pesanan berulang" | teks placeholder/kunci terjemahan bocor | jelaskan fungsi |
| Konfigurasi Pembelian | "Cocokkan faktur dengan barang yang diterima", "Peringatkan jika tidak cocok", "Toleransi pencocokan faktur (persen)" | kapitalisasi kalimat vs Title Case lain; "(persen)" vs "(%)" di baris lain | seragam |
| Sidebar Pembelian | "Konfigurasi biaya pembelian" | huruf kecil, beda dengan "Konfigurasi Pembelian" | Title Case |
| Konfigurasi Pembelian | "Pengaturan Pembelian Lanjutan / Pengaturan untuk pembelian lanjutan." | subteks mengulang judul | jelaskan isi |
| Konfigurasi Biaya Logistik | judul "Konfigurasi Biaya Logistik", bantuan "Konfigurasi Tagihan Logistik", toggle "Faktur Biaya Logistik", menu "Konfigurasi biaya pembelian" | empat istilah (Biaya/Tagihan/Faktur/Pembelian) untuk satu fitur | seragam satu istilah |
| Konfigurasi Biaya Logistik | "Jenis Biaya Bea Masuk" dropdown kosong tanpa nilai awal dan tanpa peringatan | belum dikonfigurasi tanpa petunjuk | tampilkan tautan ke Jenis Biaya |
| Kotak Masuk Persetujuan | kolom Modul: "Stock Adjustment", "Journal", "Purchase Order", "Employee Status Change", "AR Payment" | nama modul Inggris mentah | terjemahkan (Penyesuaian Stok, Jurnal, Pesanan Pembelian, ...) |
| Kotak Masuk Persetujuan | kolom Status berisi "—" untuk semua baris menunggu | status kosong (lihat TM-035) | "Menunggu" |
| Konfigurasi Alur Persetujuan | kolom Nama Modul: "HR Letter", "Expense Claim", "Employee Loan", "Rental Payment Bill", "Outreach Campaign", "Employee Violation (Serious)" | Inggris mentah | terjemahkan |
| Konfigurasi Alur Persetujuan | kolom Deskripsi "Approval workflow for ..." | seluruh deskripsi bahasa Inggris | terjemahkan lewat seeder |
| Konfigurasi Alur Persetujuan | tombol "Gunakan Template" tanpa konteks; tab "Tidak dikategorikan" huruf kecil | label tidak seragam | rapikan |
| Batas Nominal Persetujuan | dropdown Modul: 80+ nama Inggris (AP Payment, Bill of Materials, Payslip Access, Stock Transfer, ...) plus kode `purchase-order` di tabel | Inggris + slug teknis tampil | nama Indonesia dari satu peta terjemahan modul |
| Batas Nominal Persetujuan | pesan "Min amount minimal bernilai 0." | nama field Inggris | "Nominal minimum minimal 0." |
| Batas Nominal Persetujuan | modal "Tambah" | judul tidak spesifik | "Tambah Batas Nominal" |
| Pencarian global | judul dokumen "Plan Payment Engine Bagian Ii ... .id", "Riset Api ..." | judul dari nama berkas (ada ".id", "Ii", "Api") | judul manual book yang rapi |
| Semua modal simpan | tooltip "Saat ini tidak tersedia." (TM-011) | alasan tidak spesifik | alasan konkret |

> **Catatan perbaikan (Claude, 2026-12-24):** Sudah: teks ganda Inggris+Indonesia (penyebabnya nilai terjemahan tersimpan `Inggris<TAB>Indonesia`, 109 baris dibersihkan migrasi `2027_01_03_000200`, dan proses terjemahnya diperbaiki), Urutan Tampil, enum mentah, nama bulan, "Meja" pada kasir, judul modal, judul dan teks bantu Konfigurasi Pembelian, nama isian validasi, nama modul persetujuan. Belum: "Kawasan", "Tabel", "Kds", "Ai", kapitalisasi nilai terjemahan, subteks yang mengulang judul, penamaan menu vs halaman, empat istilah biaya logistik, deskripsi alur persetujuan berbahasa Inggris.

### TM-035 — Kotak Masuk Persetujuan: 123 permintaan menunggu, kolom Status kosong, nama modul Inggris 🟢

- **Lokasi uji:** Persetujuan → Permintaan Persetujuan / Kotak Masuk Persetujuan (B16 pembuka).
- **Actual:** Filter bawaan "Hanya yang Menunggu" menampilkan 0 dari 123 baris; seluruh baris di halaman 1 memiliki kolom **Status "—"** (tidak ada label "Menunggu"), kolom "Selesai Pada" "—". Kolom Modul memakai nama Inggris (Stock Adjustment, Journal, Purchase Order, Employee Status Change, AR Payment). Permintaan tertua 19 Okt 2026 (AR Payment PAY-5/2026/10/0001), jurnal POS sesi 26 Nov dan 18/12 Des masih "Langkah 1". Menu Persetujuan di sidebar hanya berisi satu butir; halaman "Approval Workflow Configs" dan "Approval Amount Thresholds" tidak terlihat di grup ini (perlu dicari di menu lain).
- **Business Impact:** Pengguna tidak dapat membedakan status; antrean menumpuk (jurnal POS yang menunggu persetujuan menahan pembukuan).
- **Priority:** Medium
- **Untuk pemeriksa:** cek pemetaan status di `approval-requests` list dan kunci terjemahan modul; periksa mengapa jurnal POS butuh persetujuan (mode jurnal "Memerlukan Persetujuan Jurnal" aktif di Konfigurasi Jurnal Penjualan).

> **Catatan perbaikan (Claude, 2026-12-24):** Kolom Status terisi dan nama modul mengikuti bahasa. Antrean yang menumpuk adalah data; persetujuan jurnal POS berasal dari konfigurasi "Memerlukan Persetujuan Jurnal".

### TM-036 — Pencarian global memuat dokumen internal pengembang (rencana, audit, catatan kerja malam, ketahanan server) 🟡

- **Lokasi uji:** Ctrl+K "persetujuan" dari akun owner platform.
- **Actual:** Grup "Dokumentasi" pada hasil pencarian menampilkan berkas internal: `TemuanTestCase/Approvals/Ranahku/03-step-approval-...`, "Plan Module GA (General Affairs) Inventory", "Audit Status Master Data.id", "Peta Celah Tes.id", "Ringkasan Kerja Malam.id", "Rencana Ketahanan Layanan (DNS, Backup, Server Cadangan)".
- **Expected:** Pengguna klien hanya melihat manual book; dokumen rencana/audit/ketahanan internal tidak boleh diindeks untuk klien.
- **Business Impact:** Kebocoran informasi internal (arsitektur backup/DNS) bila peran klien dapat mencari atau membukanya.
- **Priority:** Medium (verifikasi dengan akun klien biasa; akun ini platform owner sehingga mungkin disengaja)
- **Untuk pemeriksa:** periksa filter sumber dokumen pencarian/`/help?doc=` berdasarkan peran; apakah `plan/`, `audit/`, `catatan/`, `TemuanTestCase/` dibatasi ke platform owner.

> **Catatan perbaikan (Claude, 2026-12-24):** Diperiksa, bukan cacat: dokumen internal hanya terlihat oleh yang berizin `core.documentation.browse-internal` (khusus pemilik platform); akun klien tidak melihatnya. Tutup bila setuju.

### TM-037 🟢 Pesanan Pembelian: pesan galat memuat nama field teknis, dan persetujuan tidak bisa dilanjutkan dari akun owner

- **Business Case:** C01 Pembelian, buat PO lalu ajukan dan setujui dalam satu akun owner (peran Admin).
- **Expected:** Qty negatif ditolak dengan kalimat Indonesia memakai nama field yang manusiawi. Owner yang mengelola cabang tetap punya jalan menyelesaikan persetujuan, atau layar menjelaskan peran mana yang harus dipakai.
- **Actual:**
  1. Qty -1 pada baris item lolos validasi FE (subtotal tampil "Rp -66.000", total negatif). BE menolak dengan toast "Items.0.qty minimal bernilai 0.0001." (path teknis `Items.0.qty` dan angka 0.0001).
  2. PO/2026/12/0005 (Beras Premium 5 kg x10, Rp 660.000, pemasok PT Sumber Elektronik Andalan) dibuat, status Draft, lalu diajukan. Terbentuk permintaan persetujuan APR-239 dengan 2 langkah (Manager Approval lalu Director Approval). Tombol Setujui tampak aktif tetapi tooltip: "Peran aktif Anda tidak berwenang untuk langkah ini. Hanya pihak berikut yang dapat bertindak: Pengelola, QA Approver Penuh". Akun ini berperan Admin. **KOREKSI (arahan owner 2026-12-24):** pengalih peran ada di bagian atas sidebar (bukan di menu pengguna), dan kembali ke Admin meminta PIN. Setelah beralih ke "QA Approver Penuh", kedua langkah APR-239 berhasil disetujui oleh akun yang sama. Karena itu poin ini bukan hambatan alur; yang tetap temuan: tombol Setujui tampak aktif untuk peran tidak berwenang (standar #3), dan satu pengguna bisa menyetujui kedua tingkat (pemisahan tugas tidak dipaksa, wajar bila disengaja).
  3. Pemasok PT Sumber Elektronik Andalan punya kontrak aktif BLA/2026/11/0001; banner info muncul dengan benar.
  4. Batas nominal Purchase Order Rp 5.000.000 (data uji) tidak memicu apa-apa karena total Rp 660.000, jadi langkah tetap 2 tingkat dari konfigurasi alur, bukan dari batas nominal. Perlu dicek apakah batas nominal benar-benar mengubah alur.
- **Impact:** Pesan teknis membingungkan pengguna. Tombol Setujui yang tampak aktif padahal tidak berwenang melanggar standar #3 (seharusnya `:disabled`). Alur C01 lanjutan (penerimaan, faktur, bayar) yang bergantung PO disetujui hanya bisa diuji dengan akun lain.
- **Priority:** Sedang.
- **Data uji ditinggalkan:** PO/2026/12/0005 (menunggu persetujuan APR-239).

> **Catatan perbaikan (Claude, 2026-12-24):** Pesan server memakai nama isian yang terbaca, dan tombol terkunci terlihat jelas. Satu pengguna menyetujui dua tingkat tetap mengikuti konfigurasi peran.

### TM-038 🟡 Permintaan Pembelian: tanggal dibutuhkan mundur ditolak server tanpa pesan, status berbahasa campur

- **Business Case:** C01 Pembelian, buat Permintaan Pembelian (PR) dengan Tanggal Dibutuhkan (01 Des 2026) lebih awal dari Tanggal dokumen (24 Des 2026).
- **Expected:** Validasi FE atau pesan BE yang jelas: "Tanggal dibutuhkan tidak boleh sebelum tanggal permintaan."
- **Actual:**
  1. Simpan -> dialog konfirmasi -> toast merah "Terjadi Kesalahan" TANPA keterangan (server 422, tidak ada isi pesan). Diulang 2 kali, hasil sama. Dengan tanggal dibutuhkan 31 Des 2026, PR/2026/12/0001 berhasil dibuat.
  2. Daftar PR menampilkan status berbahasa Inggris (Draft, Submitted, Approved, Cancelled, Rejected); halaman detail menampilkan "Draf"; judul tab menjadi "PR/2026/12/0001Draf" (nomor dan status menempel tanpa pemisah).
  3. Kesalahan SKU/Satuan wajib: pesan merah tetap tampil setelah SKU dan satuan diisi, baru hilang saat menekan Simpan lagi.
  4. Dropdown SKU Permintaan Pembelian memuat paket langganan, jasa sewa, dan menu restoran (PKT-*, MNU-*), sama seperti TM-023.
  5. Header form PR tidak seragam dengan PO: tombol hanya "Simpan" (PO: "Simpan Pesanan Pembelian"), tanpa tombol ciutkan sidebar, tanpa panah kembali di posisi PO. Menu sidebar "Batch Rfq" (RFQ mestinya huruf besar semua) dan "Penawaran Harga Pengadaan" vs istilah "Purchase Quotation" di modul lain.
- **Impact:** Pengguna tidak tahu kenapa gagal. Istilah status tidak konsisten.
- **Priority:** Sedang.
- **Data uji ditinggalkan:** PR/2026/12/0001 (Minyak Goreng 2 L, 1 Pouch, status Draft).

> **Catatan perbaikan (Claude, 2026-12-24):** Alasan gagal tanggal dibutuhkan tampil, status diterjemahkan, status tidak lagi menempel pada nomor, produk yang tidak bisa dibeli disaring. Pesan merah yang tertinggal setelah diisi, keseragaman header form PR, dan label menu "Batch Rfq" belum diubah.

### TM-039 🟡 Daftar Penerimaan Barang: kolom nomor salah label, GR berstatus Approved belum terjurnal

- **Business Case:** C01 Pembelian, buka Penerimaan Pembelian (sidebar) lalu periksa daftar.
- **Expected:** Kolom nomor dokumen berjudul "Nomor Penerimaan Barang". Penerimaan yang sudah disetujui ikut terjurnal atau ada alasan yang terlihat.
- **Actual:**
  1. Kolom pertama berjudul "Nomor Bukti Pembayaran" padahal isinya nomor GR (GR/2026/11/0013 dst). Judul menu "Penerimaan Pembelian" lain dengan judul halaman "Penerimaan Barang Pembelian".
  2. GR/2026/11/0012 dan GR/2026/11/0006 berstatus Approved tetapi "Belum Diposting ke Jurnal"; GR/2026/11/0008 Partial juga belum terjurnal. GR lain Approved berstatus "Diposting ke Jurnal". Perlu dicek apakah ini data seed lama atau cacat alur (konfigurasi jurnal pembelian mati, atau gagal diam-diam).
  3. Status berbahasa Inggris (Approved, Partial). Nomor dokumen bertanda 2026/11 untuk tanggal September-Oktober (prefix bulan tidak mengikuti tanggal dokumen; sama pada PR dan PQ).
  4. Daftar Penawaran Pembelian: menu "Penawaran Harga Pengadaan" vs judul "Penawaran Pembelian"; kolom "Penyuplai" (istilah lain: Supplier di form PO, Pemasok di dropdown/validasi); badge "RFQ Belum Dikirim 2/2" ambigu (2 dari 2 belum dikirim atau sudah?).
- **Impact:** Salah label membingungkan; GR tanpa jurnal membuat persediaan dan hutang tidak sinkron dengan buku besar.
- **Priority:** Sedang.

> **Catatan perbaikan (Claude, 2026-12-24):** Judul kolom nomor dan status diperbaiki; istilah dibakukan "Pemasok". GR belum terjurnal adalah ekspor manual (desain). Arti badge RFQ, judul menu vs halaman, dan bulan pada nomor dokumen belum diubah.

### TM-040 🟢 Form Penerimaan Barang: dropdown PO memuat dokumen yang belum disetujui

- **Business Case:** C01, buat Penerimaan Barang terhadap PO/2026/12/0005 (menunggu persetujuan APR-239).
- **Expected:** Dropdown "Referensi Pesanan Pembelian" hanya memuat PO yang boleh diterima (disetujui dan masih ada sisa), atau PO yang belum boleh diberi tanda dan alasannya (standar #3).
- **Actual:** PO 0005 (belum disetujui) dan semua PO draf Des 2026 muncul dan bisa dipilih; item termuat, validasi "Jumlah terima melebihi sisa" (qty 50 > sisa 10) berjalan baik di baris. Baru saat Simpan, server menolak: "Pesanan pembelian harus disetujui sebelum membuat penerimaan barang" (benar, jelas, 422). Dropdown juga memuat PO yang sudah "Sudah diterima seluruhnya" (PO/2026/11/0020, 0021, 0022, 0023, 0025), hanya diberi keterangan.
- **Impact:** Pengguna baru baru tahu setelah mengisi seluruh form. Daftar PO panjang (80+) tercemar PO yang tidak bisa diproses.
- **Priority:** Rendah.

> **Catatan perbaikan (Claude, 2026-12-24):** PO yang belum disetujui atau batal tidak bisa dipilih (dinonaktifkan beserta statusnya) di penerimaan dan faktur. PO yang sudah diterima seluruhnya masih tampil dengan keterangan.

### TM-041 🟢 Kotak Masuk Persetujuan: aksi menutup dialog tanpa hasil, status kolom kosong, pengalih peran memuat ulang halaman

- **Business Case:** C01, ganti peran ke QA Approver Penuh lalu setujui PO/2026/12/0005 (2 langkah) dan PR/2026/12/0001.
- **Expected:** Setujui memberi toast dan baris berpindah. Kolom Status berisi nilai. Berganti peran tidak merusak halaman terbuka.
- **Actual:**
  1. PO 0005: Setujui langkah 1 -> toast "Tindakan persetujuan berhasil diajukan" (kalimat ini terdengar seperti "diajukan", bukan "disetujui"), baris berubah Langkah 2, lalu Setujui lagi -> baris hilang. Berhasil.
  2. PR 0001: percobaan pertama, dialog tertutup tanpa toast dan baris tetap Langkah 1 (diklik lewat koordinat, kemungkinan klik jatuh sebelum dialog siap); percobaan kedua berhasil. Perlu dicek apakah ada permintaan ganda.
  3. Kolom "Status" di inbox selalu "—" untuk semua baris menunggu (juga pada TM-035). Baris tidak bisa diklik membuka detail, hanya lewat menu titik tiga.
  4. Setelah ganti peran dari Admin ke QA Approver Penuh, halaman detail retur yang terbuka menampilkan "Retur tidak ditemukan" (peran baru tidak punya izin atau data belum dimuat ulang), tanpa penjelasan izin. Menu sidebar berubah (muncul "Sarana Pelayanan Sendiri").
  5. Tombol Lihat Detail/Setujui/Minta Revisi/Tolak: dialog Setujui berisi satu kolom Catatan (tidak wajib); Tolak/Revisi belum diuji.
- **Impact:** Pengguna ragu apakah persetujuan tercatat. Pesan "diajukan" menyesatkan.
- **Priority:** Sedang.
- **Data uji:** PO/2026/12/0005 dan PR/2026/12/0001 kini Approved. RTN-P/2026/12/0001 (retur Gas Elpiji 1 tabung dari GR/2026/11/0013, Rp 80.000) berstatus Draft.

> **Catatan perbaikan (Claude, 2026-12-24):** Kolom Status terisi dan pesan keputusan diperjelas. "Retur tidak ditemukan" setelah ganti peran tidak bisa direproduksi dari kode (pengalih peran sudah mengalihkan halaman yang tidak boleh dibuka).

### TM-042 🟢 Penerimaan Barang: jurnal tidak otomatis, label "Struk", tombol Ajukan tetap aktif setelah disetujui

- **Business Case:** C01, buat GR/2026/12/0001 dari PO/2026/12/0005 (Beras Premium 5 kg, 10 karung, Gudang Utama), ajukan, lalu ekspor ke jurnal.
- **Expected:** Alur dan istilah jelas; tombol yang sudah tidak relevan nonaktif dengan alasan.
- **Actual:**
  1. Setelah "Ajukan", GR langsung berstatus Disetujui tanpa tahap persetujuan; mutasi stok +10 karung tercatat (Stok sesudah 614,8; stok berpecahan desimal pada barang karung perlu dicek). Banner "Belum Ada Jurnal ... Atur pemetaan akun di konfigurasi pembelian, lalu ekspor ke jurnal": jurnal GR bersifat manual. Ini menjelaskan GR lama "Belum Diposting ke Jurnal" di TM-039 (bukan galat, tetapi desain manual yang mudah terlewat; tidak ada saklar otomatis di halaman).
  2. "Ekspor ke Jurnal" menghasilkan jurnal dan tombolnya nonaktif sesudahnya (baik). Dialog "Apakah Anda yakin ingin mengekspor penerimaan barang ini ke jurnal" tanpa tanda tanya. Tombol Konfirmasi berwarna merah (gaya destruktif) pada aksi non-destruktif (Ajukan, Ekspor).
  3. Label "Nomor Struk" pada detail GR dan "Struk" pada form Retur: istilah salah untuk dokumen penerimaan barang.
  4. Tombol "Ajukan" tetap tampak aktif pada GR berstatus Disetujui (belum dicek apakah ada tooltip alasan seperti pada PR).
  5. Toast ajukan memakai nomor dokumen saja ("GR/2026/12/0001 · Berhasil diperbarui").
- **Impact:** Pengguna dapat lupa mengekspor jurnal sehingga persediaan dan hutang tidak terjurnal.
- **Priority:** Sedang.
- **Data uji:** GR/2026/12/0001 (Disetujui, sudah ada jurnal).

> **Catatan perbaikan (Claude, 2026-12-24):** Istilah "Struk" diganti Penerimaan Barang, konfirmasi aksi biasa tidak merah, tombol terkunci terlihat. Jurnal GR tetap diekspor manual (desain).

### TM-043 🟡 Faktur dan Pembayaran Pembelian: alur uji tuntas, temuan istilah dan status

- **Business Case:** C01 lanjutan, PO/2026/12/0005 (Rp 660.000) -> GR/2026/12/0001 -> Faktur INV-P/2026/12/0001 -> Pembayaran PAY-P/2026/12/0001, semua diajukan, diekspor ke jurnal, lunas.
- **Expected:** Alur 3 dokumen mulus, validasi jelas, istilah dan status konsisten.
- **Actual (yang berjalan benar):** Faktur melebihi nilai PO (900.000 > 660.000) ditolak server "Total faktur melebihi pesanan pembelian"; pembayaran melebihi sisa ditolak inline "Jumlah melebihi sisa (maks: Rp 660.000)"; jatuh tempo otomatis 23 Jan 2027 (30 hari); pembayaran Disetujui lalu "Tandai Sebagai Lunas" menambah Riwayat Pembayaran dan Jumlah Dibayar faktur menjadi Rp 660.000; tombol Ekspor ke Jurnal nonaktif setelah dipakai.
- **Actual (temuan):**
  1. Validasi total faktur terhadap PO hanya muncul setelah Simpan + konfirmasi (inline hanya untuk pembayaran).
  2. Setelah Disetujui, "Jumlah Dibayar" faktur tetap Rp 0 dan "Dibayar Pada" kosong sampai pengguna menekan "Tandai Sebagai Lunas": dua langkah manual yang mudah terlewat; dialognya berjudul "Tandai sebagai Dibayar" sedangkan tombolnya "Tandai Sebagai Lunas" (dua istilah).
  3. Badge status pembayaran setelah lunas bertuliskan "Bayar" (kata perintah). Pada pembayaran yang sudah dibayar dan terjurnal, tombol Ajukan, Tandai Sebagai Lunas, Batalkan Pembayaran, Pisahkan Tagihan, Ubah, dan Hapus tetap tampak aktif (belum diklik; perlu ditinjau kebijakan kunci).
  4. Dropdown Metode Pembayaran: nama Inggris (Cash, Cheque, Credit Card, Debit Card, E-Wallet, QRIS, Store Credit, Cash on Delivery, Virtual Account) dan duplikat makna "Bank Transfer (Kasir Utama)" vs "Transfer Bank"; "Store Credit" dan "Cash on Delivery" aneh untuk membayar pemasok.
  5. Label tidak konsisten: "Supplier" (form faktur), "Penyuplai" (kolom daftar), "Pemasok" (validasi); kolom "Tanggal faktur" dan "Jumlah dibayar" huruf kecil vs "Tanggal Jatuh Tempo"; "pembayaran ini" huruf kecil di ringkasan; menu "Kotak masuk biaya pembelian" huruf kecil; judul menu "Tagihan Pembayaran Pembelian" vs halaman "Detail Pembayaran". Dialog ekspor jurnal GR/Faktur tanpa tanda tanya, dialog pembayaran memakai tanda tanya.
  6. Faktur dibuat dari subtotal tunggal (bukan baris item); tidak mewajibkan GR (tautan opsional "hanya untuk pelacakan"), sehingga 3-way match tidak ditegakkan. Daftar faktur tanpa kolom status.
- **Impact:** Risiko hutang tampak belum lunas atau sebaliknya; istilah membingungkan.
- **Priority:** Sedang.
- **Data uji:** INV-P/2026/12/0001 (Lunas, terjurnal), PAY-P/2026/12/0001 (Dibayar, terjurnal). Perlu diperiksa di fase D: jurnal GR, faktur, bayar, serta persediaan Beras Premium 5 kg +10 karung.

> **Catatan perbaikan (Claude, 2026-12-24):** Tombol terkunci terlihat jelas. Belum: validasi total faktur sebelum simpan, dua langkah tandai lunas, data metode pembayaran, istilah "Bayar" (nilai terjemahan), penegakan 3-way match, kolom status faktur.

### TM-044 🟢 Retur Pembelian: ekspor ke jurnal bisa diulang (kemungkinan jurnal ganda), tombol tidak terkunci

- **Business Case:** C01, RTN-P/2026/12/0001 (retur 1 tabung Gas Elpiji dari GR/2026/11/0013, Rp 80.000): Ajukan -> otomatis Disetujui -> Selesaikan Retur -> Selesai -> Ekspor ke Jurnal, lalu Ekspor ke Jurnal sekali lagi.
- **Expected:** Setelah jurnal terbentuk, tombol Ekspor ke Jurnal nonaktif dengan alasan (seperti GR, Faktur, dan Pembayaran). Retur berstatus Selesai tidak bisa diajukan atau diselesaikan lagi.
- **Actual:** Ekspor kedua tetap menampilkan dialog konfirmasi dan toast "Jurnal berhasil dibuat dari dokumen ini" lagi. Perlu dicek di Akuntansi > Jurnal apakah ada dua jurnal untuk RTN-P/2026/12/0001 (Dr Hutang Usaha, Cr Persediaan Rp 80.000 dua kali). Tombol Ajukan, Selesaikan Retur, Ubah, dan Hapus tetap tampak aktif pada retur Selesai dan terjurnal. Label "Struk" dipakai lagi untuk GR. Retur otomatis Disetujui saat diajukan (tidak ada tahap persetujuan).
- **Impact:** Bila jurnal ganda terbentuk, saldo hutang dan persediaan salah. Tidak ada kunci status.
- **Priority:** Tinggi (tunggu verifikasi jurnal di fase D).
- **Catatan lain:** saat menyelesaikan retur, aplikasi memberi catatan bahwa halaman menghapus clipboard OS pengguna selama input sintetis; perlu dicek apakah ada kode yang menulis clipboard tanpa tindakan salin.

> **Catatan perbaikan (Claude, 2026-12-24):** Satu dokumen hanya bisa punya satu jurnal. **Tindakan owner:** jurnal ganda `PJ-RTN-20261224-0002` (retur RTN-P/2026/12/0001) perlu dibalik lewat Akuntansi > Jurnal.

### TM-045 🟡 Faktur Biaya Logistik: dropdown pemasok memuat pelanggan, istilah dan format tidak seragam

- **Business Case:** C01, Faktur Biaya Pembelian (sidebar) -> Buat Faktur Biaya Logistik, pemasok Ekspedisi Cepat Nusantara, jenis biaya Bea Masuk, Rp 100.000, tanpa alokasi.
- **Expected:** Dropdown "Pemasok Logistik" hanya memuat pemasok. Faktur biaya yang dikapitalisasi wajib punya alokasi sebelum tersimpan atau sebelum diajukan.
- **Actual:**
  1. Dropdown memuat 17 pihak termasuk pelanggan ("Sari Calon Pembeli", "Budi Pelanggan Baru", "Pembeli Umum") dan usaha lain (Apotek Sehat Bersama, Bengkel Motor Laju Jaya). Dropdown "Jenis Biaya" memuat "Ongkos Kirim Pelanggan" (biaya penjualan) pada faktur pembelian.
  2. Simpan tanpa alokasi dan tanpa referensi PO diterima (INV-C/2026/12/0001, Draft); baru "Ajukan" ditolak "Biaya yang dikapitalisasi atau dibebankan kembali memerlukan target alokasi." (pesan baik, tetapi terlambat).
  3. Menu "Faktur Biaya Pembelian", judul halaman "Faktur Biaya Logistik", help "Tagihan Biaya Logistik", badge status "Draft"/"Posted" (Inggris) padahal modul lain "Draf"; kolom "Utang" (modul lain "Hutang"); nilai uang "Rp 2.100.000,00" memakai dua desimal, sedangkan seluruh modul lain tanpa desimal.
  4. Form buat tidak punya tombol Batal (standar header: Batal + Simpan). Pemasok Logistik tidak bertanda wajib dan tidak divalidasi saat Simpan (hanya baris biaya).
- **Impact:** Salah pilih pihak tidak dicegah; format uang tidak konsisten.
- **Priority:** Sedang.
- **Data uji:** INV-C/2026/12/0001 (Draft, Bea Masuk Rp 100.000, tanpa alokasi).

> **Catatan perbaikan (Claude, 2026-12-24):** Pelanggan tidak lagi muncul sebagai pemasok logistik, ada tombol Batal, angka bulat tanpa ",00", status diterjemahkan. Jenis biaya penjualan di dropdown, syarat alokasi yang baru diperiksa saat Ajukan, dan kewajiban pemasok saat Simpan belum diubah.

### TM-046 🟡 Perjanjian Induk (Blanket Agreement): alur berjalan baik, tetapi ada cacat teks dan judul

- **Business Case:** C01, Perencanaan Pembelian > Perjanjian Induk: buat BLA/2026/12/0001 (UD Pasar Segar, 24 Des 2026 s.d. 30 Jun 2027, komitmen Rp 5.000.000, Beras Premium 5 kg @ Rp 120.000), Aktifkan, Rilis Pesanan Pembelian.
- **Expected:** Validasi lengkap, teks bersih, status konsisten.
- **Actual (yang benar):** pemasok wajib ("Pemasok wajib diisi."), tanggal akhir sebelum mulai ditolak ("Tanggal selesai harus setelah tanggal mulai."), harga 0 ditolak ("Setiap item memerlukan produk dan harga kontrak."), dialog konfirmasi simpan menampilkan ringkasan "1 Item Kontrak · Komitmen Rp 5.000.000", rilis melebihi komitmen (50 x Rp 120.000 = Rp 6.000.000) ditolak server "Rilis ini akan melampaui total nilai komitmen perjanjian.". Rilis valid (10 karung) menghasilkan PO/2026/12/0006 yang menautkan "Dari Kontrak: BLA/2026/12/0001"; produk dan harga terkunci.
- **Actual (cacat):**
  1. Judul halaman dan toast menempelkan status ke nomor: tab "BLA/2026/12/0001Draf" / "...Aktif", toast "BLA/2026/12/0001Draf · Berhasil diperbarui" (status lama), judul halaman rilis "Rilis dari KontrakDari Kontrak: BLA/2026/12/0001" (sama dengan TM-038).
  2. Banner rilis: kalimat "...hanya jumlah yang dapat diubah Komitmen Yang Digunakan: Rp 0 / Rp 5.000.000." tanpa tanda baca pemisah; "Supplier: ." kosong pada teks bantu dan label "Supplier" (modul lain "Pemasok"/"Penyuplai"); label "Komitmen Yang Digunakan" kapitalisasi tiap kata; daftar memakai "Penyuplai", form memakai "Supplier".
  3. FE tidak memberi peringatan pelampauan komitmen saat mengetik jumlah; baru ditolak server setelah konfirmasi simpan. Tombol "Aktifkan" dan "Konfirmasi" berwarna merah (aksi non-destruktif).
  4. Dropdown SKU kontrak pembelian memuat paket langganan, menu restoran, dan sewa (PKT-*, MNU-*), sama dengan TM-038.
  5. Satuan otomatis "Karung (karung)" untuk Beras (nama dobel), sedangkan PO sebelumnya memakai kg/karung berbeda; detail PO menampilkan satuan huruf kecil "karung".
- **Impact:** Kecil sampai sedang; alur inti benar.
- **Priority:** Rendah-sedang.
- **Data uji:** BLA/2026/12/0001 (Aktif), PO/2026/12/0006 (Draft, Rp 1.200.000). Perlu cek apakah komitmen terpakai bertambah saat PO masih Draft (angka "Rp 0 / Rp 5.000.000" di detail kontrak).

> **Catatan perbaikan (Claude, 2026-12-24):** Judul dan toast tanpa status, peringatan komitmen saat mengisi, konfirmasi tidak merah, produk disaring. Satuan "Karung (karung)" belum diubah; "Supplier: ." kosong tidak bisa direproduksi.

### TM-047 🟡 Jadwal Berulang Pembelian: fungsi jalan, tetapi banyak nilai mentah dan teks bantu dipakai sebagai label

- **Business Case:** C01, Perencanaan Pembelian > Jadwal Berulang: buat "UJI-RNH jadwal beras mingguan" (BLA/2026/12/0001, Mingguan, Beras Premium 5 kg x 2), lalu Jalankan Sekarang.
- **Expected:** Teks dan format konsisten dengan modul lain; tombol terkunci menyebut alasan (standar #3).
- **Actual (benar):** dropdown perjanjian hanya memuat kontrak Aktif; validasi "Pilih minimal satu baris untuk dipesan"; dialog Jalankan Sekarang jelas dan tombolnya tidak merah; Jalankan Sekarang membuat PO/2026/12/0007 (mode Draf), Riwayat Proses tercatat, jumlah pesanan 0 -> 1.
- **Actual (cacat):**
  1. Nilai mentah: Status "active" (daftar: "Aktif"), status proses "created", tanggal ISO "2026-12-25" / "2026-12-24" (modul lain "24 Des 2026").
  2. Label detail memakai kalimat bantuan: "Aturan perulangan untuk jadwal ini.", "Tanggal awal jadwal berulang.", "Tanggal akhir jadwal berulang.", "Nilai maksimum total pesanan pembelian per proses.", dan header kolom daftar "Jumlah pesanan yang telah dibuat sejauh ini." (kalimat penuh sebagai header).
  3. Kapitalisasi tidak seragam: "Tanggal Mulai Berulang" vs "Tanggal akhir berulang" vs "Tanggal berikutnya"; istilah "Jumlah Kejadian Maksimum Berulang" kaku.
  4. Toast jalankan: judul "Berhasil" tanpa isi. Dialog simpan berjudul "Simpan" dengan isi "Konfirmasi detail dan simpan jadwal." (modul lain "Konfirmasi Simpan"). Tombol Hapus nonaktif dengan tooltip generik "Saat ini tidak tersedia." tanpa alasan (setelah ada riwayat proses; seharusnya "Jadwal sudah memiliki riwayat proses").
  5. Bawaan aturan "Bulanan Menurut Minggu / Jumat / Nomor Minggu 4" mengejutkan sebagai nilai awal; bawaan sebaiknya kosong atau Mingguan.
  6. Judul tab/URL slug memakai awalan "prs" tanpa penjelasan; "Tanggal berikutnya" tetap 2026-12-25 setelah dijalankan (perlu konfirmasi apakah itu periode berikutnya yang benar).
- **Impact:** Kecil; tampilan tidak profesional dan alasan penguncian tidak jelas.
- **Priority:** Rendah-sedang.
- **Data uji:** jadwal "UJI-RNH jadwal beras mingguan", PO/2026/12/0007 (Draft, 2 karung, Rp 240.000).

> **Catatan perbaikan (Claude, 2026-12-24):** Status, tanggal, dan label diperbaiki. Bawaan aturan perulangan, tooltip Hapus, dan toast "Berhasil" tanpa isi belum diubah.

### TM-048 🟡 Konfigurasi Pembelian: judul halaman salah, teks bantu placeholder, gaya penulisan tidak seragam

- **Business Case:** C01, Pembelian > Pengaturan > Konfigurasi Pembelian (/purchasing/purchase-configs), hanya dibaca (tidak ada saklar yang diubah).
- **Expected:** Judul halaman sama dengan menu; semua teks bantu bermakna dan seragam.
- **Actual:**
  1. Menu "Konfigurasi Pembelian" tetapi judul halaman dan tab "Konfigurasi Jurnal" (halaman memuat alur permintaan, penawaran, pesanan, faktur; bukan jurnal). Tombol "Simpan Konfigurasi" ada di navbar (sesuai standar).
  2. Teks placeholder bocor: bantuan "Izinkan Pesanan Berulang" berisi "Petunjuk izinkan pesanan berulang" (terjemahan belum ditulis). Bagian "Pengaturan Pembelian Lanjutan" berisi "Pengaturan untuk pembelian lanjutan." (tautologi).
  3. Istilah tidak seragam: "Penawaran Pembelian" (konfigurasi) vs "Penawaran Harga Pengadaan" (menu), "Pesanan Pembelian" vs "Pesanan"; "Link publik" (Inggris, modul lain "Tautan"); "Toleransi pencocokan faktur (persen)" vs "Batas Peringatan Kenaikan Harga (%)".
  4. Label campur gaya: sebagian Title Case ("Wajibkan Persetujuan Permintaan Pembelian"), sebagian kalimat ("Cocokkan faktur dengan barang yang diterima", "Peringatkan jika tidak cocok"); teks bantu sebagian berakhir titik, sebagian tidak ("...diproses di cabang ini." vs "...diproses di cabang ini"); "Penawaran Pembelian Harus Dibuat Sebelum Pesanan Pembelian" memakai huruf kapital tiap kata sebagai kalimat bantu.
  5. Menu: "Konfigurasi biaya pembelian" dan "Kotak masuk biaya pembelian" huruf kecil, menu lain Title Case; "Hrm" (bukan "HRM"), "GA" tanpa penjelasan, "Acara & Aktivitas" memakai tanda "&" (menu lain "dan").
  6. Menu Pengaturan Pembelian memuat 14 master data (Kontak, Produk, Pajak, Gudang, dst) di bawah satu grup "Pengaturan" bersama dua konfigurasi pembelian; membuat grup panjang dan tidak spesifik.
- **Impact:** Pengguna bingung mencari konfigurasi; kesan belum selesai.
- **Priority:** Sedang untuk poin 1-2, rendah untuk sisanya.

> **Catatan perbaikan (Claude, 2026-12-24):** Judul halaman dan teks bantu "Petunjuk ..." diperbaiki. Kapitalisasi, keseragaman istilah, dan susunan grup menu belum diubah.

### TM-049 🟡 Penawaran Pembelian (buat, harga pemasok, ajukan): fungsi inti baik, banyak cacat teks dan kunci status

- **Business Case:** C01, Penawaran Harga Pengadaan > Buat: PQ/2026/12/0001 (UD Pasar Segar, Minyak Goreng 2 L x 1 pouch), Tambah Harga Pemasok Rp 60.000, Ajukan.
- **Expected:** Teks seragam, dropdown relevan, tombol terkunci sesuai status, pesan galat berisi.
- **Actual (benar):** validasi inline ("Pemasok wajib diisi.", "SKU produk wajib diisi"), modal harga pemasok kaya konteks (pembelian terakhir Rp 42.500 PO/2026/11/0021, rata-rata 4 pembelian Rp 49.250), peringatan kenaikan harga "+41.2%" sesuai batas 20% di konfigurasi, Ajukan tanpa harga pemasok ditolak 422.
- **Actual (cacat):**
  1. Ajukan tanpa harga pemasok ditolak, tetapi toast hanya "Terjadi Kesalahan" tanpa isi (sama dengan TM-038); seharusnya "Isi harga pemasok untuk semua item sebelum mengajukan", atau tombol Ajukan nonaktif dengan tooltip alasan.
  2. Dropdown SKU tetap memuat semua produk (paket langganan, menu restoran, tisu, dll.) walau saklar "Dari Pemasok" aktif; saklar tidak menyaring.
  3. Judul tab dan toast menempelkan status: "PQ/2026/12/0001Draf", toast "PQ/2026/12/0001Draf · Berhasil diperbarui" (status lama setelah menjadi Terkirim).
  4. Setelah status Terkirim, tombol Ajukan, Ubah, dan Hapus tetap aktif (seharusnya terkunci dengan alasan, standar #3). Badge "RFQ Belum Dikirim · 1/1" ambigu (angka 1/1 berarti harga terisi, bukan terkirim). Tooltip "Saat ini tidak tersedia." muncul tanpa alasan.
  5. Istilah: "Supplier" di form/detail, "Penyuplai" di tabel perbandingan dan daftar, menu "Penawaran Harga Pengadaan" vs judul "Penawaran Pembelian"; pesan "Satuan pengukuran wajib diisi" (label kolom "Satuan"); dialog simpan berjudul "Simpan" (halaman lain "Konfirmasi Simpan").
  6. Tabel perbandingan: harga "60.000" tanpa "Rp"; input "Harga Satuan" di modal tidak berformat ribuan ("60000") padahal standar memakai CurrencyInput; kolom "Deskripsi" kosong tampil "—" campur dengan strip.
  7. Dropdown menu "Ekspor untuk Pemasok" dan tombol "Tandai RFQ Terkirim" tanpa penjelasan urutan kerja (header memuat 6 tombol aksi sejajar sebelum "Selengkapnya").
  8. Daftar: status Inggris ("Submitted", "Approved", "Rejected", "Draft") padahal detail "Draf"/"Terkirim" (lihat TM-039).
- **Impact:** Sedang: pengguna bisa mengubah atau menghapus penawaran terkirim; pesan galat kosong.
- **Priority:** Sedang.
- **Data uji:** PQ/2026/12/0001 (Terkirim, Minyak Goreng 2 L, harga UD Pasar Segar Rp 60.000).

> **Catatan perbaikan (Claude, 2026-12-24):** Alasan gagal tampil, status tidak menempel pada nomor, status daftar diterjemahkan, tombol terkunci terlihat, produk yang tidak bisa dibeli disaring. Saklar "Dari Pemasok" tidak menyaring per pemasok, serta format tabel perbandingan dan urutan tombol header belum diubah.

### TM-050 🟡 Menu Penjualan: urutan item mengikuti abjad, bukan alur kerja, dan bercampur dengan master data

- **Business Case:** C02, sidebar Penjualan (dibuka dari menu).
- **Expected:** Urutan mengikuti alur (Penawaran, Pesanan, Pengiriman, Faktur, Tagihan Pembayaran, Retur), konfigurasi di grup Pengaturan, seperti menu Pembelian.
- **Actual:** Urutan: Penawaran, Konfigurasi Penjualan, Pengiriman Penjualan, Faktur Penjualan, Konfigurasi Jurnal Penjualan, Pesanan Penjualan, Tagihan Pembayaran Penjualan, Retur Penjualan, lalu 15+ master data (Kontak, Produk, Daftar Harga, Diskon, Pajak, Gudang, Unit Bisnis, dst) tanpa subgrup. Pesanan muncul setelah Faktur. Menu Pembelian memakai subgrup (Proses, Faktur dan Pembayaran, Perencanaan, Pengaturan), jadi pola tidak seragam antar modul. Menu "Penawaran" (Penjualan) vs "Penawaran Harga Pengadaan" (Pembelian).
- **Impact:** Pengguna baru sulit menemukan urutan dokumen penjualan.
- **Priority:** Rendah.

> **Catatan perbaikan (Claude, 2026-12-24):** Tidak perlu ubah kode: susunan bawaan sudah berurutan dan bergrup (Proses, Pembayaran, Pengaturan) di `config/menu_blueprints_operations.php`; cabang ini belum menerapkannya. **Tindakan owner:** `php artisan menu:apply-blueprint sales --branch=3`.

### Butir tabel progres tanpa rincian

- **TM-017** 🟢 Kode gudang kini unik per cabang (satuan dan massal).
- **TM-018** 🟢 Judul modal tambah/ubah menyebut nama halaman.
- **TM-019** tidak ada di berkas ini.
- **TM-020** 🟢 SKU ganda tidak lagi HTTP 500 (kelas `Rule` sudah di-import).
- **TM-021** 🟡 Tidak ditemukan nama satuan ganda di cabang 3 (23 satuan); perlu contoh baris yang dimaksud.
- **TM-022** 🟡 Label campuran di Kontak adalah nilai terjemahan; belum diubah.

## TITIK LANJUT TESTING (diperbarui 2026-12-24)

**Jangan mengulang dari awal.** Semua baris progres di bawah sudah selesai; lanjutkan dari daftar "Belum diuji" ini.

- **Akun dan role:** login Taufit (platform owner), cabang Ranahku Kantor Utama. Sesi terakhir berada di role "QA Approver Penuh" (ganti lewat pemilih role di puncak sidebar). Kembali ke Admin butuh PIN milik pemilik akun; minta ke pemilik, jangan dicatat di berkas.
- **Selesai:** B01-B17 (kecuali sisa di bawah), C01 Pembelian lengkap (PR, penawaran, PO, penerimaan, faktur, pembayaran, retur, faktur biaya, perjanjian induk, jadwal berulang, konfigurasi). Temuan TM-001 sampai TM-050.
- **Belum diuji, urutan berikutnya:**
  1. C01 sisa: Batch RFQ (menu tidak tampil di role QA Approver, coba role lain), konversi PR 0001 ke penawaran, alur Tolak dan Minta Revisi di Kotak Masuk Persetujuan.
  2. **C02 Penjualan** (mulai di sini): Penawaran, Pesanan, Pengiriman, Faktur, Tagihan Pembayaran, Retur, Konfigurasi Penjualan dan Jurnal Penjualan.
  3. C03 dan seterusnya sampai C09 (C04, C05, C09 sebagian butuh akun lain, dilewati).
  4. Fase D (D01-D10): verifikasi jurnal hasil C01 (termasuk retur RTN-P/2026/12/0001 yang diekspor dua kali, lihat TM-044), saldo hutang, stok Beras +10; D09 tutup periode dikerjakan terakhir.
  5. Fase E (E01-E05; E02 dilewati).
  6. Sisa B: B02 BD7/BD8, B03 Y12, B04 AA2, B06 BD16/Y12/BK2.9/BK4.6, B07 BD6/BK4.3, B09 BD17/19/20/22-28/BJ8/BJ9, B14 BK3.5-3.8, B15, B17 master; uji batas nominal modul lain; BK3.10.
- **Data uji yang sengaja dibiarkan (jangan dihapus):** PO/2026/12/0005 s.d. 0007, PR/2026/12/0001, GR/2026/12/0001, INV-P/2026/12/0001, PAY-P/2026/12/0001, RTN-P/2026/12/0001, INV-C/2026/12/0001, BLA/2026/12/0001, jadwal "UJI-RNH jadwal beras mingguan", PQ/2026/12/0001, ditambah data uji sesi lama (FY-TEST, EMP/2026/0010, rekening uji, area dan meja restoran uji, dst).
- **Aturan kerja:** klik menu sidebar (bukan mengetik URL), QC string tombol dan label di setiap halaman, tambahkan temuan sebagai TM-051 dan seterusnya sebelum judul "Catatan Pengamatan (bukan temuan)".

### Catatan Pengamatan (bukan temuan)

- Setiap pemuatan halaman, konsol browser mencatat `[error] An unknown error occurred when fetching the script.` Belum diketahui sumbernya (mungkin service worker/skrip pihak ketiga). Perlu diselidiki bila berulang.
- BK1.1 OK: daftar Pengguna menampilkan kolom *Dibuat Pada* dalam format `DD-MM-YYYY` (mis. `03-12-2026`).
- Akun Taufit tampil "Belum Diverifikasi" pada kolom Email Terverifikasi padahal aktif dipakai (periksa apakah disengaja).
