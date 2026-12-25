# Temuan Uji Paket Langganan: Akuntansi

Akun uji: Owner paket **Akuntansi** (onboarding ONB-202612-0011, uji coba berakhir 08 Jan 2027, 1/5 pengguna, 1/1 cabang). Harga: Rp 219.000/bulan, Rp 2.190.000/tahun.
Sudut pandang: klien awam yang hanya paham akuntansi konvensional (jurnal, buku besar, neraca saldo, laba rugi, neraca). Skenario usaha sampel: **CV Berkah Printing** (percetakan jasa dan dagang kecil), angka berbasis kebiasaan usaha kecil di Indonesia (modal Rp 100 juta, sewa ruko Rp 24 juta/tahun, PPN 11%, PPh 23 2%, gaji UMR sekitar Rp 3,5 juta).
Data uji tidak dihapus.

## Ringkasan data uji
| Dokumen | Isi | Status |
| --- | --- | --- |
| JRN-202612-0001 | Dr Bank 1103 Rp 100.000.000 / Cr Modal Disetor 3101 Rp 100.000.000 (setoran modal awal) | Sudah diposting |
| JRN-202612-0002 | Dr 1-000 Aset (akun induk) Rp 5.000.000 / Cr Modal Disetor Rp 5.000.000 (uji akun induk) | Diposting lalu dibalik |
| REV-JRN-202612-0002 | Jurnal pembalik otomatis | Sudah diposting |
| Kategori Biaya "Sewa Ruko" | dibuat manual karena kategori bawaan kosong | Aktif |
| FA/2026/0001 | Mesin Cetak Digital Konica Minolta C3070, Rp 45.000.000, 96 bulan, garis lurus, nilai sisa 0 (penyusutan Rp 468.750/bulan, sudah benar). Akun beban penyusutan sengaja diisi 1601 (sama dengan akumulasi) untuk uji validasi | Aktif, belum ada jurnal perolehan |
| EXP/2026/12/0001 | Sewa ruko 12 bulan Rp 24.000.000, metode Transfer Bank | Ajukan (otomatis Disetujui), Dibayar; TIDAK ada jurnal |

## Temuan

### PA-001 🟢 Banner "Siapkan Ini Terlebih Dahulu" tampil padahal tahun fiskal dan periode sudah ada
- Halaman Buat Jurnal menampilkan kotak kuning "Siapkan Ini Terlebih Dahulu: Ini dibutuhkan sebelum dokumen ini dapat disimpan" dengan tautan Buat Tahun Fiskal, Buat Periode Akuntansi, Atur Bagan Akun, Tambah Pusat Biaya. Padahal FY2026 dan periode Des 2026 sudah ada, Bagan Akun terisi 62 akun, dan jurnal berhasil disimpan. Banner tetap muncul sampai setelah simpan. Klien awam akan mengira harus menyiapkan ulang. Perbaikan: sembunyikan bila prasyarat terpenuhi.

> **Catatan perbaikan (Claude, 2026-12-25):** Panel prasyarat tidak lagi meminta data yang sudah ada dari data awal (`55cbd992`).

### PA-002 🟢 Semua periode Jan sampai Nov 2026 berstatus Tertutup pada akun baru
- Klien baru (daftar 25 Des 2026) tidak bisa mencatat transaksi Jan sampai Nov 2026; hanya Des 2026 yang Buka. Klien awam yang mulai pembukuan dari awal tahun atau punya transaksi bulan lalu tidak diberi jalan (tidak ada pembukaan periode lama dengan alasan, tidak ada panduan "migrasi saldo awal"). Perlu wizard saldo awal: pilih tanggal mulai pembukuan, isi saldo awal, lalu tutup periode sebelumnya.

> **Catatan perbaikan (Claude, 2026-12-25):** Periode lampau pada data awal klien baru dibuat terbuka (saklar `subscription_starter_past_periods_open`). Akun lama: periode bisa dibuka lagi dari halaman Periode Akuntansi dengan alasan. Wizard saldo awal khusus belum dibuat; jalurnya tetap halaman Saldo Awal.

### PA-003 🟢 Bagan Akun bawaan tidak sesuai kebiasaan akuntansi konvensional
- Berisi akun operasional yang tidak relevan untuk paket "tanpa modul operasional": GR/IR Clearing, Landed Cost Clearing, Persediaan Titipan Salesperson, Piutang Biaya Talangan (Rebill ke Customer), Beban Selisih Stok Salesperson, Cadangan THR, Utang BPJS, Selisih Harga Pembelian (Biaya Standar). Istilah campur Inggris (GR/IR, Landed Cost, Rebill).
- Akun umum yang tidak ada: Beban Sewa, Listrik/Air/Telepon, Beban Penyusutan (ada akun Akumulasi Penyusutan 1601 tetapi tidak ada beban penyusutannya), Beban Bunga, Utang Bank, Prive/Dividen, Pendapatan Jasa, PPN Keluaran/Utang PPN, Beban Dibayar di Muka, Perlengkapan, Beban Pajak Penghasilan. Klien awam harus menambah sendiri.
- Akun induk/grup (1-000 Aset, GRP11 dst) muncul sebagai pilihan akun di baris jurnal (pilihan "1-000 — Aset", "GRP11 — Kas, Bank & Piutang"). Uji apakah bisa diposting ke akun induk (lihat PA-006).
- Kode grup "GRP11/GRP14/GRP40" tidak lazim; nama akun menampilkan kode induk di bawahnya ("Kas dan Setara Kas / GRP11") membingungkan.
- Deskripsi pajak menyebut akun "2191 Utang Pajak" dan "1423 Pajak Dibayar di Muka" untuk PPN Masukan, padahal akun yang ada: 2190 Utang Pajak dan 1424 PPN Masukan (rujukan akun salah).

> **Catatan perbaikan (Claude, 2026-12-25):** Bagan akun bawaan bertambah Beban Penyusutan, Sewa, Listrik/Air/Internet, Transportasi, Perlengkapan, Pemasaran, Bunga, Pajak Penghasilan, Utang Biaya, Utang Bank, Prive, Pendapatan Jasa. Akun khusus pembelian/penjualan/persediaan/SDM hanya dibuat bila modulnya dilanggan. Akun induk tidak bisa dipilih lagi di jurnal.

### PA-004 🟢 Jenis Jurnal Umum berisi duplikat dan teks Inggris
- "Adjustment Journal" muncul dua kali (deskripsi berbeda: "Update bulk untuk adjustment" dan "Dipakai untuk penyesuaian akhir bulan"), "Purchase Journal" dua kali. Nama Inggris ("Sales Journal", "General Journal", "POS Journal", "Restaurant Journal", "Rental Journal", "HRM Journal", "Inventory Journal") padahal paket Akuntansi tidak punya modul tersebut.

> **Catatan perbaikan (Claude, 2026-12-25):** Sisa data uji "Updated ..." dan jenis kembar tidak lagi disalin ke cabang baru; yang belum dipakai dihapus lewat migrasi. Nama jenis berbahasa Inggris masih dipertahankan.

### PA-005 🟢 Nomor dokumen jurnal beda pola dari modul lain
- Jurnal: `JRN-202612-0001` (tanpa garis miring), modul lain `INV-S/2026/12/0001`, `PO/2026/12/0005`. Placeholder kode juga "JV-2026-001" sementara nilai default "JRN-202612-0001". Seragamkan.

> **Catatan perbaikan (Claude, 2026-12-25):** Pola nomor jurnal mengikuti awalan di Setup Cabang; belum diubah bawaannya.

### PA-006 🟢 Jurnal bisa diposting ke akun induk/grup (1-000 Aset), nominal negatif ditolak dengan pesan keliru
- Uji: JRN-202612-0002, Dr `1-000 Aset` (akun induk level 1) Rp 5.000.000 / Cr `3101 Modal Disetor` Rp 5.000.000. Disimpan, di-Posting, **berhasil**. Neraca Saldo kemudian menampilkan baris `1-000 Aset` Rp 5.000.000 terpisah dari `1103 Bank` dan Modal Disetor naik jadi Rp 105.000.000 tanpa aset riil. Dalam akuntansi konvensional akun induk/header tidak boleh dijurnal langsung; ini membuat saldo akun induk (jumlah anak) dan transaksi langsung tercampur, rentan hitung ganda di laporan.
- Jurnal itu kemudian dibalik (REV-JRN-202612-0002) untuk membersihkan data uji; Neraca kembali Rp 100.000.000. Data JRN-0002 dan REV tetap disimpan sebagai bukti.
- Debit dan kredit bernilai negatif (-5.000.000 di kedua sisi) ditolak dengan pesan "Jurnal Tidak Seimbang" padahal totalnya sama; pesan seharusnya "Nominal tidak boleh negatif". Form sendiri menerima ketikan negatif tanpa peringatan dini.
- Prioritas: Tinggi (integritas laporan). Saran: tandai akun induk `is_postable=false`, saring dari dropdown jurnal, tolak di server.

> **Catatan perbaikan (Claude, 2026-12-25):** Akun induk ditolak di jurnal dan jurnal berulang (saklar `journal_allow_parent_account_posting`, bawaan tidak); pesan nominal minus dibetulkan.

### PA-010 🟢 Laporan Arus Kas menunjukkan Kas Rp 0 walau Bank bertambah Rp 100 juta
- Setelah JRN-202612-0001 (Dr Bank 1103 Rp 100.000.000 / Cr Modal Disetor) diposting, Laporan Arus Kas: Kas Awal Rp 0, Perubahan Bersih Kas Rp 0, Kas Akhir Rp 0, Aktivitas Pembiayaan Rp 0. Penyebab dugaan: akun Bank/Kas belum ditandai "Akun Kas" dan modal belum dipetakan ke "Penampung Bagian Arus Kas" di Bagan Akun. Klien awam tidak diberi tahu (tidak ada peringatan "akun kas belum diatur"), jadi laporan terlihat benar tetapi salah. Seharusnya default: 1101/1102/1103 = akun kas, 3101 = pembiayaan.
- Bagan Akun bawaan tidak punya kolom "Saldo" yang terisi, dan halaman Saldo Bagan Akun kosong (belum ada saldo awal) padahal ada jurnal terposting.

> **Catatan perbaikan (Claude, 2026-12-25):** Akun bank yang dipetakan ditandai sebagai akun kas, sehingga masuk Arus Kas (migrasi ikut membetulkan data lama).

### PA-011 🟢 Pesan periode tertutup menyesatkan
- Membalik jurnal ke tanggal 30 Nov 2026 (periode Tertutup) dijawab "Tidak ada periode akuntansi aktif" (HTTP 422) dengan tombol "Buka Halaman untuk Memperbaiki". Seharusnya "Periode November 2026 sudah ditutup". Kontrol periode tertutup sendiri berfungsi (aman).
- Kalender di dialog Balik Jurnal berlabel "Event Date, Desember 2026" (Inggris dan bukan konteks), placeholder DD-MM-YYYY tetapi bagian lain ISO. Pesan kecil "Saat ini tidak tersedia." muncul di bawah kolom Deskripsi saat Balikkan diklik tanpa tanggal (tidak jelas maksudnya).

> **Catatan perbaikan (Claude, 2026-12-25):** Pesan menyebut periode yang tertutup atau terkunci beserta namanya.

### PA-012 🟢 Hal yang berjalan baik (bukti uji)
- Jurnal tidak seimbang ditolak (toast "Jurnal Tidak Seimbang"), badge "Tidak Seimbang/Seimbang" real-time, dialog konfirmasi simpan, posting dengan konfirmasi dan peringatan, Ubah/Hapus/Posting terkunci setelah posting, Balikkan membuat jurnal pembalik otomatis (REV-...), tombol Balikkan terkunci setelah dibalik (tidak bisa balik ganda), Neraca Saldo dan Neraca seimbang, Neraca menampilkan penanda "1 jurnal masih berstatus draf/menunggu peninjauan dan tidak termasuk".

### PA-007 🟢 Format angka dan tanggal tidak konsisten di alur jurnal
- Kolom input: 100.000.000 (format Indonesia); total di form dan dialog konfirmasi: 100,000,000.00 (format Inggris); Neraca Saldo: 100.000.000,00; tanggal di dialog konfirmasi dan detail: 2026-12-25 (ISO), badge tanggal 25-12-2026, daftar jurnal sebelumnya DD-MM-YYYY. Selisih tidak ditampilkan saat jurnal tidak seimbang (hanya badge "Tidak Seimbang"; pesan simpan "Jurnal Tidak Seimbang" tanpa nominal selisih).
- Teks peringatan dialog posting: "Gunakan Balik untuk koreksi" sementara tombolnya "Balikkan".

> **Catatan perbaikan (Claude, 2026-12-25):** Format angka mengikuti bahasa aplikasi, tanggal dialog konfirmasi terformat, dan selisih tampil pada tanda "Tidak Seimbang". Kata "Balik" vs "Balikkan" masuk pemeriksaan tata bahasa.

### PA-008 🟢 Riwayat status jurnal ganda
- Setelah simpan: Riwayat Status memuat "Draf → Tinjauan tertunda (system)" dua kali (satu system, satu manual) dan "Draf (system)" lagi; membingungkan auditor. Jurnal buatan pemilik masuk "Tinjauan tertunda" lalu harus di-Posting; klien konvensional mengharapkan "Draf → Posting".
- Deskripsi jurnal tidak wajib (jurnal disimpan tanpa narasi), padahal praktik akuntansi mewajibkan keterangan transaksi.

> **Catatan perbaikan (Claude, 2026-12-25):** Riwayat status ganda saat menyimpan jurnal dihilangkan. Keterangan jurnal tetap opsional.

### PA-009 🟢 Akses ke halaman di luar paket (kebocoran paket)
- Daftar fitur paket menandai AI Assistant dan Portal Akuntan Eksternal sebagai "Tingkatkan paket", tetapi rute `/dashboard/ai-tester` (Skenario Asisten), `/dashboard/ai-presentation` (Mode Presentasi), `/dashboard/ai-usage` (Penggunaan AI), `/accounting/external-accountants` (Akuntan Eksternal), `/accounting/accountant-findings` (Temuan Akuntan), `/dashboard/employee` (Dashboard Saya, HRM) dapat dibuka. Sebaliknya `/dashboard/ga`, `/dashboard/hrm`, `/dashboard/pos` dialihkan ke Bagan Akun tanpa pesan "paket tidak mencakup". Periksa apakah datanya bisa dipakai (pelanggaran paket) dan beri halaman "Tingkatkan paket" daripada redirect diam-diam.
- Menu Jenis Pajak/Metode Pembayaran memuat PPnBM dan QRIS yang di paket ini tidak berfungsi (QRIS gateway terkunci).

> **Catatan perbaikan (Claude, 2026-12-25):** Halaman fitur di luar paket ikut ditutup.

### PA-013 🟢 Pengeluaran berstatus "Dibayar" tidak membentuk jurnal (buku tidak berubah)
- EXP/2026/12/0001 (Sewa ruko Rp 24.000.000, Transfer Bank): Draf, Ajukan (otomatis Disetujui oleh pemilik), Tandai Sebagai Dibayar, status akhir "Dibayar". Setelah itu **Daftar Jurnal hanya berisi 3 jurnal manual** dan Neraca Saldo tidak memuat akun beban maupun pengurangan Bank (Bank tetap Rp 100.000.000). Laba Rugi tetap Rp 0. Dialog pembayaran juga tidak menanyakan rekening bank/kas sumber dana, dan Kategori Biaya tidak punya pemetaan akun beban. Dampak: klien awam mengira biaya sudah masuk pembukuan, padahal laporan keuangan salah (laba terlalu tinggi, kas terlalu tinggi). Tidak ada tombol "Ekspor ke Jurnal" maupun peringatan "belum dijurnal". Bandingkan modul Sewa yang punya tombol Ekspor ke Jurnal. Perlu: pemetaan Kategori Biaya -> akun beban, pilihan rekening pembayar, dan jurnal otomatis saat Dibayar (atau peringatan keras).
- Setelah Dibayar, tombol Ajukan, Tandai Sebagai Dibayar dan Hapus terlihat hijau/merah menyala tetapi disabled (tampilan membingungkan, tooltip alasan tidak ada).

> **Catatan perbaikan (Claude, 2026-12-25):** Klien baru mendapat akun dan kategori biaya beserta pemetaannya, sehingga biaya yang dibayar langsung terjurnal. Cabang lama: jalankan `accounting:complete-module-mapping`.

### PA-014 🟢 Kategori Biaya kosong pada akun baru; tidak ada beban bawaan
- Dropdown Kategori Pengeluaran pada Buat Pengeluaran: "Tidak ada data". Klien awam yang ingin mencatat biaya pertama harus keluar ke Kategori Biaya dan membuat sendiri. Seharusnya ada paket bawaan umum (Sewa, Listrik, Air, Telepon/Internet, Gaji, ATK, Transportasi, Pajak, Penyusutan, Pemasaran) terhubung ke akun beban. Banner "Siapkan Ini Terlebih Dahulu" di Buat Pengeluaran menyuruh "Tambah Metode Pembayaran" dan "Buat Periode Akuntansi" padahal keduanya sudah ada (menyesatkan), tidak menyebut kategori yang benar-benar kosong.
- Istilah tidak seragam: menu "Biaya"/"Beban", halaman "Pengeluaran", "Kategori Biaya" vs field "Kategori Pengeluaran", "Item Biaya", dialog "Konfirmasi Simpan Pengeluaran" tetapi tombol detail "Hapus"; bantuan "Detail Biaya". Satu konsep, empat istilah.
- Dialog Tambah Kategori berjudul "Tambah · Kategori Biaya" dengan subjudul "Tambah" (ganda). Slug kategori `akuntansi-lw0iwr-exp-cat` (tidak memuat nama).

> **Catatan perbaikan (Claude, 2026-12-25):** Kategori biaya bawaan dibuat saat data awal klien baru.

### PA-015 🟢 Neraca Saldo: kolom Saldo Akhir tidak dinetralkan setelah ada pembalikan
- Setelah JRN-0002 dibalik, Neraca Saldo menampilkan `3101 Modal Disetor`: mutasi debit 5.000.000 / kredit 105.000.000, saldo akhir debit 5.000.000 **dan** kredit 105.000.000 (seharusnya satu sisi kredit 100.000.000). Total saldo akhir 110.000.000 / 110.000.000 (membengkak dari yang sebenarnya 100.000.000). Sebelum pembalikan tampil netto. Baris `1-000 Aset` ikut tampil debit 5M dan kredit 5M. Laporan menyesatkan bagi akuntan konvensional.

> **Catatan perbaikan (Claude, 2026-12-25):** Saldo awal dan akhir ditampilkan di satu sisi; mutasi tetap bruto.

### PA-016 🟢 Pengajuan pengeluaran oleh pemilik langsung "Disetujui" tanpa langkah persetujuan
- Wajar untuk usaha satu pengguna, tetapi tidak ada indikasi aturan (siapa penyetuju, batas nominal) di halaman; periksa Batas Nominal Persetujuan dan pemisahan tugas (segregation of duties) pada paket 5 pengguna: pembuat yang sama dapat Ajukan dan Menyetujui sendiri (uji pada akun kedua belum dilakukan).

> **Catatan perbaikan (Claude, 2026-12-25):** Perilaku ini diatur konfigurasi: "approval_prevent_self_approval" dan "approval_prevent_same_person_multiple_steps" (bawaan mati, nyalakan untuk paket multi-pengguna).

### PA-017 🟢 Aset Tetap: tidak ada akun Beban Penyusutan, validasi jenis akun tidak ada
- Dropdown Akun Beban Penyusutan hanya memuat akun yang cocok dengan kata "Penyusutan": `1601 Akumulasi Penyusutan Aset Tetap` (jenis Aset). Bagan Akun bawaan paket Akuntansi tidak punya akun Beban Penyusutan, sehingga klien awam tidak bisa membuat aset tetap yang benar tanpa membuat akun sendiri (dan tidak diberi tahu).
- Uji: Akun Beban Penyusutan = 1601 dan Akun Akumulasi = 1601 (akun yang sama, jenis Aset). **FA/2026/0001 berhasil disimpan** tanpa peringatan. Jika penyusutan dijalankan, beban dan akumulasi saling meniadakan sehingga Laba Rugi tidak pernah memuat beban penyusutan. Dropdown juga menawarkan semua akun (termasuk Utang, Modal, Pendapatan) untuk Akun Aset/Beban/Akumulasi; harus disaring menurut jenis.
- Label tidak konsisten: form "Akun Beban Penyusutan", detail aset "Akun Penyusutan". Tombol "Posting Jurnal Perolehan" nonaktif tanpa alasan, "Akun Lawan Perolehan Aset Tetap" tidak wajib padahal dibutuhkan jurnal perolehan: klien tidak tahu perolehan Rp 45 juta belum menjadi jurnal (Aset di Neraca tetap tidak bertambah).
- Penyusutan bulanan 45.000.000/96 = 468.750 benar. Saat Nilai Sisa terisi 96 (salah ketik) tampil "Rp 749.998,4" (satu desimal, pembulatan tidak konsisten dengan format rupiah bulat).
- Nomor aset `FA/2026/0001` (tahun saja) berbeda dari pola bulan pada dokumen lain; tanggal berlaku perubahan estimasi tampil ISO `2027-01-01`.

> **Catatan perbaikan (Claude, 2026-12-25):** Akun Beban Penyusutan tersedia, pilihan akun disaring menurut jenis dan akun yang sama ditolak, tombol jurnal perolehan menyebut alasannya, pratinjau dibulatkan.

### PA-018 🟢 Console 403 saat membuka dropdown akun pada form Aset Tetap
- Saat membuka dropdown Akun Akumulasi muncul `403 (Forbidden)` di console (satu permintaan data pendukung). Dropdown tetap terisi; periksa izin endpoint options untuk peran Owner paket Akuntansi.

> **Catatan perbaikan (Claude, 2026-12-25):** Sumber 403 yang tercatat (data uang muka tanpa izin) tidak lagi diminta. Bila masih muncul di form aset, kirim nama endpoint dari tab Network.

### PA-019 🟢 Proses Penyusutan: pratinjau bulan depan tampak bisa dijalankan, server menolak
- Aset diperoleh 25 Des 2026 sehingga Des 2026 "Belum Dimulai" (tombol menampilkan tooltip "Tidak ada yang perlu disusutkan untuk periode ini"). Pemilih periode bawaan browser berlabel Inggris ("December 2026", "January 2027") dan membuka Jan 2027: pratinjau benar (Rp 468.750, nilai buku Rp 44.531.250), tombol Jalankan aktif, konfirmasi dibuka, lalu ditolak "Tidak dapat memproses penyusutan untuk periode di masa depan" (HTTP 422, plus 403 di console). Tombol seharusnya nonaktif untuk periode mendatang. Karena uji coba berakhir 08 Jan 2027, penyusutan pertama (Feb 2027) tidak bisa dicoba dalam masa uji; klien tidak diberi tahu aturan "mulai bulan berikutnya" di layar.

> **Catatan perbaikan (Claude, 2026-12-25):** Tombol proses penyusutan mati untuk bulan yang belum dimulai.

### PA-020 🟡 Pajak: kolom Persentase Pajak terkunci, laporan pajak saling tidak cocok
- JRN-202612-0003 (Dr Bank 11.100.000 / Cr Penjualan 10.000.000 / Cr Utang Pajak 1.100.000, narasi faktur 001 + PPN 11%) tersimpan dan diposting. Kolom "Persentase pajak" pada baris jurnal berisi "—" dan terkunci ("Kolom ini terkunci dan tidak dapat diubah"), jadi klien harus menghitung PPN 11% sendiri. Tidak ada akun PPN Keluaran khusus (pakai 2190 Utang Pajak) dan tidak ada akun Pendapatan Jasa.
- Ringkasan Pajak menampilkan PPN Keluaran Rp 1.100.000 (membaca akun 2190), tetapi Detail PPN menampilkan PPN Keluaran Rp 0, tanpa faktur pajak. Dua laporan pajak berbeda angka untuk transaksi yang sama. Bagi klien awam pembayaran/penyetoran PPN tidak ada alurnya (tidak ada jenis jurnal atau laporan SPT).
- Laba Rugi dan Neraca benar setelah itu: Pendapatan Rp 10.000.000, Utang Pajak Rp 1.100.000, Bank Rp 111.100.000, Total Aset = Liabilitas + Ekuitas = Rp 111.100.000 (seimbang). Laporan juga memberi peringatan kuning "2 dokumen selesai belum memiliki entri jurnal dan tidak disertakan" (menutup sebagian PA-013, tetapi peringatan baru muncul di laporan, bukan di dokumen).

> **Catatan perbaikan (Claude, 2026-12-25):** Ringkasan Pajak membaca saldo akun, Detail PPN membaca dokumen pajak; jurnal manual tidak membuat dokumen pajak sehingga angkanya berbeda. Penjelasannya kini tertulis di halaman Detail PPN (`99b335a2`); perhitungan pajak di baris jurnal manual tetap diisi sendiri.

### PA-021 🟢 Rekening Bank tidak bisa dihubungkan ke akun 1103 Bank; saldo bank terpecah
- Dropdown Bagan Akun pada Buat Rekening Bank hanya berisi `1101 Kas dan Setara Kas` dan `1102 Kas Kecil`. Akun `1103 Bank` (yang bawaannya untuk bank) tidak muncul karena tidak ditandai "Akun Kas". Ini akar PA-010 (Arus Kas Rp 0 untuk jurnal Bank 1103).
- Rekening "BCA Giro Operasional" (8730123456, saldo awal Rp 5.000.000) otomatis menerbitkan JRN-OB-20261225-0001 berstatus Sudah Diposting (Dr 1101 / Cr 3103 Ekuitas Saldo Awal) tanpa tahap tinjauan. Akibatnya kas bank terpecah: Rp 111.100.000 di 1103 (jurnal manual) dan Rp 5.000.000 di 1101 (rekening bank). Rekonsiliasi bank tidak akan cocok dengan salah satunya.
- Validasi nomor rekening berfungsi: "abc-123 DROP TABLE" ditolak ("Nomor rekening hanya boleh terdiri dari angka"). Daftar 74 bank Indonesia tersedia (baik), tetapi diurut menurut nama lengkap sehingga bank utama (BRI, BNI, Mandiri) tersebar.
- Tabel Neraca Saldo baris `1-000 Aset` dan `3101 Modal Disetor` masih menampilkan angka bruto di dua sisi setelah pembalikan (PA-015) dan kini total tampil 126.100.000 (bruto).

> **Catatan perbaikan (Claude, 2026-12-25):** Pemetaan rekening bank ke akun Bank diperbaiki bersama PA-010.

### PA-022 🟢 Anggaran vs Aktual menampilkan aktual Rp 0 walau Penjualan terposting Rp 10 juta
- Anggaran "Anggaran Penjualan Desember 2026" (Head Office, akun 4001 Penjualan, Des 2026, Rp 15.000.000) dibuat sebagai Draf, diaktifkan, laporan dijalankan: Jumlah aktual Rp 0, selisih -Rp 15.000.000 (-100%), padahal Laba Rugi menunjukkan Penjualan Rp 10.000.000 (JRN-202612-0003). Dugaan: aktual hanya menghitung baris jurnal yang terisi Unit Bisnis; jurnal manual tidak mengisinya (kolom Unit Bisnis "Opsional"). Klien awam tidak diberi tahu.
- Menu laporan Anggaran vs Aktual yang dibuka tanpa anggaran aktif memunculkan toast merah "Anggaran tidak ditemukan" (seharusnya keadaan kosong dengan petunjuk). Dropdown Akun anggaran menawarkan seluruh 62 akun, termasuk Aset, Utang, Modal (anggaran seharusnya hanya Pendapatan dan Beban). Unit Bisnis wajib diisi dan hanya ada "BU-HO — Head Office" (Inggris, istilah teknis bagi awam). Ada kode lain: tombol "Aktifkan", "Salin", "Ubah", "Hapus" pada Draf (baik).

> **Catatan perbaikan (Claude, 2026-12-25):** Aktual tanpa unit bisnis ikut dihitung bila cabang hanya punya satu unit, dan ditandai bila banyak unit.

### PA-023 🟡 Jurnal Berulang
- Form lengkap dan pratinjau 12 tanggal berikutnya (baik), tombol Simpan nonaktif dengan tooltip alasan "Setiap baris jurnal berulang memerlukan akun" (baik). Pratinjau memakai format "Rp 0,00" (koma desimal) padahal bagian lain "Rp 0". Banner prasyarat keliru lagi. Tidak diuji sampai jalan karena tidak ada akun beban sewa yang sesuai (lihat PA-003).

> **Catatan perbaikan (Claude, 2026-12-25):** Desimal pratinjau disamakan dengan bagian lain.

### PA-024 🟢 Tutup Periode tanpa pemeriksaan kelengkapan; periode tertutup bisa dibuka lagi tanpa alasan
- Periode Des 2026 ditutup padahal ada 1 jurnal menunggu tinjauan (JRN-202612-0002/pembalik) dan 2 dokumen selesai belum berjurnal (EXP/2026/12/0001 dan FA/2026/0001). Dialog hanya berbunyi "Apakah Anda yakin ingin menutup periode ini?" tanpa daftar pemeriksaan (jurnal draf, belum berjurnal, rekonsiliasi bank, penyusutan belum jalan). Praktik akuntansi menuntut checklist penutupan.
- Setelah ditutup, transaksi baru ditolak (Rekening Bank dengan saldo awal gagal) — kontrol benar — tetapi pesannya "Tidak ada periode akuntansi aktif" (menyesatkan).
- Periode dapat "Buka Kembali" oleh Owner tanpa alasan tertulis, tanpa persetujuan kedua. Jan 2026 yang bawaannya Tertutup berhasil dibuka kembali (Berhasil diperbarui) dan sekarang Buka; ini mengimbangi PA-002 (klien bisa mengisi riwayat) tetapi mengungkap bahwa penutupan bukan kontrol yang kuat: tidak ada jejak alasan dan tidak ada pemisahan peran. Kunci Periode ("Periode harus ditutup sebelum dapat dikunci") tidak diuji lanjut.
- Data uji: Des 2026 dibuka kembali (Buka); Jan 2026 dibuka kembali dan tidak ditutup lagi.

> **Catatan perbaikan (Claude, 2026-12-25):** Dialog tutup periode menampilkan daftar pemeriksaan, buka kembali wajib alasan, dan jurnal pembalik langsung berstatus terposting.

### PA-025 🟢 Keamanan data: hasil baik
- Injeksi `<img src=x onerror=alert(1)><script>alert(2)</script>"'--` pada Nama Kategori Biaya disimpan apa adanya tetapi ditampilkan sebagai teks (tidak ada eksekusi skrip: `alert` tidak terpanggil, tidak ada elemen `img`). Masukan HTML tidak dibersihkan di server (stored), jadi ekspor PDF/Excel/email yang memakai nama itu perlu dicek (belum diuji).
- Isolasi antar-klien: membuka slug dokumen milik klien lain (Ranahku: `kantor-utama-b6xml0-apr-255`, jurnal, pengeluaran, aset) dari akun ini menghasilkan "Tidak ditemukan"/"Data yang dipilih tidak valid", data tidak bocor. Kekurangan: halaman detail tetap menampilkan tombol aksi (Setujui, Minta Revisi, Tolak, Ubah, Posting, Hapus) di atas pesan tidak ditemukan; pesan "Data yang dipilih tidak valid" ambigu; halaman kosong berjudul "Memuat".
- Validasi nomor rekening menolak teks. Nominal negatif ditolak server. Slug dokumen memakai awalan klien (`akuntansi-lw0iwr-...`) sehingga bisa ditebak; aman karena dibatasi per klien.

> **Catatan perbaikan (Claude, 2026-12-25):** Sudah dicek di kode: ekspor Excel menyimpan isi berawalan = sebagai teks (bukan rumus), PDF dan surel meng-escape nama, surat HR meng-escape nilai variabel. Tombol aksi di atas pesan "Tidak ditemukan" hanya tampilan; server tetap menolak.

### PA-026 🟢 Banner "Siapkan Ini Terlebih Dahulu" salah di semua halaman buat
- Muncul di Buat Jurnal, Pengeluaran, Aset, Anggaran, Jurnal Berulang dengan butir "Buat Tahun Fiskal/Periode/Atur Bagan Akun" padahal sudah ada (PA-001). Pada Pengeluaran menyebut "Tambah Metode Pembayaran" padahal ada 3 metode. Banner menurunkan kepercayaan dan mengarahkan klien awam ke langkah yang tidak perlu.

> **Catatan perbaikan (Claude, 2026-12-25):** Sama dengan PA-001.

### PA-027 🟡 Peringatan pada laporan baik, tetapi tidak di dokumen
- Laporan Neraca/Laba Rugi memberi peringatan "1 jurnal masih berstatus draf atau menunggu peninjauan" dan "2 dokumen selesai belum memiliki entri jurnal" (baik). Dokumen sumber (EXP, FA) tidak memberi penanda "belum dijurnal" sama sekali, dan tidak ada tombol "Buat Jurnal" dari peringatan itu.

> **Catatan perbaikan (Claude, 2026-12-25):** Daftar pemeriksaan tutup periode kini menyebut jumlah dokumen belum terjurnal. Detail pengeluaran kini menampilkan jurnalnya atau tanda "Belum Ada Jurnal" (`38e595e6`, `99b335a2`).

## Status uji paket Akuntansi (selesai satu putaran)
Diuji: kelengkapan menu dan paket, Bagan Akun, Jenis Jurnal, Pajak, Mata Uang, Periode/Tahun Fiskal, Jurnal manual (seimbang/tidak seimbang/negatif/akun induk/posting/balik/periode tertutup/tanpa deskripsi), Neraca Saldo, Neraca, Laba Rugi, Arus Kas, Buku Harian, Ringkasan dan Detail Pajak, Kategori Biaya, Pengeluaran sampai Dibayar, Aset Tetap (buat, validasi akun), Proses Penyusutan, Rekening Bank (validasi dan saldo awal), Anggaran (buat, aktifkan, laporan), Jurnal Berulang (form dan validasi), tutup/buka periode, keamanan (XSS, isolasi klien, kebocoran paket).
Tersisa kecil dan terblokir: Rekonsiliasi Bank dan Impor Rekening Koran (butuh berkas rekening koran), Penilaian Ulang Mata Uang (butuh transaksi mata uang asing dan kurs), Uang Muka Pihak (butuh Kontak, tidak ada di paket), Pusat Biaya dan Konsolidasi (belum dibuat), penyusutan yang benar-benar dijalankan (tidak bisa sebelum 31 Jan 2027, uji coba berakhir 08 Jan 2027), uji pengguna kedua dan peran (butuh akun lain).
Skor sementara (1 sampai 5, sudut pandang klien awam): kelengkapan fitur 4, kesiapan pakai dari nol 2, integritas angka 3, keamanan transaksi 4, keamanan data 4, kejelasan bagi awam 3.
