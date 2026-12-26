# Temuan Uji: Pengambilan Screenshot Manual Book (ranahku.web.id)

**Tanggal:** 2026-12-26 · **Akun:** pemilik (Admin, cabang pusat Ranahku) · **Alat:** browser bawaan aplikasi, 1280x800
**Tema tampilan saat pengambilan:** Terang, aksen cyan, gaya permukaan Standard, tema warna Rose Pine (krem). Seluruh gambar memakai tema yang sama supaya konsisten.

## 1. Hasil pengambilan gambar

| Ukuran | Jumlah |
| --- | --- |
| Penanda gambar awal di daftar periksa | 550 |
| Sudah terpasang di bab manual (`docs:screenshots --apply`) | 439 |
| Masih tersisa di daftar periksa | 72 |

Gambar disimpan di `FEAccounting/public/manual/{modul}/{bab}/`. Satu tangkapan halaman dipakai ulang untuk beberapa butir "Langkah/Isian/Hasil" pada halaman yang sama, jadi jumlah berkas PNG unik lebih sedikit daripada jumlah penanda.

Cara kerja: tiap halaman dibuka lewat router, ditangkap pada 1280x800, lalu dikonversi (kotak email pada sidebar ditutup, penanda indeks dihapus) dan disalin ke semua jalur tujuan.

### Sengaja tidak ditangkap (privasi / keamanan)

- Memuat data pribadi atau lintas klien: `/client-master/users`, `/client-master/contacts`, `/core/login-logs`, `/core/providers`, `/core/subscriptions*`, `/core/partners`, `/core/partner-statements`, `/core/landing-leads`, `/core/licenses`, `/hrm/employees`, `/hrm/attendance-photos`, `/dashboard/notifications`, `/hrm/my-leave-requests`, `/hrm/my-payslips`, `/dashboard/employee`.
- Papan kerja pengembangan sendiri (berisi tugas nyata): `/dashboard/projects`, `/projects/*`.
- Obrolan dan akses darurat: `/chat`, `/chat/audit`, `/chat/support-inbox`.
- Lainnya: `/core/attachment`, `/core/platform-gateway-accounts`, `/subscribe`, `/core/login-providers`.
- Gambar yang sempat diambil lalu **dihapus dari repo**: `/core/branches` dan `/core/modules` (memuat nama usaha klien lain), `/canvassing/leads` (nomor telepon tampak nyata).
- Halaman publik (bayar faktur, bayar langganan, berhenti berlangganan) butuh tautan bertoken dari data nyata; tidak dibuat.
- Rute 404: `/careers`, `/service-desk`, `/pos/configs`, `/sales/marketplace`, `/dashboard/my`.

**72 butir yang tersisa** hampir seluruhnya berasal dari daftar di atas (platform owner, live chat, halaman publik bertoken, data pribadi karyawan, layanan internal, selfie absensi), ditambah beberapa butir "hasil akhir langkah" yang butuh data uji baru (mis. pemindahan karyawan, pengajuan cuti, daftar lead dengan nomor fiktif).

## 2. Temuan (tingkat: T tinggi, S sedang, R rendah)

### Terjemahan dan teks
| ID | Tk | Temuan |
| --- | --- | --- |
| SM-001 | T | `/client-master/roles`: kolom Deskripsi menampilkan key mentah (`content.auto_created_role_for_position ...`, `content.role_template_outbound_manager|outbound_guide|...`). Key terjemahan tersimpan sebagai teks di database dan bocor ke layar. |
| SM-002 | T | `/hrm/payroll-journal-configuration`: label saklar persetujuan jurnal gaji tampil "Shipment details submitted. Thank you." (key terjemahan salah pakai). |
| SM-003 | S | Judul halaman dan menu sebagian masih Inggris (Calendar Connections, Stock Takes, Staff Commissions, dll) padahal data Indonesia. Bahasa bawaan sistem `/core/languages` adalah English. |
| SM-004 | S | `/client-master/statuses` dan `/core/status-templates`: deskripsi campur Inggris/Indonesia; tabel template punya dua kolom "Name", satu kosong. |
| SM-005 | R | Kode teknis tampil ke pengguna: sanction-levels (`written_warning`, `sp1`), stock-adjustment-reasons (`survey_variance`), kolom Stage penagihan bernilai angka 14. |
| SM-006 | R | `/core/employment-type-templates`: kolom "Has End Date" memakai badge Active/Inactive, seharusnya Ya/Tidak. `/core/approval-workflow-templates`: dua tab bernama sama "Uncategorized". |
| SM-007 | R | `/hrm/employee-sanctions`: judul kolom "The date the sanction was issued." berupa kalimat panjang. |

### Logika bisnis dan konsistensi angka
| ID | Tk | Temuan |
| --- | --- | --- |
| SM-010 | T | `/hrm/employee-violations`: 38 pelanggaran "Tidak Masuk Tanpa Keterangan" berstatus Draf dibuat otomatis, termasuk 25 Des 2026 (Natal) yang absensinya tercatat Alpa, sementara 26 Des tercatat Libur. Kalender libur tidak dipakai generator absensi/pelanggaran, berisiko sanksi tidak adil. |
| SM-011 | T | `/ga/configs`: Journal Enabled aktif tetapi tiga akun jurnal kosong; jurnal berisiko gagal saat penerimaan/pengeluaran GA. Perlu validasi saat saklar dinyalakan. |
| SM-012 | S | `/dashboard/rental`: "Assets Rented 3/8" dan armada "Rented (3)" vs keterangan "5 Active rentals"; utilisasi 30 hari 0% dengan "8 idle assets" padahal 3 aset disewa. |
| SM-013 | S | `/dashboard/manufacturing`: MO/2026/11/0003 berstatus In Progress dengan progres 100% dan lewat tenggat. |
| SM-014 | S | `/hotel`: denah 12 kamar (termasuk kos K1-K3) tetapi laporan okupansi "0 / 9"; kamar bulanan tidak dihitung dan tidak dijelaskan. |
| SM-015 | S | `/client-master/branch-manage`: Kantor Utama "Users 32 / 25", melebihi batas paket tanpa peringatan jelas. |
| SM-016 | S | `/reports/stock-summary`: 3 item "Biaya Belum Ada" tetapi nilai stok tetap dijumlahkan (Rp 169.025.132) tanpa catatan bahwa angkanya belum lengkap. |
| SM-017 | S | `/hrm/career-pages`: tautan publik `/careers/ranahku` mengarah ke rute `/careers` yang 404 di aplikasi utama. |
| SM-018 | R | `/hrm/employee-tax-certificates`: 2 bukti potong draf tanpa NPWP dan nomor; tombol "Issue All Drafts" nonaktif tanpa alasan di tombolnya. `/hrm/branch-assignments`: tombol Create Assignment nonaktif tanpa tooltip alasan. |
| SM-019 | R | `/hrm/payroll-journal-configuration`: akun Beban Gaji Site, THR Beban, THR Cadangan "Not Set" terkunci (gembok) tanpa penjelasan. |
| SM-020 | R | `/canvassing/visits`: 2 kunjungan di luar geofence (25.841 m dan 23.903 m); `/canvassing/claim-configs`: persetujuan klaim mati bawaan. |
| SM-021 | R | `/inventory/stock-adjustment-reasons`: alasan "Selisih Survei Volume" (pertambangan) ikut di daftar inventori umum. |

### Tata letak dan data uji
| ID | Tk | Temuan |
| --- | --- | --- |
| SM-030 | S | `/rental/orders`: kolom Total terpotong pada lebar 1280 ("Rp 19.800.0.."). |
| SM-031 | R | `/ga/items`: semua barang (laptop, mobil, proyektor) bersatuan "Kilogram". `/ga/clearances`: dropdown karyawan kosong tanpa keadaan awal informatif. |
| SM-032 | R | `/core/page-educations`: editor kecil untuk teks markdown panjang (1.166 baris), default Inggris. |
| SM-033 | R | `/core/languages`: terjemahan 65.701 baris tanpa penyaring "belum diterjemahkan". |

### Privasi dan lisensi (sebelum manual dipublikasikan)
| ID | Tk | Temuan |
| --- | --- | --- |
| SM-040 | T | `/core/branches` dan `/core/modules` menampilkan nama usaha klien lain pada satu layar; gambar tidak disimpan. Manual platform-owner perlu data demo. |
| SM-041 | T | `/canvassing/leads` memuat nomor telepon yang tampak nyata. Ganti data uji dengan nomor fiktif lalu ambil ulang. |
| SM-042 | S | `/events/event-invitation-themes` memakai foto orang; landing banner/testimonial memakai gambar karakter anime/avatar. Pastikan lisensi atau ganti gambar netral. |
| SM-043 | S | Nama karyawan dan nomor karyawan tampil di absensi, cuti, pelanggaran, sanksi. Dianggap fiktif; periksa ulang sebelum publikasi. |
| SM-044 | R | Kotak email di sidebar tampil di setiap halaman; ditutup oleh skrip konversi, tetapi sebaiknya ada mode "sembunyikan email" untuk dokumentasi. |

### Modul kosong pada akun uji (gambar menampilkan "Tidak ada data")
Hotel (reservasi, grup, komisi, night audit, channel), HRM (periode THR, klaim biaya, pengumuman, survei, kursus, lembur, OKR, penilaian KPI, rekomendasi promosi, umpan balik 360), mining (royalti, pengiriman, nota kredit, perintah kerja, costing run), event (tipe dan paket acara), laporan khusus, blog, kampanye undangan, album media, inquiries. Butir ini perlu data uji bila manual ingin menampilkan keadaan terisi.

### Temuan fase 2 (pengambilan ulang gambar lama, 2026-12-26)
| ID | Tk | Temuan |
| --- | --- | --- |
| SM-050 | S | `/client-master/branch-setup`: 598 setelan "Overridden" pada satu cabang; nilai ditampilkan sebagai ID status mentah (4082, 715) sehingga sulit dipahami pengguna. |
| SM-051 | S | `/client-master/inventory`: kolom Referensi menampilkan nama kelas PHP mentah (`App\\Models\\Inventory\\StockAdjustment-`) dan `kit_order-` tanpa ID. |
| SM-052 | S | `/finance/cost-centers`: kode `CC-OPS` dipakai dua pusat biaya (Operasional dan Operasional Toko); kode seharusnya unik. |
| SM-053 | S | `/hrm/payroll-periods`: label status campur bahasa (Memproses/Processing/Paid); rentang siklus Juni dan Agustus tidak konsisten (31-05..30-06, 31-07..30-08). |
| SM-054 | S | `/fixed-assets/depreciation-runs`: semua aset "Already Processed" dengan penyusutan Rp 0 untuk Des 2026, padahal buku besar mencatat beban penyusutan 1 Des. |
| SM-055 | S | `/manufacturing/production-orders`: MO/2026/10/0001 rencana 10 hasil 15 (kelebihan produksi 50%) karena batas kelebihan produksi kosong (tanpa batas). |
| SM-056 | S | `/pos/pos-setup`: label "Test sale" dan "Readiness receipt store name" bocor kunci terjemahan. `/restaurant/ingredient-variances`: awalan "Ingredient" berulang dan teks "Ingredient variance notice." bocor. |
| SM-057 | S | `/purchasing/purchase-receipts`: GR berstatus Approved tetapi "Not posted to journal" (GR/2026/11/0012 dan 0006). `/purchasing/purchase-invoices/create`: tombol Simpan nonaktif tanpa tooltip alasan (standar #3). |
| SM-058 | S | `/reports/balance-sheet` dan `/reports/income-statement`: peringatan berbahasa Indonesia muncul pada UI Inggris; pendapatan Des 2026 Rp 0 karena semua jurnal penjualan masih menunggu tinjauan. |
| SM-059 | R | `/pos/pos-transactions` dan `/pos/pos-transactions/create`: aksen cyan terang berbeda dari aksen merek di halaman lain; terminal tanpa sesi kas menampilkan tautan bantuan melayang di tengah. |
| SM-060 | R | `/mining/stock-qualities`: stockpile berisi produk non-tambang (Nasi Goreng, Air Mineral) berstatus "Quality Partial". |
| SM-061 | T | `/restaurant/tables/print-qr` memuat sandi Wi-Fi (`12345678`) dan tautan publik bertoken. Gambar TIDAK dipakai; gambar lama dipulihkan. Ganti data uji dengan sandi fiktif sebelum diambil. |
| SM-062 | R | `/sales/sales-returns`: RTN/2026/09/0002 bernilai Rp 9.990.000 beralasan "VERIFIKASI BUG-..." dan dua retur tanpa pelanggan. |

## 3b. Hasil penggantian gambar lama bertema gelap (fase 2)

Semua gambar yang sudah ada sebelum pekerjaan ini (385 berkas, semuanya mode gelap) diambil ulang pada tema terang krem agar manual konsisten.

| Keterangan | Jumlah |
| --- | --- |
| Gambar lama di git | 385 |
| Sudah diganti tema krem (berkas dimodifikasi di git) | 330 |
| Masih gelap | 55 |
| Gambar baru tak terlacak (hasil fase 1, sudah krem) | 198 |

Yang masih gelap sengaja tidak diganti: keadaan khusus yang tidak bisa ditiru dari halaman daftar atau formulir kosong (toast penolakan "ditolak", dialog, rekaman detail, halaman publik, papan Proyek & Tugas, beberapa halaman konfigurasi umum dan HRM), serta 4 gambar cetak QR meja karena halaman sumbernya memuat sandi Wi-Fi dan tautan bertoken.

Batasan yang perlu diketahui: gambar bertahap (dialog, formulir terisi, detail rekaman) diganti dengan halaman atau formulir `/create` pada rute yang sama, jadi tidak persis sama dengan keadaan aslinya. Bab yang menjelaskan langkah tertentu perlu dicek ulang secara manual.

## 3. Data uji yang dibuat pada fase ini

- Jenis cuti `UJI-KHITAN` "Cuti Khitanan atau Baptis Anak" (2 hari). Tidak dihapus.
- Tema tampilan akun pemilik diganti (Terang/cyan/Standard/Rose Pine) atas permintaan pemilik.

Tambahan 2026-12-26 (pemeriksaan kecerahan semua gambar): 39 gambar hasil fase 1 ternyata masih bertema gelap karena diambil sebelum tema diganti (contoh `sales/01/00-tampilan-halaman.png`). Semuanya sudah diambil ulang pada tema krem. Pindai otomatis atas 863 gambar kini menemukan 53 yang masih gelap, semuanya dari daftar 55 di atas (keadaan khusus, penolakan, dialog, detail, halaman publik).

Temuan tambahan: `/reports/ap-aging` menampilkan saldo buku pembantu Rp 13.154.000 berbanding buku besar -Rp 6.000.000 (selisih Rp 19.154.000); peringatannya sudah tampil di halaman.

## 4. Yang belum selesai

- 72 butir di daftar periksa (lihat bagian 1).
- Pengisian data uji untuk modul kosong lalu pengambilan ulang gambar "terisi" belum dikerjakan.
- 55 gambar lama masih gelap (lihat bagian 3b); daftar berkasnya bisa dihitung dengan `git ls-files public/manual` dikurangi berkas yang berstatus modified.
- Bagian ringkasan akhir pada `TEMUAN-UJI-PAKET-ENTERPRISE.id.md` belum diperbarui.

## 5. Tindak lanjut (2026-12-26, belum di-deploy dan belum diuji di peramban)

| ID | Status | Catatan |
| --- | --- | --- |
| SM-001 | Diperbaiki | Migrasi mengganti key mentah di deskripsi peran dengan kalimatnya. |
| SM-002 | Diperbaiki | Teks Inggris di tabel terjemahan sudah dibetulkan langsung. |
| SM-010 | Diperbaiki sebagian | Hari libur yang dimasukkan belakangan kini dikecualikan. Kalender cabang pusat memang belum memuat 25 Des: perlu ditambahkan, lalu 38 draf lama ditinjau. |
| SM-011 | Diperbaiki | Jurnal tidak bisa dinyalakan tanpa ketiga akun. |
| SM-012 | Diperbaiki | Sewa lewat tenggat yang belum kembali ikut dihitung. "Aset disewa" dan "sewa aktif" memang satuan berbeda (aset dan order). |
| SM-006 | Diperbaiki sebagian | Label Ya/Tidak. Dua tab "Uncategorized" belum ditangani. |
| SM-007 | Diperbaiki | Judul kolom dipendekkan. |
| SM-014 | Diperjelas | Kamar bulanan memang tidak masuk okupansi malam; kini ada keterangannya. |
| SM-015 | Diperbaiki | Jumlah pengguna melebihi paket diberi warna merah. |
| SM-016 | Diperbaiki | Peringatan bahwa nilai stok belum lengkap. |
| SM-017 | Bukan bug | Tautan publiknya `/careers/{kode}`; `/careers` tanpa kode memang tidak ada. |
| SM-018, SM-057 (tombol) | Sudah ada | Alasan tampil sebagai tooltip pada tombol nonaktif. |
| SM-019 | Sudah ada | Saklar tanpa akun nonaktif dengan alasan. |
| SM-030 | Diperbaiki | Kolom Total tidak dipatah. |
| SM-051 | Diperbaiki | Kolom Referensi memakai nama yang terbaca. |
| SM-052 | Data lama | Pembuatan dan pengubahan sudah menolak kode ganda. Kode ganda yang ada perlu diubah manual. |
| SM-056 | Diperbaiki sebagian | Teks varians bahan diganti kalimat utuh (terisi saat terjemahan deploy). Dua label kasir sudah benar di tabel terjemahan. |
| SM-003 | Sudah benar | Judul halaman memakai key terjemahan dan baris bahasa Indonesia sudah terisi (Koneksi Kalender, Stok Opname, Komisi Staf). Yang tampil Inggris adalah tampilan dengan bahasa bawaan sistem (English); ubah di `/core/languages` bila ingin Indonesia. |
| SM-004 | Diperbaiki | Kolom "Name" kosong di template status dibuang; enam deskripsi status bawaan diterjemahkan (migration, berlaku setelah deploy). |
| SM-053 | Diperbaiki sebagian | Label "Memproses" menjadi "Diproses". Nama status mengikuti master status. Rentang 31-05..30-06 dan 31-07..30-08 sesuai tanggal tutup buku gaji 30. |
| SM-058 | Sesuai rancangan | Peringatan dari server memakai bahasa akun. Pendapatan Rp 0 karena jurnal penjualan menunggu tinjauan. |
| SM-005 | Diperbaiki sebagian | Tahap penagihan kini "14 hari". `written_warning`, `sp1`, `survey_variance` adalah kolom Kode isian pengguna, ditampilkan di samping nama. |
| SM-006 (tab) | Diperbaiki | Tab "Uncategorized" tidak lagi ganda. |
| SM-021 | Sesuai rancangan | Alasan penyesuaian adalah master per cabang; cabang ini memakai pertambangan. Bisa dinonaktifkan bila tidak perlu. |
| SM-032 | Diperbaiki | Kotak teks bantuan halaman diperbesar. |
| SM-033 | Ditambahkan | Saklar "belum diterjemahkan" di halaman terjemahan. |
| SM-044 | Ditambahkan | Menu akun punya pilihan menyembunyikan email di layar. |
| SM-050 | Diperbaiki | Setup cabang menampilkan nama status, bukan ID. |
| Umur utang vs buku besar (selisih Rp 19.154.000) | Data | Jurnal pembelian masih menunggu tinjauan sehingga belum masuk buku besar. Laporan kini menyebut nomor jurnalnya; posting jurnal tersebut untuk menutup selisih. |
| SM-013, SM-054, SM-055, SM-059 | Sesuai rancangan | Produksi belum ditutup, penyusutan sudah diproses, batas kelebihan produksi kosong, layar kasir tidak ikut tema. |
| SM-057 (GR belum dijurnal), SM-020, SM-031, SM-041, SM-060, SM-061, SM-062 | Data uji | Tidak diubah. |
| SM-040, SM-042, SM-043 | Perlu keputusan | Privasi dan lisensi gambar sebelum manual dipublikasikan. |
